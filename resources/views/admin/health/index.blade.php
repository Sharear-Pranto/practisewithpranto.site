@extends('layouts.app')
@section('title', 'System health')
@section('content')
    <div class="page-head">
        <div>
            <h1>System health</h1>
            <div class="muted">A quick check of the settings that matter before real students use the website.</div>
        </div>
    </div>

    <div class="card" style="padding: 0;">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Check</th><th>Result</th><th>Notes</th></tr></thead>
                <tbody>
                    @foreach ($checks as $c)
                        <tr>
                            <td><strong>{{ $c['label'] }}</strong></td>
                            <td>
                                <span class="badge {{ $c['status'] === 'ok' ? 'badge-sq' : ($c['status'] === 'warn' ? 'diff-hard' : '') }}">{{ $c['status'] === 'ok' ? 'OK' : ($c['status'] === 'warn' ? 'Needs attention' : 'Info') }}</span>
                                {{ $c['value'] }}
                            </td>
                            <td class="small">{{ $c['hint'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Running the scheduler on Windows</h2>
        <p class="muted small">The scheduler closes abandoned exams, makes the daily backup at 02:00 and cleans old data. Open <strong>Command Prompt</strong> and run this once (it runs every minute while you are signed in to Windows):</p>
        <pre class="log-data">schtasks /Create /SC MINUTE /MO 1 /TN "Pranto schedule" /TR "cmd /c cd /d C:\xampp\htdocs\QuestionGenrator &amp;&amp; C:\xampp\php\php.exe artisan schedule:run"</pre>
        <p class="muted small">To stop it later: <code>schtasks /Delete /TN "Pranto schedule" /F</code>. On a real server use a cron job or a service instead.</p>
    </div>
@endsection