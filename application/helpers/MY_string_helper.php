<?php

function from_camel_case($input) {

	preg_match_all('!([A-Z][A-Z0-9]*(?=$|[A-Z][a-z0-9])|[A-Za-z][a-z0-9]+)!', $input, $matches);
	$ret = $matches[0];

	foreach ($ret as &$match) {
		$match = $match == strtoupper($match) ? strtolower($match) : lcfirst($match);
	}

	return implode('_', $ret);
}

function melhoriaMsgErrorSales($msg){

    $resposta = explode('[{"message":', $msg);
    if(isset($resposta[1]) && $resposta[1] != null){
        $respostaLimpa = explode(',"errorCode"', $resposta[1]);
        if(isset($respostaLimpa[1]) && $respostaLimpa[1] != null){
            return $respostaLimpa[0];
        }
        return $resposta[1];
    }
    return $msg;
}


function getRetryInput($index){

    
    $CI = & get_instance();

	if(isset($CI->data['retry']) && isset($CI->data['retry'][$index]) && !empty($CI->data['retry'][$index]) ){
		return ' value="'.$CI->data['retry'][$index].'" ';
	}

	return "";
}

function dd($obj){
    highlight_string("<?php\n\$data =\n" .var_export($obj, true). ";\n?>" );
    die();
}


function validaDataNascimento($data_nascimento){

    $hoje = date("d/m/Y");

    $partes = explode("/", $data_nascimento);

    if(!isset($partes[0]) || !isset($partes[1]) || !isset($partes[2])){
        throw new Exception('Data de nascimento ['.$data_nascimento.'] inválida.');
    }

    $d = $partes[0];
    $m = $partes[1];
    $y = $partes[2];

    $res = checkdate($m,$d,$y);

    $dt_local = DateTime::createFromFormat('d/m/Y', $hoje);
    $dt_nasci = DateTime::createFromFormat('d/m/Y', $data_nascimento);


    if ($res != 1){
        throw new Exception('Data de nascimento ['.$data_nascimento.'] inválido.');
    }

    if ($y < 1910) {
        throw new Exception('Ano de nascimento ['.$data_nascimento.'] inválido, necessário ser anos posteriores a 1910');
    }


    if($dt_local < $dt_nasci){
        throw new Exception('Não pode ser enviada datas futuras. ['.$data_nascimento.']');
    }


    return $dt_nasci;
}

function calculaIdade($nascimento){

    list($dia, $mes, $ano) = explode('/', $nascimento);
    $hoje = mktime(0, 0, 0, date('m'), date('d'), date('Y'));
    $nascimentoTest = mktime( 0, 0, 0, $mes, $dia, $ano);
    $idade = floor((((($hoje - $nascimentoTest) / 60) / 60) / 24) / 365.25);

    return $idade;
}

function getFaixaString($totalVidas){

    if( $totalVidas >= 2 && $totalVidas <= 29){
        return "2 a 29 vidas";
    }
    if( $totalVidas >= 30 && $totalVidas <= 60 ){
        return  "30 a 60 vidas";
    }
    if( $totalVidas >= 61 && $totalVidas <= 99 ){
        return  "61 a 99 vidas";
    }
    if ($totalVidas >= 100) {
        return "Acima de 100 vidas";
    }

}

function validaNome($nome){
    /*
    if(str_word_count($nome) < 2){
        throw new Exception('Nome ['.$nome.'] inválido, deve conter no minimo 2 nomes. Ex: Maria Andrade.');
    }
*/
    if(preg_match('/\\d/', $nome) > 0){
        throw new Exception('Nome ['.$nome.'] inválido, não pode conter números.');
    }

    if (preg_match('/[$\%&*()}{@#?><>,|=_+¬-]/', $nome, $matches))
    {
        throw new Exception('Nome ['.$nome.'] inválido, não pode conter caracteres especiais.');
    }

    $nome = ltrim($nome);
    $nome = rtrim($nome);

    //$nome = mb_strtoupper($nome);
/*
    foreach(range('A', 'Z') as $letra) {
        if(strstr($nome," ".$letra.' ') || strstr($nome," ".$letra.'.') || strstr($nome," ".$letra.',')){
            throw new Exception('Nome ['.$nome.'] inválido, não pode haver abreviações.');
        }
    }*/

    $nome = trim(mb_strtolower($nome));
    /*
    $exploded = explode(" ", $nome);

    foreach ($exploded as $value) {
        if(strlen($value) == 1){

            throw new Exception('Nome ['.$nome.'] inválido, não pode haver abreviações.');
        }
    }
    */

    if(strlen($nome) > 70 || strlen($nome) < 3){
        throw new Exception('Nome ['.$nome.'] inválido, o tamanho do nome deve ter entre 3 á 70 caracteres.');
    }


    return ucwords($nome);
}

