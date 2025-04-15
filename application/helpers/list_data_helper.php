<?php
//data helper
namespace Helpers;


use Entities\PropostaPF;
use Entities\Proposta;
use Entities\Prestador;

class List_data_helper
{

    public static function grupo_muscular($key = null)
    {
        $values = [
            'Quadriceps',
            'Posterior',
            'Glúteos',            
            'Panturrilha',
            'Costas',
            'Peito',
            'Bíceps',
            'Tríceps',
            'Ombros',
            'Abdômen',
            'Cardio',
        ];

        return ($key !== null) ? $values[$key] : $values;
    }

}