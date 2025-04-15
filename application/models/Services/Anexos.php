<?php

namespace Services;

use Doctrine\Common\Collections\ArrayCollection;
class Anexos extends Base
{
    public $maxFileSize = 10000000;

    public function __construct()
    {
        parent::__construct();
        return;
    }

    public function cadastroAnexosPrest($prestador)
    {

        $batchService = new CurlBatchService;
        $arrayAnexos = $_FILES;

        $arrayDocumentos = [];
        $arrayDocumentosDeletar = [];
        $arrayDocumentosBody = [];
      
        $caminho = 'uploads/prestador' . $prestador->getId() . "/anexos";

        if (!file_exists($caminho)) {
            mkdir($caminho, 0755, true);
        }
        $files = glob($caminho . "/*");
        foreach ($arrayAnexos as $key => $doc) {
            if (isset($arrayAnexos[$key]) && ($arrayAnexos[$key]["name"]) != "") {
                $documento = $this->em->getRepository('Entities\Documento')->findOneBy(['prestador' => $prestador->getId(), 'nome' => $key, 'status' => \Entities\Base::ACTIVED]);


                if (isset($documento) && $documento != null && file_exists($caminho . "/" . $documento->getUrl())) {
                    unlink($caminho . "/" . $documento->getUrl());
                }
            }
        }



        foreach ($arrayAnexos as $key => $method) {
            if (isset($_FILES[$key]) && !empty($_FILES[$key]['name'])) {
                $filename = $_FILES[$key]['name'];
                $tamanho  = $_FILES[$key]['size'];
                if (strpos($filename, 'jfif') !== false) {
                    $_FILES[$key]['name'] = str_replace('jfif', 'jpg', $filename);
                }

                $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
                $extensoes_permitidas = array('jpg', 'jpeg', 'png', 'pdf', 'gif', 'bmp', 'tiff', 'svg', 'webp', 'raw');

                if ($tamanho > $this->maxFileSize) {
                    return $this->setMessage('Tamanho do ' . $key . ' maior que o permitido! Tamanho máximo 10MB.');
                }

                if ($ext != 'pdf' && $ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'bmp' && $ext != 'tiff' && $ext != 'svg' && $ext != 'webp' && $ext != 'raw'  && $ext != 'jfif' && $ext != 'jpe' && $ext != 'doc' && $ext != 'docx') {
                    $this->setMessage('Extensão invalida, extensões permitidas -> pdf, jpg, png, jpeg, gif, bmp, tiff, svg, webp, raw, jfif, jpe, doc, docx ', 'error');
                }

                array_push($arrayDocumentos, $this->cadastrarArquivos($this->uploadAnexos($caminho, $key), $key, $prestador));
            }
        }

        foreach ($arrayDocumentos as $doc) {
            if (strpos($doc->getUrl(), "jfif") !== false) {
                if (file_exists($caminho . "/" . $doc->getUrl())) {
                    rename($caminho . "/" . $doc->getUrl(), str_replace("jfif", "jpeg", $caminho . "/" . $doc->getUrl()));
                }
            }

            if ($prestador->getCredenciamento()->getSalesforceLeadId() == null) {
                if ($doc->getNome() == "doc_foto_3x4") {
                    $prestador->setFotoPerfil($caminho . "/" . $doc->getUrl());
                } 
            }
           
            if (strpos($doc->getNome(), "doc_titulo_academico") === 0) {
               $doc->setTipoDocumento($this->getTypeFromPost('doc_titulo_academico'));
            } else if (strpos($doc->getNome(), "doc_residencia_medica_frente_verso") === 0) {
                $doc->setTipoDocumento($this->getTypeFromPost('doc_residencia_medica_frente_verso'));
            } else if (strpos($doc->getNome(), "doc_certificado_especifico") === 0) {
                $doc->setTipoDocumento($this->getTypeFromPost('doc_certificado_especifico'));
            } else {
                $doc->setTipoDocumento($this->getTypeFromPost($doc->getNome()));
            }
            $doc->setDataExpedicao($this->getDataExpedicaoFromPost($doc->getNome()));
            $doc->setUrlCompleta(str_replace("jfif", "jpeg", $caminho . "/" . $doc->getUrl()));

            $this->em->persist($doc);
            $this->em->flush();
            array_push($arrayDocumentosBody, $doc);
        }
        return $arrayDocumentosBody;
    }


