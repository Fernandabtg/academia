<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\ExerciciosRepository")
 * @Table(name="exercicios")
 **/
class Exercicios extends Base
{

    /**
    * @Column(type="string")
    **/
    private $name;

    /**
    * @Column(type="string")
    **/
    private $grupo_muscular;
   
    /**
    * @Column(type="string", nullable=true)
    **/
    private $picture;

  
    /**
     * @Column(type="text")
     */
    private $descricao = "";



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

    public function setGrupoMuscular($grupo_muscular)
    {
        $this->grupo_muscular = $grupo_muscular;

        return $this;
    }
    public function getGrupoMuscular()
    {
        return $this->grupo_muscular;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;

        return $this;
    }
    public function getDescricao()
    {
        return $this->descricao;
    }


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


}

class ExerciciosRepository extends BaseRepository
{
}
