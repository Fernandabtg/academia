<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Doctrine\Common\Collections\ArrayCollection;
class Home extends MY_Controller {

    public $entityRepository = null;
    public $entityFactory    = null;

    public function __construct() {
        parent::__construct();
        $this->path = "";
    }

    public function index()
    {
        redirect('portal');
    }

    public function primeiroAcesso(){
		$this->render('cirurgico/main/primeiro-acesso');
    }

    public function esqueciSenha(){
        $this->render('cirurgico/main/esqueci-senha');	
    }

    public function enviarEmailEsqueciSenha(){

        $email            = $this->input->post('email');
        
        $atendente  = $this->doctrine->em->getRepository('Entities\Atendente')->findOneBy(['email' => $email,'status' => Entities\Base::ACTIVED]);

        if(!$atendente){
            $this->setMessage('Seu e-mail não foi encontrado, por favor, aguarde mais alguns minutos e tente novamente outra vez.', 'error');
            redirect('cirurgico/esqueci-senha');
        }

        $senha = $atendente->gerarPassword();
        $atendente->setToken($senha);
        $this->doctrine->em->persist($atendente);
        $this->doctrine->em->flush();

        $messageHtml = $this->load->view('emails/index', ['nome' => $atendente->getName(), 'senha' => $senha, 'baseUrl' => base_url(), 'view_email' => 'nova-senha'], true);

        // die(var_dump($messageHtml));

		$this->load->library('mandrillmail');
        
        $this->mandrillmail->content     = $messageHtml;
        $this->mandrillmail->subject     = 'Gerar nova senha';
        $this->mandrillmail->receivers[] = ['name' => '', 'email' => $email, 'type' => "to"];
		$this->mandrillmail->tags        = [GTS_CONFIG_ENV["project_name"]];
	
		$this->mandrillmail->send();

		$this->doctrine->em->persist($atendente);
        $this->doctrine->em->flush();

        $this->setMessage('Enviamos um email com os próximos passos', 'success');
        redirect('cirurgico');
    }

    public function esqueciSenhaBackOffice(){
        $this->render('backoffice/main/esqueci-senha');	
    }

    public function enviarEmailEsqueciSenhaBackOffice(){

        $email            = $this->input->post('email');
        $userBackOffice  = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['email' => $email,'status' => Entities\Base::ACTIVED]);

        if(!$userBackOffice){
            $this->setMessage('Seu e-mail não foi encontrado, por favor, aguarde mais alguns minutos e tente novamente outra vez.', 'error');
            redirect('backoffice/esqueci-senha');
        }

        $senha = $userBackOffice->gerarPassword();
        $userBackOffice->setToken($senha);
        $this->doctrine->em->persist($userBackOffice);
        $this->doctrine->em->flush();

        $messageHtml = $this->load->view('emails/index', ['nome' => $userBackOffice->getName(), 'senha' => $senha, 'baseUrl' => base_url(), 'view_email' => 'nova-senha-backoffice'], true);

		$this->load->library('mandrillmail');
        
        $this->mandrillmail->content     = $messageHtml;
        $this->mandrillmail->subject     = 'Gerar nova senha';
        $this->mandrillmail->receivers[] = ['name' => '', 'email' => $email, 'type' => "to"];
		$this->mandrillmail->tags        = [GTS_CONFIG_ENV["project_name"]];
	
		$this->mandrillmail->send();

		$this->doctrine->em->persist($userBackOffice);
        $this->doctrine->em->flush();