    public function enviarArquivosSalesPrest($beneficiario, $proposta = null)
    {
        $arrayDocumentos = [];
        $batchService = new CurlBatchService;
        $salesService = new Salesforce();

        if ($beneficiario->getTipoObjeto() == "Responsavel Pagante") {
            $documentos = $this->em->getRepository('Entities\Documento')->findBy(['responsavel_pagante' => $beneficiario, 'status' => \Entities\Base::ACTIVED]);
        } else {
            $documentos = $this->em->getRepository('Entities\Documento')->findBy(['beneficiario' => $beneficiario, 'status' => \Entities\Base::ACTIVED]);
        }


        $tipoObjeto = $beneficiario->getTipoObjeto();
        $arrayDocumentosBody = [];
        $idBenef = $beneficiario->getIdSalesforce();

        $qrConta = $salesService->execQuery("SELECT Id FROM Account WHERE Id  = '$idBenef' ");
        $conta = null;
        $benef = null;


        if ($qrConta != null && $qrConta['tamanho'] > 0 && isset($qrConta['records'])) {
            $conta = $qrConta['records'][0]['Id'];
        }

        $qrBenef = $salesService->execQuery("SELECT Id FROM Beneficiario_da_proposta__c WHERE Id  = '$idBenef'");

        if ($qrBenef != null && $qrBenef['tamanho'] > 0 && isset($qrBenef['records'])) {
            $benef = $qrBenef['records'][0]['Id'];
        }

        $arrayDocumentosDeletar = [];
        foreach ($documentos as $documento) {
            if ($documento->getIdSalesforce() != null && $documento->getIdSalesforce() != '') {
                array_push($arrayDocumentosDeletar, $documento->getIdSalesforce());
            }

            $body = [
                "attributes" => ["type" => "Documentos__c", "referenceId" => $documento->getNome()],
                'Name'                      => $documento->getNome(),
                'Link_do_documento__c'      => base_url() . $documento->getUrlCompleta(),
                'Proposta__c'               => $proposta->getIdPropostaSalesforce()
            ];

            if ($documento->getLabelTypeDocSalesforce()) {
                $body += ['Tipo_do_Documento__c' => $documento->getLabelTypeDocSalesforce()];
            }

            // if($conta){
            // $beneficiario->getIdSalesforce()
            $body += ['Conta__c' => $beneficiario->getSalesforceAccountId()];
            // }
            // else{
            $body += ['Beneficiario_da_Proposta__c' => $beneficiario->getIdSalesforce()];
            // }

            array_push($arrayDocumentosBody, $body);
        }
        // die(var_dump($arrayDocumentosBody));


        if (!empty($arrayDocumentosDeletar)) {
            $batchService->deletarSalesBatch($arrayDocumentosDeletar);
        }

        $resultadoDocumentosSales = $batchService->fazerRequisicao("Documentos__c", $arrayDocumentosBody);

        if (isset($resultadoDocumentosSales['results']) && $resultadoDocumentosSales['results'] != null) {
            foreach ($resultadoDocumentosSales['results'] as $documentoSales) {
                if ($tipoObjeto === 'Responsavel Pagante') {
                    $documento = $this->em->getRepository('Entities\Documento')->findOneBy(['responsavel_pagante' => $beneficiario, 'nome' => $documentoSales['referenceId'], 'status' => \Entities\Base::ACTIVED]);
                } else {
                    $documento = $this->em->getRepository('Entities\Documento')->findOneBy([$tipoObjeto === "Beneficiario" ? 'beneficiario' : 'empresa' => $beneficiario->getId(), 'nome' => $documentoSales['referenceId'], 'status' => \Entities\Base::ACTIVED]);
                }
                if ($documento != null && isset($documentoSales['id'])) {
                    $documento->setIdSalesforce($documentoSales['id']);

                    $this->em->persist($documento);
                    $this->em->flush();
                }
            }
        }
        $this->em->flush();
    }

