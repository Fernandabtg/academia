<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Admin extends CI_Controller {

	public $operadora = 'Natal';
	public $user = null;

	public $data = [];
	public $path = "";
	public $modules = [];
	public $module = null;

	public $searchFields = [];

	const ADMIN_URL_PREFIX = 'adm/';

	public $currentUrl = "";

	public $modules_alerts = [];

	public function __construct() {
		parent::__construct();
		$this->getUser();
		if(!$this->user && !$this instanceof Main)
		{
			redirect(self::ADMIN_URL_PREFIX);
		}

		$this->modules = $this->doctrine->em->getRepository('Entities\Module')->getActiveEntries();
		$this->module = $this->doctrine->em->getRepository('Entities\Module')->findOneBy(['controller' => get_class($this)]);
		$this->data['operadora']   =  $this->operadora;
		

		
		// $this->modules_alerts['MusicalRequest'] = $this->doctrine->em->getRepository('Entities\MusicalRequest')->getCountActives();

	/*
		if(!$this->module)
		{
			redirect(ADMIN_URL_PREFIX);
		}
	*/
	}

	public function notFound(){
		set_status_header(404);
		$this->render('main/not_found', true);
	}

	public function getUser(){

		if($this->session->userdata('admin_user_id')){

			$this->user = $this->doctrine->em->find('Entities\User', $this->session->userdata('admin_user_id'));
			return;
		}

		return null;
	}

	protected function logout(){
		
		$this->session->unset_userdata('admin_user_id');
		$this->user = null;
		//$this->setMessage("Logout efetuado com sucesso.");
		return;
	}

	protected function login($email = null, $pass = null){

		$this->user = $this->doctrine->em->getRepository('Entities\User')->findOneBy(['email' => $email]);

		if(empty($this->user))
		{
			$this->setMessage("Email incorreto. Por favor verifique seu email e tente novamente.", "danger", false);
			return;
		}

		if(!$this->user->verifyPassword($pass))
		{
			$this->setMessage("Senha incorreta, por favor verifique sua senha e tente novamente.", "danger", false);
			return;
		}

		if(!$this->user->isActive())
		{
			$this->setMessage("Usuário inativo, entre em contato com a administração do site.", "danger", false);
			return;
		}

		if($this->user->getFirstModule() === null){
			$this->setMessage("Usuário não tem acesso a nem um módulo do sistema, entre em contato com a administração do site.", "danger", false);
			return;		
		}

		$this->session->set_userdata('admin_user_id', $this->user->getId());

		$this->setMessage("Login efetuado com sucesso.");
	}

	protected function render($view = false, $clearPath = false){

		if($clearPath){
			$this->path = '';			
		}

		$this->data['view'] = 'admin/'.$this->path.$view;
		$this->data['user'] = $this->user;

		$alert = $this->session->flashdata('alert');

		if($alert !== null){
			unset($_SESSION['alert']);
		}

		$exercicios = $this->doctrine->em->getRepository('Entities\Exercicios')->findBy(['status' => \Entities\Base::ACTIVED]);
		$this->data['exercicios'] = $exercicios;

		$this->data['requestMessage'] = $alert;
		$this->data['adminBaseUrl'] = $this->adminBaseUrl();
		$this->data['baseUrl'] = base_url();

		$this->load->view('admin/index', $this->data);

	}

	protected function setMessage($message = "Successo!", $class = "success", $status = true)
	{

		$flashData = ['message' => '',  'class' => '', 'status' => '', 'subject' => ''];

		if($class == "success")
		{
			$flashData['subject'] = "Sucesso";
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


		$this->session->set_flashdata('alert', $flashData);
		return;
	}

	protected function isGetRequest(){
		return $this->input->server('REQUEST_METHOD') == "GET";
	}

	protected function isPostRequest()
	{
		return $this->input->server('REQUEST_METHOD') == "POST";
	}

	protected function redirect($url = '')
	{
		redirect(self::ADMIN_URL_PREFIX.$url);
	}

	protected function adminBaseUrl()
	{
		return base_url().self::ADMIN_URL_PREFIX;
	}
	
	public function successJson($message = "Sucesso!", $data = [])
	{
		$result = new stdClass();

		$result->message = $message;
		$result->status = true;
		$result->data = $data;

		header('Content-type: application/json');
		echo json_encode($result);
		exit(0);
	}
	public function errorJson($message = "Sucesso!", $code = 101)
	{
		$result = new stdClass();
		
		$result->message = $message;
		$result->status = false;
		$result->code = $code;

		header('Content-type: application/json');
		echo json_encode($result);
		exit(0);
	}
}
