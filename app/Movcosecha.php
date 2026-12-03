<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class Movcosecha extends Model
{
    protected $table='mov_cosecha';

    protected $primaryKey='idmov';

    public $timestamps=false;

    protected $fillable =[
    	'idregistro',
        'tipo',
        'kg',
        'monto',
        'descripcion',
        'fecha'
    ];

    protected $guarded =[

    ];
}
