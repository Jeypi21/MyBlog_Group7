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

    public function author()
    {
        return $this->belongsTo(BlogUser::class, 'author_id')->withTrashed();
    }
}
