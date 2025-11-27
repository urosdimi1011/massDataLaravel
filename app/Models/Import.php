<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Import extends Model
{
    protected $fillable = [
        'user_id', 'import_type', 'file_name', 'original_file_name',
        'status', 'total_rows', 'successful_rows', 'failed_rows'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function logs()
    {
        return $this->hasMany(ImportLog::class);
    }

    protected $casts = [
        'file_paths' => 'array',
    ];

    public function audits()
    {
        return $this->hasMany(Audit::class);
    }
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