    public function enviarArquivoSales($prestador, $documento)
    {
        $salesforce = new Salesforce();
        
        $credenciamento = $prestador->getCredenciamento();
        try
        {
            $body = $documento->serializeToSales($credenciamento);

            if ($documento->getIdSalesforce()) {
                $salesforce->crud->update('Documentos__c', $documento->getIdSalesforce(), $body);
                return $documento->getIdSalesforce();
            } else {
                $salesforceId = $salesforce->crud->create('Documentos__c', $body);
                $documento->setIdSalesforce($salesforceId);
                $CI = &get_instance();
                $CI->doctrine->em->persist($documento);
                $CI->doctrine->em->flush();
                return $salesforceId;
            }
        
        } catch (\Exception $e) {
            $this->setMessage("Erro ao enviar o arquivo para o sales: ". $e);
        }

    }

    public function getTypeFromPost($name)
    {
        if (preg_match('/^doc_/', $name)) {
            $tipoDocumento = $this->em->getRepository('Entities\TipoDocumento')->findOneBy(['nome_html' => $name, 'status' => \Entities\Base::ACTIVED]);
            return $tipoDocumento;
        } else {
            $matches = null;
            $valor = null;
            if (preg_match('/outroArquivo(\d+)/', $name, $matches)) {
                // Extrai o valor de X a partir dos resultados da expressão regular
                $x = $matches[1];
                // Verifica se o objeto "tipoOutroArquivoX" está presente no $_POST
                if (isset($_POST['tipoOutroArquivo' . $x])) {
                    // Se estiver presente, recebe o valor do objeto
                    $valor = $_POST['tipoOutroArquivo' . $x];
                }
            }
            $tipoDocumento = $this->em->getRepository('Entities\TipoDocumento')->findOneBy(['id' => $valor, 'status' => \Entities\Base::ACTIVED]);
            return $tipoDocumento;
        }
    }

    public function getDataExpedicaoFromPost($name)
    {
        $matches = null;
        $data = null;
        if (preg_match('/outroArquivo(\d+)/', $name, $matches)) {
            // Extrai o valor de X a partir dos resultados da expressão regular
            $x = $matches[1];
            // Verifica se o objeto "dt_expedicao_OutroArquivo" está presente no $_POST
            if (isset($_POST['dt_expedicao_OutroArquivo' . $x])) {
                // Se estiver presente, recebe o valor do objeto
                $data = $_POST['dt_expedicao_OutroArquivo' . $x];
            }
        } else{
            if (isset($_POST['dt_expedicao_' . $name])) {
                // Se estiver presente, recebe o valor do objeto
                $data = $_POST['dt_expedicao_' . $name];
            }
        }
        if($data != null && $data != '' && $data != ""){
            $data = \DateTime::createFromFormat('d/m/Y H:i:s', $data . ' 00:00:00');
        } else{
            $data = null;
        }
        return $data;
    }



    public function cadastrarArquivos($arquivo = '', $nomeArquivo = '', $prestador = null)
    {
        $documento = $this->em->getRepository('Entities\Documento')->findOneBy(['prestador' => $prestador->getId(), 'nome' => $nomeArquivo, 'status' => \Entities\Base::ACTIVED]);

        if ($documento == null) {
            $documento = new \Entities\Documento();
        }

        $documento->setPrestador($prestador);

        $documento->setNome($nomeArquivo);
        $documento->setUrl($arquivo);

        $this->em->persist($documento);
        $this->em->flush();

        return $documento;
    }

