<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	public $client = null;
    public $user = null;
	public $data = array();
	public $path = "";

	public $sideBarBanners = [];
	public $wideBanners = [];

	public $isMobile = false;

    public $seoTitle       = CLIENT_NAME;
    public $seoImage       = '';
    public $seoDescription = '';
    public $seoTags        = '';
    public $seoUrl         = '';
    
    const ADMIN_URL_PREFIX = 'prestador/';
    public $carrinhoObj    = [];
    private $_isJsonRequest = false;

    public $totalCarrinhoFormatado = "";
	public $qtdeCarrinhoItems  = 0;
	public $operadora = '';

    public $totalCarrinhoFloat = 0.0;


    public $page = 'home';

	public function __construct() {
		parent::__construct();
		$this->_getUser();
		$this->data['operadora'] = $this->operadora;


        $this->seoDescription = '';
        $this->seoTags        = '';
        $this->seoUrl         = current_url();
        $this->seoImage       = base_url().GTS_CONFIG_ENV['logo_img'];

        // $this->data['adminBaseUrl'] = $this->adminBaseUrl();
		$this->data['baseUrl'] = base_url();
    }

	private function _getUser(){
		if($this->session->userdata('user_id')){

			$this->client = $this->doctrine->em->find('Entities\Client', $this->session->userdata('user_id'));
            $this->user = $this->client;
			return; 
		}

		return null;
	}

	protected function _logout(){
		$this->session->unset_userdata('user_id');
		$this->client = null;
        $this->user = null;
		return;
	}
    protected function login($login = null, $pass = null){


        $this->user = $this->doctrine->em->getRepository('Entities\Prestador')->findOneBy(['email' => $login, 'status' => Entities\Base::ACTIVED]);
        
        if(empty($this->user))
        {
            $this->setMessage("Login incorreto. Por favor verifique seu login e tente novamente.", "danger", false);
            redirect();
        }

        if(!$this->user->verifyPassword($pass))
        {
            $this->setMessage("Senha incorreta, por favor verifique sua senha e tente novamente.", "danger", false);
            return;
        }

        if(!$this->user->isActive())
        {
            $this->setMessage("Usuário inativo, entre em contato com a administração do sistema.", "danger", false);
            return;
        }

        // if($this->user->getFirstModule() === null){
        //     $this->setMessage("Usuário não tem acesso a nem um módulo do sistema, entre em contato com a administração do sistema.", "danger", false);
        //     return;
        // }


        $this->session->set_userdata('prestador_user_id', $this->user->getId());

        $this->setMessage("Login efetuado com sucesso.");
    }
    protected function redirect($url = '')
    {
        redirect(self::ADMIN_URL_PREFIX.$url);
    }
	protected function _login($email = null, $pass = null){


		$this->client = $this->doctrine->em->getRepository('Entities\Client')->findOneBy(array('email' => $email, 'password' => md5($pass)));


		if(empty($this->client))
		{
			return false;
		}
		else
		{
			$this->session->set_userdata('user_id', $this->client->getId());

			return true;
		}
	}

	protected function render($view = false){

		$this->data['view'] = $this->path.$view;
		$this->data['client'] = $this->client;

		$message = $this->session->flashdata('message');
		$class = $this->session->flashdata('class');

		$this->data['message'] = ['message' => $message,  'class' => $class];
		$this->data['baseUrl'] = base_url();
		$this->data['controller'] = get_class($this);


		$this->load->view('index', $this->data);
	}

	protected function setMessage($message = "Successo!", $class = "success")
	{
		$this->session->set_flashdata('message', $message);
		$this->session->set_flashdata('class', $class);

		return;
	}
	protected function verifyPost()
	{
		if($this->input->server('REQUEST_METHOD') != "POST"){
			$this->methodNotAllowed();
			return false;
		}

		return true;
	}

	protected function isGetRequest(){
		return $this->input->server('REQUEST_METHOD') == "GET";
	}

	protected function isPostRequest()
	{
		return $this->input->server('REQUEST_METHOD') == "POST";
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
	public function errorJson($message = "Sucesso!", $data = [] ,$code = 101)
	{
		$result = new stdClass();

		$result->message = $message;
		$result->status = false;
		$result->code = $code;
        $result->data = $data;
		header('Content-type: application/json');
		echo json_encode($result);
		exit(0);
	}

	public function notFound($setHeader = true){
		if ($setHeader) {
			set_status_header(404);
		}
		$this->render('errors/html/error_404');
	}

	public function methodNotAllowed(){
		set_status_header(405);
		return $this->load->view('errors/html/error_404', ['message' => 'Página não disponível com esse cabeçalho HTTTP', 'heading' => 'Página não disponível']);
	}


	public function checkAjax(){
		if(!$this->input->is_ajax_request())
		{
			set_status_header(406);
			die("invalid request");
		}
	}

	public function isMobile(){
		$this->load->library('user_agent');
		$this->isMobile = $this->agent->is_mobile();

		return $this->isMobile;
	}


    public function findActive($entity, $criteria)
    {

        $array = ['status' => Entities\Base::ACTIVED];

        $array = array_merge($array, $criteria);

        return $this->doctrine->em->getRepository($entity)->findOneBy($array, ['id' => 'DESC']);
    }


    public function getDadosDosPlanosDaIntegracao($proposta){

        $countBeneficiarios = $proposta->getCountBeneficiarios();

        $dadosDosPlanos = [];

        foreach ($proposta->getBeneficiarios() as $beneficiario) {

            $idade = (int) calculaIdade($beneficiario->getBirthday()->format('d/m/Y'));

            $planosDisponiveis = Services\Esb::getPlanosEValoresPorIdade($idade);

            foreach ($planosDisponiveis as $nomeDoPlano => $planoDisponivel) {

                $acomodacoes = [];

                if($countBeneficiarios > 2 && isset($planoDisponivel['Familiar']) ) {

                    $acomodacoes[] = $planoDisponivel['Familiar'];

                }

                if($countBeneficiarios <= 2 && isset($planoDisponivel['Individual']) ){

                    $acomodacoes[] = $planoDisponivel['Individual'];

                }

                if(isset($planoDisponivel['Individual e Familiar'])) {

                    $acomodacoes[] =  $planoDisponivel['Individual e Familiar'] ;
                }


                if(empty($acomodacoes)){
                    continue;
                }

                if(!isset($dadosDosPlanos[$nomeDoPlano])){
                    $dadosDosPlanos[$nomeDoPlano] = [];
                }


                foreach ($acomodacoes as $key => $values) {
                    foreach ($values as $acomodacao => $arrayValues) {

                        if(!isset($dadosDosPlanos[$nomeDoPlano][$acomodacao])){
                            $dadosDosPlanos[$nomeDoPlano][$acomodacao] = $arrayValues;
                        }

                        $dadosDosPlanos[$nomeDoPlano][$acomodacao]['precos_por_beneficiario'][$beneficiario->getNamecompletoSemAcentos().'-'.$beneficiario->getId()] = $arrayValues['preco'];

                        unset($dadosDosPlanos[$nomeDoPlano][$acomodacao]['preco']);
                        unset($dadosDosPlanos[$nomeDoPlano][$acomodacao]['idade_fim']);
                        unset($dadosDosPlanos[$nomeDoPlano][$acomodacao]['idade_inicio']);
                    }
                }
            }
        }

        if(empty($dadosDosPlanos)){
            throw new Exception('Não existe planos disponíveis para essa faixa etária. [COD: 360]');
        }

        //Vai verificar se tem 3 beneficiarios dentro de uma acomodacao
        //Caso uma acomodacao nao comporte 1 beneficiario, vamos excluíla.
        //Também vai adicionar o valor total no mapa
        //Também vai adiciionar uma classe para ser usada dentro do javascript/html
        foreach ($dadosDosPlanos as $nomeDoPlano => $acomodacoes) {
            foreach ($acomodacoes as $acomodacao => $arrayValues) {

                if(count($arrayValues['precos_por_beneficiario']) != $countBeneficiarios){
                    unset($dadosDosPlanos[$nomeDoPlano][$acomodacao]);
                    continue;
                }

                $total = 0;

                foreach ($arrayValues['precos_por_beneficiario'] as $nomeBenef => $preco) {
                    $total += $preco;
                }

                $dadosDosPlanos[$nomeDoPlano][$acomodacao]['valor_total'] = $total;
            }
        }

        if(empty($dadosDosPlanos)){
            throw new Exception('Não existe planos disponíveis para todos os beneficiários, por favor informe novamente e retire um dependente ou entre em contato com a nossa equipe 0800 175 859. [COD: 361]');
        }

        return $dadosDosPlanos;
    }

    public function validateAuth(){
        $this->setAllowedOrigins(['*'])
             ->setAllowedMethods(['POST', 'GET', 'PUT', 'DELETE'])
             ->asJsonResponse()
             ->requireAccessKey();
    }

    public function response($data, int $statusCode = 200): void{
        if ($this->_isJsonRequest) {
            $this->output->set_status_header($statusCode);
            echo json_encode($data);
            return;
        } 
        if (is_array($data)) {
            $this->data = array_merge($this->data, $data);
        }
    }

    // Faz com que o endpoint/controller possa receber requisições POST, GET, PUT e DELETE
    public function setAllowedMethods(array $methods = ['POST', 'GET']): MY_Controller {
        if (in_array('PUT', $methods)) {
            list($key) = array_keys($methods, 'PUT', true);
            $methods[$key] = 'OPTIONS';
        }

        $methods = implode(',', $methods);
        $this->output->set_header("Access-Control-Allow-Methods: $methods");
        return $this;
    }

    public function setAllowedOrigins(array $origins = ['*']): MY_Controller {
        $origins = implode(',',$origins);

        $this->output->set_header("Access-Control-Allow-Origin: $origins");
        return $this;
    }

	public function asJsonResponse(): MY_Controller {
        // Só deve setar o header uma vez
        if (!$this->_isJsonRequest) {
            $this->output->set_header('Content-Type: application/json; charset=utf-8');
            $this->_isJsonRequest = true;
        }

        return $this;
    }

    public function requireAccessKey(): MY_Controller {
        $key = $this->input->get('accessKey');

        if (!$key) {
            $this->asJsonResponse()->response([
                'error' => true,
                'message' => 'Chave de acesso é obrigatória para acessar esse metódo'
            ], 401);

            exit();
        } else {
            if (!isset(GTS_CONFIG_ENV['access_key'])) {
                $this->asJsonResponse()->response([
                    'error' => true,
                    'message' => 'Nenhuma chave foi configurada para o projeto'
                ], 500);

                exit();
            }

            if ($key !== GTS_CONFIG_ENV['access_key']) {
                $this->response([
                    'error' => true,
                    'message' => 'Chave de acesso inválida'
                ], 401);

                exit();
            }
        }

        return $this;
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
    
}
