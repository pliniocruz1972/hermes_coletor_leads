<?php
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÇOES HERMES - ÚLTIMA ATUALIZAÇÃO: 06.12.2020
// APLICAÇÃO COM MYSQL
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 06.12.2020
// APLICAÇÃO COM PHP
// FUNÇÃO DE FORMATÇÃO DE CPF E CNPJ
// MODO: formatCnpjCpf($variavel)
// RETORNO: O CPF OU CNPJ FORMATO COM PONTOS E SINAIS
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function formatCnpjCpf($value)
{
  $CPF_LENGTH = 11;
  $cnpj_cpf = preg_replace("/\D/", '', $value);
  
  if (strlen($cnpj_cpf) === $CPF_LENGTH) {
    return preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "\$1.\$2.\$3-\$4", $cnpj_cpf);
  } 
  
  return preg_replace("/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/", "\$1.\$2.\$3/\$4-\$5", $cnpj_cpf);
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 25.09.2020
// APLICAÇÃO COM MYSQL
// FUNÇÃO DE SIMPLES EXECUÇÃO DO MYSQL EVENDIADO
// MODO: deligar(só co a conexão sem retorno)
// RETORNO: não tem retorno apenas executa ação
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function desligar ($con)
	{
		mysqli_close($con);	
	}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 03.12.2019
// APLICAÇÃO COM MYSQL
// FUNÇÃO DE SIMPLES EXECUÇÃO DO MYSQL EVENDIADO
// MODO: executar(string com o "SQL" a ser executado, sem retorno)
// RETORNO: não tem retorno apenas executa ação
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function executar ($con, $sql)
	{
		if (!mysqli_query($con, $sql))
			{
				printf("<strong>Informar ao Suporte: Erro (100): Erro no SQL</strong> - ".$sql."... ".mysqli_error($con)); die();
			};		
		//mysqli_query($con, $sql);
	};
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 03.12.2019
// APLICAÇÃO COM MYSQL
// FUNÇÃO DE SIMPLES EXECUÇÃO DO MYSQL EVENDIADO
// MODO: executar_into(string com o "SQL" a ser executado)
// RETORNO: Número do novo ID
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function executar_into ($con, $sql)
	{
		if (!mysqli_query($con, $sql))
			{
				printf("<strong>Informar ao Suporte: Erro (101): Erro no SQL</strong> - ".$sql."... ".mysqli_error($con)); die();
			};
		//mysqli_query($con, $sql);
		$codigo = mysqli_insert_id($con);
		return $codigo;
	};
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 03.12.2019
// APLICAÇÃO COM MYSQL
// FUNÇÃO DE SIMPLES EXECUÇÃO DO MYSQL EVENDIADO
// MODO: puxada(string com o "SQL" a ser executado)
// RETORNO: array[nome do campo] = conteudo, da primeira linha somente
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function puxada ($con, $sql)
	{
		if (!$resultado = mysqli_query($con, $sql))
			{
				printf("<strong>Informar ao Suporte: Erro (102): Erro no SQL</strong> - ".$sql."... ".mysqli_error($con)); die();
			};
		$linha = mysqli_fetch_array($resultado);
		foreach ($linha as $key => $value) {
					$retorno["{$key}"]="{$value}";
		};
		return $retorno;
	};
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 03.12.2019
// APLICAÇÃO COM MYSQL
// FUNÇÃO DE SIMPLES EXECUÇÃO DO MYSQL EVENDIADO
// MODO: npuxada(string com o "SQL" a ser executado)
// RETORNO: array[nome do campo] = conteudo para usar com foreach
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function npuxada ($con, $sql)
	{
		if (!$resultado = mysqli_query($con, $sql))
					{
						printf("<strong>Informar ao Suporte: Erro (103): Erro no SQL</strong> - ".$sql."... ".mysqli_error($con)); die();
					};
		$conta = 0;			
		while($linha = mysqli_fetch_array($resultado))
			{
				$conta = $conta + 1;
						foreach ($linha as $key => $value) {
									$retorno[$conta]["{$key}"]="{$value}";
						};
			};
		if (empty($retorno))
			{
				$retorno = "";
			};
		
		return $retorno;

	};			

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 05.01.2020
// APLICAÇÃO COM PHP
// FUNÇÃO DE SIMPLES PARA REDIRECIONAMENTO
// MODO: redir("enreço para direcionamento")
// RETORNO: executa redirecionamento e aceita argumentos de GET
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function redir($arg){
	header("Location: $arg");
	exit();
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 01.10.2020
// APLICAÇÃO COM PHP
// FUNÇÃO PARA TIRAR SINAIS DE UMA VARIÁVEL
// MODO: SomenteNumeros(variavel)
// RETORNO: executa redirecionamento e aceita argumentos de GET
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function SomenteNumeros($arg){
	$sinais = array("_", "-", ".", "/", "(", ")", ":", "[", "]", "{", "}", ",", ";", " ");
	$nova_variavel = str_replace($sinais,'',$arg);
	return $nova_variavel;
}


//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 14.1.2020
// APLICAÇÃO COM PHP
// FUNÇÃO DE CONVERSÃO DE DATA EM PHP
// MODO: 
// RETORNO: 
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function converter_data($str){
	$ingles = array('january', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
	$pt_br  = array('Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Decembro');
	return str_replace($ingles, $pt_br, $str);
}
function formatar_data($data, $data_formato = 'd/m/Y - h:i:s'){
	if(empty($data)){
		return '';	
	}
	if(preg_match('/0000-00-00/', $data)){
		return '';	
	}
	return converter_data(date($data_formato,strtotime($data)));
	
}


//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 06.10.2020
// APLICAÇÃO COM PHP
// FUNÇÃO QUE GERA SENHA ALEATÓRIA
// MODO: gerar_senha($tamanho (numérico), $maiusculas (true/false), $minusculas, $numeros, $simbolos)
// RETORNO: retona a senha
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function gerar_senha($tamanho, $maiusculas, $minusculas, $numeros, $simbolos){
  $ma = "ABCDEFGHIJKLMNOPQRSTUVYXWZ"; // $ma contem as letras maiúsculas
  $mi = "abcdefghijklmnopqrstuvyxwz"; // $mi contem as letras minusculas
  $nu = "0123456789"; // $nu contem os números
  $si = "!@#$%¨&*()_+="; // $si contem os símbolos

  if ($maiusculas){
        // se $maiusculas for "true", a variável $ma é embaralhada e adicionada para a variável $senha
        $senha .= str_shuffle($ma);
  }

    if ($minusculas){
        // se $minusculas for "true", a variável $mi é embaralhada e adicionada para a variável $senha
        $senha .= str_shuffle($mi);
    }

    if ($numeros){
        // se $numeros for "true", a variável $nu é embaralhada e adicionada para a variável $senha
        $senha .= str_shuffle($nu);
    }

    if ($simbolos){
        // se $simbolos for "true", a variável $si é embaralhada e adicionada para a variável $senha
        $senha .= str_shuffle($si);
    }

    // retorna a senha embaralhada com "str_shuffle" com o tamanho definido pela variável $tamanho
    return substr(str_shuffle($senha),0,$tamanho);
}



?>