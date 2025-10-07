<?php
	session_start();
	$pagina = 'index.php';
	include('class_label.php');
	$evento = 12;
	$webapp = $_SESSION['webapp']+0;	
	
	if ($_SESSION['codigo'] == '')
		{
			header("Location: index.php?msm=2");
			exit();
		};
	

	if (isset($_POST['codigo']))
		{
			if ($_POST['button'] == 'ler')
				{
					header("Location: leitura.php?cod=".$_POST['codigo']);
					exit();
				};
			if ($_POST['button'] == 'ver')
				{
					header("Location: passo02.php?cod=".$_POST['codigo']);
					exit();
				};				
		};
		
	/*
	echo "<pre>";
	print_r($_POST);
	echo "</pre>";
	echo "<pre>";
	print_r($_SESSION);
	echo "</pre>";
	*/
		
	
	include("topo.php");
?>
  <div class="text-center py-2" >
    <div class="container">
      <div class="row">
        <div class="mx-auto col-lg-10 col-10">
          <h1>Área do Expositor</h1>
          <h4><?php echo $_SESSION['nome_fantasia']; ?></h4>
          <p class="mb-3">Selecione sua opção</p>
          <form action="" method="post">
          <input type="hidden" name="codigo" value="<?php echo $_SESSION['codigo']; ?>" />
            <p class="mb-3"><hr /></p>             
			<button type="submit" name="button" value="ver" class="btn btn-primary">MINHA LISTA</button>          
            <p class="mb-3"><hr /></p>             
            <?php
				if ($webapp == 1)
					{
			?>
			<button type="submit" name="button" value="ler" class="btn btn-primary">LER CODIGO</button>
            <?php
					};
			?>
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