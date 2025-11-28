<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webservice extends CI_Controller {

    private $baseUrl   = "http://localhost:21465/api";
    private $wpp_session   = "NERDWHATS_AMERICA";
    private $secretKey = "THISISMYSECURETOKEN";
    private $wpp_token;
    private $authHeader;

    // ------- Função genérica para chamar APIs -------
    private function apiRequest($url, $method = 'GET', $headers = [], $data = null)
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            $headers[] = 'Content-Type: application/json';
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        $error    = curl_error($ch);

        curl_close($ch);

        if ($error) {
            return ["error" => $error];
        }

        return json_decode($response, true);
    }

    // ------- 1) GERAR TOKEN -------
    private function gerarToken()
    {
        $url = "{$this->baseUrl}/{$this->wpp_session}/{$this->secretKey}/generate-token";

        $res = $this->apiRequest($url, 'POST');

        if (!isset($res["token"])) {
            return false;
        }

        $this->wpp_token = $res["token"];
        $this->authHeader = [
            "Authorization: Bearer {$this->wpp_token}",
            "Sessionkey: {$this->wpp_session}"
        ];
        return true;
    }

    // ------- 2) INICIAR SESSÃO -------
    private function startSession()
    {
        $url = "{$this->baseUrl}/{$this->wpp_session}/start-session";

        $body = [
            "webhook" => "",
            "waitQrCode" => true,
            "proxy" => [
                "uri" => "",
                "username" => "",
                "password" => ""
            ]
        ];

        return $this->apiRequest($url, 'POST', $this->authHeader, $body);

    }
    private function statusSession()
    {
        $url = "{$this->baseUrl}/{$this->wpp_session}/check-connection-session";
    
        return $this->apiRequest($url, 'GET', $this->authHeader);
    }
    // ------- 3) ENVIAR MENSAGEM -------
    public function enviarMensagem($numero = "5511999999999", $mensagem = "Olá!")
    {
        // garante o token
        if (!$this->gerarToken()) {
            echo "Falha ao gerar token";
            return;
        }
    
        // Verifica se sessão realmente está conectada
       // verifica se sessão está conectada
        $status = $this->statusSession();

        if (!isset($status['message']) || strtoupper($status['message']) !== "CONNECTED") {
            echo "<h3>A sessão não está conectada!</h3>";
            echo "<pre>"; print_r($status); echo "</pre>";
            return;
        }
    
        // Agora pode enviar
        $url = "{$this->baseUrl}/{$this->wpp_session}/send-message";
    
        $body = [
            "phone"   => $numero,
            "message" => $mensagem
        ];
    
        $res = $this->apiRequest($url, 'POST', $this->authHeader, $body);
    
        echo "<pre>";
        print_r($res);
        echo "</pre>";
    }
    
    
}
