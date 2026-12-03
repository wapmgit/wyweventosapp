<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Mediospago extends Model
{
    protected $table='mediospago';

    protected $primaryKey='idmediopago';

    public $timestamps=false;

    protected $fillable =[
    	'nombre',
        'tipo'
    ];

    protected $guarded =[

    ];
}
