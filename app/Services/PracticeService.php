<?php

namespace App\Services;

use App\Models\PracticeAnswer;
use App\Models\PracticeSession;
use App\Models\PracticeSessionItem;
use App\Models\Question;
use App\Models\User;
use App\Support\StudentScope;
use Illuminate\Support\Facades\DB;

// A practice is saved on the server question by question, so nothing is lost when the page is refreshed,
// the browser is closed or the connection drops. Positions start at 1.
class PracticeService
{
    public function activeFor(User $student): ?PracticeSession
    {
        return PracticeSession::where('user_id', $student->id)->where('status', 'active')->latest('id')->first();
    }

    // The chosen chapters, limited to the courses that are open to the student right now.
    public function allowedChapters(User $student, array $chapterIds): array
    {
        return array_values(array_intersect(array_map('intval', $chapterIds), StudentScope::chapterIds($student)));
    }

    public function stillAllowed(User $student, PracticeSession $session): bool
    {
        return (bool) $this->allowedChapters($student, (array) $session->chapter_ids);
    }

    // The questions this practice may use: single MCQs of the chosen chapters, with the filters applied here, on the server.
    public function eligible(User $student, PracticeSession $session)
    {
        $query = Question::query()
            ->where('type', 'mcq')
            ->whereIn('mcq_kind', [1, 2])
            ->whereNotNull('option_a')
            ->whereNotNull('correct_option')
            ->whereIn('chapter_id', $this->allowedChapters($student, (array) $session->chapter_ids) ?: [0]);

        if ($session->difficulty) {
            $query->where('difficulty', $session->difficulty);
        }

        if ($session->only_new) {
            $query->whereNotIn('id', PracticeAnswer::where('user_id', $student->id)->where('is_correct', true)->select('question_id'));
        }

        return $query;
    }

    // Starting a practice closes the one that was open.
    public function start(User $student, array $chapterIds, ?int $courseId, ?string $difficulty, bool $onlyNew): PracticeSession
    {
        return DB::transaction(function () use ($student, $chapterIds, $courseId, $difficulty, $onlyNew) {
            PracticeSession::where('user_id', $student->id)->where('status', 'active')->update(['status' => 'finished']);

            return PracticeSession::create([
                'user_id'          => $student->id,
                'course_id'        => $courseId,
                'chapter_ids'      => array_values($chapterIds),
                'difficulty'       => $difficulty ?: null,
                'only_new'         => $onlyNew,
                'status'           => 'active',
                'current_position' => 0,
                'last_activity_at' => now(),
            ]);
        });
    }

    // A random question that this practice has not shown yet. The session row is locked, so two requests
    // at the same moment cannot add the same position twice.
    private function pick(User $student, PracticeSession $session): ?PracticeSessionItem
    {
        return DB::transaction(function () use ($student, $session) {
            $locked = PracticeSession::whereKey($session->id)->lockForUpdate()->first();

            $max = (int) PracticeSessionItem::where('session_id', $locked->id)->max('position');
            $used = PracticeSessionItem::where('session_id', $locked->id)->pluck('question_id')->all();

            $question = $this->eligible($student, $locked)
                ->when($used, fn ($q) => $q->whereNotIn('id', $used))
                ->inRandomOrder()
                ->first();

            if (!$question) {
                return null;
            }

            return PracticeSessionItem::create([
                'session_id'  => $locked->id,
                'position'    => $max + 1,
                'question_id' => $question->id,
            ]);
        });
    }

    // Moves to the next question (an existing one, or a new random one). False when nothing is left.
    public function next(User $student, PracticeSession $session): bool
    {
        $max = (int) PracticeSessionItem::where('session_id', $session->id)->max('position');
        $position = (int) $session->current_position;

        if ($position < $max) {
            $target = $position + 1;
        } else {
            $item = $this->pick($student, $session);

            if (!$item) {
                return false;
            }

            $target = (int) $item->position;
        }

        $session->forceFill(['current_position' => $target, 'last_activity_at' => now()])->save();

        return true;
    }

