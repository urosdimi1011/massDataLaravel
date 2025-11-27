<?php
// app/Http/Controllers/ImportedDataController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImportedDataController extends Controller
{
    public function orders()
    {
        $orders = DB::table('orders')->paginate(20);
        return view('imported-data.orders', compact('orders'));
    }

    public function inventory()
    {
        $products = DB::table('products')->paginate(20);
        return view('imported-data.inventory', compact('products'));
    }

    public function fileData($type, $file)
    {
        $config = config("imports.import_types.{$type}.files.{$file}");

        if (!$config) {
            abort(404, 'File configuration not found');
        }

        $tableName = str_plural($type); // 'orders', 'inventory' etc.

        // Uzmi podatke iz tabele sa kolonama definisanim u konfiguraciji
        $columns = array_keys($config['headers_to_db']);
        $data = DB::table($tableName)->select($columns)->paginate(20);

        return view('imported-data.file', compact('data', 'type', 'file', 'config'));
    }
}
