<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\TreinoRepository")
 * @Table(name="treino")
 **/
class Treino extends Base
{

    /**
   * @ManyToOne(targetEntity="Entities\Alunos", inversedBy="treino")
   */
    private $aluno;

   /**
   * @OneToMany(targetEntity="Entities\TreinoExercicio", mappedBy="treino")
   */
  private $treino_exercicio;

    /**
    * @Column(type="string")
    **/
    private $name;

   
    /**
     * @Column(type="text")
     */
    private $tempo_duracao = "";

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

    public function setTempoDuracao($tempo_duracao)
    {
        $this->tempo_duracao = $tempo_duracao;

        return $this;
    }
    public function getTempoDuracao()
    {
        return $this->tempo_duracao;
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

    
    public function setAluno($aluno)
    {
        $this->aluno = $aluno;

        return $this;
    }
    public function getAluno()
    {
        return $this->aluno;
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


}

class TreinoRepository extends BaseRepository
{
}
