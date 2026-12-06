<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lookbook extends Model
{
    //
    protected $fillable = ['name', 'slug', 'description', 'image_url', 'sort_order'];
}
