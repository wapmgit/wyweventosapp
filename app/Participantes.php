<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Participantes extends Model
{
    protected $table='participantes';

    protected $primaryKey='idparticipante';

    public $timestamps=false;

    protected $fillable =[
    	'nombres',
    	'cedula',
    	'telefono',
    	'direccion',
    	'f_nacimiento',
    	'idestado',
    	'sexo',
    	'idmunicipio',
    	'idparroquia',
    ];

    protected $guarded =[

    ];
}
