<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\MedidasRepository")
 * @Table(name="medidas")
 **/
class Medidas extends Base
{

    /**
   * @ManyToOne(targetEntity="Entities\Alunos", inversedBy="treino")
   */
    private $aluno;

    /**
    * @Column(type="string")
    **/
    private $peso = "";

    /**
     * @Column(type="text")
     */
    private $altura = "";

    /**
    * @Column(type="string")
    **/
    private $imc = "";

    /**
     * @Column(type="text")
     */
    private $abdomem = "";

    /**
     * @Column(type="text")
     */
    private $cintura = "";

    /**
    * @Column(type="string")
    **/
    private $quadril = "";

    /**
     * @Column(type="text")
     */
    private $peito = "";

   /**
    * @Column(type="string")
    **/
    private $coxa = "";

    /**
     * @Column(type="text")
     */
    private $panturilha = "";

    /**
    * @Column(type="string")
    **/
    private $biceps = "";

    /**
     * @Column(type="text")
     */
    private $antebraco = "";


    public function __construct()
    {
        parent::__construct();
      
    }


    public function setPeso($peso)
    {
        $this->peso = $peso;

        return $this;
    }
    public function getPeso()
    {
        return $this->peso;
    }

    
    public function setAltura($altura)
    {
        $this->altura = $altura;

        return $this;
    }
    public function getAltura()
    {
        return $this->altura;
    }

    public function setImc($imc)
    {
        $this->imc = $imc;
    
        return $this;
    }
    
    public function getImc()
    {
        return $this->imc;
    }
    
    public function setAbdomem($abdomem)
    {
        $this->abdomem = $abdomem;
    
        return $this;
    }
    
    public function getAbdomem()
    {
        return $this->abdomem;
    }
    
    public function setCintura($cintura)
    {
        $this->cintura = $cintura;
    
        return $this;
    }
    
    public function getCintura()
    {
        return $this->cintura;
    }
    
    public function setQuadril($quadril)
    {
        $this->quadril = $quadril;
    
        return $this;
    }
    
    public function getQuadril()
    {
        return $this->quadril;
    }
    
    public function setPeito($peito)
    {
        $this->peito = $peito;
    
        return $this;
    }
    
    public function getPeito()
    {
        return $this->peito;
    }
    
    public function setCoxa($coxa)
    {
        $this->coxa = $coxa;
    
        return $this;
    }
    
    public function getCoxa()
    {
        return $this->coxa;
    }
    
    public function setPanturilha($panturilha)
    {
        $this->panturilha = $panturilha;
    
        return $this;
    }
    
    public function getPanturilha()
    {
        return $this->panturilha;
    }
    
    public function setBiceps($biceps)
    {
        $this->biceps = $biceps;
    
        return $this;
    }
    
    public function getBiceps()
    {
        return $this->biceps;
    }
    
    public function setAntebraco($antebraco)
    {
        $this->antebraco = $antebraco;
    
        return $this;
    }
    
    public function getAntebraco()
    {
        return $this->antebraco;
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

}

class MedidasRepository extends BaseRepository
{
}
