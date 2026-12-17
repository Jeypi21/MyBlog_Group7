<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogUser extends Model
{
    use SoftDeletes;
    const UPDATED_AT = null;
    protected $table = 'blog_users';
    protected $fillable = ['name', 'email', 'status_id'];

    public function blogs()
    {
        return $this->hasMany(NewBlog::class, 'author_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
