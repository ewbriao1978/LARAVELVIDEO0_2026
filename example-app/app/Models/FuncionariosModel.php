<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuncionariosModel extends Model
{
    //

    protected $table = 'funcionarios';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    protected $autoIncrement = true;

    protected $fillable = [
        'nome',
        'email'
    ];
    public $timestamps = false;
}
