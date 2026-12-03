<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Empleados extends Model
{
    protected $table='empleados';

    protected $primaryKey='idempleado';

    public $timestamps=false;

    protected $fillable =[
    	'nombre',
    	'apellido',
    	'cedula',
        'direccion',
        'telefono'
    ];

    protected $guarded =[

    ];
}
