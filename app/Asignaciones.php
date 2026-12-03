<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Asignaciones extends Model
{
    protected $table='asignaciones';

    protected $primaryKey='idasignacion';

    public $timestamps=false;

    protected $fillable =[
    	'nombre',
        'monto'
    ];

    protected $guarded =[

    ];
}
