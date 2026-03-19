<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veranstaltung extends Model
{
    protected $fillable = [
        'name',
        'datum',
        'beschreibung',
    ];
}
