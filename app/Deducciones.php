<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Deducciones extends Model
{
    protected $table='deducciones';

    protected $primaryKey='iddeduccion';

    public $timestamps=false;

    protected $fillable =[
    	'nombre',
        'monto'
    ];

    protected $guarded =[

    ];
}
