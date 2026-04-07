<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactBericht extends Model
{
    protected $fillable = ['naam', 'email', 'onderwerp', 'bericht', 'gelezen'];

    protected $table = 'contact_berichten';
}
