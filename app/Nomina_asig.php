<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Nomina_asig extends Model
{
    protected $table='nomina_asig';

    protected $primaryKey='idregistro';

    public $timestamps=false;

    protected $fillable =[
    	'idempleado',
        'idnomina',
        'idasignacion',
        'monto'
    ];

    protected $guarded =[

    ];
}
