<?php

namespace eventosys;

use Illuminate\Database\Eloquent\Model;

class event_Participantes extends Model
{
    protected $table='evento_participante';

    protected $primaryKey='idep';

    public $timestamps=false;

    protected $fillable =[
    	'idevento',
    	'idparticipante',
    	'presente',
    	'fecharegistro'
		
    ];

    protected $guarded =[

    ];
}
