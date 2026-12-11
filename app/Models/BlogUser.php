<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogUser extends Model
{
    //
    protected $table = 'blog_users';

    public function blogs()
    {
        return $this->hasMany(NewBlog::class, 'author_id');
    }
}
