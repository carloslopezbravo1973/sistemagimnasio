<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    public function index()
    {
        $disk = Storage::disk('local');
        $backupPath = trim((string) config('backup.backup.name' . '') . '/');

        try {
            $files = $disk->files($backupPath);
        } catch (\Throwable $e) {
            return view('admin.backups.index', ['backups' => []])
                ->with('mensaje', 'El Rol no puede ser Eliminado...')
                ->with('icono', 'error');
        }

        $backups = collect($files)
            ->filter(fn(string $path) => str_ends_with(strtolower($path), '.zip'))
            ->map(function (string $path) use ($disk) {
                return [
                    'name' => basename($path),
                    'path' => $path,
                    'size' => $disk->size($path),
                    'last_modified' => $disk->lastModified($path),
                ];
            })
            ->sortByDesc('last_modified')
            ->values();

        return view('admin.backups.index', compact('backups'));
    }

    public function store(Request $request)
    {
        try {
            Artisan::call('backup:run');

            $copiasEliminadas = $this->cleanupOldBackups(5);

            $mensaje = 'BACKUP REGISTRADO...';

            if ($copiasEliminadas > 0) {
                $mensaje = 'Se alcanzo el limite de 5 copias; la copia mas antigua se eliminara...';
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'message' => $mensaje, 
                    'icon' => 'success',
                ]);
            }

            return redirect()->route('admin.backups.index')->with('mensaje', $mensaje)
                ->with('icono', 'success');

        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $e->getMessage(),
                    'icon' => 'error',
                ], 500);
            }
            return redirect()->route('admin.backups.index')->with('mensaje', 'ERROR AL REGISTRAR: ' . $e->getMessage())
                ->with('icono', 'error');
        }
    }

    public function descargar($file)
    {
        $safeFile = basename($file);
        $path = $this->resolveBackupPath($safeFile);

        if (!$path) {
            return redirect()->route('admin.backups.index')->with('mensaje', 'EL BACKUP NO EXISTE...')
                ->with('icono', 'error');
        }

        return response()->download(Storage::disk('local')->path($path), $safeFile);
    }

    public function destroy($file)
    {
        $safeFile = basename($file);
        $path = $this->resolveBackupPath($safeFile);

        if (!$path) {
            return redirect()->route('admin.backups.index')->with('mensaje', 'EL BACKUP NO EXISTE...')
                ->with('icono', 'error');
        }

        Storage::disk('local')->delete($path);

        return redirect()->route('admin.backups.index')->with('mensaje', 'BACKUP ELIMINADO...')
            ->with('icono', 'success');
    }

    private function resolveBackupPath($file)
    {
        $disk = Storage::disk('local');
        $backupPath = trim((string) config('backup.backup.name' . '') . '/');
        $path = $backupPath . '/' . $file;

        if (!$disk->exists($path)) {
            return null;
        }

        return $path;
    }

    private function cleanupOldBackups(int $maximosBackups = 5)
    {
        $disco = Storage::disk('local');
        $rutaBackups = trim((string) config('backup.backup.name' . '') . '/');

        if (!$disco->exists($rutaBackups)) {
            return 0;
        }

        $copiasZip = collect($disco->files($rutaBackups))->filter(fn(string $archivo) => str_ends_with(strtolower($archivo), '.zip'))
        ->sortByDesc(fn(string $archivo) => $disco->lastModified($archivo));

        $copiasParaEliminar = $copiasZip->slice($maximosBackups);
        $eliminadas = 0;

        foreach ($copiasParaEliminar as $ruta) {
            $disco->delete($ruta);
            $eliminadas++;
        }

        return $eliminadas;
    }
}
