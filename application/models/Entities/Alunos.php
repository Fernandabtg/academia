<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\AlunosRepository")
 * @Table(name="alunos")
 **/
class Alunos extends Base
{

    /**
    * @Column(type="string", nullable=true)
    **/
    private $cpf;

    /**
    * @Column(type="string")
    **/
    private $name;

   
    /**
    * @Column(type="string", nullable=true)
    **/
    private $picture;

  
    /**
     * @Column(type="text" , nullable=true)
     */
    private $dtNascimento = "";

    /**
     * @Column(type="text" , nullable=false)
     */
    private $numero = "";

    /**
     * @Column(type="integer" , nullable=false)
     */
    private $pontos = "";

    
    /**
     * @Column(type="integer" , nullable=true)
     */
    private $dia_vencimento = "";

     /**
     * @OneToMany(targetEntity="Entities\Treino", mappedBy="aluno")
     */
    private $treino;

    /**
     * @OneToMany(
     *     targetEntity="Entities\Presenca",
     *     mappedBy="aluno"
     * )
     * @OrderBy({"date_created" = "DESC"})
     */
    private $presenca;

    /**
     * @OneToMany(targetEntity="Entities\Medidas", mappedBy="aluno")
     */
    private $medidas;

    
    /**
     * @OneToMany(targetEntity="Entities\Pagamento", mappedBy="aluno")
     */
    private $pagamento;

    public function __construct()
    {
        parent::__construct();
      
    }

  
    // public function setToken($password)
    // {
    //     $this->password = $password;

    //     return $this;
    // }

    // public function setPassword($password)
    // {
    //     $this->password = \password_hash($password, PASSWORD_BCRYPT, ["cost" => 12]);
    //     return $this;
    // }

    public function getName()
    {
        return htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8');
    }

    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    public function setCpf($cpf)
    {
        $this->cpf = $cpf;

        return $this;
    }
    public function getCpf()
    {
        return $this->cpf;
    }

    public function setDtNascimento($dtNascimento)
    {
        $this->dtNascimento = $dtNascimento;

        return $this;
    }

    public function getDtNascimento()
    {
        return $this->dtNascimento;
    }

    public function setPontos($pontos)
    {
        $this->pontos = $pontos;

        return $this;
    }
    public function getPontos()
    {
        return $this->pontos;
    }

    public function setPresenca($presenca)
    {
        $this->presenca = $presenca;

        return $this;
    }
    public function getPresenca()
    {
        return $this->presenca;
    }

    public function setDiaVencimento($dia_vencimento)
    {
        $this->dia_vencimento = $dia_vencimento;

        return $this;
    }
    public function getDiaVencimento()
    {
        return $this->dia_vencimento;
    }


    /**
     * Gets the value of picture.
     *
     * @return mixed
     */
    public function getPicture()
    {
        return htmlspecialchars($this->picture, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sets the value of picture.
     *
     * @param mixed $picture the picture
     *
     * @return self
     */
    public function setPicture($picture)
    {
        $this->picture = $picture;

        return $this;
    }


    public function hasPicture(){
        return !empty($this->picture);
    }


    public function getPictureUrl($small = false)
    {

        if(empty($this->picture))
            return base_url().GTS_CONFIG_ENV['logo_img'];


        $url = base_url().'uploads/user_atendente/';

        if($small){
            $url .= 'small/';
        }

        return $url .= $this->getPicture();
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
    
    public function getNumero()
    {
        return $this->numero;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;

        return $this;
    }
 

    public function setMedidas($medidas)
    {
        $this->medidas = $medidas;

        return $this;
    }
    public function getMedidas()
    {
        return $this->medidas;
    }

    public function setPagamento($pagamento)
    {
        $this->pagamento = $pagamento;

        return $this;
    }
    public function getPagamento()
    {
        return $this->pagamento;
    }
}

class AlunosRepository extends BaseRepository
{
}
