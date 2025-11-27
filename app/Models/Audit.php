<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    protected $fillable = [
        'import_id', 'table_name', 'record_id', 'column_name', 'old_value', 'new_value'
    ];

    public function import()
    {
        return $this->belongsTo(Import::class);
    }
}
