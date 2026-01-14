<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
       'original_name',
       'local_path',
       'cloudinary_url',
       'cloudinary_pulic_id',
       'cloudinary_format',
       'file_size'
    ];

    protected $casts =[
      'file_size' =>'integer',
      'created_at' => 'datetime' ,
      'updated_at' => 'datetime'
    ];
}
