<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Familiar extends Model
{
    protected $table = 'familiares';
    protected $primaryKey = 'id_fam';
    public $timestamps = false;

    protected $fillable = [
        'id_persona',
        'DNI',
        'dir',
        'id_parentezco',
        'id_ninio'
    ];
}