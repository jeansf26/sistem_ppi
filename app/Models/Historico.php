<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historico extends Model
{
    protected $table = 'historico';

    // Only allow mass assignment of temperatura
    protected $fillable = ['temperatura'];

    public $timestamps = false;
}
