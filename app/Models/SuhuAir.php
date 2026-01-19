<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuhuAir extends Model
{
    protected $table = 'suhu_air';
    protected $fillable = ['suhu'];
}
