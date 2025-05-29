<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\TreinoExercicioRepository")
 * @Table(name="treino_exercicio")
 **/
class TreinoExercicio extends Base
{

    /**
   * @ManyToOne(targetEntity="Entities\Treino", inversedBy="treino_exercicio")
   */
    private $treino;

    /**
     * @ManyToOne(targetEntity="Entities\Biblioteca", inversedBy="treino_exercicio")
     */
    private $treino_bibli;
 
    /**
   * @ManyToOne(targetEntity="Entities\Exercicios", inversedBy="treino_exercicio")
   */
    private $exercicio;


    /**
    * @Column(type="string")
    **/
    private $series;
   
    /**
     * @Column(type="text")
     */
    private $repeticoes = "";

    /**
   * @ManyToOne(targetEntity="Entities\TreinoExercicio")
   */
    private $bi_set;

    public function __construct()
    {
        parent::__construct();
      
    }

  
    public function setRepeticoes($repeticoes)
    {
        $this->repeticoes = $repeticoes;

        return $this;
    }
    public function getRepeticoes()
    {
        return $this->repeticoes;
    }

    
    public function setSeries($series)
    {
        $this->series = $series;

        return $this;
    }
    public function getSeries()
    {
        return $this->series;
    }



    public function setExercicio($exercicio)
    {
        $this->exercicio = $exercicio;

        return $this;
    }
    public function getExercicio()
    {
        return $this->exercicio;
    }
    
    public function setTreino($treino)
    {
        $this->treino = $treino;

        return $this;
    }
    public function getTreino()
    {
        return $this->treino;
    }

    public function setTreinoBibli($treino_bibli)
    {
        $this->treino_bibli = $treino_bibli;

        return $this;
    }
    public function getTreinoBibli()
    {
        return $this->treino_bibli;
    }
    
    public function setBiSet($bi_set)
    {
        $this->bi_set = $bi_set;

        return $this;
    }
    public function getBiSet()
    {
        return $this->bi_set;
    }

}

class TreinoExercicioRepository extends BaseRepository
{
}