function diaVencimento($dia)
{
    if ($dia == 1) {
        return '1 (Um)';
    } else if ($dia == 2) {
        return '2 (dois)';
    } else if ($dia == 3) {
        return '3 (três)';
    } else if ($dia == 4) {
        return '4 (quatro)';
    } else if ($dia == 5) {
        return '5 (Cinco)';
    } else if ($dia == 6) {
        return '6 (seis) ';
    }else if ($dia == 7) {
        return '7 (sete)';
    } else if ($dia == 8) {
        return '8 (oito) ';
    } else if ($dia == 9) {
        return '9 (nove)';
    } else if ($dia == 10) {
        return '10 (Dez)';
    } else if ($dia == 11) {
        return '11 (onze)';
    } else if ($dia == 12) {
        return '12 (doze) ';
    }else if ($dia == 13) {
        return '13 (treze)';
    } else if ($dia == 14) {
        return '14 (catorze)';
    } else if ($dia == 15) {
        return '15 (Quinze)';
    } else if ($dia == 16) {
        return '16 (dezesseis)';
    } else if ($dia == 17) {
        return '17 (dezessete)';
    } else if ($dia == 18) {
        return '18 (dezoito)';
    }else if ($dia == 19){
        return '19 (dezenove)';
    } else if ($dia == 20) {
        return '20 (Vinte)';
    } else if ($dia == 21) {
        return '21 (vinte e um)';
    } else if ($dia == 22) {
        return '22 (vinte e dois)';
    } else if ($dia == 23) {
        return '23 (vinte e três)';
    } else if ($dia == 24) {
        return '24 (vinte e quatro)';
    }else if ($dia == 25) {
        return '25 (Vinte e cinco)';
    } else if ($dia == 26) {
        return '26 (vinte e seis)';
    } else if ($dia == 27) {
        return '27 (vinte e sete)';
    } else if ($dia == 28) {
        return '28 (vinte e oito)';
    } else if ($dia == 29) {
        return '29 (vinte e nove)';
    } else if ($dia == 30) {
        return '30 (Trinta)';
    } else if ($dia == 31) {
        return '31 (trinta e um)';
    }
    
}

function isNomeValido($nome = null){
        
        
        $TOKENS_INICIAIS_VALIDOS = ["D", "I", "O", "U", "Y"];
        $TOKENS_FINAIS_VALIDOS = ["I", "O", "U", "Y"];
        $TOKENS_INTERMEDIARIOS_VALIDOS = ["E", "Y"];
      
        if ($nome == '' || !$nome) {
            return false;
        }

        $nome = preg_replace('/[\\s]{2,}/'," ",$nome);
        $nome = preg_replace('/[^a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ \']*/','',$nome);
        $nome = trim(strtoupper($nome));

        $fullName = [];
        $tokens = explode(' ',  $nome);
     

        if (count($tokens) <= 1) {
        return false;
        }
        for ($i = 0; $i < count($tokens); $i++) {
            $tokens[$i] = trim(strtoupper($tokens[$i]));
        }
        for ($i = 0; $i < count($tokens); $i++){
            if (strlen($tokens[$i]) == 1) {
                 if ((($i == 0) && binarySearch($TOKENS_INICIAIS_VALIDOS, $tokens[$i]) == false)){
                    return false;
                 }else if ((($i == count($tokens) - 1) && binarySearch($TOKENS_FINAIS_VALIDOS, $tokens[$i]) == false)){
                     return false;
                 }else if ((($i == 1) || (($i > 1 && $i < count($tokens) - 1) &&!((binarySearch($TOKENS_INTERMEDIARIOS_VALIDOS, $tokens[$i]) != false))))){
                     return false;
                 }                
            }
        $tokenValido = isTokenValido($tokens[$i]);
        // die(var_dump($tokenValido));
            
        if(!$tokenValido) {
        return false;
        }
        array_push($fullName,($tokens[$i]));
        }
        return true;
        
    }


