<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Nomina extends Model
{
    protected $table='nominas';

    protected $primaryKey='idnomina';

    public $timestamps=false;

    protected $fillable =[
    	'idempresa',
        'estatus',
        'monto',
        'desde',
        'hasta'
    ];

    protected $guarded =[

    ];
}
