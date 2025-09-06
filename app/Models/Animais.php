<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animais extends Model
{
    protected $fillable = [
        'especie_animal',
        'venenoso',
        'idade',
        'preco'
    ];
}
