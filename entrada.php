<?php
	session_start();
	$pagina = 'index.php';
	$evento = 10;	
	
	if ($_SESSION['codigo'] == '')
		{
			header("Location: index.php?msm=2");
			exit();
		};
	
	if (isset($_GET['leit']))
		{
			$codigo = $_GET['leit'];
			$expositor = $_GET['cod'];
			
			//Verifica se é um participate
			$recebido = explode(".",$_GET['leit']);
			if ($recebido[0]!='13')
				{
					header("Location: leitura.php?msm=1");
					exit();
				};
			
			include('lvn_fnc.php');
			include('hermes_func.php');
			
			$sql = "DELETE FROM contatos WHERE expositor='$expositor' AND contato='".$recebido[1]."'";
			executar($con,$sql);
			
			$sql = "INSERT INTO contatos (Id,expositor,contato,quando) VALUES (NULL,'$expositor','".$recebido[1]."',NOW())";
			executar($con,$sql);
			
			header("Location: passo02.php?msm=1");
			exit();				
			
		};
		
?>		