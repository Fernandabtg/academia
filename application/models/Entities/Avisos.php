<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\AvisosRepository")
 * @Table(name="avisos")
 **/
class Avisos extends Base
{
  
    /**
     * @Column(type="text")
     */
    private $message = "";



    public function __construct()
    {
        parent::__construct();
      
    }

    public function setMensagem($message)
    {
        $this->message = $message;

        return $this;
    }
    public function getMensagem()
    {
        return $this->message;
    }


}

class AvisosRepository extends BaseRepository
{
}
