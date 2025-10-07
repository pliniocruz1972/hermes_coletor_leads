<?php
	session_destroy();
	session_start();
	$pagina = 'index.php';
	include('class_label.php');
	unset($_SESSION['cpf']);
	unset($_SESSION['internacional']);
	unset($_SESSION['passaport']);
	unset($_SESSION['codigo']);
	$evento = 10;	
	

	if (isset($_POST['cpf']))
		{
			include('lvn_fnc.php');
			include('hermes_func.php');
			$_SESSION['resposta'] = $_POST['resposta'];
			if (trim($_POST['cpf'])!='')
				{
					$_SESSION['cpf'] = addslashes($_POST['cpf']);
				};
			
			if ($_SESSION['cpf']=='')
				{
					//die("Erro");
					header("Location: index.php?msm=1");
					exit();				
				};
			
			//Verifica e a pessoa já está inscrita
			$sql="
				SELECT
				  `cadastrogeral`.`cpf`, `inscricoes`.`evento`, `inscricoes`.`completo`,
				  `cadastrogeral`.`codigo`
				FROM
				  `cadastrogeral` INNER JOIN
				  `inscricoes` ON `cadastrogeral`.`codigo` = `inscricoes`.`cadastro`
				WHERE
				  `cadastrogeral`.`cpf` = '".$_SESSION['cpf']."' AND
				  `inscricoes`.`evento` = $evento AND
				  `inscricoes`.`completo` = 1;			
			";
			$ok = puxada($con,$sql);
			if ($ok['completo'] == 1)
				{
					$_SESSION['codigo'] = $ok['codigo'];
					header("Location: index.php?msm=1");
					exit();
				};
			
			header("Location: passo01.php");
			exit();
		};
		
	//echo "<pre>";
	//print_r($_POST);
	//echo "</pre>";
	//echo "<pre>";
	//print_r($_SESSION);
	//echo "</pre>";
		
	
	include("topo.php");
?>
  <div class="py-2" style="" >
    <div class="container">
      <div class="row">
        <div class="col-md-12"><img class="img-fluid d-block mx-auto" src="imagens/banner_1024.jpg"></div>
      </div>
    </div>
  </div>
  <div class="text-center py-2" >
    <div class="container">
      <div class="row">
        <div class="mx-auto col-lg-10 col-10">
          <h1>Leitura          </h1>
          <form action="" method="post" id="validate">
          <div class="form-group">
		    <label>Código:</label>
                <input required name="cpf" type="text" class="g" id="cpf" placeholder="somente números">            
            </div>      
            <p class="mb-3"><hr /></p>             
			<button type="submit" class="btn btn-primary">Adicionar</button>
          </form>
        </div>
      </div>
    </div>
  </div>


<?php
if (@$_GET['msm']==1)
	{
?>
<div class="modal" tabindex="-1" role="dialog" id="caixa">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">INSCRICÃO CONFIRMADA</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Sua inscrição já está confirmada!</strong>.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>
  <script>
  	$(function(){
  		$('#caixa').modal('show')
	});
  </script>
<?php
	};
?>  
  
<?php
	include("rodape.php");
?>  