function isTokenValido($token = null)
{   
    $PATTERNS_CARACTERES_VALIDOS=['/[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]*/' , '/[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]+\'{1}[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]+/'];
    $PATTERN_REPETICAO_3_PRIMEIROS_CARACTERES='/(A{3}|B{3}|C{3}|D{3}|E{3}|F{3}|G{3}|H{3}|I{3}|J{3}|K{3}|L{3}|M{3}|Ã{2}|Á{2}|À{2}|Â{2}|Ä{2}|É{2}|È{2}|Ê{2}|Ë{2}|Í{2}|Ó{2}|Õ{2}|Ô{2}|Ö{2}|Ü{2}|Ñ{2}|Ç{2}"."|N{3}|O{3}|P{3}|Q{3}|R{3}|S{3}|T{3}|U{3}|V{3}|X{3}|W{3}|Y{3}|\'{2}|"."Z{3})([\\x00-\\x7F]*)/';

        if($token === null){
            return null;
        }

        preg_match_all($PATTERNS_CARACTERES_VALIDOS[0], $token, $matchesPattern1);
        preg_match_all($PATTERNS_CARACTERES_VALIDOS[1], $token, $matchesPattern2);
        // die(var_dump(( $matchesPattern1[0])[0] ));

    if ( ( $matchesPattern1[0] != null && strlen(($matchesPattern1[0])[0])) > 0 ||( $matchesPattern2[0] != null && strlen((($matchesPattern1[0])[0])) > 0) ){
       
        preg_match_all($PATTERN_REPETICAO_3_PRIMEIROS_CARACTERES, $token, $matches3Primeiros);

        if ($matches3Primeiros[0] != null && strlen(($matches3Primeiros[0])[0]) > 0) {
        return null;
        }

    } else {
        return null;
    }

    return true;

}
    
function binarySearch(Array $arr, $x)
    { 
        // check for empty array 
    if (count($arr) === 0) return false; 
    $low = 0; 
    $high = count($arr) - 1; 
      
    while ($low <= $high) { 
          
        // compute middle index 
        $mid = floor(($low + $high) / 2); 
   
        // element found at mid 
        if($arr[$mid] == $x) { 
            return true; 
        } 
  
        if ($x < $arr[$mid]) { 
            // search the left side of the array 
            $high = $mid -1; 
        } 
        else { 
            // search the right side of the array 
            $low = $mid + 1; 
        } 
    } 
      
    // If we reach here element x doesnt exist 
    return false; 


        
    }



function validaEmail($email){
    if (preg_match(
    '/^[^0-9][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[@][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,4}$/',
    $email)) {
        return $email;
    } else {
        throw new Exception('Email inválido. ');
    }
}


function validaArquivo($nomeArquivo, $tamanhoMaximo, $extensoesPermitidas = [], $nomeDoArquivoParaUsuario = ''){

    $filename = $_FILES[$nomeArquivo]['name'];
    $tamanho  = $_FILES[$nomeArquivo]['size'];

    if($tamanho > $tamanhoMaximo){
        throw new Exception('Tamanho do arquivo não suportado  '.$nomeDoArquivoParaUsuario.' . O tamanho máximo é de: 2MB');
    }

    $extension = pathinfo($_FILES[$nomeArquivo]['name'], PATHINFO_EXTENSION);
    $extension = strtolower($extension);

    if(!in_array($extension, $extensoesPermitidas)){
        throw new Exception('Formato do arquivo '.$nomeDoArquivoParaUsuario.' inválido, deve ser enviados arquivos PDF|JPG|PNG|JPEG');
    }

}



function getRetryTextArea($index){
	$CI = & get_instance();

	if(isset($CI->data['retry']) && isset($CI->data['retry'][$index]) && !empty($CI->data['retry'][$index]) ){
		return $CI->data['retry'][$index];
	}

	return "";
}

function getRetrySelect($index){
	$CI = & get_instance();

	// if(isset($CI->data['retry']) && isset($CI->data['retry'][$index]) && !empty($CI->data['retry'][$index]) ){
	// 	return ' value="'.$CI->data['retry'][$index].'" ';
	// }

	return "";
}


function getDaysOfWeek()
{
	return array('Domingo', 'Segunda-Feira', 'Terça-Feira', 'Quarta-Feira','Quinta-Feira','Sexta-Feira', 'Sábado');
}

function getRetryCheckBox($index, $currentValue){
	return "";
}

function money($number){
	return number_format($number, 2, ',', '.');
}


function checkIfNumber($string){
	return $string != null && !empty($string) && is_numeric($string);
}

function getTabelaImc($imc){

    if($imc < 17){ return 'Muito abaixo do peso'; }
    if($imc >= 17 && $imc <= 18.49){ return 'Abaixo do peso'; }
    if($imc >= 18.5 &&  $imc <= 24.99){ return 'Peso normal'; }
    if($imc >= 25   &&  $imc <= 29.99){ return 'Acima do peso'; }
    if($imc >= 30   &&  $imc <= 34.99){ return 'Obesidade I'; }
    if($imc >= 35   &&  $imc <= 39.99){ return 'Obesidade II (severa)'; }
    if($imc >= 40){ return 'Obesidade III (mórbida)'; }
}


function toNumber($string){
	$output = preg_replace( '/[^0-9]/', '', $string);

	return $output;
}

function toDateTime($format, $string){
	$date = DateTime::createFromFormat($format, $string);

	if($date != null)
		return $date;

	throw new Exception("Data invalida");
}

