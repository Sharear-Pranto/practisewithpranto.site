<?php

namespace App\Console\Commands;

use App\Models\Subject;
use App\Support\ChapterGroups;
use Illuminate\Console\Command;

class ShowChapterGroups extends Command
{
    protected $signature = 'chapters:groups';

    protected $description = 'Shows how the chapter names are grouped into main chapters and parts (also saved to storage/app/chapter-groups.txt)';

    public function handle(): int
    {
        $lines = [];

        foreach (Subject::with('chapters')->orderBy('class_level')->orderBy('id')->get() as $subject) {
            $lines[] = '';
            $lines[] = 'Class ' . $subject->class_level . ' - ' . $subject->name . '  (subject ' . $subject->id . ')';

            foreach (ChapterGroups::build($subject->chapters) as $group) {
                if ($group['multi']) {
                    $lines[] = '  + ' . $group['title'];

                    foreach ($group['parts'] as $part) {
                        $lines[] = '        - ' . $part['label'] . '   (chapter ' . $part['id'] . ')';
                    }
                } else {
                    $lines[] = '  * ' . $group['title'] . '   (chapter ' . $group['parts'][0]['id'] . ')';
                }
            }
        }

        $lines[] = '';
        $lines[] = '+ = main chapter with parts, * = normal chapter';

        $path = storage_path('app/chapter-groups.txt');
        file_put_contents($path, "\xEF\xBB\xBF" . implode("\r\n", $lines));

        $this->info('Saved to ' . $path . ' (open it in Notepad to read the Bangla text).');

        return self::SUCCESS;
    }
}