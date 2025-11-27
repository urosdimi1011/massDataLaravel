<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessImport;
use App\Models\Import;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImportController extends Controller
{
    public function index()
    {
        $allowedImports = $this->getAvailableImportTypes();
        if (empty($allowedImports)) {
            abort(403, 'You do not have permission to import any data types.');
        }
        $selectedType = old('import_type', array_key_first($allowedImports));

        return view('import.index', compact('allowedImports', 'selectedType'));
    }

    protected function getAvailableImportTypes()
    {
        $allTypes = config('imports.import_types', []);
        $availableTypes = [];
        foreach ($allTypes as $key => $config) {
            if (auth()->user()->hasPermission($config['permission_required'])) {
                $availableTypes[$key] = $config;
            }
        }
        return $availableTypes;
    }

    public function store(Request $request)
    {
        $importType = $request->input('import_type');
        $config = config("imports.import_types.{$importType}");

        if (!$config) {
            return back()->with('error', 'Invalid import type selected.');
        }

        // Provjera permissiona
        if (!auth()->user()->hasPermission($config['permission_required'])) {
            return back()->with('error', 'You do not have permission to import this type.');
        }

        // Validacija fajlova
        $validationRules = [];
        foreach ($config['files'] as $fileKey => $fileConfig) {
            $validationRules[$fileKey] = 'required|file|mimes:xlsx,csv';
        }

        $request->validate($validationRules);

        $storedFiles = [];
        $originalFilenames = [];

        foreach ($config['files'] as $fileKey => $fileConfig) {
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                $path = $file->store('imports');
                $storedFiles[$fileKey] = $path;
                $originalFilenames[$fileKey] = $file->getClientOriginalName();
            }
        }

        $import = Import::create([
            'user_id' => auth()->id(),
            'import_type' => $importType,
            'file_paths' => $storedFiles,
            'original_file_name' => $originalFilenames[array_key_first($originalFilenames)] ?? 'import_file',
            'file_name' => $storedFiles[array_key_first($storedFiles)] ?? 'import_file',
            'status' => 'pending',
        ]);

        ProcessImport::dispatch($import);
        return redirect()->route('imports-log.index')->with('success', 'Import has been started and will be processed in the background.');
    }

    public function importsList()
    {
        $imports = Import::with('user')->latest()->paginate(20);
        return view('imports.list', compact('imports'));
    }
    public function download(Import $import, $fileKey)
    {
        $config = config("imports.import_types.{$import->import_type}");
        if (!$config || !auth()->user()->hasPermission($config['permission_required'])) {
            abort(403, 'You do not have permission to download this file.');
        }

        if (!isset($import->file_paths[$fileKey])) {
            abort(404, 'File not found.');
        }

        $filePath = $import->file_paths[$fileKey];
        $originalName = $import->original_filenames[$fileKey] ?? 'import_file';

        return Storage::download($filePath, $originalName);
    }

    public function logs(Import $import)
    {
        $logs = $import->logs;
        return response()->json($logs);
    }
}
