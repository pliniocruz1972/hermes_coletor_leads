<?php
			header('Content-Type: text/html; charset=utf-8');
			
			//error_reporting(1);

            $host="navalshore.vpshost2999.mysql.dbaas.com.br";
            $user="navalshore";
            $pass="Xpto@Trio#3011";
            $db="navalshore";		
			$con = mysqli_connect($host, $user, $pass, $db);
			
			mysqli_query($con,"SET NAMES 'utf8'");
			mysqli_query($con,'SET character_set_connection=utf8');
			mysqli_query($con,'SET character_set_client=utf8');
			mysqli_query($con,'SET character_set_results=utf8');
?>
