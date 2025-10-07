<?php
	session_destroy();
	session_start();
	$pagina = 'index.php';
	include('class_label.php');
	unset($_SESSION['cpf']);
	unset($_SESSION['internacional']);
	unset($_SESSION['passaport']);
	unset($_SESSION['codigo']);
	$evento = 12;	
	

	if (isset($_POST['codigo']))
		{
			include('lvn_fnc.php');
			include('hermes_func.php');
			if (trim($_POST['codigo'])!='')
				{
					$_SESSION['codigo'] = addslashes($_POST['codigo']);
				};
			
			if ($_SESSION['codigo']=='')
				{
					//die("Erro");
					header("Location: index.php?msm=1");
					exit();				
				};
			
			//Verifica e a pessoa já está inscrita
			$sql="
				SELECT
				  `empresa`.`Id`,
				  `empresa`.`razao_social`,
				  Upper(`empresa`.`nome_fantasia`) AS `nome_fantasia`,
				  `empresa`.`cnpj`, `empresa`.`webapp`
				FROM
				  `empresa`
				WHERE
				  `empresa`.`Id` = '".$_SESSION['codigo']."' AND `empresa`.`webapp`!=0			
			";
			$ok = puxada($con,$sql);
			if ($ok['Id'] == '')
				{
					header("Location: index.php?msm=1");
					exit();
				};
			$_SESSION['nome_fantasia'] = $ok['nome_fantasia'];
			$_SESSION['webapp'] = $ok['webapp'];			
			header("Location: passo01.php");
			exit();
		};
		
	if (isset($_GET['int']) and $_GET['int']!='')
		{
			$internacional = $_GET['int'];
			$_SESSION['internacional'] = $internacional;
		} else {
			$internacional = 0;
			$_SESSION['internacional'] = $internacional;		
		};
		
	//echo "<pre>";
	//print_r($_POST);
	//echo "</pre>";
	//echo "<pre>";
	//print_r($_SESSION);
	//echo "</pre>";
		
	
	include("topo.php");
?>
  <div class="text-center py-2" >
    <div class="container">
      <div class="row">
        <div class="mx-auto col-lg-10 col-10">
          <h1>Área do Expositor</h1>
          <?php
		  	if (isset($_GET['msm']))
				{
					if ($_GET['msm'] == 1) {echo "<h2 class='text-danger'>Esse código não é válido, favor consultar o credenciamento!</h2>";}; 
					if ($_GET['msm'] == 2) {echo "<h2 class='text-danger'>Quebra de sessão, favor entrar seu código novamente!</h2>";};
				};
		  ?>
          <p class="mb-3">Ferramenta para leitura<BR />dos contatos da feira.</p>
          <form action="" method="post" id="validate">
            <div class="form-group">
				<label>CÓDIGO DE ACESSO:</label>
                <input required name="codigo" type="text" class="m" id="codigo" placeholder="somente números">            
            </div>
            <p class="mb-3"><hr /></p>             
			<button type="submit" class="btn btn-primary">Entrar</button>
          </form>
        </div>
      </div>
    </div>
  </div>


<?php
if ($_GET['msm']==1)
	{
?>
<div class="modal" tabindex="-1" role="dialog" id="caixa">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">PROBLEMAS DE ACESSO</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Esse código não é válido, favor consultar o credenciamento!</strong>.</p>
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
if ($_GET['msm']==2)
	{
?>
<div class="modal" tabindex="-1" role="dialog" id="caixa">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">PROBLEMAS DE ACESSO</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Quebra de sessão, favor entrar seu código novamente!</strong>.</p>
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