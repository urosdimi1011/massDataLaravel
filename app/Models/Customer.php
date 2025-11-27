<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['customer_code', 'name', 'email', 'phone'];

    public function addresses()
    {
        return $this->hasMany(Address::class, 'customer_code', 'customer_code');
    }
}
