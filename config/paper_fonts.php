<?php

// Fonts offered on the saved paper page.
// To add a font later, add another entry below. No other code needs to change.
//
//   key      internal name (letters and digits only)
//   label    name shown in the dropdown
//   family   the font family name (as installed on the computer / inside the font file)
//   files    optional font files inside the public folder (regular, bold). When they exist,
//            the preview and the PDF use them even if the font is not installed.
//   generic  (English fonts only) serif or sans-serif fallback
return [
    'default' => ['bangla' => 'nirmala', 'english' => 'times'],

    'bangla' => [
        'nirmala'   => ['label' => 'Nirmala UI',    'family' => 'Nirmala UI',    'files' => []],
        'kalpurush' => ['label' => 'Kalpurush',     'family' => 'Kalpurush',     'files' => ['regular' => 'fonts/Kalpurush.ttf']],
        'hind'      => ['label' => 'Hind Siliguri', 'family' => 'Hind Siliguri', 'files' => ['regular' => 'fonts/HindSiliguri-Regular.ttf', 'bold' => 'fonts/HindSiliguri-Bold.ttf']],
    ],

    'english' => [
        'times'   => ['label' => 'Times New Roman', 'family' => 'Times New Roman', 'generic' => 'serif',      'files' => []],
        'calibri' => ['label' => 'Calibri',         'family' => 'Calibri',         'generic' => 'sans-serif', 'files' => []],
    ],
];