    public function uploadAnexos($pastaUpload, $name)
    {
        $CI = &get_instance();

        $CI->load->library('upload');
        $config_upload = [];

        $novoNome = rand() . '-' . $name;

        $config_upload['upload_path']   = $pastaUpload;
        $config_upload['allowed_types'] = '*';
        $config_upload['file_name']     = $novoNome;

        $CI->upload->initialize($config_upload);


        if ($CI->upload->do_upload($name)) {
            $sourceName = $CI->upload->file_name;
            $fullSourceName = $sourceName;

            return $fullSourceName;
        } else {
            // die(var_dump($e->getMessage()));
            $this->setMessage('Falha ao realizar upload do anexo : ' . $this->upload->display_errors(), 'error');
        }
    }

    public function calculaDocumentosObrigatorios($idTipoPrestador, $idEspecializacoes)
    {
        $regrasPrestador = $this->em->getRepository('Entities\RegraDocObrigatorio')->procuraRegrasPorPrestador($idTipoPrestador);
        $regrasEspecializacao = $this->em->getRepository('Entities\RegraDocObrigatorio')->procuraRegrasPorEspecializacao($idEspecializacoes);

        $regras = array_merge($regrasPrestador, $regrasEspecializacao);
        $docsObrigatorios = [];
        usort($regras, function ($a, $b) {
            $nomeA = $a->getTipoDocumento()->getSequence();
            $nomeB = $b->getTipoDocumento()->getSequence();
            return $nomeA > $nomeB;
        });
        foreach ($regras as $key => $value) {
            //verifica se tem o tipo documento e se o nome do documento já foi adicionado
            if ($value->getTipoDocumento() != null && !in_array($value->getTipoDocumento()->getNomeFormatado(), $docsObrigatorios)) {
                $docsObrigatorios[] = $value->getTipoDocumento()->getNomeFormatado();
            }
        }
      
        return $docsObrigatorios;
    }

    public function uploadCRM($crm = null, $prestador = null){
        $old_path = 'uploads/crm/'. $crm . '-doc_comprovante_crm.jpg'; 
        $path = 'uploads/prestador' . $prestador->getId() . '/anexos/' . $crm . '-doc_comprovante_crm.jpg';
        if(file_exists($old_path)){
            rename($old_path, $path);
        }
        $this->cadastrarArquivos($path, 'doc_comprovante_crm', $prestador); 
        $doc = $this->em->getRepository('Entities\Documento')->findOneBy(['prestador' => $prestador->getId(), 'nome' => 'doc_comprovante_crm', 'status' => \Entities\Base::ACTIVED]);    
        $doc->setTipoDocumento($this->getTypeFromPost($doc->getNome()));
        $doc->setUrlCompleta(str_replace("jfif", "jpeg", $path));
        $doc->setDataExpiracao(null);
        $doc->setExpirado(false);

        $this->em->persist($doc);
        $this->em->flush();   
    }

    public function uploadCRO($cro = null, $prestador = null){
        $old_path = 'uploads/cro/'. $cro . '-doc_comprovante_cro.jpg'; 
        $path = 'uploads/prestador' . $prestador->getId() . '/anexos/' . $cro . '-doc_comprovante_cro.jpg';
        if(file_exists($old_path)){
            rename($old_path, $path);
        }
        $this->cadastrarArquivos($path, 'doc_comprovante_cro', $prestador); 
        $doc = $this->em->getRepository('Entities\Documento')->findOneBy(['prestador' => $prestador->getId(), 'nome' => 'doc_comprovante_cro', 'status' => \Entities\Base::ACTIVED]);    
        $doc->setTipoDocumento($this->getTypeFromPost($doc->getNome()));
        $doc->setUrlCompleta(str_replace("jfif", "jpeg", $path));
        $doc->setDataExpiracao(null);
        $doc->setExpirado(false);

        $this->em->persist($doc);
        $this->em->flush();   
    }
}
