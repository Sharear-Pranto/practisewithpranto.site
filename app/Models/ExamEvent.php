<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['attempt_id', 'type', 'detail', 'ip', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}