<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    public $timestamps = true;
    protected $table = "anggota";
    protected $fillable = ['*'];
    // protected $guarded = ['id'];
}
