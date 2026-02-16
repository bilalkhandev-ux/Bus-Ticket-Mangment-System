<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    public function bus()
{
    return $this->belongsTo(\App\Models\Bus::class);
}

public function route()
{
    return $this->belongsTo(\App\Models\Route::class);
}

}