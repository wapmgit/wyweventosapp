<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Socios extends Model
{
    protected $table='socios';

    protected $primaryKey='idsocio';

    public $timestamps=false;

    protected $fillable =[
    	'nombre',
    	'cedula'
    ];

    protected $guarded =[

    ];
}
