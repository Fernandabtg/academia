<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\PagamentoRepository")
 * @Table(name="pagamento")
 **/
class Pagamento extends Base
{

    /**
     * @ManyToOne(targetEntity="Entities\Alunos", inversedBy="pagamentos")
     * @JoinColumn(name="aluno_id", referencedColumnName="id")
     * @ORM\ManyToOne(targetEntity="Entities\Alunos", cascade={"persist"})
     */
    private $aluno;

    /**
     * @Column(type="string")
     */
    private $tipo = "";

    /**
     * @Column(type="string")
     */
    private $forma = "";

     /**
     * @Column(type="string", nullable=true)
     */
    private $produto = "";

    /**
     * @Column(type="boolean", nullable=true)
     */
    private $pago = false;

     /**
    * @Column(type="datetime", nullable=true)
    **/
    protected $date_referente = null;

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

    public function setTipoPagamento($tipo)
    {
        $this->tipo = $tipo;

        return $this;
    }
    public function getTipoPagamento()
    {
        return $this->tipo;
    }


    public function setFormaPagamento($forma)
    {
        $this->forma = $forma;

        return $this;
    }
    public function getFormaPagamento()
    {
        return $this->forma;
    }

    
    public function setPago($pago)
    {
        $this->pago = $pago;

        return $this;
    }
    public function getPago()
    {
        return $this->pago;
    }

    public function setDataReferente($date_referente)
    {
        $this->date_referente = $date_referente;

        return $this;
    }
    public function getDataReferente()
    {
        return $this->date_referente;
    }

    public function setProduto($produto)
    {
        $this->produto = $produto;

        return $this;
    }
    public function getProduto()
    {
        return $this->produto;
    }



    public function setExercicio($treino_exercicio)
    {
        $this->treino_exercicio = $treino_exercicio;

        return $this;
    }


}

class PagamentoRepository extends BaseRepository
{
}
