<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Services\DatabaseBackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class BackupController extends Controller
{
    public function index(): View
    {
        return view('admin.backups.index', ['backups' => Backup::latest()->paginate(20)]);
    }

    public function store(DatabaseBackupService $service): RedirectResponse
    {
        try {
            $service->create();
        } catch (RuntimeException $exception) {
            return redirect()->back()->withErrors($exception->getMessage());
        }

        return redirect()->route('admin.backups.index')->with('success', 'Backup created.');
    }

    public function download(Backup $backup, DatabaseBackupService $service): Response
    {
        return response($service->contents($backup), 200, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => 'attachment; filename="'.$backup->name.'"',
        ]);
    }

    public function restore(Request $request, Backup $backup, DatabaseBackupService $service): RedirectResponse
    {
        $request->validate(['confirmation' => ['required', 'in:RESTORE']]);

        try {
            $service->restore($backup);
        } catch (RuntimeException $exception) {
            return redirect()->back()->withErrors($exception->getMessage());
        }

        return redirect()->route('admin.backups.index')->with('success', 'Backup restored.');
    }

    public function destroy(Backup $backup): RedirectResponse
    {
        $disk = Storage::build([
            'driver' => 'local',
            'root' => storage_path('app/private/backups'),
        ]);
        $disk->delete($backup->path);
        $backup->delete();

        return redirect()->route('admin.backups.index');
    }
}
