<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentReply extends Model
{
    public $timestamps = false;

    protected $fillable = ['comment_id', 'user_id', 'author_role', 'body', 'client_key', 'edited_at', 'created_at'];

    protected function casts(): array
    {
        return ['edited_at' => 'datetime', 'created_at' => 'datetime'];
    }
}