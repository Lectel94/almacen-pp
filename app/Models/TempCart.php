<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempCart extends Model
{
    protected $fillable = ['user_id', 'items'];

    public function User()
    {
        return $this->belongsTo(User::class);
    }
}
