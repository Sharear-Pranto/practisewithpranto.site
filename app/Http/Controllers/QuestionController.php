<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    private function formData(): array
    {
        $subjects = Subject::forUser(auth()->user());

        $chaptersBySubject = $subjects->mapWithKeys(fn ($s) => [
            $s->id => $s->chapters->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values(),
        ]);

        return compact('subjects', 'chaptersBySubject');
    }

    private function saveImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $name = Str::random(24) . '.' . $file->extension();
        $file->move(public_path('question-images'), $name);

        return 'question-images/' . $name;
    }

    private function deleteImageFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'question-images/')) {
            @unlink(public_path($path));
        }
    }

    // ---- linking helpers -------------------------------------------------

    private function linkItem(Question $q): array
    {
        return [
            'id'      => $q->id,
            'kind'    => $q->mcq_kind,
            'text'    => Str::limit(trim(preg_replace('/\s+/', ' ', (string) ($q->question_text ?: $q->context))), 110),
            'chapter' => $q->chapter->name ?? '',
            'saved'   => $q->parent_id !== null,
        ];
    }

    // The questions to show in the "linked questions" list of the form.
    private function linkedItems(?Question $question): array
    {
        $ids = old('linked_ids');

        if (is_array($ids)) {
            $rows = Question::with('chapter')->whereIn('id', $ids)->get()->keyBy('id');
            $ordered = collect($ids)->map(fn ($id) => $rows->get((int) $id))->filter();
        } elseif ($question && $question->type === 'mcq' && (int) $question->mcq_kind === 3) {
            $ordered = $question->linked()->with('chapter')->get();
        } else {
            $ordered = collect();
        }

        return $ordered->map(fn ($q) => $this->linkItem($q))->values()->all();
    }

    private function syncLinks(Question $parent, array $ids): void
    {
        $ids = array_values(array_map('intval', $ids));

        Question::where('parent_id', $parent->id)
            ->whereNotIn('id', $ids)
            ->update(['parent_id' => null, 'link_position' => null]);

        foreach ($ids as $i => $id) {
            Question::where('id', $id)->update(['parent_id' => $parent->id, 'link_position' => $i + 1]);
        }
    }

    private function linkMessages(): array
    {
        return [
            'linked_ids.required'   => 'Select at least one question to link to this contextual question.',
            'linked_ids.min'        => 'Select at least one question to link to this contextual question.',
            'linked_ids.*.exists'   => 'One of the selected questions can no longer be linked. Search again and select it again.',
            'linked_ids.*.distinct' => 'The same question was selected more than once.',
            'context.required'      => 'The context is required for this MCQ type.',
        ];
    }

    private function mcqRules(Request $request, ?Question $existing): array
    {
        $kind = (int) $request->input('mcq_kind');
        $subjectId = (int) $request->input('subject_id');

        $rules = [
            'mcq_kind'     => ['required', Rule::in([1, 2, 3])],
            'difficulty'   => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
            'explanation'  => ['nullable', 'string'],
            'subject_id'   => 'required|exists:subjects,id',
            'chapter_id'   => ['required', Rule::exists('chapters', 'id')->where('subject_id', $subjectId)],
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:1024',
            'remove_image' => 'nullable|boolean',
            'context'      => in_array($kind, [2, 3], true) ? 'required|string' : 'nullable|string',
        ];

        if (in_array($kind, [1, 2], true)) {
            $rules += [
                'question_text'  => 'required|string',
                'option_a'       => 'required|string',
                'option_b'       => 'required|string',
                'option_c'       => 'required|string',
                'option_d'       => 'required|string',
                'correct_option' => 'required|in:A,B,C,D',
            ];
        }

        if ($kind === 3) {
            $linkRule = Rule::exists('questions', 'id')->where(function ($q) use ($subjectId, $existing) {
                $q->where('type', 'mcq')
                    ->whereIn('mcq_kind', [1, 2])
                    ->where('subject_id', $subjectId)
                    ->where(function ($w) use ($existing) {
                        $w->whereNull('parent_id');

                        if ($existing) {
                            $w->orWhere('parent_id', $existing->id);
                        }
                    });

                if ($existing) {
                    $q->where('id', '!=', $existing->id);
                }
            });

            $rules['linked_ids'] = 'required|array|min:1';
            $rules['linked_ids.*'] = ['integer', 'distinct', $linkRule];
        }

        return $rules;
    }

    // Rules about changing the type or subject of questions that are part of a link.
    private function guardKindChange(Request $request, Question $existing, int $kind): void
    {
        $hasLinks = (int) $existing->mcq_kind === 3 && $existing->linked()->exists();
        $isLinked = $existing->parent_id !== null;
        $errors = [];

        if ($isLinked && $kind === 3) {
            $errors['mcq_kind'] = 'This question is linked to a contextual question. Unlink it first before turning it into Type 3.';
        }

        if ($hasLinks && $kind !== 3) {
            $errors['mcq_kind'] = 'This contextual question still has linked questions. Unlink them first before changing its type.';
        }

        if (($isLinked || $hasLinks) && (int) $request->input('subject_id') !== (int) $existing->subject_id) {
            $errors['subject_id'] = 'Unlink the connected questions first to change the subject.';
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function mcqFields(array $data, int $kind, ?string $imagePath): array
    {
        return [
            'subject_id'     => $data['subject_id'],
            'chapter_id'     => $data['chapter_id'],
            'type'           => 'mcq',
            'mcq_kind'       => $kind,
            'difficulty'     => $data['difficulty'] ?? 'medium',
            'explanation'    => $kind === 3 ? null : ($data['explanation'] ?? null),
            'context'        => $kind === 1 ? null : ($data['context'] ?? null),
            'image_path'     => $imagePath,
            'question_text'  => $kind === 3 ? null : ($data['question_text'] ?? null),
            'option_a'       => $kind === 3 ? null : ($data['option_a'] ?? null),
            'option_b'       => $kind === 3 ? null : ($data['option_b'] ?? null),
            'option_c'       => $kind === 3 ? null : ($data['option_c'] ?? null),
            'option_d'       => $kind === 3 ? null : ($data['option_d'] ?? null),
            'correct_option' => $kind === 3 ? null : ($data['correct_option'] ?? null),
        ];
    }

    // ---- pages -----------------------------------------------------------

    public function create()
    {
        return view('questions.create', $this->formData() + [
            'linkedItems' => $this->linkedItems(null),
            'hasLinks'    => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->mcqRules($request, null), $this->linkMessages());
        $kind = (int) $data['mcq_kind'];
        $imagePath = $this->saveImage($request);

        DB::transaction(function () use ($data, $kind, $imagePath) {
            $question = Question::create($this->mcqFields($data, $kind, $imagePath));

            if ($kind === 3) {
                $this->syncLinks($question, $data['linked_ids']);
            }
        });

        return back()->with('success', 'MCQ saved.');
    }

    public function createSq()
    {
        return view('questions.create-sq', $this->formData());
    }

    private function sqRules(Request $request): array
    {
        return [
            'subject_id'    => 'required|exists:subjects,id',
            'chapter_id'    => ['required', Rule::exists('chapters', 'id')->where('subject_id', $request->input('subject_id'))],
            'question_text' => 'required|string',
            'answer_text'   => 'nullable|string',
            'answer_lines'  => 'required|integer|min:0|max:25',
            'answer_style'  => 'required|in:lines,box',
            'difficulty'    => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
            'explanation'   => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:1024',
            'remove_image'  => 'nullable|boolean',
        ];
    }

    public function storeSq(Request $request)
    {
        $data = $request->validate($this->sqRules($request));
        $imagePath = $this->saveImage($request);

        Question::create([
            'subject_id'    => $data['subject_id'],
            'chapter_id'    => $data['chapter_id'],
            'type'          => 'sq',
            'question_text' => $data['question_text'],
            'answer_text'   => $data['answer_text'] ?? null,
            'answer_lines'  => (int) $data['answer_lines'],
            'answer_style'  => $data['answer_style'],
            'difficulty'    => $data['difficulty'] ?? 'medium',
            'explanation'   => $data['explanation'] ?? null,
            'image_path'    => $imagePath,
        ]);

        return back()->with('success', 'SQ saved.');
    }

    public function createCq()
    {
        return view('questions.create-cq', $this->formData());
    }

    // Optional answer text / answer image of each CQ sub-question.
    private function cqPartRules(): array
    {
        $rules = [];

        foreach (['a', 'b', 'c', 'd'] as $label) {
            $rules['answers.' . $label] = 'nullable|string';
            $rules['answer_images.' . $label] = 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120';
            $rules['remove_answer_images.' . $label] = 'nullable|boolean';
        }

        return $rules;
    }

    private function saveAnswerImage(Request $request, string $label): ?string
    {
        $key = 'answer_images.' . $label;

        if (!$request->hasFile($key)) {
            return null;
        }

        $file = $request->file($key);
        $name = Str::random(24) . '.' . $file->extension();
        $file->move(public_path('question-images'), $name);

        return 'question-images/' . $name;
    }

    public function storeCq(Request $request)
    {
        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'chapter_id' => ['required', Rule::exists('chapters', 'id')->where('subject_id', $request->input('subject_id'))],
            'context'    => 'required|string',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:1024',
            'parts.a'    => 'required|string',
            'parts.b'    => 'required|string',
            'parts.c'    => 'required|string',
            'parts.d'    => 'nullable|string',
        'difficulty' => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
        ] + $this->cqPartRules());

        $imagePath = $this->saveImage($request);

        DB::transaction(function () use ($request, $data, $imagePath) {
            $question = Question::create([
                'subject_id' => $data['subject_id'],
                'chapter_id' => $data['chapter_id'],
                'type'       => 'cq',
                'context'    => $data['context'],
                'difficulty' => $data['difficulty'] ?? 'medium',
                'image_path' => $imagePath,
            ]);

            foreach (['a', 'b', 'c', 'd'] as $label) {
                if (empty($data['parts'][$label])) {
                    continue;
                }

                $answer = trim((string) ($data['answers'][$label] ?? ''));

                $question->parts()->create([
                    'part_label'   => $label,
                    'part_text'    => $data['parts'][$label],
                    'answer_text'  => $answer !== '' ? $answer : null,
                    'answer_image' => $this->saveAnswerImage($request, $label),
                ]);
            }
        });

        return back()->with('success', 'CQ saved.');
    }

    public function index(Request $request)
    {
        $actor = $request->user();
        $subjects = Subject::forUser($actor);
        $query = Question::with(['subject', 'chapter', 'parts', 'linked.chapter'])->withCount('papers')->visibleTo($actor)->withExamUses();
        $note = null;
        $idSearch = trim((string) $request->query('id'));

        $courseIds = $actor->accessibleCourseIds();
        $courses = \App\Models\Course::query()
            ->when($courseIds !== null, fn ($q) => $q->whereIn('id', $courseIds))
            ->orderBy('title')
            ->get();

        if ($idSearch !== '' && ctype_digit($idSearch)) {
            // find one question directly by its ID
            $target = Question::visibleTo($actor)->find((int) $idSearch);

            if (!$target) {
                $query->whereRaw('1 = 0');
                $note = 'No question with ID ' . $idSearch . ' was found.';
            } elseif ($target->parent_id !== null) {
                $query->where('id', $target->parent_id);
                $note = 'Question #' . $target->id . ' is linked inside contextual question #' . $target->parent_id . ', shown below.';
            } else {
                $query->where('id', $target->id);
            }
        } else {
            // linked questions are shown inside their contextual question, not on their own
            $query->whereNull('parent_id');

            $kind = $request->query('kind');

            if ($kind === 'cq' || $kind === 'sq' || $kind === 'mcq') {
                $query->where('type', $kind);
            } elseif (in_array($kind, ['1', '2', '3'], true)) {
                $query->where('type', 'mcq')->where('mcq_kind', (int) $kind);
            }

            if (in_array($request->query('difficulty'), ['easy', 'medium', 'hard'], true)) {
                $query->where('difficulty', $request->query('difficulty'));
            }

            if ($request->filled('course_id')) {
                $courseId = (int) $request->query('course_id');

                if ($courseIds === null || in_array($courseId, $courseIds, true)) {
                    $courseChapters = DB::table('course_chapter')->where('course_id', $courseId)->pluck('chapter_id')->all();
                    $query->whereIn('chapter_id', $courseChapters ?: [0]);
                } else {
                    $query->whereRaw('1 = 0');
                }
            }

            if ($request->filled('subject_id')) {
                $query->where('subject_id', (int) $request->query('subject_id'));
            }

            if ($request->filled('chapter_id')) {
                $chapterId = (int) $request->query('chapter_id');

                $query->where(function ($w) use ($chapterId) {
                    $w->where('chapter_id', $chapterId)
                        ->orWhereHas('linked', fn ($c) => $c->where('chapter_id', $chapterId));
                });
            }

            if ($request->filled('q')) {
                $term = '%' . trim((string) $request->query('q')) . '%';

                $query->where(function ($w) use ($term) {
                    $w->where('context', 'like', $term)
                        ->orWhere('question_text', 'like', $term)
                        ->orWhere('option_a', 'like', $term)
                        ->orWhere('option_b', 'like', $term)
                        ->orWhere('option_c', 'like', $term)
                        ->orWhere('option_d', 'like', $term)
                        ->orWhereHas('parts', fn ($p) => $p->where('part_text', 'like', $term))
                        ->orWhereHas('linked', function ($c) use ($term) {
                            $c->where(function ($x) use ($term) {
                                $x->where('question_text', 'like', $term)
                                    ->orWhere('option_a', 'like', $term)
                                    ->orWhere('option_b', 'like', $term)
                                    ->orWhere('option_c', 'like', $term)
                                    ->orWhere('option_d', 'like', $term);
                            });
                        });
                });
            }
        }

        $questions = $query->latest()->paginate(15)->withQueryString();

        return view('questions.index', compact('questions', 'subjects', 'note', 'courses'));
    }
    public function edit(Question $question)
    {
        $question->load('parts');
        $parts = $question->parts->pluck('part_text', 'part_label')->all();
        $partRows = $question->parts->keyBy('part_label');
        $hasLinks = $question->type === 'mcq' && (int) $question->mcq_kind === 3 && $question->linked()->exists();
        $linkedItems = $this->linkedItems($question);
        $parent = $question->parent_id ? Question::find($question->parent_id) : null;

        return view('questions.edit', $this->formData() + compact('question', 'parts', 'partRows', 'hasLinks', 'linkedItems', 'parent'));
    }

    public function update(Request $request, Question $question)
    {
        if ($question->type === 'sq') {
            return $this->updateSq($request, $question);
        }

        return $question->type === 'cq'
            ? $this->updateCq($request, $question)
            : $this->updateMcq($request, $question);
    }

    private function updateSq(Request $request, Question $question)
    {
        $data = $request->validate($this->sqRules($request));

        $oldImage = $question->image_path;
        $newImage = $this->saveImage($request);
        $removeOld = $newImage !== null || $request->boolean('remove_image');
        $imagePath = $newImage ?? ($request->boolean('remove_image') ? null : $oldImage);

        $question->update([
            'subject_id'    => $data['subject_id'],
            'chapter_id'    => $data['chapter_id'],
            'question_text' => $data['question_text'],
            'answer_text'   => $data['answer_text'] ?? null,
            'answer_lines'  => (int) $data['answer_lines'],
            'answer_style'  => $data['answer_style'],
            'difficulty'    => $data['difficulty'] ?? 'medium',
            'explanation'   => $data['explanation'] ?? null,
            'image_path'    => $imagePath,
        ]);

        if ($removeOld) {
            $this->deleteImageFile($oldImage);
        }

        return redirect(url('/questions'))->with('success', 'Question #' . $question->id . ' updated.');
    }

    private function updateMcq(Request $request, Question $question)
    {
        $data = $request->validate($this->mcqRules($request, $question), $this->linkMessages());
        $kind = (int) $data['mcq_kind'];

        $this->guardKindChange($request, $question, $kind);

        $oldImage = $question->image_path;
        $newImage = $this->saveImage($request);
        $removeOld = $newImage !== null || $request->boolean('remove_image');
        $imagePath = $newImage ?? ($request->boolean('remove_image') ? null : $oldImage);

        DB::transaction(function () use ($question, $data, $kind, $imagePath) {
            $question->update($this->mcqFields($data, $kind, $imagePath));

            if ($kind === 3) {
                $this->syncLinks($question, $data['linked_ids']);
            }
        });

        if ($removeOld) {
            $this->deleteImageFile($oldImage);
        }

        return redirect(url('/questions'))->with('success', 'Question #' . $question->id . ' updated.');
    }

    private function updateCq(Request $request, Question $question)
    {
        $data = $request->validate([
            'subject_id'   => 'required|exists:subjects,id',
            'chapter_id'   => ['required', Rule::exists('chapters', 'id')->where('subject_id', $request->input('subject_id'))],
            'context'      => 'required|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:1024',
            'remove_image' => 'nullable|boolean',
            'parts.a'      => 'required|string',
            'parts.b'      => 'required|string',
            'parts.c'      => 'required|string',
            'parts.d'      => 'nullable|string',
        'difficulty' => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
        ] + $this->cqPartRules());

        $oldImage = $question->image_path;
        $newImage = $this->saveImage($request);
        $removeOld = $newImage !== null || $request->boolean('remove_image');
        $imagePath = $newImage ?? ($request->boolean('remove_image') ? null : $oldImage);
        $obsolete = [];

        DB::transaction(function () use ($request, $question, $data, $imagePath, &$obsolete) {
            $question->update([
                'subject_id' => $data['subject_id'],
                'chapter_id' => $data['chapter_id'],
                'context'    => $data['context'],
                'difficulty' => $data['difficulty'] ?? 'medium',
                'image_path' => $imagePath,
            ]);

            $existing = $question->parts()->get()->keyBy('part_label');

            foreach (['a', 'b', 'c', 'd'] as $label) {
                $text = $data['parts'][$label] ?? null;
                $row = $existing->get($label);

                if (empty($text)) {
                    if ($row) {
                        if ($row->answer_image) {
                            $obsolete[] = $row->answer_image;
                        }

                        $row->delete();
                    }

                    continue;
                }

                $answer = trim((string) ($data['answers'][$label] ?? ''));
                $uploaded = $this->saveAnswerImage($request, $label);
                $image = $row->answer_image ?? null;

                if ($uploaded !== null) {
                    if ($image) {
                        $obsolete[] = $image;
                    }

                    $image = $uploaded;
                } elseif ($request->boolean('remove_answer_images.' . $label)) {
                    if ($image) {
                        $obsolete[] = $image;
                    }

                    $image = null;
                }

                $fields = [
                    'part_text'    => $text,
                    'answer_text'  => $answer !== '' ? $answer : null,
                    'answer_image' => $image,
                ];

                if ($row) {
                    $row->update($fields);
                } else {
                    $question->parts()->create(['part_label' => $label] + $fields);
                }
            }
        });

        foreach ($obsolete as $path) {
            $this->deleteImageFile($path);
        }

        if ($removeOld) {
            $this->deleteImageFile($oldImage);
        }

        return redirect(url('/questions'))->with('success', 'Question #' . $question->id . ' updated.');
    }

    public function destroy(Question $question)
    {
        if ($question->parent_id !== null) {
            return back()->withErrors(['delete' => 'Question #' . $question->id . ' is linked to a contextual question. Unlink it first, then delete it.']);
        }

        if ($question->type === 'mcq' && (int) $question->mcq_kind === 3 && $question->linked()->exists()) {
            return back()->withErrors(['delete' => 'Contextual question #' . $question->id . ' still has linked questions. Unlink all of them first, then delete it.']);
        }

        $id = $question->id;
        $image = $question->image_path;

        $partImages = $question->parts()->pluck('answer_image')->filter()->all();

        $question->delete();

        foreach ($partImages as $partImage) {
            $this->deleteImageFile($partImage);
        }
        $this->deleteImageFile($image);

        return redirect(url('/questions'))->with('success', 'Question #' . $id . ' deleted.');
    }

    public function unlink(Question $question)
    {
        $parentId = $question->parent_id;

        if ($parentId !== null) {
            DB::transaction(function () use ($question, $parentId) {
                $question->update(['parent_id' => null, 'link_position' => null]);

                $i = 1;
                foreach (Question::where('parent_id', $parentId)->orderBy('link_position')->orderBy('id')->get() as $sibling) {
                    $sibling->update(['link_position' => $i++]);
                }
            });
        }

        return back()->with('success', 'Question #' . $question->id . ' unlinked. It now appears on its own.');
    }

    // Search for Type 1 / Type 2 questions that can be linked (used by the form).
    public function linkSearch(Request $request)
    {
        $subjectId = (int) $request->query('subject_id');
        $exclude = (int) $request->query('exclude');
        $term = trim((string) $request->query('q'));

        $query = Question::with('chapter')->visibleTo(auth()->user())
            ->where('type', 'mcq')
            ->whereIn('mcq_kind', [1, 2])
            ->where('subject_id', $subjectId)
            ->where(function ($w) use ($exclude) {
                $w->whereNull('parent_id');

                if ($exclude) {
                    $w->orWhere('parent_id', $exclude);
                }
            });

        if ($exclude) {
            $query->where('id', '!=', $exclude);
        }

        if ($term !== '') {
            $like = '%' . $term . '%';

            $query->where(function ($w) use ($like) {
                $w->where('question_text', 'like', $like)
                    ->orWhere('context', 'like', $like)
                    ->orWhere('option_a', 'like', $like)
                    ->orWhere('option_b', 'like', $like)
                    ->orWhere('option_c', 'like', $like)
                    ->orWhere('option_d', 'like', $like);
            });
        }

        return response()->json(
            $query->orderByDesc('id')->limit(30)->get()->map(function ($q) use ($exclude) {
                $item = $this->linkItem($q);
                $item['saved'] = $exclude > 0 && (int) $q->parent_id === $exclude;

                return $item;
            })->values()
        );
    }
}