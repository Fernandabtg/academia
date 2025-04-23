<?php

use Entities\Base;
use Doctrine\Common\Collections\ArrayCollection;

defined('BASEPATH') OR exit('No direct script access allowed');

class Exercicios extends MY_AdminActions {

	public $imageWidth = 200;
	public $imageHeight = 200;

	public $imageThumbWidth = 60;
	public $imageThumbHeight = 60;

	public $searchFields = [
		'name' => 'Nome',
	];
  public $path = 'alunos/';
  public $documentos = [];
  
	public function __construct()
	{
		parent::__construct();
	

	}  
  
	public function addAtendente()
	{
		if($this->isGetRequest())
		{
			$this->render('add');
		}
		else {

			try{
				$email				= $this->input->post('email');
				$nome 				= $this->input->post('name');
				$bio 					= $this->input->post('bio');
				$status 	    = $this->input->post('status');
				$modules      = $this->input->post('modules');
				$instituicoes = $this->input->post('instituicoes');
				$senha 				= uniqid();

				$usuario = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['email' => $email]);
				
				if($usuario){
					throw new Exception("Já existe um usuário com esse email cadastrado");
				}

				$usuario = new \Entities\Atendente();

				$usuario->setName($nome);
				$usuario->setEmail($email);
				$usuario->setBio($bio);
				$usuario->setModules(new ArrayCollection($this->doctrine->em->getRepository('Entities\ModuleAgendamento')->findBy(array('id' => $modules))));
				$usuario->setInstituicoes(new ArrayCollection($this->doctrine->em->getRepository('Entities\Instituicao')->findBy(array('id' => $instituicoes))));
				$usuario->setPassword($senha);
				$usuario->setStatus(\Entities\Base::ACTIVED);

				$this->doctrine->em->persist($usuario);
				$this->doctrine->em->flush();
			}
			catch(Exception $e){
				$this->data['errorMessage'] = $e->getMessage();
				$this->setMessage($e->getMessage(), "error", false);
				$this->render('add');
				return;
			}
		}

		$messageHtml = $this->load->view('emails/index', ['nome' => $usuario->getName(), 'id' => $usuario->getId(), 'view_email' => 'gera-senha'], true);

		$this->load->library('mandrillmail');
        
		$this->mandrillmail->content     = $messageHtml;
		$this->mandrillmail->subject     = 'Gerar senha';
		$this->mandrillmail->receivers[] = ['name' => '', 'email' => $email, 'type' => "to"];
		$this->mandrillmail->tags        = ["Usuário BackOffice"];
	
		$this->mandrillmail->send();

		$this->setMessage('Usuário cadastrado com sucesso', 'success');

		$this->redirect('atendente');

	}


}