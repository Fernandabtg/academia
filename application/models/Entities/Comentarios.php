<?php

namespace Entities;

use Doctrine\ORM\Mapping\Entity;
use Services\Salesforce;
/**
 * @Entity(repositoryClass="Entities\ComentariosRepository")
 * @Table(name="comentarios")
 */
class Comentarios extends Base
{


    /**
    * @Column(type="string", length=500, nullable=true)
    **/
    private $message = '';

    /**
     * @Column(type="string", nullable=true)
     */
    private $id_salesforce;



    public function __construct()
    {
        parent::__construct();
        
    }

    /**
     * Get the value of userbackoffice
     */ 
    public function getUserBackoffice()
    {
        return $this->userbackoffice;
    }

    /**
     * Set the value of userbackoffice
     *
     * @return  self
     */ 
    public function setUserBackoffice($userbackoffice)
    {
        $this->userbackoffice = $userbackoffice;

        return $this;
    }
    
    /**
     * Get the value of message
     */ 
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * Set the value of message
     *
     * @return  self
     */ 
    public function setMessage($message)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * Get the value of credenciamento
     */ 
    public function getCredenciamento()
    {
        return $this->credenciamento;
    }

    /**
     * Set the value of credenciamento
     *
     * @return  self
     */ 
    public function setCredenciamento($credenciamento)
    {
        $this->credenciamento = $credenciamento;

        return $this;
    }
 
    /**
     * Get the value of id_salesforce
     */
    public function getIdSalesforce(){
        return $this->id_salesforce;
    }

    /**
     * Set the value of id_salesforce
     *
     * @return  self
     */
    public function setIdSalesforce($id_salesforce){
        $this->id_salesforce = $id_salesforce;

        return $this;
    }

    public static function criarComentario($credenciamento, $mensagem, $tipo, $usuario) 
    {
        $CI = &get_instance();

        $comentario = new Comentarios();

        $comentario->setUserBackoffice($usuario);
           

        $comentario->setCredenciamento($credenciamento);
        

        $comentario->setMessage($mensagem);
      
        $CI->doctrine->em->persist($comentario);
        $CI->doctrine->em->flush();
        $comentario->syncComentario();
    }
    public static function DeletarComentario($credenciamento, $idComentario) 
    {

        $salesforce = new Salesforce();

        $CI = &get_instance();
       
        /** @var \Entities\Comentarios $comentario */
        $comentario =  $CI->doctrine->em->getRepository('Entities\Comentarios')->findOneBy(array('id' => $idComentario));

        try {            
            $salesforce->crud->delete('Comment__c', $comentario->getIdSalesforce());            
        } catch (\Exception $e) {
            $e->getMessage();
            die(var_dump($e->getMessage()));
        }

        $comentario->setStatus(\Entities\Base::DELETED);
      
    }

    public function syncComentario()
    {   
        $salesforce = new Salesforce();

        $credenciamento = $this->getCredenciamento();
                        
        $usuario = $this->getUserBackoffice();
        $nome = $usuario->getName();        
        
        try {
            $data = [
                'Message__c' => $this->getMessage(),
                'Lead__c' => !$credenciamento->getCredenciado() ? $credenciamento->getSalesforceLeadId() : null,
                'Account__c' => $credenciamento->getCredenciado() ? $credenciamento->getSalesforceId() : null,
                'Author__c' => $nome,
                'BackofficeUser__c' => $usuario->getSalesForceId(),              
            ];

            if ($this->getIdSalesforce()) {
                $salesforce->crud->update('Comment__c', $this->getIdSalesforce(), $data);
            } else {
                $salesforceId = $salesforce->crud->create('Comment__c', $data);
                $this->setIdSalesforce($salesforceId);
                $CI = &get_instance();
                $CI->doctrine->em->persist($this);
                $CI->doctrine->em->flush();
            }
        } catch (\Exception $e) {
            $CI = &get_instance();
            // $credenciamento = $this->getCredenciamento();
            // $credenciamento->setErro($e->getMessage());
            // $CI->doctrine->em->persist($credenciamento);
            // $CI->doctrine->em->flush();
        }
    }
}

class ComentariosRepository extends BaseRepository
{
    public function getComentariosOrder($id_credenciamento)
    {
        $query = parent::createQueryBuilder('comentarios')
            ->where('comentarios.credenciamento = :id_credenciamento')
            ->andWhere('comentarios.status = :status')
            ->orderBy('comentarios.date_created', 'ASC')
            ->setParameter('id_credenciamento', $id_credenciamento)
            ->setParameter('status', \Entities\Base::ACTIVED);
           // ->setMaxResults(5);

        return $query->getQuery()->execute();
    }    
}
