<?php

namespace Services;

use Doctrine\Common\Collections\ArrayCollection;
use Exception;
use Mandrillmail;
use Throwable;

class BackOfficeService extends Base
{
  public function alterarAgendamento($obj)
  {

    /** @var \Entities\Agendamento| $agendamento */
    $agendamento = $this->em->getRepository('Entities\Agendamento')->findOneBy(['id' => $obj->id, 'status' => \Entities\Base::ACTIVED]);
 
    if (!$agendamento) {
        return [false, 'Agendamento não encontrado.'];
    }

    if ($agendamento->getStatusAgendamento() == \Entities\Agendamento::SOLICITACAO_ALTERACAO) {
      return [false, 'Já existe uma solicitação de alteração em andamento.'];
    }    
    if (!in_array($agendamento->getStatusAgendamento(), [\Entities\Agendamento::AGUARDANDO_APROVACAO])) {
        return [false, 'O Agendamento não está na etapa correta.'];      
    }

    $mensagem =  $obj->message;
    
   // $agendamento->setAlteracaoSales($mensagem);
    $agendamento->setStatusAgendamento(\Entities\Agendamento::SOLICITACAO_ALTERACAO);

    $this->em->persist($agendamento);
    $this->em->flush();
    
   // $salesforce = new Salesforce();
    $userBackOffice = $this->em->getRepository('Entities\UserBackoffice')->findOneBy(['name' => $obj->user, 'status' => \Entities\Base::ACTIVED]);

     
      //   $body['Status'] = "Devolvido";
      //     $salesforce->crud->update('Lead', $credenciamento->getSalesforceLeadId(), $body);
      
      //     $bodyAct = [
      //       'Lead__c'                     => $credenciamento->getSalesforceLeadId(),
      //       'BackofficeUser__c'           => $userBackOffice->getSalesForceId(),
      //       'Date__c'                     => date('Y-m-d h:i:s'),
      //       'Message__c'                  => $obj->message,
      //       'Type__c'                     => 'Solicitação de Alteração',
      //     ];
      //     $salesforce->crud->create('ActivityRecord__c', $bodyAct);
      // }
      $usuario = $obj->user;
      $origem = $obj->origem;

        $logAtividade = new \Entities\LogActivity();
  
        $logAtividade->criarLog($agendamento, $agendamento->getStatusAgendamentoLabel(), $usuario,\Entities\LogActivity::SOLICITAR_CORRECAO, $origem);
        
        return [true, 'Alteração realizada com sucesso.'];
  
  }     
  
  public function aprovarAgendamento($obj)
  {
  	$agendamento = $this->em->getRepository('Entities\Agendamento')->findOneBy(['id' => $obj->id, 'status' => \Entities\Base::ACTIVED]);

      if (!$agendamento) {
        return [false, 'Agendamento não encontrado.'];
      }
   
    try {
   
      $agendamento->setStatusAgendamento(\Entities\Agendamento::APROVADO);
      $paciente = $agendamento->getPaciente();

      $paciente->setPassword();
      $this->em->persist($agendamento);
      $this->em->flush();

    
      if ($agendamento->getPaciente()->getEmail() != null) 
      {
  
          $email = $agendamento->getPaciente()->getEmail();
  
          $CI =& get_instance();
          $CI->load->library('mandrillmail');
  
  
          $messageHtml = $CI->load->view('emails/index', ['agendamento' => $agendamento, 'view_email' => 'agendamento-aprovado'], true);
  
          $CI->mandrillmail->content     = $messageHtml;
          $CI->mandrillmail->subject     = 'Agendamento Cirúrgico';
          $CI->mandrillmail->receivers[] = ['name' => '', 'email' => $email, 'type' => "to"];
          $CI->mandrillmail->tags        = [];
          $CI->mandrillmail->send();

        $usuario = $obj->user;
        $origem = $obj->origem;

        $logAtividade = new \Entities\LogActivity();

        $logAtividade->criarLog($agendamento, $agendamento->getStatusAgendamentoLabel(), $usuario,\Entities\LogActivity::APROVACAO, $origem);
      
      //  $salesforce = new Salesforce();
      //  $userBackOffice = $this->em->getRepository('Entities\UserBackoffice')->findOneBy(['name' => $obj->user, 'status' => \Entities\Base::ACTIVED]);
      }
      return [true, 'Aprovação realizada com sucesso.'];
    } catch (Exception $e) {
      return [false, 'Erro ao enviar email.' . $e->getMessage()];
    }
  }