    public function jump(PracticeSession $session, int $position): bool
    {
        if (!PracticeSessionItem::where('session_id', $session->id)->where('position', $position)->exists()) {
            return false;
        }

        $session->forceFill(['current_position' => $position, 'last_activity_at' => now()])->save();

        return true;
    }

    // ok | missing | locked. The same answer arriving again (a retry, a double tap) is counted once.
    public function answer(User $student, PracticeSession $session, int $position, string $option): string
    {
        return DB::transaction(function () use ($student, $session, $position, $option) {
            $item = PracticeSessionItem::where('session_id', $session->id)->where('position', $position)->lockForUpdate()->first();

            if (!$item) {
                return 'missing';
            }

            if ($item->answered_at) {
                $session->forceFill(['current_position' => $position, 'last_activity_at' => now()])->save();

                return 'ok';
            }

            $question = Question::find($item->question_id);

            if (!$question) {
                return 'missing';
            }

            // the course must still be open to the student when the answer arrives
            if (!in_array((int) $question->chapter_id, StudentScope::chapterIds($student), true)) {
                return 'locked';
            }

            $correct = $question->correct_option === $option;

            $item->forceFill(['selected_option' => $option, 'is_correct' => $correct, 'answered_at' => now()])->save();

            PracticeAnswer::create([
                'user_id'         => $student->id,
                'question_id'     => $question->id,
                'chapter_id'      => $question->chapter_id,
                'selected_option' => $option,
                'is_correct'      => $correct,
                'created_at'      => now(),
            ]);

            $session->forceFill(['current_position' => $position, 'last_activity_at' => now()])->save();

            return 'ok';
        });
    }

    public function flag(PracticeSession $session, int $position, bool $flagged): bool
    {
        return PracticeSessionItem::where('session_id', $session->id)->where('position', $position)->update(['flagged' => $flagged]) > 0;
    }

    public function finish(PracticeSession $session): void
    {
        $session->forceFill(['status' => 'finished'])->save();
    }

    // Everything the screen needs: the list, the totals and the current question.
    public function state(User $student, PracticeSession $session, bool $exhausted = false): array
    {
        if ((int) $session->current_position < 1 && !$this->next($student, $session)) {
            $exhausted = true;
        }

        $items = PracticeSessionItem::where('session_id', $session->id)
            ->orderBy('position')
            ->get(['position', 'is_correct', 'answered_at', 'flagged']);

        $summary = $items->map(fn ($i) => [
            'p' => (int) $i->position,
            's' => $i->answered_at ? ($i->is_correct ? 'correct' : 'wrong') : 'open',
            'f' => (bool) $i->flagged,
        ])->values()->all();

        $current = PracticeSessionItem::where('session_id', $session->id)
            ->where('position', (int) $session->current_position)
            ->first();

        return [
            'items'     => $summary,
            'totals'    => [
                'answered' => $items->filter(fn ($i) => $i->answered_at)->count(),
                'correct'  => $items->filter(fn ($i) => $i->answered_at && $i->is_correct)->count(),
            ],
            'current'   => $current ? $this->payload($current) : null,
            'exhausted' => $exhausted,
        ];
    }

    // One question for the screen. The correct answer and the explanation are only included once it was answered.
    public function payload(PracticeSessionItem $item): array
    {
        $question = Question::with('parent')->find($item->question_id);

        $base = [
            'position' => (int) $item->position,
            'flagged'  => (bool) $item->flagged,
            'answered' => $item->answered_at !== null,
        ];

        if (!$question) {
            return $base + ['unavailable' => true];
        }

        $parent = $question->parent;

        $data = $base + [
            'question_id'   => $question->id,
            'group_context' => $parent ? $parent->context : null,
            'group_image'   => ($parent && $parent->image_path) ? asset($parent->image_path) : null,
            'context'       => $question->context,
            'image'         => $question->image_path ? asset($question->image_path) : null,
            'text'          => $question->question_text,
            'options'       => ['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d],
        ];

        if ($item->answered_at) {
            $data += [
                'selected'    => $item->selected_option,
                'is_correct'  => (bool) $item->is_correct,
                'correct'     => $question->correct_option,
                'explanation' => $question->explanation,
            ];
        }

        return $data;
    }
}