function checkNumberLength($string, $length){
	$number = toNumber($string);

	return strlen($number) == $length;
}

function addMask($mask, $string){

	$string = str_replace(" ", "", $string);

	for($i = 0; $i < strlen($string); $i++){
		$mask[strpos($mask, "#")] = $string[$i];
	}

	return $mask;
}


function validaCPF($cpf = null) {
    
    // Verifica se um número foi informado
    if(empty($cpf)) {
        return false;
    }

    // Elimina possivel mascara
    $cpf = preg_replace('[^0-9]', '', $cpf);
    $cpf = str_pad($cpf, 11, '0', STR_PAD_LEFT);
   
    // Verifica se o numero de digitos informados é igual a 11
    if (strlen($cpf) != 11) {
        //die(var_dump($cpf, "teste"));
        return false;
    }


    // Verifica se nenhuma das sequências invalidas abaixo
    // foi digitada. Caso afirmativo, retorna falso
    else if ($cpf == '00000000000' ||
        $cpf == '11111111111' ||
        $cpf == '22222222222' ||
        $cpf == '33333333333' ||
        $cpf == '44444444444' ||
        $cpf == '55555555555' ||
        $cpf == '66666666666' ||
        $cpf == '77777777777' ||
        $cpf == '88888888888' ||
        $cpf == '99999999999') {
        return false;
     // Calcula os digitos verificadores para verificar se o
     // CPF é válido
     } else {

        for ($t = 9; $t < 11; $t++) {

            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }

        return true;
    }
}


function validaCNPJ($cnpj)
{
	$cnpj = preg_replace('/[^0-9]/', '', (string) $cnpj);
	// Valida tamanho
	if (strlen($cnpj) != 14)
		return false;
	// Valida primeiro dígito verificador
	for ($i = 0, $j = 5, $soma = 0; $i < 12; $i++)
	{
		$soma += $cnpj[$i] * $j;
		$j = ($j == 2) ? 9 : $j - 1;
	}
	$resto = $soma % 11;
	if ($cnpj[12] != ($resto < 2 ? 0 : 11 - $resto))
		return false;
	// Valida segundo dígito verificador
	for ($i = 0, $j = 6, $soma = 0; $i < 13; $i++)
	{
		$soma += $cnpj[$i] * $j;
		$j = ($j == 2) ? 9 : $j - 1;
	}
	$resto = $soma % 11;
	return $cnpj[13] == ($resto < 2 ? 0 : 11 - $resto);
}


function translate($index)
{
	$lang = [];
	$lang['Su']			= 'Do';
	$lang['Mo'] 		= 'Se';
	$lang['Tu'] 		= 'Te';
	$lang['We'] 		= 'Qa';
	$lang['Th'] 		= 'Qi';
	$lang['Fr'] 		= 'Se';
	$lang['Sa'] 		= 'Sa';
	$lang['Sun'] 		= 'Dom';
	$lang['Mon'] 		= 'Seg';
	$lang['Tue'] 		= 'Ter';
	$lang['Wed'] 		= 'Qua';
	$lang['Thu'] 		= 'Qui';
	$lang['Fri'] 		= 'Sex';
	$lang['Sat'] 		= 'Sab';
	$lang['Sunday']		= 'Domingo';
	$lang['Monday']		= 'Segunda';
	$lang['Tuesday']	= 'Terça';
	$lang['Wednesday']	= 'Quarta';
	$lang['Thursday']	= 'Quinta';
	$lang['Friday']		= 'Sexta';
	$lang['Saturday']	= 'Sábado';
	$lang['Jan'] 		= 'Jan';
	$lang['Feb'] 		= 'Fev';
	$lang['Mar'] 		= 'Mar';
	$lang['Apr'] 		= 'Abr';
	$lang['May'] 		= 'Mai';
	$lang['Jun'] 		= 'Jun';
	$lang['Jul'] 		= 'Jul';
	$lang['Aug'] 		= 'Ago';
	$lang['Sep'] 		= 'Set';
	$lang['Oct'] 		= 'Out';
	$lang['Nov'] 		= 'Nov';
	$lang['Dec'] 		= 'Dez';
	$lang['January'] 	= 'Janeiro';
	$lang['February'] 	= 'Fevereiro';
	$lang['March'] 		= 'Março';
	$lang['April']		= 'Abril';
	$lang['Mayl'] 		= 'Maio';
	$lang['June'] 		= 'Junho';
	$lang['July'] 		= 'Julho';
	$lang['August']		= 'Agosto';
	$lang['September']	= 'Setembro';
	$lang['October'] 	= 'Outubro';
	$lang['November']	= 'Novembro';
	$lang['December'] 	= 'Dezembro';

	$lang['Redes Sociais'] = 'Redes Sociais';
	$lang['Sem mudança de background-image no hover'] = 'Sem mudança de background-image no hover';
	$lang['Com mudança de background-image no hover'] = 'Com mudança de background-image no hover';

	$lang['Estrutura'] = 'Estrutura';
	$lang['Plugins']   = 'Plugins';

	$lang['Pesquisar'] = 'Pesquisar';

	$lang['Erro 404'] = 'Erro 404';
	$lang['Erro 401'] = 'Erro 401';
	$lang['Erro 500'] = 'Erro 500';
	$lang['Erro 503'] = 'Erro 503';
	$lang['Página Inicial'] = 'Página Inicial';
	$lang['Página não encontrada'] = 'Página não encontrada';
	$lang['Erro interno no servidor'] = 'Erro interno no servidor';
	$lang['Não autorizado'] = 'Não autorizado';
	$lang['Site em manutenção'] = 'Site em manutenção';
	$lang['O serviço está temporariamente indisponível, estamos fazendo uma manutenção. Por favor tente novamente mais tarde.'] = 'O serviço está temporariamente indisponível, estamos fazendo uma manutenção. Por favor tente novamente mais tarde.';
	$lang['Desculpe, mas a página que você procura não foi encontrada!'] = 'Desculpe, mas a página que você procura não foi encontrada!';
	$lang['Desculpe, ocorreu algo errado no servidor!'] = 'Desculpe, ocorreu algo errado no servidor!';
	$lang['Desculpe, você não esta autorizado a este acesso.'] = 'Desculpe, você não esta autorizado a este acesso.';

	$lang['Português'] = 'Português';
	$lang['Inglês']    = 'Inglês';
	$lang['Espanhol']  = 'Espanhol';



	// ROUTES
	$lang['contact']   = 'contato';
	$lang['about']   = 'sobre';


	// PAGES
	$lang['contact_page']   = 'Contato';
	$lang['about_page']   = 'Sobre';


	return isset($lang[$index]) ? $lang[$index] : '';
}




