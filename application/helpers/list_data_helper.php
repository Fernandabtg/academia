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
            'Gluteos',            
            'Panturrilha',
            'Costas',
            'Peito',
            'Biceps',
            'Triceps',
            'Ombro',
            'Abdomen',
            'Cardio',
        ];

        return ($key !== null) ? $values[$key] : $values;
    }

    public static function nivel($key = null)
    {
        $values = [
            'Iniciante',
            'Intermediário',
            'Avançado',
        ];

        return ($key !== null) ? $values[$key] : $values;
    }

    public static function genero($key = null)
    {
        $values = [
            'Feminino',
            'Masculino',
        ];

        return ($key !== null) ? $values[$key] : $values;
    }

}