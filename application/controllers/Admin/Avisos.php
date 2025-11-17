<?php

use Entities\Base;
use Doctrine\Common\Collections\ArrayCollection;

defined('BASEPATH') OR exit('No direct script access allowed');

class Avisos extends MY_AdminActions {
	public $searchFields = [
		'name' => 'Nome',
	];
  public $path = 'avisos/';
  public $documentos = [];
  
	public function __construct()
	{
		parent::__construct();
	

	}  
	
	public function alterarStatus()
	{

		$aviso = $this->doctrine->em->getRepository('Entities\Avisos')->findOneBy(['id' => $_POST['id']]);

		$aviso->setStatus($_POST['status']);
			
		$this->doctrine->em->persist($aviso);
		$this->doctrine->em->flush();

		$this->successJson("Status alterado com sucesso", "success");
	}

  

}