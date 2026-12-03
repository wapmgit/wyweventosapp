<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Porcentaje extends Model
{
    protected $table='porcentaje';

    protected $primaryKey='idp';

    public $timestamps=false;

    protected $fillable =[
    	'idregistro',
    	'idsocio',
		'porcentaje',
		'kg',
		'kgsocio'
    ];

    protected $guarded =[

    ];
}
