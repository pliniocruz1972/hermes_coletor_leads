<?php
	if ($_SESSION['internacional'] == 1) {$ext = "_eng";} else {$ext = "_pt";};
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" type="text/css">
  <link rel="stylesheet" href="meu_estilo.css">
  <script src="https://kit.fontawesome.com/e1f94301d4.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>  
	<script type="text/javascript" async src="https://d335luupugsy2.cloudfront.net/js/loader-scripts/ef3ce834-008b-421a-be69-a32c9352609d-loader.js" ></script>    
    
<!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=AW-11012316777"></script> <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'AW-11012316777'); </script>
    
</head>

<body>


<?php
if ($pagina == 'index.php')
	{
		include("navbar_index.php");
	} else {
		include("navbar.php");
	};
?>

<!--
  <div class="py-0">
    <div class="container">
      <div class="row">
        <div class="col-md-12"><img class="img-fluid d-block" src="imagens/banner_topo.jpg"></div>
      </div>
    </div>
  </div>
-->  