function tofloat($num) {
    $dotPos = strrpos($num, '.');
    $commaPos = strrpos($num, ',');
    $sep = (($dotPos > $commaPos) && $dotPos) ? $dotPos :
        ((($commaPos > $dotPos) && $commaPos) ? $commaPos : false);

    if (!$sep) {
        return floatval(preg_replace("/[^0-9]/", "", $num));
    }

    return floatval(
        preg_replace("/[^0-9]/", "", substr($num, 0, $sep)) . '.' .
        preg_replace("/[^0-9]/", "", substr($num, $sep+1, strlen($num)))
    );
}



if(!function_exists('searchPagseguroErrorCode')){
    function searchPagseguroErrorCode($code = ''){
        if(empty($code))
            return '';

        $array = [
            '11001' => "[PAG_SEGURO] Email do destinatário é obrigatório.",
            '11002' => "[PAG_SEGURO] Email do destinatário está com o tamanho inválido, acrescente/remova caracteres.",
            '11003' => "[PAG_SEGURO] Email do destinatário: Valor inválido.",
            '11004' => "[PAG_SEGURO] Tipo de Moeda é obrigatório.",
            '11005' => "[PAG_SEGURO] Tipo de Moeda: Valor inválido",
            '11006' => "[PAG_SEGURO] URL de redirecionamento está com o tamanho inválido, acrescente/remova caracteres.",
            '11007' => "[PAG_SEGURO] URL de redirecionamento: Valor inválido",
            '11008' => "[PAG_SEGURO] ID de Referência da compra está com o tamanho inválido, acrescente/remova caracteres.",
            '11009' => "[PAG_SEGURO] Email do comprador está com o tamanho inválido, acrescente/remova caracteres.",
            '11010' => "[PAG_SEGURO] Email do comprador: Valor inválido",
            '11011' => "[PAG_SEGURO] Nome do comprador está com o tamanho inválido, acrescente/remova caracteres, duas palavras no mínimo.",
            '11012' => "[PAG_SEGURO] Nome do comprador: Valor inválido. Preencha seu nome completo.",
            '11013' => "[PAG_SEGURO] DDD do telefone do comprador: Valor inválido",
            '11014' => "[PAG_SEGURO] Telefone do comprador: Valor inválido",
            '11015' => "[PAG_SEGURO] Tipo de entrega é obrigatório.",
            '11016' => "[PAG_SEGURO] Tipo de entrega: tipo inválido",
            '11017' => "[PAG_SEGURO] Código postal de entrega: Valor inválido",
            '11018' => "[PAG_SEGURO] Endereço [Rua] está com o tamanho inválido, acrescente/remova caracteres.",
            '11019' => "[PAG_SEGURO] Endereço [Número] está com o tamanho inválido, acrescente/remova caracteres.",
            '11020' => "[PAG_SEGURO] Endereço [Complemento] está com o tamanho inválido, acrescente/remova caracteres.",
            '11021' => "[PAG_SEGURO] Endereço [Bairro] está com o tamanho inválido, acrescente/remova caracteres.",
            '11022' => "[PAG_SEGURO] Endereço [Cidade] está com o tamanho inválido, acrescente/remova caracteres.",
            '11023' => "[PAG_SEGURO] Endereço [Estado]: Valor inválido, (e. g. 'SP')",
            '11024' => "[PAG_SEGURO] Quantidade de items de compra inválido.",
            '11025' => "[PAG_SEGURO] Item [Id] é obrigatório.",
            '11026' => "[PAG_SEGURO] Item [quantidade] é obrigatório.",
            '11027' => "[PAG_SEGURO] Item [quantidade] fora de alcance",
            '11028' => "[PAG_SEGURO] Item [Valor] é obrigatório. (e.g. '12.00')",
            '11029' => "[PAG_SEGURO] Item [Valor] Padrão inválido. Mantenha o padrão: \d+.\d\{2\}",
            '11030' => "[PAG_SEGURO] Item [Valor] fora de alcance",
            '11031' => "[PAG_SEGURO] Item [Custo de Frete] Padrão inválido. Mantenha o padrão: \d+.\d\{2\}",
            '11032' => "[PAG_SEGURO] Item [Custo de Frete] fora de alcance",
            '11033' => "[PAG_SEGURO] Item [Descrição] é obrigatório.",
            '11034' => "[PAG_SEGURO] Item [Descrição] está com o tamanho inválido, acrescente/remova caracteres.",
            '11035' => "[PAG_SEGURO] Item [Peso]: Valor inválido",
            '11036' => "[PAG_SEGURO] Extra [Valor] Padrão inválido. Mantenha o padrão: -?\d+.\d\{2\}",
            '11037' => "[PAG_SEGURO] Extra [Valor] fora de alcance",
            '11038' => "[PAG_SEGURO] Receptor inválido para checkout, verifique o estado da conta do receptor.",
            '11039' => "[PAG_SEGURO] XML de solicitação mal formada.",
            '11040' => "[PAG_SEGURO] maxAge Padrão inválido. Mantenha o padrão: \d+",
            '11041' => "[PAG_SEGURO] maxAge fora de alcance",
            '11042' => "[PAG_SEGURO] maxUses Padrão inválido. Mantenha o padrão: \d+",
            '11043' => "[PAG_SEGURO] maxUses fora de alcance.",
            '11044' => "[PAG_SEGURO] Data de início é obrigatório.",
            '11045' => "[PAG_SEGURO] Data de início Deve ser inferior ao limite permitido.",
            '11046' => "[PAG_SEGURO] Data de início Não deve ter mais de 6 meses.",
            '11047' => "[PAG_SEGURO] Data de início Deve ser menor ou igual Data final.",
            '11048' => "[PAG_SEGURO] O intervalo de pesquisa deve ser inferior ou igual a 30 dias.",
            '11049' => "[PAG_SEGURO] Data final Deve ser inferior ao limite permitido.",
            '11050' => "[PAG_SEGURO] Data de início formato inválido, use o formato: 'yyyy-MM-ddTHH:mm' (eg.2010-01-27T17:25).",
            '11051' => "[PAG_SEGURO] Data final formato inválido, use o formato: 'yyyy-MM-ddTHH:mm' (eg. 2010-01-27T17:25).",
            '11052' => "[PAG_SEGURO] page: Valor inválido.",
            '11053' => "[PAG_SEGURO] maxPageResults: Valor inválido (must be between 1 and 1000).",
            '11150' => "[PAG_SEGURO] Configuração de quantidade de parcelas indisponivel",
            '11157' => "[PAG_SEGURO] CPF do comprador: Valor inválido",
            '17022' => '[PAG_SEGURO] Sua assinatura não está ATIVA para você fazer o cancelamento da recorrência, aguarde sua assinatura ser ativada para repetir esse processo.',
            '10000' => '[PAGSEGURO] Bandeira do cartão crédito inválida',
            '10001' => '[PAGSEGURO] Comprimento do número do cartão inválido',
            '10002' => '[PAGSEGURO] Formato da data do cartão inválido',
            '10003' => '[PAGSEGURO] Campo de segurança do cartão inválido',
            '10004' => '[PAGSEGURO] CVV é obrigatória',
            '10006' => '[PAGSEGURO] Campo de segurança com tamanho inválido',
            '53004' => '[PAGSEGURO] Quantidade de itens inválida',
            '53005' => '[PAGSEGURO] moeda é necessária',
            '53006' => '[PAGSEGURO] moeda valor inválido',
            '53007' => '[PAGSEGURO] Referencia com tamanho inválido',
            '53008' => '[PAGSEGURO] notificationURL tamanho inválido',
            '53009' => '[PAGSEGURO] notificationURL valor inválido',
            '53010' => '[PAGSEGURO] e-mail do COMPRADOR é necessário, Entre em minha conta e altere seus dados.',
            '53011' => '[PAGSEGURO] e-mail do COMPRADOR tamanho inválido, Entre em minha conta e altere seus dados.',
            '53012' => '[PAGSEGURO] Email do COMPRADOR inválido, Entre em minha conta e altere seus dados.',
            '53013' => '[PAGSEGURO] Nome do COMPRADOR é necessário, Entre em minha conta e altere seus dados.',
            '53014' => '[PAGSEGURO] Nome do COMPRADOR tamanho inválido, Entre em minha conta e altere seus dados.',
            '53015' => '[PAGSEGURO] Nome do COMPRADOR valor inválido, Entre em minha conta e altere seus dados.',
            '53017' => '[PAGSEGURO] CPF do COMPRADOR inválido, entre em minha conta e insira um CPF válido.',
            '53018' => '[PAGSEGURO] Código de área do telefone do COMPRADOR inválido, Entre em minha conta e altere seus dados.',
            '53019' => '[PAGSEGURO] Código de área do telefone do COMPRADOR inválido, Entre em minha conta e altere seus dados.',
            '53020' => '[PAGSEGURO] É necessário o telefone do COMPRADOR, Entre em minha conta e altere seus dados.',
            '53021' => '[PAGSEGURO] Telefone inválido do COMPRADOR, Entre em minha conta e altere seus dados.',
            '53022' => '[PAGSEGURO] Código postal endereço de entrega é necessário',
            '53023' => '[PAGSEGURO] endereço de entrega CEP valor inválido',
            '53024' => '[PAGSEGURO] Endereço de transporte é necessária',
            '53025' => '[PAGSEGURO] Endereço de transporte tamanho inválido',
            '53026' => '[PAGSEGURO] É exigido número endereço de entrega',
            '53027' => '[PAGSEGURO] Número de endereço tamanho inválido',
            '53028' => '[PAGSEGURO] Complemento do endereço tamanho inválido',
            '53029' => '[PAGSEGURO] É necessário o bairro endereço de entrega',
            '53030' => '[PAGSEGURO] Bairro com tamanho inválido',
            '53031' => '[PAGSEGURO] Cidade de endereço de entrega é necessária',
            '53032' => '[PAGSEGURO] Cidade de endereço de entrega tamanho inválido',
            '53033' => '[PAGSEGURO] é necessária estado endereço de entrega',
            '53034' => '[PAGSEGURO] transporte endereço estado valor inválido',
            '53035' => '[PAGSEGURO] transporte país endereço é necessária',
            '53036' => '[PAGSEGURO] transporte país endereço tamanho inválido',
            '53037' => '[PAGSEGURO] Token de cartão de crédito inválido, tente com outro',
            '53038' => '[PAGSEGURO] Quantidade parcela é necessária',
            '53039' => '[PAGSEGURO] Quantidade parcela valor inválido',
            '53040' => '[PAGSEGURO] Valor da prestação é necessária',
            '53041' => '[PAGSEGURO] Valor parcela inválido',
            '53042' => '[PAGSEGURO] Nome do titular do cartão de crédito necessáriop',
            '53043' => '[PAGSEGURO] Nome do titular do cartão de crédito tamanho inválido',
            '53044' => '[PAGSEGURO] Nome do titular do cartão de crédito valor inválido',
            '53045' => '[PAGSEGURO] CPF do titular do cartão necessário',
            '53046' => '[PAGSEGURO] Valor do CPF do titular do cartão inválido',
            '53047' => '[PAGSEGURO] Data de nascimento do titular do cartão necessário',
            '53048' => '[PAGSEGURO] Data de nascimento do titular do cartão inválido',
            '53049' => '[PAGSEGURO] Codigo de aréa do titular do cartão deve ser informado',
            '53050' => '[PAGSEGURO] Código de área do titular valor inválido',
            '53051' => '[PAGSEGURO] é necessário telefone do titular do cartão',
            '53052' => '[PAGSEGURO] Telefone do titular inválido',
            '53053' => '[PAGSEGURO] CEP endereço de cobrança é necessário',
            '53054' => '[PAGSEGURO] endereço de cobrança CEP valor inválido',
            '53055' => '[PAGSEGURO] Endereço de combrança do titular do cartão é necessária',
            '53056' => '[PAGSEGURO] Endereço de combrança do titular do cartão tamanho inválido',
            '53057' => '[PAGSEGURO] O número do endereço de Faturamento é necessário',
            '53058' => '[PAGSEGURO] O número do endereço de Faturamento é inválido',
            '53059' => '[PAGSEGURO] O complemento do endereço de cobrança tem tamanho inválido',
            '53060' => '[PAGSEGURO] O distrito do endereço de faturamento é necessária',
            '53061' => '[PAGSEGURO] O distrito do endereço de cobrança tem tamanho inválido',
            '53062' => '[PAGSEGURO] A cidade do endereço de faturamento é necessária',
            '53063' => '[PAGSEGURO] A cidade do endereço de cobrança tem tamanho inválido',
            '53064' => '[PAGSEGURO] O estado do endereço de faturamento é necessária',
            '53065' => '[PAGSEGURO] O estado do endereço de cobrança tem valor inválido',
            '53066' => '[PAGSEGURO] O país do endereço de faturamento é necessária',
            '53067' => '[PAGSEGURO] O país do endereçø de faturamento tem tamanho inválido',
            '53068' => '[PAGSEGURO] O e-mail do receptor tem tamanho inválido',
            '53069' => '[PAGSEGURO] O e-mail do receptor tem valor inválido',
            '53070' => '[PAGSEGURO] O id do item é necessário',
            '53071' => '[PAGSEGURO] O ID do Item tem tamanho inválido',
            '53072' => '[PAGSEGURO] A descrição do item é necessária',
            '53073' => '[PAGSEGURO] A descrição do item tem tamanho inválido',
            '53074' => '[PAGSEGURO] A quantidade do item é necessário',
            '53075' => '[PAGSEGURO] A quantidade do item é fora da faixa',
            '53076' => '[PAGSEGURO] A quantidade do Item tem valor inválido',
            '53077' => '[PAGSEGURO] A quantidade do item é necessário',
            '53078' => '[PAGSEGURO] A quantidade do item tem padrão inválido',
            '53079' => '[PAGSEGURO] A quantidade do item está fora da faixa',
            '53081' => '[PAGSEGURO] O remetente para o receptor está relacionado',
            '53084' => '[PAGSEGURO] O receptor inválido',
            '53085' => '[PAGSEGURO] As forma de pagamentos estão disponíveis',
            '53086' => '[PAGSEGURO] O montante total da compras está fora da faixa',
            '53087' => '[PAGSEGURO] Os dados do cartão de crédito são inválidos',
            '53091' => '[PAGSEGURO] O hash do remetente é inválido',
            '53092' => '[PAGSEGURO] A bandeira do cartão de crédito não é aceita',
            '53095' => '[PAGSEGURO] O tipo de transporte padrão é inválido',
            '53096' => '[PAGSEGURO] O custo de transporte padrão é inválido',
            '53097' => '[PAGSEGURO] O custo de transporte está fora da faixa',
            '53098' => '[PAGSEGURO] O valor total do carrinho está negativo',
            '53099' => '[PAGSEGURO] A quantidade extra padrão está inválido',
            '53101' => '[PAGSEGURO] Modo de pagamento inválido',
            '53102' => '[PAGSEGURO] Método de pagamento inválido',
            '53104' => '[PAGSEGURO] Endereço de envio incompleto',
            '53105' => '[PAGSEGURO] Email do titular do cartão deve ser fornecido',
            '53106' => '[PAGSEGURO] Dados do titular do cartão incompletos',
            '53109' => '[PAGSEGURO] O email do remetente de ser fornecido',
            '53110' => '[PAGSEGURO] EFT é necessária',
            '53111' => '[PAGSEGURO] EFT não é aceito',
            '53115' => '[PAGSEGURO] Data de nascimento do titular do cartão inválido',
            '53117' => '[PAGSEGURO] titular do cartão CNPJ valor inválido',
            '53122' => '[PAGSEGURO] Dominio do email do titular do cartão inválido',
            '53140' => '[PAGSEGURO] Quantidade de parcelas fora da faixa',
            '53141' => '[PAGSEGURO] O Titular do cartão é bloqueado',
            '53142' => '[PAGSEGURO] Bandeira do cartão de crédito inválida'
        ];

        if(isset($array[$code]))
            return $array[$code];
        else
            return '';
    }
}


if(!function_exists('isWeekend')){
    function isWeekend($date) {
        return (date('N', strtotime($date)) >= 6);
    }
}

function justDigitsPlease($num){
    if(preg_match("[^\D+$]", $num)){
        return true;
    }
    return false;
}

function noMoreCharsPlease($charSet){

    $charSet = (String) $charSet;

    if(strlen($charSet) > 100){
        return true;
    }
    
    return false;
}
