<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['naam', 'omschrijving', 'prijs', 'categorie'];
}
