@php $rows = \App\Support\ExamReview::chapters($items); @endphp
@if (count($rows))
    <div class="card" style="padding: 0;">
        <div style="padding: 16px 18px 6px;">
            <h2>Performance by chapter</h2>
            <div class="muted small">The weakest chapters are listed first.</div>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Chapter</th><th>Questions</th><th>Correct</th><th>Wrong</th><th>Not answered</th><th>Marks</th><th>Accuracy</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            <td>{{ $row['total'] }}</td>
                            <td>{{ $row['correct'] }}</td>
                            <td>{{ $row['wrong'] }}</td>
                            <td>{{ $row['unanswered'] }}</td>
                            <td>{{ round($row['earned'], 2) }} / {{ round($row['possible'], 2) }}</td>
                            <td style="min-width: 150px;"><div class="bar {{ $row['accuracy'] >= 70 ? 'good' : ($row['accuracy'] < 40 ? 'bad' : '') }}"><span style="width: {{ $row['accuracy'] }}%"></span></div><span class="small muted">{{ $row['accuracy'] }}%</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif