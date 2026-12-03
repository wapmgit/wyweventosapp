<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Prestamos extends Model
{
    protected $table='prestamos';

    protected $primaryKey='idprestamo';

    public $timestamps=false;

    protected $fillable =[
    	'idempleado',
        'dias',
        'monto',
        'referencia' 
        
    ];

    protected $guarded =[

    ];
}
