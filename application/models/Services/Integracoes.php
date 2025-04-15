<?php

namespace Services;

class Integracoes extends Base
{

    public $token = null;
    // public $url   = GTS_CONFIG_ENV['url_crm_api'];

    public function __construct()
    {
        parent::__construct();
        $hoje = date("d/m/Y");
        $this->token = $this->getToken();
        return;
    }

    public function getToken()
    {
        $url = 'https://auth-dev-hconnect.gruposantajoana.com.br/gerartoken';


        $data = [
            'client_id' => GTS_CONFIG_ENV['user_integration'],
            'client_secret' => GTS_CONFIG_ENV['secret_integration'],
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data)
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        if ($response) {
            $tokenData = json_decode($response, true);
            $token = $tokenData['Token'];
            return $token;
        } else {
            echo "Erro ao obter o token. - " . $response;
            die();
        }

    }

    public function getPaciente($campo)
    {
        if (strlen($campo) === 11 && ctype_digit($campo)) {
            $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/paciente';

            $data = [
                'Documento' => $campo
            ];

        } elseif (strlen($campo) < 11 && preg_match('/[a-zA-Z]/', $campo)) {
            $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/paciente';

            $data = [
                'Documento' => $campo
            ];

        } else {
            $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/consultarnomepaciente';

            $data = [
                'NomePaciente' => $campo
            ];
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            //BearerAuth token
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_CUSTOMREQUEST => 'POST'
        ]);

        $response = curl_exec($ch);

        if ($response) {

            $resultData = json_decode($response, true);
            
            if (isset($resultData['Paciente'][0])) {
                $pacienteData = $resultData['Paciente'][0];
                
                $dados = [
                    'typeProvider' => 'Paciente',
					'cpf' => $pacienteData['NR_CPF'] ? $pacienteData['NR_CPF'] : $pacienteData['NR_DOCUMENTO_ESTRANGEIRO'],
					'passaporte' => $pacienteData['NR_DOCUMENTO_ESTRANGEIRO'],
					'name' => $pacienteData['NM_PACIENTE'],
					'socialName' => $pacienteData['SN_UTILIZA_NOME_SOCIAL'] == 'S' ? $pacienteData['NOME_SOCIAL'] : '',
					'email' => $pacienteData['EMAIL'],
                    'emailConsent' => $pacienteData['SN_RECEBE_CONTATO'] == 'S' ? true : false,
					'birthDate' => $pacienteData['DT_NASCIMENTO'],
					'sex' => $pacienteData['TP_SEXO'] == 'M' ? 'Masculino' : 'Feminino',
					'gender' => "CISGÊNERO",	
					'areaCode' => isset($pacienteData['NR_DDD_CELULAR']) ? $pacienteData['NR_DDD_CELULAR'] : '',
					'mobilePhone' => isset($pacienteData['NR_CELULAR']) ? $pacienteData['NR_CELULAR'] : '',
				];

                return $dados;
            } else {
                return false;
            }
        } else {
            return ["error", $response];
        }
    }

    public function consultarElegibilidade($CdConvenio, $NumCarteirinha, $ValidadeCarteirinha)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/consultaelegibilidade';

        $data = [
            'CdConvenio' => $CdConvenio,
            'NumCarteirinha' => $NumCarteirinha,
            'ValidadeCarteirinha' => $ValidadeCarteirinha
        ];

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);

        return $response;
            
    }

    public function salvarPacienteMV($data)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/gravapacientemv';        

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);
    
        $response = curl_exec($ch);

        return $response;
    
    }

    public function consultarPrestadorMv($nome)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/consultanomeprestador';

        $data = [
            'NomePrestador' => $nome
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);
    
        $response = curl_exec($ch);

        if ($response) {

            $resultData = json_decode($response, true);
            
            if (isset($resultData['Prestador'])) {
                return $resultData;
            } else {
                   return false;
            }
        } else {
            return ["error", $response];
        }
    }

    public function consultaValoresParticular()
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/consultavaloresparticular';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode(["Data" => date('Y-m-d')]),
        ]); 

        $response = curl_exec($ch);

        if ($response) {
            return json_decode($response, true);
        } else {
            return ["error", $response];
        }

    }

    public function consultarHorarios($data)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/consultarhorarios';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);

        if ($response) {
            return json_decode($response, true);
        } else {
            return ["error", $response];
        }

    }

    public function gravaAgendamento($data)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/gravaagendamento';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);

        if ($response) {
            return json_decode($response, true);
        } else {
            return ["error", $response];
        }

    }

    public function gravaEncaixeAgendamento($data)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/gravaencaixeagendamento';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);

        if ($response) {
            return json_decode($response, true);
        } else {
            return ["error", $response];
        }
    }

    public function consultaAgendaMedica($data)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/consultaagendamedica';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);

        if ($response) {
            return json_decode($response, true);
        } else {
            return ["error", $response];
        }
    }

    public function transfereAgendamento($data)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/transfereagendamento';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);

        if ($response) {
            return json_decode($response, true);
        } else {
            return ["error", $response];
        }

    }

    public function cancelarAgendamento($data)
    {
        $url = 'https://agendamento-dev-hconnect.gruposantajoana.com.br/cancelaragendamento';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'],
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
