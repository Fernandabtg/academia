<?php

namespace Services;

use DateTime;
use Doctrine\Common\Collections\ArrayCollection;

class Salesforce extends Base
{

    public $access_token;
    public $instance_url;
    public $crud;

    public function __construct()
    {
        parent::__construct();

        if (!isset(GTS_CONFIG_ENV['salesforce_client_id'])) {
            return;
        }

        $options = [
            'client_id' => GTS_CONFIG_ENV['salesforce_client_id'],
            'client_secret' => GTS_CONFIG_ENV['salesforce_client_secret'],
            'username' => GTS_CONFIG_ENV['salesforce_username'],
            'password' => GTS_CONFIG_ENV['salesforce_password'] . GTS_CONFIG_ENV['salesforce_security_token'],
            'grant_type' => 'password',
        ];


        $salesforce = new \bjsmasth\Salesforce\Authentication\PasswordAuthentication($options);

        if (GTS_CONFIG_ENV['type'] == 'development') {
            $salesforce->setEndpoint('https://test.salesforce.com/');
        }

        $salesforce->authenticate();

        $this->access_token = $salesforce->getAccessToken();
        $this->instance_url = $salesforce->getInstanceUrl();

        $this->crud = new \bjsmasth\Salesforce\CRUD();
    }


    public function execQuery($query)
    {

        $qr = $this->crud->query($query);

        if (isset($qr['totalSize'])) {
            $tamanho = $qr['totalSize'];
            if (isset($qr['records'])) {
                return ['tamanho' => $tamanho, 'records' => $qr['records']];
            } else {
                return ['tamanho' => $tamanho, 'records' => []];
            }
        } else {
            return null;
        }
    }
    public function dateUpdateObjeto($objeto)
    {
        if (isset($objeto) && $objeto != null) {
            $objeto->setDateUpdated(new DateTime());
        }
    }

    public function sendIntegrationResponse($data)
    {
        // die(var_dump(json_encode($data)));
        $url = "{$this->instance_url}/services/apexrest/integrationResponses";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: OAuth ' . $this->access_token, 'Content-Type: application/json'],
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);

        if ($response) {
            return json_decode($response, true);
        } else {
            return ["error", $response];
        }         

    }
}
