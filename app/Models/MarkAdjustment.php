<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarkAdjustment extends Model
{
    public $timestamps = false;

    protected $fillable = ['attempt_id', 'adjusted_by', 'adjuster_name', 'adjuster_role', 'old_score', 'new_score', 'reason', 'created_at'];

    protected function casts(): array
    {
        return ['old_score' => 'float', 'new_score' => 'float', 'created_at' => 'datetime'];
    }
}