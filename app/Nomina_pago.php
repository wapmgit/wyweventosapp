<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Nomina_pago extends Model
{
    protected $table='nomina_pago';

    protected $primaryKey='idregistro';

    public $timestamps=false;

    protected $fillable =[
    	'idempleado',
        'idnomina',
        'idpago',
        'monto',
        'total'
    ];

    protected $guarded =[

    ];
}
