<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewBlog extends Model
{
    //
    protected $table = 'create_blogs';

    public function author()
    {
        return $this->belongsTo(BlogUser::class);
    }
}
