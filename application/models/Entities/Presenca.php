<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\PresencaRepository")
 * @Table(name="presenca")
 **/
class Presenca extends Base
{

    /**
     * @ManyToOne(targetEntity="Entities\Alunos", inversedBy="pagamentos")
     * @JoinColumn(name="aluno_id", referencedColumnName="id")
     * @ORM\ManyToOne(targetEntity="Entities\Alunos", cascade={"persist"})
     */
    private $aluno;

       /**
     * @Column(type="boolean", nullable=true)
     */
    private $compartilhou = false;


    public function __construct()
    {
        parent::__construct();
      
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

    
    public function setCompartilhou($compartilhou)
    {
        $this->compartilhou = $compartilhou;

        return $this;
    }
    public function getCompartilhou()
    {
        return $this->compartilhou;
    }

}

class PresencaRepository extends BaseRepository
{
}
