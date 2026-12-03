<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Empresas extends Model
{
    protected $table='empresas';

    protected $primaryKey='idempresa';

    public $timestamps=false;

    protected $fillable =[
    	'nombre',
    	'rif',
    	'email',
        'direccion',
        'telefono'
    ];

    protected $guarded =[

    ];
}
