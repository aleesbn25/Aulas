<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $fillable = ["nombre_de_la_empresa", "numero_de_empleados", "ciudad"];
}
