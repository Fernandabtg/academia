<?php
namespace Services;

use \Doctrine\ORM\EntityManager;

class ServiceException extends \Exception
{
	public function __construct($message = "Um erro desconhecido ocorreu", $code = 100)
	{
		$this->message = $message;
		$this->code    = $code;
	}
}

abstract class Base
{

	protected $object;
	protected $em;	
	protected $changes;
	protected $repository;
	protected $oldObject;
	protected $params;
	protected $CI;

	public function getObject(){
		return $this->object;
	}

	public function throwAException($message = "", $code = 100){

		throw new ServiceException($message, $code);
	}

	public function getChanges()
	{
		return $this->changes;
	}

	public function post($field){
		return $this->CI->input->post($field);
	}

	public function setMessage($message = "Successo!", $class = "success", $status = true)
    {

        $flashData = ['message' => '',  'class' => '', 'status' => '', 'subject' => ''];

        if($class == "success")
        {
            $flashData['subject'] = " ";
        }
        else if($class == "error")
        {
            $flashData['subject'] = "Erro!";
            $class = 'danger';
        }
        else if($class == "info")
        {
            $flashData['subject'] = "Informação";
        }

        $flashData['message'] = $message;
        $flashData['class'] = $class;
        $flashData['status'] = $status;


        $this->CI->session->set_flashdata('alert', $flashData);
        return;
    }

	public function __construct()
	{

		$this->CI = & get_instance();
		$this->em = $this->CI->doctrine->em;
		
		return;
	}

	public function save($flush = true)
	{

		$this->em->persist($this->object);
		
		if($flush)
			$this->em->flush();

		return;
	}
}
