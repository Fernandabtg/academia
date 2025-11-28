<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Aluno extends CI_Controller {

	public $operadora = '';
	public $user = null;

	public $data = [];
	public $path = "";
	public $modules = [];
	public $module = null;
	public $object = null;
	public $searchFields = [];

	const CIRURGICO_URL_PREFIX = 'portal/';

	public $currentUrl = "";

	public $modules_alerts = [];

	public function __construct() {
		parent::__construct();
		$this->getUser();
		if(!$this->user && !$this instanceof Main)
		{
			redirect(self::CIRURGICO_URL_PREFIX);
		}

		$this->data['operadora']   =  $this->operadora;
		if(isset($this->user)){

		}
	
	}

	public function notFound(){
		set_status_header(404);
		$this->render('main/not_found', true);
	}

	public function getUser(){

		if($this->session->userdata('aluno_user_id')){

			$this->user = $this->doctrine->em->find('Entities\Alunos', $this->session->userdata('aluno_user_id'));
			return;
		}

		return null;
	}

	protected function logout(){
		
		$this->session->unset_userdata('aluno_user_id');
		$this->user = null;
		//$this->setMessage("Logout efetuado com sucesso.");
		return;
	}

	protected function login($loginKey = null, $dtNascimento = null)
	{
		// Normaliza telefone (caso seja telefone)
	
		// Primeiro tenta achar pelo CPF
		$this->user = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy([
			'cpf' => $loginKey,
			'status' => \Entities\Base::ACTIVED
		]);
	
		// Se não encontrou, tenta achar pelo telefone sem máscara
		if (empty($this->user)) {
			$this->user = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy([
				'numero' => $loginKey,
				'status'   => \Entities\Base::ACTIVED
			]);
		}
	
	
		// Se mesmo assim não encontrou
		if (empty($this->user)) {
			$this->setMessage("Login incorreto. Verifique seus dados e tente novamente.", "danger", false);
			return;
		}
	
		// Valida data de nascimento
		if ($this->user->getDtNascimento() != $dtNascimento) {
			$this->setMessage("Data de nascimento incorreta. Tente novamente.", "danger", false);
			return;
		}
	
		// Verifica se ativo
		if (!$this->user->isActive()) {
			$this->setMessage("Usuário inativo, entre em contato com a administração.", "danger", false);
			return;
		}
	
		// Login OK
		$this->session->set_userdata('aluno_user_id', $this->user->getId());
		$this->setMessage("Login efetuado com sucesso.");
	}
	
	protected function render($view = false, $clearPath = false){

		if($clearPath){
			$this->path = '';			
		}

		$this->data['view'] = 'alunos/'.$this->path.$view;
		$this->data['user'] = $this->user;

		$alert = $this->session->flashdata('alert');

		if($alert !== null){
			unset($_SESSION['alert']);
		}

		$this->data['requestMessage'] = $alert;
		$this->data['cirurgicoBaseUrl'] = $this->cirurgicoBaseUrl();
		$this->data['baseUrl'] = base_url();

		$this->load->view('aluno/index', $this->data);

	}

	
	public function getRecordTypeIdByName($typeName)
	{
		try {
			$this->authSalesForce();
			$salesService = new Services\Salesforce();
			
			$query = "SELECT Id FROM RecordType WHERE Name = '$typeName'";      
			
			
			$result = $salesService->execQuery($query);
					
			if (!empty($result['records'])) {
				return $result['records'][0]['Id'];
			} else {
				return null;
			}
		} catch (\Exception $e) {
			return null;
		}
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

	public function authSalesForce()
	{

		$GTS_CONFIG_ENV = parse_ini_file('.environment');

		$options = [
			'grant_type' => 'password',
			'client_id' => $GTS_CONFIG_ENV['salesforce_client_id'],
			'client_secret' => $GTS_CONFIG_ENV['salesforce_client_secret'],
			'username' => $GTS_CONFIG_ENV['salesforce_username'],
			'password' => $GTS_CONFIG_ENV['salesforce_password'] . $GTS_CONFIG_ENV['salesforce_security_token']
		];

		$salesforce = new \bjsmasth\Salesforce\Authentication\PasswordAuthentication($options);

		if (ENVIRONMENT == 'development') {
			$salesforce->setEndpoint('https://test.salesforce.com/');
		}

		$salesforce->authenticate();

		$access_token = $salesforce->getAccessToken();
		$instance_url = $salesforce->getInstanceUrl();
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
		redirect(self::CIRURGICO_URL_PREFIX.$url);
	}

	protected function cirurgicoBaseUrl()
	{
		return base_url().self::CIRURGICO_URL_PREFIX;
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

	public function validateAccess($user)
	{
			if (is_null($this->user) || is_null($user) || $this->user != $user) {
					$this->errorJson("Acesso negado", 401);		
			}
	}

	public function createOrUpdatePatientSalesforce($patientData, $paciente)
	{

		try {
			$this->authSalesForce();
			$salesforce = new Salesforce();
			$data = $patientData;
			// $campoIdentificador = strlen($identific) === 11 && ctype_digit($identific) ? 'CPF__c' : 'Passport__c';
			// //$data['RecordTypeId'] = $idRecordType;
			// $query = "SELECT Id FROM Account WHERE {$campoIdentificador} = '{$identific}'";
			// $resultado = $salesforce->execQuery($query);			
			if ($paciente->getIdSalesforce()) {
				// $id = $resultado['records'][0]['Id'];
				$salesforce->crud->update('Account', $paciente->getIdSalesforce(), $data);
			} else {
				$id = $salesforce->crud->create('Account', $data);
			}

			return [
				'success' => true,
				'message' => 'Dados do paciente enviados para o Salesforce com sucesso.',
				'id_salesforce' => isset($id) ? $id : $paciente->getIdSalesforce()
			];
		} catch (\Throwable $e) {
			return [
				'success' => false,
				'message' => 'Ocorreu um erro ao enviar dados do paciente para o Salesforce: ' . $e->getMessage()
			];
		}
	}
}
