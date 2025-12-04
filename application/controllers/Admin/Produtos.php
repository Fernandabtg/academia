<?php

use Entities\Base;
use Doctrine\Common\Collections\ArrayCollection;

defined('BASEPATH') OR exit('No direct script access allowed');

class Produtos extends MY_AdminActions {

	public $imageWidth = 200;
	public $imageHeight = 200;

	public $imageThumbWidth = 60;
	public $imageThumbHeight = 60;

	public $searchFields = [
		'name' => 'Nome',
	];
  public $path = 'produtos/';
  public $documentos = [];
  
	public function __construct()
	{
		parent::__construct();
	

	}  
  
	public function editar($id = null)
	{

		$this->data['object'] = $this->doctrine->em->getRepository('Entities\Produtos')->findOneBy(['id' => $id]);

		$this->render('produtos/edit', true);
	}


	public function alterarStatus()
	{

		$produto = $this->doctrine->em->getRepository('Entities\Produtos')->findOneBy(['id' => $_POST['id']]);

		$produto->setStatus($_POST['status']);
			
		$this->doctrine->em->persist($produto);
		$this->doctrine->em->flush();

		$this->successJson("Status alterado com sucesso", "success");
	}
}