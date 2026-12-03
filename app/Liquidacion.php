<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Liquidacion extends Model
{
    protected $table='liquidacion';

    protected $primaryKey='idliquidacion';

    public $timestamps=false;

    protected $fillable =[
    	'idempleado',
    	'dias',
		'meses',
		'desde',
		'hasta',
		'tasig',
		'tdedu',
		'montoacum',
		'fecha',
		'montoliquidacion'
		
    ];

    protected $guarded =[

    ];
}
