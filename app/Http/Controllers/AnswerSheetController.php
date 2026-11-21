<?php

namespace App\Http\Controllers;

use App\Models\GeneratedPaper;
use App\Services\DocxMath;
use App\Support\Bangla;
use App\Support\MathHtml;
use App\Support\OptionOrder;
use App\Support\PaperFonts;
use App\Support\PaperLayout;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use Spatie\Browsershot\Browsershot;

class AnswerSheetController extends Controller
{
    private function data(GeneratedPaper $paper): array
    {
        $paper->load(['subject', 'questions.parent']);

        $ordered = PaperLayout::ordered($paper->questions);
        MathHtml::prepare(PaperLayout::texts($ordered));

        return ['paper' => $paper, 'ordered' => $ordered, 'rows' => $ordered->chunk(5)];
    }

    public function show(GeneratedPaper $paper)
    {
        return view('papers.answers', $this->data($paper));
    }

    public function pdf(GeneratedPaper $paper)
    {
        abort_unless(in_array($paper->type, ['mcq', 'sq'], true), 404);

        $html = view('papers.answers', $this->data($paper) + ['forPdf' => true])->render();

        $pdf = Browsershot::html($html)
            ->timeout(120)
            ->format('A4')
            ->margins(15, 15, 15, 15)
            ->showBackground()
            ->pdf();

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="answers-paper-' . $paper->id . '.pdf"',
        ]);
    }

    public function docx(Request $request, GeneratedPaper $paper)
    {
        abort_unless(in_array($paper->type, ['mcq', 'sq'], true), 404);

        set_time_limit(180);

        $data = $this->data($paper);
        $paper = $data['paper'];
        $ordered = $data['ordered'];

        [$bn, $en] = PaperFonts::resolve($request->query('bn'), $request->query('en'));
        $latin = PaperFonts::family('english', $en);
        $complex = PaperFonts::family('bangla', $bn);

        $word = new PhpWord();
        $word->setDefaultFontName($latin);
        $word->setDefaultFontSize(12);

        $section = $word->addSection([
            'orientation'  => 'portrait',
            'paperSize'    => 'A4',
            'marginTop'    => 850,
            'marginBottom' => 850,
            'marginLeft'   => 850,
            'marginRight'  => 850,
        ]);

        $math = new DocxMath('portrait', 1);
        $math->setFonts($latin, $complex);
        $math->prepareMath(array_merge(PaperLayout::texts($ordered), [(string) $paper->exam_title]));

        $center = ['alignment' => 'center', 'spaceAfter' => 60];

        if ($paper->exam_title) {
            $math->addText($section, $paper->exam_title, ['bold' => true, 'size' => 16], $center);
        }

        $math->addText($section, 'Class ' . $paper->subject->class_level . ' - ' . $paper->subject->name, ['size' => 13], $center);
        $math->addText($section, Bangla::LABEL_ANSWER_SHEET, ['bold' => true, 'size' => 14], ['alignment' => 'center', 'spaceAfter' => 200]);

        $table = $section->addTable([
            'borderSize'  => 6,
            'borderColor' => '000000',
            'alignment'   => 'center',
            'cellMargin'  => 60,
        ]);

        $cellPara = ['alignment' => 'center', 'spaceAfter' => 0];
        $numberCell = ['bgColor' => 'F0F0F0', 'valign' => 'center'];
        $plainCell = ['valign' => 'center'];

        if ($paper->type === 'sq') {
            foreach ($ordered as $i => $question) {
                $table->addRow(null, ['cantSplit' => true]);

                $math->addText($table->addCell(900, $numberCell), Bangla::digits($i + 1), ['bold' => true], $cellPara);

                $answer = trim((string) $question->answer_text);
                $math->addText($table->addCell(9300, $plainCell), $answer !== '' ? $answer : '-', null, ['alignment' => 'left', 'spaceAfter' => 0]);
            }
        } else {
            $labels = Bangla::OPTION_LABELS;
            $width = 1020;

            foreach ($ordered->chunk(5) as $r => $row) {
                $table->addRow(430);

                foreach ($row->values() as $k => $question) {
                    $letter = OptionOrder::correctLetter($question);

                    $math->addText($table->addCell($width, $numberCell), Bangla::digits($r * 5 + $k + 1), ['bold' => true], $cellPara);
                    $math->addText($table->addCell($width, $plainCell), $letter !== null ? $labels[$letter] : '-', null, $cellPara);
                }

                for ($pad = $row->count(); $pad < 5; $pad++) {
                    $table->addCell($width, $numberCell)->addText('', null, ['spaceAfter' => 0]);
                    $table->addCell($width, $plainCell)->addText('', null, ['spaceAfter' => 0]);
                }
            }
        }

        $path = tempnam(sys_get_temp_dir(), 'answers');
        $math->save($word, $path);

        return response()->download($path, 'answers-paper-' . $paper->id . '.docx')->deleteFileAfterSend(true);
    }
}