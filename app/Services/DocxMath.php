<?php

namespace App\Services;

use App\Support\Bangla;
use App\Support\OptionLayout;
use App\Support\OptionOrder;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Style\Tab;
use ZipArchive;

class DocxMath
{
    private const NS_M = 'http://schemas.openxmlformats.org/officeDocument/2006/math';
    private const NS_W = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';

    /** @var array<string, string> placeholder => replacement XML */
    private array $equations = [];

    /** @var array<string, string> placeholder => plain-text run, used if the equation XML cannot be used */
    private array $plain = [];

    /** @var string[] temporary files to delete after saving */
    private array $tempFiles = [];

    private ?string $latinFont = null;
    private ?string $complexFont = null;
    private bool $columnRule = false;

    public function __construct(private string $orientation = 'landscape', private int $cols = 2)
    {
        Settings::setOutputEscapingEnabled(true);
    }

    // The document default font is the English one; Bangla (complex script) text gets its own font.
    public function setFonts(string $latin, string $complex): void
    {
        $this->latinFont = $latin;
        $this->complexFont = $complex;
    }

    // Draw the thin line between the two sections (columns).
    public function setColumnRule(bool $show): void
    {
        $this->columnRule = $show;
    }

    // Removes characters that are not allowed in XML (Word reports a corrupt file when it meets them).
    public static function xmlSafe(string $text): string
    {
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');

        return (string) preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $text);
    }

    private function pageTextWidth(): int
    {
        return $this->orientation === 'portrait' ? 10772 : 15704;
    }

    // Width of one section (column) in twips.
    private function colWidth(): int
    {
        return $this->cols === 1 ? $this->pageTextWidth() : intdiv($this->pageTextWidth() - 567, 2);
    }

    /**
     * Converts every equation found in these texts in one go, so building the document is fast.
     */
    public function prepareMath(array $texts): void
    {
        $latex = [];

        foreach ($texts as $text) {
            if (!is_string($text) || !str_contains($text, '$')) {
                continue;
            }

            $text = self::xmlSafe($text);

            foreach (preg_split('/(\$\$.+?\$\$|\$.+?\$)/s', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) as $part) {
                if (str_starts_with($part, '$') && strlen($part) > 2) {
                    $latex[] = trim($part, '$');
                }
            }
        }

        LatexToOmml::prepare($latex);
    }

    /**
     * Adds one paragraph. Text between $...$ or $$...$$ becomes a Word equation.
     * A tab character becomes a real Word tab. Text between [[HL]] and [[/HL]] gets a yellow highlight.
     */
    public function addText($container, string $text, $fontStyle = null, $paragraphStyle = null): void
    {
        $text = self::xmlSafe($text);
        $run = $container->addTextRun($paragraphStyle);

        foreach (explode("\t", $text) as $k => $chunk) {
            if ($k > 0) {
                $run->addText($this->placeholder('<w:r><w:tab/></w:r>'), $fontStyle);
            }

            $this->addChunk($run, $chunk, $fontStyle);
        }
    }

    // Tab stops that split the section width into equal parts (after the 360 twip indent).
    private function tabStops(int $parts): array
    {
        $usable = $this->colWidth() - 360;
        $stops = [];

        for ($k = 1; $k < $parts; $k++) {
            $stops[] = new Tab('left', 360 + (int) round($usable * $k / $parts));
        }

        return $stops;
    }

    /**
     * Adds the four MCQ options (in their saved order) using the same layout rule as the PDF:
     * four equal columns, two rows of two, or one per line.
     */
    public function addOptions($container, $question, array $indent, bool $showAnswers = false): void
    {
        $labels = Bangla::OPTION_LABELS;
        $arranged = OptionOrder::arrange($question);
        $items = [];
        $texts = [];

        foreach ($arranged as $letter => $option) {
            $text = '(' . $labels[$letter] . ') ' . $option['text'];

            $items[] = ($showAnswers && $option['correct']) ? '[[HL]]' . $text . '[[/HL]]' : $text;
            $texts[] = $option['text'];
        }

        $mode = OptionLayout::modeFor($this->orientation, $texts, $this->cols);
        $keep = ['keepNext' => true];

        if ($mode === 'row') {
            $this->addText($container, implode("\t", $items), null, $indent + ['tabs' => $this->tabStops(4)]);
        } elseif ($mode === 'grid') {
            $this->addText($container, $items[0] . "\t" . $items[1], null, $indent + $keep + ['tabs' => $this->tabStops(2)]);
            $this->addText($container, $items[2] . "\t" . $items[3], null, $indent + ['tabs' => $this->tabStops(2)]);
        } else {
            foreach ($items as $i => $item) {
                $this->addText($container, $item, null, $i < 3 ? $indent + $keep : $indent);
            }
        }
    }

    /**
     * Adds a question image (path relative to the public folder), scaled to fit one section.
     * It stays on the same page as the paragraph that follows it.
     */
    public function addImage($container, ?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $full = public_path($relativePath);

        if (!is_file($full)) {
            return;
        }

        $info = @getimagesize($full);

        if (!$info) {
            return;
        }

        [$width, $height, $type] = $info;

        // Word cannot use WebP directly, so convert it to PNG first
        if ($type === IMAGETYPE_WEBP) {
            if (!function_exists('imagecreatefromwebp')) {
                return;
            }

            $img = @imagecreatefromwebp($full);

            if (!$img) {
                return;
            }

            $tmp = tempnam(sys_get_temp_dir(), 'img') . '.png';
            imagepng($img, $tmp);
            imagedestroy($img);

            $full = $tmp;
            $this->tempFiles[] = $tmp;
        }

        // pixels -> points (96 dpi), then fit inside the section
        $ptW = $width * 0.75;
        $ptH = $height * 0.75;
        $maxW = max(150, intdiv($this->colWidth(), 20) - 30);
        $scale = min(1, $maxW / $ptW, 170 / $ptH);

        $run = $container->addTextRun(['keepNext' => true]);
        $run->addImage($full, [
            'width'  => (int) round($ptW * $scale),
            'height' => (int) round($ptH * $scale),
        ]);
    }

    // Blank ruled writing lines (the answer space of a short question).
    public function addAnswerLines($container, int $lines): void
    {
        $lines = max(0, min(25, $lines));
        $width = $this->colWidth() - 110;

        for ($i = 1; $i <= $lines; $i++) {
            $style = ['spaceAfter' => 120, 'keepLines' => true, 'tabs' => [new Tab('right', $width, 'underscore')]];

            if ($i < $lines) {
                $style['keepNext'] = true;
            }

            $this->addText($container, "\t", null, $style);
        }
    }

    // An empty box (the answer space of a short question); its height is $lines writing lines.
    public function addAnswerBox($container, int $lines): void
    {
        $lines = max(0, min(25, $lines));

        if ($lines === 0) {
            return;
        }

        $width = $this->colWidth() - 120;

        $table = $container->addTable([
            'borderSize'  => 8,
            'borderColor' => '555555',
            'width'       => $width,
            'unit'        => 'dxa',
            'layout'      => \PhpOffice\PhpWord\Style\Table::LAYOUT_FIXED,
            'cellMargin'  => 0,
        ]);

        $table->addRow($lines * 400, ['exactHeight' => true, 'cantSplit' => true]);
        $table->addCell($width)->addText('', null, ['spaceAfter' => 0]);
    }

    public function save(PhpWord $word, string $path): void
    {
        IOFactory::createWriter($word, 'Word2007')->save($path);

        foreach ($this->tempFiles as $tmp) {
            @unlink($tmp);
        }
        $this->tempFiles = [];

        $needsFonts = $this->latinFont !== null && $this->complexFont !== null && $this->latinFont !== $this->complexFont;
        $needsRule = $this->columnRule && $this->cols >= 2;

        if (empty($this->equations) && !$needsFonts && !$needsRule) {
            return;
        }

        $zip = new ZipArchive();
        $zip->open($path);

        if (!empty($this->equations) || $needsRule) {
            $xml = (string) $zip->getFromName('word/document.xml');
            $final = $this->finish($xml, false, $needsRule);

            // last safety net: if the document is not well-formed, write the equations as plain text
            if (!$this->wellFormed($final)) {
                Log::warning('DOCX: the document XML was not well-formed; all equations were written as plain text.');
                $final = $this->finish($xml, true, $needsRule);
            }

            $zip->addFromString('word/document.xml', $final);
        }

        if ($needsFonts) {
            $styles = $zip->getFromName('word/styles.xml');

            if ($styles !== false) {
                $flags = ENT_XML1 | ENT_QUOTES;
                $from = 'w:cs="' . htmlspecialchars($this->latinFont, $flags, 'UTF-8') . '"';
                $to = 'w:cs="' . htmlspecialchars($this->complexFont, $flags, 'UTF-8') . '"';
                $zip->addFromString('word/styles.xml', str_replace($from, $to, $styles));
            }
        }

        $zip->close();
    }

    // Puts the real equations (or their plain-text versions) in place of the placeholders.
    private function finish(string $xml, bool $plain, bool $rule): string
    {
        if (!empty($this->equations)) {
            $map = $this->equations;
            $plainMap = $this->plain;

            $result = preg_replace_callback(
                '/<w:r(?:\s[^>]*)?>(?:(?!<\/w:r>).)*?(@@EQ\d+@@)(?:(?!<\/w:r>).)*<\/w:r>/s',
                fn ($m) => $plain ? ($plainMap[$m[1]] ?? $map[$m[1]] ?? $m[0]) : ($map[$m[1]] ?? $m[0]),
                $xml
            );

            if ($result !== null) {
                $xml = $result;
            }

            if (!$plain && !str_contains($xml, 'xmlns:m=')) {
                $xml = preg_replace('/<w:document /', '<w:document xmlns:m="' . self::NS_M . '" ', $xml, 1);
            }
        }

        if ($rule) {
            // the thin line between the two sections
            $xml = preg_replace('/<w:cols\b((?:(?!\/>).)*?\bw:num="[2-9]"(?:(?!\/>).)*?)\/>/s', '<w:cols$1 w:sep="1"/>', $xml);
        }

        return $xml;
    }

    private function wellFormed(string $xml): bool
    {
        $previous = libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        $ok = $doc->loadXML($xml, LIBXML_NONET | LIBXML_PARSEHUGE);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $ok;
    }

    private function placeholder(string $xml, ?string $plain = null): string
    {
        $token = '@@EQ' . count($this->equations) . '@@';
        $this->equations[$token] = $xml;

        if ($plain !== null) {
            $this->plain[$token] = $plain;
        }

        return $token;
    }

    private function plainRun(string $text): string
    {
        return '<w:r><w:t xml:space="preserve">' . htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</w:t></w:r>';
    }

    private function child($parent, string $ns, string $name)
    {
        foreach ($parent->childNodes as $node) {
            if ($node->nodeType === XML_ELEMENT_NODE && $node->namespaceURI === $ns && $node->localName === $name) {
                return $node;
            }
        }

        return null;
    }

    // Checks that an equation is well-formed and has the parts Word requires, so Word can open it.
    private function validOmml(string $omml): bool
    {
        $previous = libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        $ok = $doc->loadXML('<root xmlns:m="' . self::NS_M . '" xmlns:w="' . self::NS_W . '">' . $omml . '</root>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$ok) {
            return false;
        }

        $xpath = new DOMXPath($doc);
        $xpath->registerNamespace('m', self::NS_M);

        if ($xpath->query('//m:oMath')->length === 0) {
            return false;
        }

        $required = [
            'f'        => ['num', 'den'],
            'rad'      => ['deg', 'e'],
            'sSub'     => ['e', 'sub'],
            'sSup'     => ['e', 'sup'],
            'sSubSup'  => ['e', 'sub', 'sup'],
            'sPre'     => ['sub', 'sup', 'e'],
            'func'     => ['fName', 'e'],
            'nary'     => ['sub', 'sup', 'e'],
            'limLow'   => ['e', 'lim'],
            'limUpp'   => ['e', 'lim'],
            'acc'      => ['e'],
            'bar'      => ['e'],
            'box'      => ['e'],
            'borderBox' => ['e'],
            'groupChr' => ['e'],
            'phant'    => ['e'],
            'd'        => ['e'],
            'eqArr'    => ['e'],
            'm'        => ['mr'],
        ];

        foreach ($required as $tag => $children) {
            foreach ($xpath->query('//m:' . $tag) as $node) {
                $names = [];

                foreach ($node->childNodes as $child) {
                    if ($child->nodeType === XML_ELEMENT_NODE && $child->namespaceURI === self::NS_M) {
                        $names[] = $child->localName;
                    }
                }

                foreach ($children as $need) {
                    if (!in_array($need, $names, true)) {
                        return false;
                    }
                }
            }
        }

        return true;
    }

    // Gives every math run of an equation the selected Bangla font (so Bangla digits follow it)
    // and, when needed, a yellow highlight. Existing settings are reused, never duplicated.
    private function styleOmml(string $omml, bool $highlight): string
    {
        if (!$highlight && $this->complexFont === null) {
            return $omml;
        }

        $previous = libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        $ok = $doc->loadXML('<root xmlns:m="' . self::NS_M . '" xmlns:w="' . self::NS_W . '">' . $omml . '</root>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$ok) {
            return $omml;
        }

        $afterHighlight = ['u', 'effect', 'bdr', 'shd', 'fitText', 'vertAlign', 'rtl', 'cs', 'em', 'lang', 'eastAsianLayout', 'specVanish', 'oMath'];

        foreach (iterator_to_array($doc->getElementsByTagNameNS(self::NS_M, 'r')) as $run) {
            $rPr = $this->child($run, self::NS_W, 'rPr');

            if (!$rPr) {
                $rPr = $doc->createElementNS(self::NS_W, 'w:rPr');
                $before = null;

                foreach ($run->childNodes as $child) {
                    if (!($child->namespaceURI === self::NS_M && $child->localName === 'rPr')) {
                        $before = $child;
                        break;
                    }
                }

                $run->insertBefore($rPr, $before);
            }

            if ($this->complexFont !== null) {
                $fonts = $this->child($rPr, self::NS_W, 'rFonts');

                if (!$fonts) {
                    $fonts = $doc->createElementNS(self::NS_W, 'w:rFonts');
                    $first = $rPr->firstChild;

                    if ($first && $first->namespaceURI === self::NS_W && $first->localName === 'rStyle') {
                        $first = $first->nextSibling;
                    }

                    $rPr->insertBefore($fonts, $first);
                }

                if (!$fonts->hasAttributeNS(self::NS_W, 'ascii')) {
                    $fonts->setAttributeNS(self::NS_W, 'w:ascii', 'Cambria Math');
                    $fonts->setAttributeNS(self::NS_W, 'w:hAnsi', 'Cambria Math');
                }

                $fonts->setAttributeNS(self::NS_W, 'w:cs', $this->complexFont);
            }

            if ($highlight && !$this->child($rPr, self::NS_W, 'highlight')) {
                $mark = $doc->createElementNS(self::NS_W, 'w:highlight');
                $mark->setAttributeNS(self::NS_W, 'w:val', 'yellow');
                $before = null;

                foreach ($rPr->childNodes as $child) {
                    if ($child->namespaceURI === self::NS_W && in_array($child->localName, $afterHighlight, true)) {
                        $before = $child;
                        break;
                    }
                }

                $rPr->insertBefore($mark, $before);
            }
        }

        $out = '';

        foreach ($doc->documentElement->childNodes as $node) {
            $out .= $doc->saveXML($node);
        }

        return $out;
    }

    private function addChunk($run, string $text, $fontStyle): void
    {
        if ($text === '') {
            return;
        }

        $segments = preg_split('/(\[\[\/?HL\]\])/', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        $highlight = false;

        foreach ($segments as $segment) {
            if ($segment === '[[HL]]') {
                $highlight = true;
                continue;
            }

            if ($segment === '[[/HL]]') {
                $highlight = false;
                continue;
            }

            $style = $fontStyle;

            if ($highlight && ($fontStyle === null || is_array($fontStyle))) {
                $style = ($fontStyle ?? []) + ['fgColor' => 'yellow'];
            }

            $this->addMathChunk($run, $segment, $style, $highlight);
        }
    }

    // Plain text; line breaks typed with Enter stay as line breaks.
    private function addPlain($run, string $text, $fontStyle): void
    {
        foreach (preg_split('/\r\n|\r|\n/', $text) as $i => $line) {
            if ($i > 0) {
                $run->addTextBreak();
            }

            if ($line !== '') {
                $run->addText($line, $fontStyle);
            }
        }
    }

    private function addMathChunk($run, string $text, $fontStyle, bool $highlight): void
    {
        $parts = preg_split('/(\$\$.+?\$\$|\$.+?\$)/s', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        foreach ($parts as $part) {
            $isEquation = str_starts_with($part, '$') && strlen($part) > 2;

            if (!$isEquation) {
                $this->addPlain($run, $part, $fontStyle);
                continue;
            }

            $omml = LatexToOmml::convert(trim($part, '$'));

            if ($omml !== null && !$this->validOmml($omml)) {
                $omml = null;
            }

            if ($omml !== null) {
                $styled = $this->styleOmml($omml, $highlight);
                $omml = $this->validOmml($styled) ? $styled : $omml;
            }

            if ($omml === null) {
                // Could not be converted safely: keep the original text so nothing is lost
                Log::warning('DOCX: an equation could not be converted and was written as plain text.', ['latex' => $part]);
                $this->addPlain($run, $part, $fontStyle);
                continue;
            }

            $run->addText($this->placeholder($omml, $this->plainRun($part)), $fontStyle);
        }
    }
}