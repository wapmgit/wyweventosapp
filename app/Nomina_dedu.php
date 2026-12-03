<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Nomina_dedu extends Model
{
    protected $table='nomina_dedu';

    protected $primaryKey='idregistro';

    public $timestamps=false;

    protected $fillable =[
    	'idempleado',
        'idnomina',
        'iddeduccion',
        'monto'
    ];

    protected $guarded =[

    ];
}
