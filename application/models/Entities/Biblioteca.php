<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\BibliotecaRepository")
 * @Table(name="biblioteca")
 **/
class Biblioteca extends Base
{

   /**
   * @OneToMany(targetEntity="Entities\TreinoExercicio", mappedBy="treino_bibli")
   */
  private $treino_exercicio;

    /**
    * @Column(type="string")
    **/
    private $name;

    /**
    * @Column(type="string")
    **/
    private $genero;

    /**
    * @Column(type="string")
    **/
    private $nivel;

    /**
     * @Column(type="text")
     */
    private $grupos_musculares = "";

    public function __construct()
    {
        parent::__construct();
      
    }

  

    public function getName()
    {
        return htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8');
    }

    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }


    public function setGruposMusculares($grupos_musculares)
    {
        $this->grupos_musculares = $grupos_musculares;

        return $this;
    }
    public function getGruposMusculares()
    {
        return $this->grupos_musculares;
    }

    
    public function setExercicio($treino_exercicio)
    {
        $this->treino_exercicio = $treino_exercicio;

        return $this;
    }
    public function getExercicio()
    {
        return $this->treino_exercicio;
    }


    public function setGenero($genero)
    {
        $this->genero = $genero;

        return $this;
    }
    public function getGenero()
    {
        return $this->genero;
    }

    
    public function setNivel($nivel)
    {
        $this->nivel = $nivel;

        return $this;
    }
    public function getNivel()
    {
        return $this->nivel;
    }
}

class BibliotecaRepository extends BaseRepository
{
}
