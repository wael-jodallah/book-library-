<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title','author',

  'description','cover','category_id','is_available'];

protected $casts = ['is_available' => 'boolean'];

 

public function category() {

    return $this->belongsTo(Category::class);

}
    //
}
