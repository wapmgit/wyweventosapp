<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class deposito extends Model
{
    protected $table='deposito';

    protected $primaryKey='idregistro';

    public $timestamps=false;

    protected $fillable =[
    	'idnomina',
    	'idempresa',
    	'kgpulpa',
    	'kgazul',
    	'kgtrilla',
        'kgcilindro'
    ];

    protected $guarded =[

    ];
}
