<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Cargos extends Model
{
    protected $table='cargos';

    protected $primaryKey='idcargo';

    public $timestamps=false;

    protected $fillable =[
    	'nombre',
        'salario'
    ];

    protected $guarded =[

    ];
}