        $this->setMessage('Enviamos um email com os próximos passos', 'success');
        redirect('backoffice');
    }

    public function enviarEmailPrimeiroAcesso(){
        $email            = $this->input->post('email');

    // die(var_dump($email));
        $medico  = $this->doctrine->em->getRepository('Entities\Medico')->findOneBy(['email' => $email,'status' => Entities\Base::ACTIVED]);
       
        try{
            if(!$medico){
                $salesService = new Services\Salesforce();
                $medicos = $salesService->execQuery("SELECT Id, Cpf__c, Crm__c, Name, Email__c FROM Medico__c WHERE Email__c = '$email'  ");

   
                if($medicos != null &&  $medicos['tamanho'] > 0 && isset($medicos["records"]) && $medicos["records"] != null && isset($medicos["records"][0]) && $medicos["records"][0] != null){
                    foreach ($medicos['records'] as $record) {
                        $idSales            = $record['Id'];
                        $NameSales          = $record['Name'];
                        $email              = $record['Email__c'];
                        $cpf                = $record['Cpf__c'];
                        $crm                = $record['Crm__c'];
                      
    
                      
                        $medico = $this->doctrine->em->getRepository('Entities\Medico')->findOneBy(['id_salesforce' => $idSales]);
    
                        if (!$medico) {
                            $medico = new Entities\Medico();
                        }
    
                        $medico->setCpf($cpf);
                        $medico->setName($NameSales);
                        $medico->setEmail($email);
                        $medico->setCrm($crm);
                        $medico->setIdSalesforce($idSales);
                        $medico->setModulesMedico(new ArrayCollection($this->doctrine->em->getRepository('Entities\ModuleMedico')->findAll()));
                       // if(isset($idRecordMedico) && $idRecordMedico != null){
                         //   $medico->setTipoRegistro($idRecordMedico);
                        //}
                        $this->doctrine->em->persist($medico);
                        $this->doctrine->em->flush();
                    }
                }
                $medico  = $this->doctrine->em->getRepository('Entities\Medico')->findOneBy(['email' => $email,'status' => Entities\Base::ACTIVED]);
            }
        }catch (Throwable $e) {
            $this->setMessage('Tivemos um problema na hora de buscar o seu email: '. $e->getMessage(), 'error');
            redirect('primeiro-acesso');
        }    
    
        

//die(var_dump($medico));
        if(!$medico){
            $this->setMessage('Desculpe. Seu e-mail não foi encontrado. ​Caso ainda não tenha um cadastro, por favor, clique em Meu primeiro acesso.', 'error');
            redirect('primeiro-acesso');
        }

        if($medico &&  !empty($medico->getPassword())){
            $this->setMessage('Você já é cadastrado no nosso sistema, por favor faça login.', 'error');
            redirect('medico');
        }
        
        $token = $medico->gerarToken();
		$messageHtml = $this->load->view('emails/index', ['nome' => $medico->getName(), 'token' => $token->getToken(), 'view_email' => 'nova-senha'], true);
        // die(var_dump($messageHtml));
		$this->load->library('mandrillmail');
        
        $this->mandrillmail->content     = $messageHtml;
        $this->mandrillmail->subject     = 'Gerar senha';
        $this->mandrillmail->receivers[] = ['name' => '', 'email' => $email, 'type' => "to"];
		$this->mandrillmail->tags        = [GTS_CONFIG_ENV["project_name"]];
	
		$this->mandrillmail->send();
		$this->doctrine->em->persist($medico);
        $this->doctrine->em->flush();

        $this->setMessage('Foi enviado um email com as instruções para gerar a senha.', 'success');
        redirect('prestador');

    }
    
    public function gerarNovaSenhaAtendente($id){

		$usuario  = $this->doctrine->em->getRepository('Entities\Atendente')->findOneBy(['id' => $id]);

		if(!$usuario){
			$this->setMessage('Usuario não encontrado.', 'error');
			redirect('');
		}

		$this->data['id'] = $id;
		$this->render('admin/atendente/gerar-senha');
	}

    public function GerarSenhaAtendente($token = null) {

        if(!$token){
            $this->setMessage('Token inválido', 'error');
            redirect('atendente');
        }

        $atendente = $this->doctrine->em->getRepository('Entities\Atendente')->findOneBy(['password' => $token,'status' => Entities\Base::ACTIVED]);

        if(!$atendente){
            $this->setMessage('Atendente não encontrado.', 'error');
            redirect('atendente');
        }

        $this->data['token'] = $atendente->getPassword();
        $this->render('cirurgico/main/gerar-senha');
    }

    public function CriarSenhaAtendente($token = null){
        $atendente  = $this->doctrine->em->getRepository('Entities\Atendente')->findOneBy(['password' => $token,'status' => Entities\Base::ACTIVED]);

        if(!$atendente){
            $this->setMessage('Atendente não encontrado', 'error');
            redirect('mostrar-gerar-senha/'.$token);
        }

        $senha            = $this->input->post('senha');
        $confirma         = $this->input->post('senhaConf');

        if($senha != $confirma){
            $this->setMessage('Senha e confirmação de senha não pode ser diferente', 'error');
            redirect('mostrar-gerar-senha/'.$token);
        }

        $atendente->setPassword($senha);
        $this->doctrine->em->persist($atendente);
        $this->doctrine->em->flush();     

        $this->setMessage('Senha Gerada com sucesso!', 'error');
        redirect('cirurgico');

    }

    public function GerarNovaSenhaBackOffice($token = null){

        if(!$token){
            $this->setMessage('Token inválido', 'error');
            redirect('backoffice');
        }

        $backOffice = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['password' => $token,'status' => Entities\Base::ACTIVED]);

        if(!$backOffice){
            $this->setMessage('prestador não encontrado.', 'error');
            redirect('backoffice');
        }
        $this->data['id'] = $backOffice->getId();
        $this->data['token'] = $backOffice->getPassword();
        $this->render('admin/user_backoffice/gerar-senha');
    }

    public function gerarSenhaBackOffice($id){

		$usuario  = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['id' => $id]);

		if(!$usuario){
			$this->setMessage('Usuario não encontrado.', 'error');
			redirect('');
		}

		$this->data['id'] = $id;
		$this->render('admin/user_backoffice/gerar-senha');
	}

    public function criarSenhaBackOffice($id){
        
        $usuario  = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['id' => $id]);
        if(!$usuario){
            $this->setMessage('Usuario não encontrado.', 'error');
            redirect('');
        }

        $senha            = $this->input->post('senha');
        $confirma         = $this->input->post('senhaConf');

        if($senha != $confirma){
            $this->setMessage('Senha e confirmação de senha não pode ser diferente', 'error');            
        }

        $usuario->setPassword($senha);
        $this->doctrine->em->persist($usuario);
        $this->doctrine->em->flush();

        $this->syncUserSales($usuario->getId());
        
        $this->setMessage('Senha Gerada com sucesso!', 'error');
        redirect('backoffice'); //Irá retornar para a futura tela de login do backoffice
    }


    public function authSalesForce(){

		$GTS_CONFIG_ENV = parse_ini_file('.environment');
		

        $options = [
            'grant_type' => 'password',
            'client_id' => $GTS_CONFIG_ENV['salesforce_client_id'],
            'client_secret' => $GTS_CONFIG_ENV['salesforce_client_secret'],
            'username' => $GTS_CONFIG_ENV['salesforce_username'],
            'password' => $GTS_CONFIG_ENV['salesforce_password'].$GTS_CONFIG_ENV['salesforce_security_token']
        ];

        $salesforce = new \bjsmasth\Salesforce\Authentication\PasswordAuthentication($options);

        if (ENVIRONMENT == 'development') {
            $salesforce->setEndpoint('https://test.salesforce.com/');
        }

        $salesforce->authenticate();
      
        $access_token = $salesforce->getAccessToken();
        $instance_url = $salesforce->getInstanceUrl();

	}

    public function syncUserSales($id){
        return null;
        $this->authSalesForce();
		$crud = new \bjsmasth\Salesforce\CRUD();
        
        $usuario = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['id' => $id, 'status' => Entities\Base::ACTIVED]);
        
        if(!$usuario){
            $this->setMessage('Usuario não encontrado.', 'error');
            redirect('');
        }

        $body = ['Name'	=> $usuario->getName(),
                'Email__c'	=> $usuario->getEmail(),
                'UserType__c' => 'BackOffice',
                ];
                

        try {
            if($usuario->getSalesForceId() == null)
            {
                $usuario->setSalesForceId($crud->create('Users__c', $body));
            }else
            {
                $resultado = $crud->update('Users__c', $usuario->getSalesForceId(),  $body);
            }

            $this->doctrine->em->persist($usuario);
            $this->doctrine->em->flush();

            foreach($usuario->getInstituicoes() as $instituicao){
            
                $body = [
                    'Users__c'                    => $usuario->getSalesForceId(),
                    'Institution__c'              => $instituicao->getIdSalesforce(),   
                ];

                $body += ["attributes" => ["type" => "UsersPerInstitution__c", "referenceId" => $instituicao->getNome()]];
                
                $crud->create('UsersPerInstitution__c', $body);
            }  
        } catch (Throwable $e) {
            $this->setMessage('Tivemos um problema na hora de criar o seu usuário no salesforce: '. $e->getMessage(), 'error');
        }
    }

}
