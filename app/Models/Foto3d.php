<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto3d extends Model
{
    protected $table = 'foto_3ds';
    protected $fillable = ['title', 'category', 'description', 'image_path'];
}