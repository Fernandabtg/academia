<?php

namespace Services;

use Doctrine\Common\Collections\ArrayCollection,
    Services\SalesforceConstPickLists as SPicklist,
    Services\SalesforceSObjectTranslator as SOTranslator;
use stdClass;
use GuzzleHttp\Client;


class CurlBatchService extends Base
{

    public function enviarProposta($proposta, $url)
    {

        $obj = new stdClass();

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($proposta));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

        $result = curl_exec($ch);
        //die(var_dump($result, $url, json_encode($proposta)));
        $json = json_decode($result, true);
        return $json;
    }


    public function envioDsPortalMedicoPHS($proposta)
    {
        $beneficiarios = $proposta->getBeneficiarios();

        $beneficiariosSerial = [];
        $respostaSerial = [];

        foreach ($beneficiarios as $beneficiario) {
            foreach ($beneficiario->getQuestionsRespostas() as $resposta) {
                if ($resposta->getRespondidaPorBenef() == false) {
                    array_push($respostaSerial, [
                        'question' => $resposta->getQuestion()->getSequence(),
                        'resposta' => $resposta->getResposta(),
                        'alternativa' => $resposta->getAlternativa(),
                        'proposta' => $proposta->getIdExterno(),
                        'beneficiario' => $beneficiario->getIdExterno(),
                        'peso' => $beneficiario->getPeso(),
                        'altura' => $beneficiario->getAltura(),
                        'contrato_op_plano' => $beneficiario->getContratoOpPlano(),
                    ]);
                }
            }
        }


        $propostaSerial = [
            'idExterno' => $proposta->getIdExterno(),
            'idProposta' => $proposta->getIdSalesforce(),
            'origem' => $proposta->getOrigem(),
            'crm' => $proposta->getOwnerMedico()->getCrm(),
            'beneficiarios' => $respostaSerial,
            'responsavel_analise' => $proposta->getOwnerMedico()->getName(),
            'horario_respondido' =>  $proposta->getHorarioRespondido()->format('d/m/Y H:i')
        ];
        if ($proposta->getOrigem() == "Portal" || $proposta->getOrigem() == "Corretor") {
            // $url = 'http://localhost/corretor-natal/Declaracao/receberProposta';
            $url =  GTS_CONFIG_ENV['url_corretor'] . "/Declaracao/receberProposta";
        } elseif ($proposta->getOrigem() == "E-commerce") {
            //$url = 'https://localhost/natal-pf/webservice/receber_respostas';
            $url =  GTS_CONFIG_ENV['url_ecommerce'] . "/declaracao/receberProposta";
        } elseif ($proposta->getOrigem() == "E-commerce PJ") {
            //$url = 'https://localhost/natal-pf/webservice/receber_respostas';
            $url =  GTS_CONFIG_ENV['url_ecommerce_pj'] . "/declaracao/receberProposta";
        } elseif ($proposta->getOrigem() == "Corretor PJ") {
            //$url = 'https://localhost/natal-pf/webservice/receber_respostas';
            $url =  GTS_CONFIG_ENV['url_corretor'] . "/declaracao/receberPropostaPj";
        }

        $this->enviarProposta($propostaSerial, $url);

        return true;
    }

    public function envioBeneficiarioPortalMedicoPHS($proposta, $beneficiario)
    {
        $beneficiariosSerial = [];
        $respostaSerial = [];

        foreach ($beneficiario->getQuestionsRespostas() as $resposta) {
            if ($resposta->getRespondidaPorBenef() == false) {
                array_push($respostaSerial, [
                    'question' => $resposta->getQuestion()->getSequence(),
                    'resposta' => $resposta->getResposta(),
                    'alternativa' => $resposta->getAlternativa(),
                    'proposta' => $proposta->getIdExterno(),
                    'id_beneficiario' => $beneficiario->getIdExterno(),
                    'peso' => $beneficiario->getPeso(),
                    'altura' => $beneficiario->getAltura(),
                    'contrato_op_plano' => $beneficiario->getContratoOpPlano(),
                ]);
            }
        }


        $propostaSerial = [
            'idExterno' => $proposta->getIdExterno(),
            'idProposta' => $proposta->getIdSalesforce(),
            'origem' => $proposta->getOrigem(),
            'crm' => $proposta->getOwnerMedico()->getCrm(),
            'beneficiarios' => $respostaSerial,
            'responsavel_analise' => $proposta->getOwnerMedico()->getName()
        ];

        if ($proposta->getOrigem() == "Portal" || $proposta->getOrigem() == "Corretor") {
            // $url = 'http://localhost/corretor-natal/Declaracao/receberProposta';
            $url =  GTS_CONFIG_ENV['url_corretor'] . "/Declaracao/receberBeneficiario";
        } elseif ($proposta->getOrigem() == "E-commerce") {
            //$url = 'https://localhost/natal-pf/webservice/receber_respostas';
            $url =  GTS_CONFIG_ENV['url_ecommerce'] . "/declaracao/receberBeneficiario";
        } elseif ($proposta->getOrigem() == "E-commerce PJ") {
            //$url = 'https://localhost/natal-pf/webservice/receber_respostas';
            $url =  GTS_CONFIG_ENV['url_ecommerce_pj'] . "/declaracao/receberBeneficiario";
        } elseif ($proposta->getOrigem() == "Corretor PJ") {
            //$url = 'https://localhost/natal-pf/webservice/receber_respostas';
            $url =  GTS_CONFIG_ENV['url_corretor'] . "/declaracao/receberBeneficiarioPj";
        }

        $this->enviarProposta($propostaSerial, $url);
        return true;
    }

    public function naoComparecimento($array)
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
        $data = $array;
        $data_string = json_encode($data);
        //var_dump($data_string);
        $ch = curl_init($GTS_CONFIG_ENV['url_salesforce'] . '/services/apexrest/AgendamentosEmq');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Authorization: OAuth ' . $access_token,
            )
        );
        $result = curl_exec($ch);
        $json = json_decode($result, true);
        return $json;
    }

    public function fazerRequisicao($url, $array)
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

        $data = array("records" =>  $array);
        $data_string = json_encode($data);

        $ch = curl_init($GTS_CONFIG_ENV["url_salesforce"] . '/services/data/v34.0/composite/tree/' . $url . '/');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $access_token,
            )
        );

        $result = curl_exec($ch);
        $json = json_decode($result, true);

        return $json;
    }

    public function envioDsPortalMedico($proposta)
    {
        $batchService = new CurlBatchService();
        $beneficiarios = $proposta->getBeneficiarios();

        $beneficiariosSerial = [];
        $respostaSerial = [];

        foreach ($beneficiarios as $beneficiario) {
            foreach ($beneficiario->getQuestionsRespostas() as $resposta) {
                array_push($respostaSerial, [
                    'question'      => $resposta->getQuestion()->getSequence(),
                    'resposta'      => $resposta->getResposta(),
                    'tempo'         => $resposta->getTempo(),
                    'alternativa'   => $resposta->getAlternativa(),
                    'proposta'      => $proposta->getIdExterno(),
                    'beneficiario'  => $beneficiario->getIdExterno(),
                    'peso'          => $beneficiario->getPeso(),
                    'altura'        => $beneficiario->getAltura(),
                    'contrato_op_plano' => $beneficiario->getContratoOpPlano(),
                ]);
            }
        }


        $propostaSerial = [
            'idExterno' => $proposta->getIdExterno(),
            'idProposta' => $proposta->getIdSalesforce(),
            'origem' => $proposta->getOrigem(),
            'portal' => $proposta->getPortal(),
            'crm'    => $proposta->getOwnerMedico()->getCrm(),
            'beneficiarios' => $respostaSerial
        ];


        //$v =  $batchService->fazerRequisicao('Declaracao_de_saude__c', $propostaSerial);
        //die(var_dump($v));
        $this->enviarProposta($propostaSerial);

        return true;
    }

    public function deletarSalesBatch($arrayDelete)
    {

        $deleteArr = [];
        foreach ($arrayDelete as $arr) {
            if ($arr != "") {
                array_push($deleteArr, $arr);
            }
        }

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
        // $data_string = json_encode($arrayDelete);  

        $comma_separated = implode(",", $deleteArr);
        $comma_separated = str_replace(",,", ",", $comma_separated);

        $ch = curl_init($GTS_CONFIG_ENV["url_salesforce"] . '/services/data/v43.0/composite/sobjects?ids=' . $comma_separated);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $access_token,
            )
        );

        $result = curl_exec($ch);
    }
}
