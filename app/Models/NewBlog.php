<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NewBlog extends Model
{
    //
    use SoftDeletes;
    const UPDATED_AT = null;
    protected $table = 'create_blogs';
    protected $fillable = ['author_id', 'category_id', 'title', 'desc', 'body'];

    public function author()
    {
        return $this->belongsTo(BlogUser::class, 'author_id')->withTrashed();
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'blog_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'blog_tag', 'blog_id', 'tag_id');
    }
}