  public function reprovarAgendamento($obj)
  {
  	$agendamento = $this->em->getRepository('Entities\Agendamento')->findOneBy(['id' => $obj->id, 'status' => \Entities\Base::ACTIVED]);

      if (!$agendamento) {
        return [false, 'Agendamento não encontrado.'];
      }
   
    try {
   
      $agendamento->setStatusAgendamento(\Entities\Agendamento::REPROVADO);
    
      $this->em->persist($agendamento);
      $this->em->flush();

      $usuario = $obj->user;
      $origem = $obj->origem;

        $logAtividade = new \Entities\LogActivity();
  
        $logAtividade->criarLog($agendamento, $agendamento->getStatusAgendamentoLabel(), $usuario,\Entities\LogActivity::REPROVACAO, $origem);
        

      return [true, 'Reprovação realizada com sucesso.'];
    } catch (Exception $e) {
      return [false, 'Erro ao reprovar' . $e->getMessage()];
    }
  }

  public function solicitarTreinamento($credenciamento)
  {
    $this->authSalesForce();
    $salesforce = new Salesforce();

    if (!$credenciamento) {
      return [false, 'Credenciamento não encontrado.'];
    }
    if ($credenciamento->getSalesforceId()) {
      $this->createOrUpdateRequestSalesforce($credenciamento, 'Treinamento');
    } else {
        $body = [
            'Status'                     => 'Treinamento',
        ];

        $salesforce->crud->update('Lead', $credenciamento->getSalesforceLeadId(), $body);
    }

    $credenciamento->setStatusCredenciamento(\Entities\Credenciamento::TREINAMENTO);
    $credenciamento->setStatusBackoffice(\Entities\Credenciamento::SOLICITACAO_TREINAMENTO);

    $this->em->persist($credenciamento);
    $this->em->flush();

    try {
      $CI =& get_instance();
      $CI->load->library('mandrillmail');
      switch ($credenciamento->getPrestador()->getTipoPrestador()->getNome()) {
          case 'Doula':
          case 'Obstetriz':
          case 'Enfermeiro Obstetra Externo':
          case 'Fisioterapeuta Externo':
              $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'prestador-treinamento-doula-obs-enfob-fisioext'], true);
              break;
          case 'Fonoaudiólogo(a)':
          case 'Enfermeiro Cordão Umbilical':
          case 'Fisioterapeuta':
              $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'prestador-treinamento-fono-enf-fisio'], true);
              break;
          case 'Fotógrafo':
          case 'Instrumentador(a)':
              $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'prestador-treinamento-fot-instru'], true);
              break;
          case 'Médico(a)':
          case "Médico":
              $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'prestador-treinamento-medico'], true);
              break;
          default:
              $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'prestador-treinamento'], true);
              break;
      }
      $CI->load->library('mandrillmail');

      $CI->mandrillmail->content     =  $messageHtml;
      if($credenciamento->getCredenciado()){
          $CI->mandrillmail->subject     = 'Seu credenciamento está em uma nova fase! Siga para a etapa de treinamento';
      } else {
          $CI->mandrillmail->subject     = 'Seu credenciamento está em uma nova fase! Siga para a etapa de treinamento';
      }
      $CI->mandrillmail->receivers[] = ['name' => $credenciamento->getPrestador()->getName(), 'email' => $credenciamento->getPrestador()->getEmail(), 'type' => "to"];
      $CI->mandrillmail->tags        = [CLIENT_NAME . "-alteracaoProposta"];
      $CI->mandrillmail->send();

    
      return [true, 'Solicitação de Treinamento realizada com sucesso.'];
    }catch (Exception $e) {
      return [false, 'Erro ao enviar email.' . $e->getMessage()];
    }
  }

  public function solicitarOutorga($obj)
  {
    if ($obj->sobjectType == 'Lead') {
      /** @var \Entities\Credenciamento| $credenciamento */
      $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_lead_id' => $obj->records[0]->id, 'status' => \Entities\Base::ACTIVED]);
    } else if ($obj->sobjectType == 'Account') {
      /** @var \Entities\Credenciamento| $credenciamento */
      $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_id' => $obj->records[0]->id, 'status' => \Entities\Base::ACTIVED]);
    }
     $tipoPrestador = $credenciamento->getPrestador()->getTipoPrestador()->getNome();
    if (!$credenciamento) {
      return [false, 'Credenciamento não encontrado.'];            
    }
  
  	// if (!in_array($credenciamento->getStatusBackoffice(), [\Entities\Credenciamento::EM_ANALISE, \Entities\Credenciamento::CORRECOES_EFETUADAS])) {
		// 	return [false, 'O credenciamento não está na etapa correta (Aprovação ou Correção Efetuada).'];      
		// }

    try {
      $CI =& get_instance();
      // if ($tipoPrestador == 'Médico(a)' || $tipoPrestador == 'Médico') {
        
        $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'prestador-outorga'], true);
        $CI->load->library('mandrillmail');

        $CI->mandrillmail->content     =  $messageHtml;
        $CI->mandrillmail->subject     = 'Seu pré-cadastro foi aprovado! Siga para a etapa de solicitação de outorga';
        $CI->mandrillmail->receivers[] = ['name' => $credenciamento->getPrestador()->getName(), 'email' => $credenciamento->getPrestador()->getEmail(), 'type' => "to"];
        $CI->mandrillmail->tags        = [CLIENT_NAME . " - alteracaoProposta"];
        $CI->mandrillmail->send();

        if (isset($obj->user)) {
            $usuario = $obj->user;
            $origem = $obj->origem;
        } else {
            $usuario = 'Salesforce';
            $origem = 'Salesforce';
        }
        $logAtividade = new \Entities\LogActivity();

        $logAtividade->criarLog($credenciamento->getPrestador(), $credenciamento->getStatusCredenciamentoLabel(), $usuario, \Entities\LogActivity::SOLICITAR_OUTORGA, $origem);

        $credenciamento->setStatusCredenciamento(\Entities\Credenciamento::OUTORGA);
        $credenciamento->setStatusBackoffice(\Entities\Credenciamento::SOLICITACAO_OUTORGA);

      // } else if ($tipoPrestador != 'Fotógrafo' && $tipoPrestador != 'Enfermeiro Cordão Umbilical') {

      //   $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'prestador-descricao'], true);
      //   $CI->load->library('mandrillmail');

      //   $CI->mandrillmail->content     =  $messageHtml;
      //   $CI->mandrillmail->subject     = 'Descrição de Cargo do seu credenciamento';
      //   $CI->mandrillmail->receivers[] = ['name' => $credenciamento->getPrestador()->getName(), 'email' => $credenciamento->getPrestador()->getEmail(), 'type' => "to"];
      //   $CI->mandrillmail->tags        = [CLIENT_NAME . " - alteracaoProposta"];
      //   $CI->mandrillmail->send();

      //   if (isset($obj->user)) {
      //       $usuario = $obj->user;
      //       $origem = $obj->origem;
      //   } else {
      //       $usuario = 'Salesforce';
      //       $origem = 'Salesforce';
      //   }
      //   $logAtividade = new \Entities\LogActivity();

      //   $logAtividade->criarLog($credenciamento->getPrestador(), $credenciamento->getStatusCredenciamentoLabel(), $usuario, \Entities\LogActivity::SOLICITAR_OUTORGA, $origem);

      //   $credenciamento->setStatusCredenciamento(\Entities\Credenciamento::OUTORGA);
      //   $credenciamento->setStatusBackoffice(\Entities\Credenciamento::SOLICITACAO_OUTORGA);

      // } else {

      //   $credenciamento->setStatusCredenciamento(\Entities\Credenciamento::ATIVO);

      // }

      $CI->doctrine->em->persist($credenciamento);
      $CI->doctrine->em->flush();
      
      return [true, 'O credenciamento foi alterado com sucesso!'];

    } catch (\Throwable $e) {

      return [false, 'Erro ao enviar email.' . melhoriaMsgErrorSales($e->getMessage())];
    }
  }

  public function virarConta($obj)
  {
    foreach ($obj as $conta) {

      if (empty($conta->leadId)) {
        return [false, 'Id do credenciamento não pode ser nulo'];        
      }

      /** @var \Entities\Credenciamento| $credenciamento */
      $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_lead_id' => $conta->leadId, 'status' => \Entities\Base::ACTIVED]);

      if (!$credenciamento) {
        return [false, 'Credenciamento não encontrado.'];          
      }

      $credenciamento->setSalesforceId($conta->accountId);
      $credenciamento->setStatusCredenciamento(\Entities\Credenciamento::ATIVO);
      $credenciamento->setStatusBackoffice(\Entities\Credenciamento::CONVERTIDO); 
      $credenciamento->setCredenciado(true);
      $credenciamento->setSalesforceRequestId(null);
      $this->em->persist($credenciamento);
      $this->em->flush();
    }
    if ($credenciamento->getPrestador()->getEmail() != null) {
      try {
          $CI =& get_instance();
          $CI->load->library('mandrillmail');
          $email = $credenciamento->getPrestador()->getEmail();

          $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'credenciamento-aprovado'], true);

          $CI->mandrillmail->content     = $messageHtml;
          $CI->mandrillmail->subject     = 'Seu Credenciamento Hospitalar foi aprovado';
          $CI->mandrillmail->receivers[] = ['name' => '', 'email' => $email, 'type' => "to"];
          $CI->mandrillmail->tags        = [];
          $CI->mandrillmail->send();

          return [true, 'Credenciamento Hospitalar aprovado com sucesso!'];          
      } catch (Throwable $e) {
          return [false, 'Erro ao enviar email.' . $e->getMessage()];
      }
    }
    return [true, 'Credenciamento atualizado com sucesso!'];    
  }

  public function concluirCadastramento($obj)
  {
    /** @var \Entities\Credenciamento| $credenciamento */
    $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_id' => $obj->records[0]->id, 'status' => \Entities\Base::ACTIVED]);

    if (!$credenciamento) {
      return [false, 'Credenciamento não encontrado.'];        
    }

    $credenciamento->setSalesforceRequestId(null);
    $credenciamento->setStatusCredenciamento(\Entities\Credenciamento::ATIVO);
    $credenciamento->setStatusBackoffice(\Entities\Credenciamento::CONVERTIDO); 
    $this->em->persist($credenciamento);
    $this->em->flush();

    if ($credenciamento->getPrestador()->getEmail() != null) {
        try {
          $CI =& get_instance();
          $CI->load->library('mandrillmail');
          $email = $credenciamento->getPrestador()->getEmail();
          $tipo = $credenciamento->getPrestador()->getTipoPrestador()->getNomeSimplificado();

          $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'finalizacao/finalizacao_' . $tipo], true);

          $CI->mandrillmail->content     = $messageHtml;
          $CI->mandrillmail->subject     = 'Seu Credenciamento Hospitalar foi concluído	';
          $CI->mandrillmail->receivers[] = ['name' => '', 'email' => $email, 'type' => "to"];
          $CI->mandrillmail->tags        = [];
          $CI->mandrillmail->send();

          return [true, 'Credenciamento Hospitalar concluído com sucesso!'];
          
        } catch (Throwable $e) {
          return [false, 'Error ao enviar email'];            
        }
    }
    return [true, 'Credenciamento Hospitalar concluído com sucesso!'];  
  }

  public function atualizarFaseSales($obj, $fase)
  {
    if ($obj->sobjectType == 'Lead') {
				/** @var \Entities\Credenciamento| $credenciamento */
				$credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_lead_id' => $obj->records[0]->id, 'status' => \Entities\Base::ACTIVED]);
		} else if ($obj->sobjectType == 'Account') {
				/** @var \Entities\Credenciamento| $credenciamento */
				$credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_id' => $obj->records[0]->id, 'status' => \Entities\Base::ACTIVED]);
		}

    if (!$credenciamento) {
      return [false, 'Credenciamento não encontrado.'];
    }

    $salesService = new \Services\Salesforce();
		
		$body = [];

		if ($credenciamento->getCredenciado()) {
				$this->createOrUpdateRequestSalesforce($credenciamento, $fase);
		} else {
				$body['Status'] = $fase;
				$salesService->crud->update('Lead', $credenciamento->getSalesforceLeadId(), $body);
		}
  }

  public function createOrUpdateRequestSalesforce($credenciamento, $stageName = null, $docExpirado = null)
    {
        try {
					$this->authSalesForce();
					$salesforce = new \Services\Salesforce();
            if(!$stageName){
                $stageName = $credenciamento->getStageNameSales();
            }
            $data = $credenciamento->serializeRequestToSales($stageName);

            if(!$docExpirado && $credenciamento->getStatusCredenciamento() != \Entities\Credenciamento::DOCUMENTOS_REAPRESENTADOS){
                $recordTypeIdArray = $salesforce->execQuery("SELECT Id, Name FROM RecordType WHERE Name = 'Solicitação de outorga' AND SobjectType = 'AccountGeneralRequests__c'");
                $recordTypeId = $recordTypeIdArray['records'][0]['Id'];
                $data['RecordTypeId'] = $recordTypeId;
            } else {
                $recordTypeIdArray = $salesforce->execQuery("SELECT Id, Name FROM RecordType WHERE Name = 'Solicitação de documento' AND SobjectType = 'AccountGeneralRequests__c'");
                $recordTypeId = $recordTypeIdArray['records'][0]['Id'];
                $data['RecordTypeId'] = $recordTypeId;
            }

            if ($credenciamento->getSalesforceRequestId()) {
                $salesforce->crud->update('AccountGeneralRequests__c', $credenciamento->getSalesforceRequestId(), $data);
            } else {
                $data["Account__c"] = $credenciamento->getSalesforceId();
                $salesforceId = $salesforce->crud->create('AccountGeneralRequests__c', $data);
                $credenciamento->setSalesforceRequestId($salesforceId);
                $CI = &get_instance();
                $CI->doctrine->em->persist($credenciamento);
                $CI->doctrine->em->flush();
            }
        } catch (\Throwable $e) {
            die($e->getMessage());
        }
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

    public function validaAcesso($user, $module, $credenciamento = null)
    {
      
      $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['id' => $credenciamento]);      

      if (!($user->getModules()->contains($module))) {
        $this->setMessage("Você não tem permissão para acessar este módulo.", "error", false);
        return false;        
      }

      if($credenciamento != null){
        if(!$user->checkModuleInstituicao($credenciamento->getPrestador()->getInstituicoes(), $module)){
          $this->setMessage("Esse credenciamento não pertence a sua instituição.", "error", false);
          return false;        
        }

        if($module->getClass() == 'AprovaDoc' && $credenciamento->getStatusBackoffice() > \Entities\Credenciamento::CORRECOES_EFETUADAS){
          $this->setMessage("Esse credenciamento não se encontra na fase solicitada", "error", false);
          return false;        
        }else if($module->getClass() == 'aprovarOutorga' && $credenciamento->getStatusBackoffice() != \Entities\Credenciamento::SOLICITACAO_OUTORGA && $credenciamento->getStatusBackoffice() != \Entities\Credenciamento::ANALISE_OUTORGA && $credenciamento->getStatusBackoffice() != \Entities\Credenciamento::OUTORGAS_APROVADAS){
          $this->setMessage("Esse credenciamento não se encontra na fase solicitada", "error", false);
          return false;        
        }  
      }
      return true;
    }

  public function reprovarTermos($obj)
  {

    if ($obj->sobjectType == 'Lead') {
        /** @var \Entities\Credenciamento| $credenciamento */
        $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_lead_id' => $obj->id, 'status' => \Entities\Base::ACTIVED]);
    } else if ($obj->sobjectType == 'Account') {
        /** @var \Entities\Credenciamento| $credenciamento */
        $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_id' => $obj->id, 'status' => \Entities\Base::ACTIVED]);
    }

    if (!$credenciamento) {
        return [false, 'Credenciamento não encontrado.'];
    }   

    $credenciamento->setStatusCredenciamento(\Entities\Credenciamento::ASSINATURA_TERMOS);
     
    $mensagemFormat = str_replace(": \n", ": ", $obj->message);
    $mensagemFormatada = str_replace("\n", "; ", $mensagemFormat);
   
    $credenciamento->setAlteracaoSales($mensagemFormatada);
    $credenciamento->setStatusBackoffice(\Entities\Credenciamento::TERMOS_REPROVADOS);

    $this->em->persist($credenciamento);
    $this->em->flush();  
    
    if ($credenciamento->getPrestador()->getEmail() != null) 
    {
      try{

        $email = $credenciamento->getPrestador()->getEmail();

        $CI =& get_instance();
        $CI->load->library('mandrillmail');


        $messageHtml = $CI->load->view('emails/index', ['credenciamento' => $credenciamento, 'view_email' => 'credenciamento-termos'], true);

        $CI->mandrillmail->content     = $messageHtml;
        $CI->mandrillmail->subject     = 'Solicitação de ajustes nos seus termos de credenciamento';
        $CI->mandrillmail->receivers[] = ['name' => '', 'email' => $email, 'type' => "to"];
        $CI->mandrillmail->tags        = [];
        $CI->mandrillmail->send();

        $usuario = $obj->user;
        $origem = $obj->origem;
  
        $logAtividade = new \Entities\LogActivity();
  
        $logAtividade->criarLog($credenciamento->getPrestador(), $credenciamento->getStatusCredenciamentoLabel(), $usuario,\Entities\LogActivity::SOLICITAR_CORRECAO, $origem);
        
        return [true, 'Alteração realizada com sucesso.'];
      } catch (Throwable $e) {
        $e->getMessage();
        return [false, 'Erro ao enviar email.' . $e->getMessage()];
      }
    }

  } 
  
  public function aprovarTermos($obj)
  {

    if ($obj->sobjectType == 'Lead') {
        /** @var \Entities\Credenciamento| $credenciamento */
        $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_lead_id' => $obj->id, 'status' => \Entities\Base::ACTIVED]);
    } else if ($obj->sobjectType == 'Account') {
        /** @var \Entities\Credenciamento| $credenciamento */
        $credenciamento = $this->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_id' => $obj->id, 'status' => \Entities\Base::ACTIVED]);
    }

    if (!$credenciamento) {
        return [false, 'Credenciamento não encontrado.'];
    } 

    $credenciamento->setStatusBackoffice(\Entities\Credenciamento::TERMOS_APROVADOS);
    $this->em->persist($credenciamento);
    $this->em->flush();

    $termos = $this->em->getRepository('Entities\Documento')->getDocsTipoTermos($credenciamento->getPrestador()->getId());
    
    $body = [];

    foreach($termos as $termo){

      $bodyTermo = [
        "attributes" => ["type" => "Documentos__c", "referenceId" => "key_" . uniqid()],
        'Lead__c'                     => $credenciamento->getSalesforceLeadId() ?? "",
        'DocumentLink__c'             => $termo->getUrlCompleta(),
        'Name'                        => $termo->getNome(),
        'IssueDate__c'                => "",
        'Type__c'                     => $termo->getTipoDocumento()->getIdSalesforce(),
        'Expired__c'                  => false,
        'ExpirationDate__c'           => null,
        'ExpirationNotification__c'   => null,
        'Account__c'                  => $credenciamento->getSalesforceId() ?? ""
      ];
    
      array_push($body, $bodyTermo);
    }

    $batchService = new CurlBatchService();
    $result = $batchService->fazerRequisicao("Documentos__c", $body);

    $body = [
        'Status' => 'Envio para o gestor',
        'AssigneeName__c' => $credenciamento->getPrestador()->getName(),
        'SignatureEmail__c' => $credenciamento->getPrestador()->getEmail(),
        'SignatureCpf__c' => $credenciamento->getPrestador()->getCpf(),
        'SignatureIp__c' => $credenciamento->getIpAssinatura(),
        'SignatureTime__c' => $credenciamento->getHoraAssinatura()->format("d/m/Y H:i:s")
    ];

    $salesforce = new \Services\Salesforce();
    if ($credenciamento->getCredenciado()) {
        $salesforce->crud->update('Account', $credenciamento->getSalesforceId(), $body);
    } else {
        $salesforce->crud->update('Lead', $credenciamento->getSalesforceLeadId(), $body);
    }

    return [true, 'Apravação realizada com sucesso.'];

  }
    

}