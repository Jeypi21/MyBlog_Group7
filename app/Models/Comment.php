<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;

    const UPDATED_AT = null;
    protected $table = 'comments';
    protected $fillable = ['blog_id', 'user_id', 'body'];

    public function author()
    {
        return $this->belongsTo(BlogUser::class, 'user_id')->withTrashed();
    }

    public function blog()
    {
        return $this->belongsTo(NewBlog::class, 'blog_id');
    }
}
