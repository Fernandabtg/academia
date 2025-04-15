<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Doctrine\Common\Collections\ArrayCollection;
class Upload extends MY_Controller {

    public $entityRepository = null;
    public $entityFactory    = null;

    public function __construct() {
        parent::__construct();
        $this->path = "";
    }

    public function enviarDocIframeSales()
    {
        //CAMPOS QUE DEVEM VIR NA URL E VALIDAÇÕES
        $user = $this->input->get('user');
        $token = $this->input->get('token');
        $id = $this->input->get('id');
        $idDoc = $this->input->get('idDoc');
        //LIMPA MENSAGEM DE ERRO
        $this->setMessage(null, 'error');

        if($user != GTS_CONFIG_ENV['iframe_user']){
            $this->errorJson('Usuario não encontrado');
        }
        if($token != GTS_CONFIG_ENV['iframe_token']){
            $this->errorJson('Token inválido');
        }
        if(!$id){
            $this->errorJson('Id não pode ser nulo');
        }

        $credenciamento = $this->doctrine->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_lead_id' => $id]);
        if(!$credenciamento){
            $credenciamento = $this->doctrine->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_id' => $id]);
        }

        if(!$credenciamento){
            $this->setMessage('Credenciamento não encontrado.', 'error');
            $this->render('upload/tela_upload_alert');
            return false;
        }

        if($idDoc){

            $documento = $this->doctrine->em->getRepository('Entities\Documento')->findOneBy(['id_salesforce' => $idDoc]);

            if(!$documento){
                $this->errorJson('Documento não encontrado');
            }

            $this->data['documento'] = $documento;
        }

        $this->data['id_sales'] = $id;
        $this->data['tiposDocumentos'] = $this->doctrine->em->getRepository('Entities\TipoDocumento')->findActive();

        $this->render('upload/tela_upload_docs');

    }

    public function enviarDocIframeSalesForm()
    {
        $id = $this->input->post('id_sales');
        $tipoDocumento = $this->input->post('tipoDocumento');
        $idDoc = $this->input->post('idDoc');
        //VERIFICAÇÃO SE É ID LEAD OU DE CONTA
        $credenciamento = $this->doctrine->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_lead_id' => $id]);
        if(!$credenciamento){
            $credenciamento = $this->doctrine->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_id' => $id]);
        }

        if(!$credenciamento){
            $this->setMessage('Credenciamento não encontrado.', 'error');
            redirect('');
        }

        try{
            $prestador = $credenciamento->getPrestador();

            $serviceAnexos = new Services\Anexos();
            $serviceAnexos->cadastroAnexosPrest($prestador); //MESMA FUNÇÃO ATUAL QUE SALVA ANEXOS DE CADASTRO

            $this->doctrine->em->persist($prestador);
            $this->doctrine->em->flush();

            if($idDoc != null && $idDoc != ''){
              $documento = $this->doctrine->em->getRepository('Entities\Documento')->findOneBy(['id' => $idDoc]);
            }else{
              $tipo = $this->doctrine->em->getRepository('Entities\TipoDocumento')->findOneBy(['nome_html' => $tipoDocumento, 'status' => \Entities\Base::ACTIVED]);
              $documento = $this->doctrine->em->getRepository('Entities\Documento')->findOneBy(['prestador' => $prestador,'tipo_documento' => $tipo, 'status' => \Entities\Base::ACTIVED]);
            }

            $id_doc = $serviceAnexos->enviarArquivoSales($prestador, $documento); //NOVA FUNÇÃO QUE ENVIA ARQUIVO ESPECÍFICO PARA SALESFORCE
        
            $this->setMessage('Documento enviado com sucesso.', 'success');
            //reload da página
            $this->data['id_sales'] = $id;
            $this->data['id_doc'] = $id_doc;
            $this->render('upload/tela_upload_alert');

        }catch(Exception $e){
            $this->setMessage('Erro ao enviar o documento: '.$e->getMessage(), 'error');
            $this->errorJson('Erro ao enviar os documentos: '.$e->getMessage());
        }

    }

  }