<?php

/*




NAO DELETAR



*/

error_reporting(E_ALL);
ini_set('display_errors', 1);

function throwNewException($message){
    throw new Exception($message);
}

function validarCamposObrigatoriosPorTipoDeUsuario($campo, $tipoDesejavelDeValidacao, $tipoACadastrar, $message){
    if($tipoDesejavelDeValidacao != $tipoACadastrar){
        return $campo;
    }
/*
    if($tipoDesejavelDeValidacao === 'D'){
        die(var_dump($campo));
    }
   */ 
    if(empty($campo)){
        throwNewException($message);
    }

    return $campo;
}


function addMask($mask, $string, $message = 'Quantidade de caracteres do campo inválida para aplicar mascara'){

    $string = str_replace(" ", "", $string);
    
    $length = preg_match_all('/#/', $mask);

    if($length != strlen($string)){
        throwNewException($message);
    }

	for($i = 0; $i < strlen($string); $i++){
		$mask[strpos($mask, "#")] = $string[$i];
	}

	return $mask;
}

$error_message = '';

try{
    if($_SERVER['REQUEST_METHOD'] == 'POST' && $xmlName = $_FILES['file']['tmp_name']){

        require 'vendor/autoload.php';

        $fullData = [];


        if($xlsx = SimpleXLSX::parse($xmlName)) {
            foreach($xlsx->rows() as $key => $row) {

                if($key == "0"){
                    continue;
                }

                $linha = ((int) $key) + 1;

                $name         = @$row[1] or throwNewException('Nome do beneficiário da linha '.$linha.' é obrigatório');

                $tipoBeneficiario = @$row[2];
                if(empty($tipoBeneficiario)){
                    continue;
                }

                if($tipoBeneficiario != 5 && $tipoBeneficiario != 6){
                    throwNewException('O tipo do titular beneficiário da linha '.$linha.' precisa ser 5 ou 6');
                }

                $idTitular = null;
                $tipoParentesco = null;

                if($tipoBeneficiario == "6"){
                    $idTitular      = (string) @$row[3] or throwNewException('Id do titular é na linha '.$linha.' é obrigatório');
                    $tipoParentesco     = (string) @$row[5] or throwNewException('Tipo de Parentesco na '.$linha.' é obrigatório');
                }

                $IdPlano            = (string) @$row[4] or throwNewException('Id do plano é na linha '.$linha.' é obrigatório');
                
                $cpf                = (string) @$row[6] or throwNewException('Cpf do beneficiário da linha '.$linha.' é obrigatório');
                $cpf                = str_pad($cpf, 11, "0", STR_PAD_LEFT);
                $cpf                = addMask('###.###.###-##', $cpf, 'CPF inválido');

                $rg                 = (string) @$row[7]   or throwNewException('Rg na linha '.$linha.' é obrigatório');
                $email              = (string) @$row[8];
                $celular            = (string) @$row[9]   or throwNewException('celular na linha '.$linha.' é obrigatório');
                $telefone           = (string) @$row[10];
                $sexo               = (string) @$row[11]  or throwNewException('Sexo do beneficiário da linha '.$linha.' é obrigatório');
                $estado_civil       = (string) @$row[12]  or throwNewException('Estado civil do beneficiário da linha '.$linha.' é obrigatório');
                $nome_da_mae        = (string) @$row[13]  or throwNewException('Nome da mãe do beneficiário da linha '.$linha.' é obrigatório');
                $nome_do_pai        = (string) @$row[14]  or throwNewException('Nome do pai do beneficiário da linha '.$linha.' é obrigatório');
                $nacionalidade      = (string) @$row[15]  or throwNewException('Nacionalidade do beneficiário da linha '.$linha.' é obrigatório');
                $estadoNascimento   = (string) @$row[16]  or throwNewException('Estado de nascimento do beneficiário da linha '.$linha.' é obrigatório');
                $naturalidade       = (string) @$row[17]  or throwNewException('Cidade de nascimento do beneficiário da linha '.$linha.' é obrigatório');
                $nascimento         = (string) @$row[18]  or throwNewException('Data de nascimento do beneficiário da linha '.$linha.' é obrigatório');
                $nascimento         = DateTime::createFromFormat('Y-m-d H:i:s', $nascimento);

                if(empty($nascimento)){
                    throwNewException('Data de nascimento do beneficiário da linha '.$linha.' está inválida, verifique se foi preenchida corretamente.');
                } else {
                    $nascimento         = DateTime::createFromFormat('d/m/Y H:i:s', $nascimento->format('d/m/Y').' 00:00:00');
                }

                $carteira_saude        = (string) @$row[19];
                $matricula             = (string) @$row[20];
                $profissao             = (string) @$row[21];
                $data_admissao         = (string) @$row[22];

                if($data_admissao != null && $data_admissao != ""){
                    $data_admissao         = DateTime::createFromFormat('Y-m-d H:i:s', $data_admissao);
                    if(empty($data_admissao)){
                        throwNewException('Data de data de admissao do beneficiário da linha '.$linha.' está inválida, verifique se foi preenchida corretamente.');
                    }
                    else {
                        $data_admissao         = DateTime::createFromFormat('d/m/Y H:i:s', $data_admissao->format('d/m/Y').' 00:00:00');
                    }
                }
                

                $cep                = (string) @$row[23] or throwNewException('CEP do beneficiário na linha '.$linha.' é obrigatório');
                $logradouro         = (string) @$row[24] or throwNewException('O logradouro do beneficiário na linha '.$linha.' é obrigatório');
                $cidade             = (string) @$row[25] or throwNewException('A cidade do endereço do beneficiário na linha '.$linha.' é obrigatório');
                $numero             = (string) @$row[26] or throwNewException('O número do endereço do beneficiário na linha '.$linha.' é obrigatório');
                $bairro             = (string) @$row[27] or throwNewException('O Bairro do endereço do beneficiário na linha '.$linha.' é obrigatório');
                $estado             = (string) @$row[28] or throwNewException('O Estado do endereço do beneficiário na linha '.$linha.' é obrigatório');
                $complemento        = (string) @$row[29];
                $tipo_logradouro    = (string) @$row[30];


                $CorresCep                = (string) @$row[31];
                $CorresLogradouro         = (string) @$row[32];
                $CorresCidade             = (string) @$row[33];
                $CorresNumero             = (string) @$row[34];
                $CorresBairro             = (string) @$row[35];
                $CorresEstado             = (string) @$row[36];
                $CorresComplemento        = (string) @$row[37];
                $CorresTipo_logradouro    = (string) @$row[38];

                $tipoCategoria            = (string) @$row[39];
                $orgaoEmissorRg           = (string) @$row[40] or throwNewException('Orgão emissor do RG na '.$linha.' é obrigatório');
                $dataEmissaoRg            = (string) @$row[41] or throwNewException('Data emissão do RG na '.$linha.' é obrigatório');


                if($dataEmissaoRg != null && $dataEmissaoRg != ""){
                    $dataEmissaoRg         = DateTime::createFromFormat('Y-m-d H:i:s', $dataEmissaoRg);
                    if(empty($dataEmissaoRg)){
                        throwNewException('Data de data de admissao do beneficiário da linha '.$linha.' está inválida, verifique se foi preenchida corretamente.');
                    }
                    else {
                        $dataEmissaoRg         = DateTime::createFromFormat('d/m/Y H:i:s', $dataEmissaoRg->format('d/m/Y').' 00:00:00');
                    }
                }

                $numeroPis                = (string) @$row[42] or throwNewException('Número do Pis do beneficiário na '.$linha.' é obrigatório');
                $numeroNascido            = (string) @$row[43] or throwNewException('Declaração nascido vivo na '.$linha.' é obrigatório');
                $salario                  = (string) @$row[44];

                
                $arrayOfData =  [
                    'idTitular'               => $idTitular,
                    'tipoParentesco'          => $tipoParentesco,
                    'linha'                   => $linha,
                    'name'                    => $name,
                    'tipoBeneficiario'        => $tipoBeneficiario,
                    'IdPlano'                 => $IdPlano,
                    'cpf'                     => $cpf,
                    'rg'                      => $rg,
                    'email'                   => $email,
                    'celular'                 => $celular,
                    'telefone'                => $telefone,
                    'sexo'                    => $sexo,
                    'estado_civil'            => $estado_civil,
                    'nome_da_mae'             => $nome_da_mae,
                    'nome_do_pai'             => $nome_do_pai,
                    'nacionalidade'           => $nacionalidade,
                    'estadoNascimento'        => $estadoNascimento,
                    'naturalidade'            => $naturalidade,
                    'nascimento'              => $nascimento,
                    'carteira_saude'          => $carteira_saude,
                    'matricula'               => $matricula,
                    'profissao'               => $profissao,
                    'data_admissao'           => $data_admissao,
                    'cep'                     => $cep,
                    'logradouro'              => $logradouro,
                    'cidade'                  => $cidade,
                    'numero'                  => $numero,
                    'bairro'                  => $bairro,
                    'estado'                  => $estado,
                    'complemento'             => $complemento,
                    'tipo_logradouro'         => $tipo_logradouro,
                    'CorresCep'               => $CorresCep,
                    'CorresLogradouro'        => $CorresLogradouro,
                    'CorresCidade'            => $CorresCidade,
                    'CorresNumero'            => $CorresNumero,
                    'CorresBairro'            => $CorresBairro,
                    'CorresEstado'            => $CorresEstado,
                    'CorresComplemento'       => $CorresComplemento,
                    'CorresTipo_logradouro'   => $CorresTipo_logradouro,
                    'tipoCategoria'           => $tipoCategoria, 
                    'orgaoEmissorRg'          => $orgaoEmissorRg,
                    'dataEmissaoRg'           => $dataEmissaoRg,
                    'numeroPis'               => $numeroPis, 
                    'numeroNascido'           => $numeroNascido,
                    'salario'                 => $salario,
                ];
			    
                if(@$row[45]){
                    continue;
                }

                continue;
            }
        } else {
            echo SimpleXLSX::parseError();
        }

        highlight_string("<?php\n\$data =\n" .var_export($fullData, true). ";\n?>" );

        die();
    }
} catch(Exception $e) {
    $error_message = $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <form action="test.php" enctype="multipart/form-data" method="post">
        <?php echo $error_message.'<br/>'; ?>
        <input type="file" name="file" />
        <input type="submit" />
    </form>
</body>
</html>
