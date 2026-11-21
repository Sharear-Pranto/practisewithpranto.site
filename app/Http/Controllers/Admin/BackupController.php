<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BackupService;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

// Backups hold every student's data and password hashes, so only the Admin may use them.
class BackupController extends Controller
{
    private function admin(Request $request): User
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only the Admin can manage backups.');

        return $request->user();
    }

    public function index(Request $request)
    {
        $this->admin($request);

        return view('admin.backups.index', [
            'backups' => BackupService::all(),
            'free'    => @disk_free_space(storage_path()),
            'zipOk'   => class_exists(\ZipArchive::class),
        ]);
    }

    public function store(Request $request)
    {
        $user = $this->admin($request);

        try {
            $name = BackupService::create('manual', $user);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['backup' => 'The backup could not be created: ' . $e->getMessage()]);
        }

        Activity::log('backup.created', 'Created the backup ' . $name . '.');

        return back()->with('success', 'The backup was created: ' . $name);
    }

    public function upload(Request $request)
    {
        $this->admin($request);

        $request->validate(['file' => ['required', 'file', 'max:512000']], [
            'file.required' => 'Choose a backup file.',
            'file.max'      => 'The file is too large.',
            'file.uploaded' => 'The file could not be uploaded. It may be larger than the upload limit of PHP (upload_max_filesize and post_max_size in php.ini).',
        ]);

        $upload = $request->file('file');

        try {
            BackupService::inspect($upload->getRealPath());
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => 'This file is not a valid backup of this application: ' . $e->getMessage()]);
        }

        $name = 'backup-' . now()->format('Ymd-His') . '-uploaded-' . bin2hex(random_bytes(4)) . '.zip';
        $upload->move(BackupService::dir(), $name);

        Activity::log('backup.uploaded', 'Uploaded a backup file as ' . $name . '.');

        return back()->with('success', 'The backup file was added to the list as ' . $name . '. It was not restored yet.');
    }

    public function download(Request $request, string $name)
    {
        $this->admin($request);

        $path = BackupService::path($name);

        Activity::log('backup.downloaded', 'Downloaded the backup ' . $name . '.');

        return response()->download($path, $name);
    }

    public function destroy(Request $request, string $name)
    {
        $this->admin($request);

        @unlink(BackupService::path($name));

        Activity::log('backup.deleted', 'Deleted the backup ' . $name . '.');

        return back()->with('success', 'The backup was deleted.');
    }

    public function restore(Request $request, string $name)
    {
        $user = $this->admin($request);

        BackupService::path($name);

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'confirm'          => ['required', 'in:RESTORE'],
        ], [
            'confirm.in'       => 'Type RESTORE (in capital letters) to confirm.',
            'confirm.required' => 'Type RESTORE (in capital letters) to confirm.',
        ]);

        try {
            $result = BackupService::restore($name, $user);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['backup' => 'The restore did not finish: ' . $e->getMessage()]);
        }

        Cache::flush();

        foreach (glob(storage_path('app/exports') . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            @unlink($file);
        }

        try {
            Activity::log('backup.restored', 'Restored the system from ' . $name . '. Safety copy of the previous state: ' . $result['safety'] . '.');
        } catch (\Throwable $e) {
            // the restored data may not know this person any more
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(Route::has('admin.login') ? route('admin.login') : url('/'))
            ->with('success', 'The backup was restored (' . $result['tables'] . ' tables, ' . $result['files'] . ' files). A safety copy of the previous state was saved as ' . $result['safety'] . '. Please sign in again.');
    }
}