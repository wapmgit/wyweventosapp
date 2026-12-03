<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Planillas extends Model
{
    protected $table='planillas';

    protected $primaryKey='idplanilla';

    public $timestamps=false;

    protected $fillable =[
    	'idnomina',
        'idempleado',
        'dias',
        'montodia',
        'subtotal',
        'asignacion',
        'deduccion',
        'totalempleado'
    ];

    protected $guarded =[

    ];
}
