<?php

namespace App\Http\Controllers;

use App\Models\Import;
use Illuminate\Http\Request;

class ImportsLogController extends Controller
{
    public function index()
    {
        $imports = Import::with('user')->latest()->paginate(10);
        return view('imports-log.index', compact('imports'));
    }

    public function showLogs(Import $import)
    {
        $logs = $import->logs;
        return view('imports-log.logs-modal', compact('logs', 'import'));
    }
}
