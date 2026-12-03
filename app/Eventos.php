<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Eventos extends Model
{
      protected $table='eventos';

    protected $primaryKey='idevento';

    public $timestamps=false;

    protected $fillable =[
    	'descripcion',
    	'inicio',
    	'estatus'
    ];

    protected $guarded =[

    ];
}
