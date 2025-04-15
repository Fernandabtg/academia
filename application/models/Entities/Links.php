<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\LinksRepository")
 * @Table(name="links")
 **/
class Links extends Base
{

    /**
    * @Column(type="string")
    **/
    private $titulo;

    /**
    * @Column(type="string")
    **/
    private $link;

    /**
    * @Column(type="string", nullable=true)
    **/
    private $picture;

  
    public function __construct()
    {
        parent::__construct();
        $this->modules = new ArrayCollection();
    }

   

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getLink()
    {
        return  $this->link;
    }

    public function setLink($link)
    {
      
        $this->link = $link;

        return $this;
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


        $url = base_url().'uploads/links/';

        if($small){
            $url .= 'small/';
        }

        return $url .= $this->getPicture();
    }

    public function getInstituicoes()
    {
        return $this->instituicoes;
    }

    public function setInstituicoes($instituicoes)
    {
        $this->instituicoes = $instituicoes;

        return $this;
    }

    public function hasInstituicao(Instituicao $instituicao){
        return $this->instituicoes->contains($instituicao);
    }

    public function getInstituicoesIds(){
        $instituicoes = $this->getInstituicoes();
        $ids = [];

        foreach ($instituicoes as $instituicao) {
            $ids[] = $instituicao->getId();
        }

        return $ids;
    }
    
    public function isInstituicao($id_instituicao)
    {
        foreach ($this->getInstituicoes() as $value) {
            if ($value->getId() === $id_instituicao) {
                return true;
            }
        }
    }

}

class LinksRepository extends BaseRepository
{

    public function getLinksInst($instituicoes = null)
    {
      $qb = $this->createQueryBuilder('links');
      $qb->andWhere('links.status = :actived')
          ->setParameter('actived', Base::ACTIVED);
  
      if ($instituicoes != null) {
        $qb->Join('links.instituicoes', 'instituicoes')
          ->andWhere($qb->expr()->in('instituicoes.id', $instituicoes));
      }
  
      $resutado = $qb->getQuery()->execute();
      return $resutado;
    }

}
