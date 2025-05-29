<?php

use Entities\Base;
use Doctrine\Common\Collections\ArrayCollection;

defined('BASEPATH') OR exit('No direct script access allowed');

class Biblioteca extends MY_AdminActions {

	public $imageWidth = 200;
	public $imageHeight = 200;

	public $imageThumbWidth = 60;
	public $imageThumbHeight = 60;

	public $searchFields = [
		'name' => 'Nome do Treino',
	];
  public $path = 'alunos/';
  public $documentos = [];
  
	public function __construct()
	{
		parent::__construct();
	

	}  
  
	public function alterarStatus()
	{

		$treino = $this->doctrine->em->getRepository('Entities\Treino')->findOneBy(['id' => $_POST['id']]);

		$treino->setStatus($_POST['status']);
			
		$this->doctrine->em->persist($treino);
		$this->doctrine->em->flush();

		$this->successJson("Status alterado com sucesso", "success");
	}
	

}