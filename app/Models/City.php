<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = ['nome', 'provincia', 'sigla_provincia', 'regione', 'codice', 'codiceCatastale', 'cap', 'popolazione'];
}
