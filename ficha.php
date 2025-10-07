<?php
	session_start();
	$pagina = 'index.php';
	include('class_label.php');
	$evento = 10;
	include('lvn_fnc.php');
	include('hermes_func.php');	
	
	if (isset($_POST['rating']))
		{
			//echo "<pre>";
			//print_r($_POST);
			//echo "</pre>";
			$visitante = $_POST['visitante'];
			$expositor = $_POST['expositor'];
			$rating = $_POST['rating'];
			$observacao = addslashes(trim($_POST['observacao']));
			$sql = "UPDATE contatos SET estrelas='".$rating."', observacao='".$observacao."' WHERE expositor=$expositor AND contato=$visitante";
			executar($con,$sql);
			header("Location: passo02.php?cod=200&msm=3");
			exit();
			
		};
	

	include("topo.php");
	
	if(!isset($_GET['rec']))
		{
			header("Location: index.php");
			exit();
		};
	
	$senha = base64_decode($_GET['rec']);
	
	$destrava = explode(";",$senha);
	
	$expositor = $destrava[0];
	$visitante = $destrava[1];
	
	//Verifica existencia do ID
	
	$sql = "
	SELECT
	  `cadastrogeral`.`codigo`,
	  `contatos`.`expositor`,
	  Upper(`cadastrogeral`.`nome`) AS `nome`,
	  `cadastrogeral`.`sobrenome`,
	  Upper(`cadastrogeral`.`nomefantasia`) AS `empresa`,
	  `contatos`.`estrelas`,
	  `contatos`.`observacao`
	FROM
	  `cadastrogeral`
	  INNER JOIN `contatos` ON `cadastrogeral`.`codigo` = `contatos`.`contato`
	WHERE
	  `cadastrogeral`.`codigo` = $visitante AND
	  `contatos`.`expositor` = $expositor
	";
	//echo "<hr>".$sql."<hr>";
	$linha = puxada($con,$sql);
	
	if (empty($linha))
		{
			$sql = "INSERT INTO cadastrogeral (codigo,nome,nomecracha,empresa) VALUES ($visitante,'NOVO VISITANTE', 'NOVO VISITANTE', 'AGUARDE ATUALIZACAO');";
			//die($sql);
			executar($con,$sql);
			
			$sql = "
			SELECT
			  `cadastrogeral`.`codigo`,
			  `contatos`.`expositor`,
			  Upper(`cadastrogeral`.`nome`) AS `nome`,
			  `cadastrogeral`.`sobrenome`,
			  Upper(`cadastrogeral`.`empresa`) AS `empresa`,
			  `contatos`.`estrelas`,
			  `contatos`.`observacao`
			FROM
			  `cadastrogeral`
			  INNER JOIN `contatos` ON `cadastrogeral`.`codigo` = `contatos`.`contato`
			WHERE
			  `cadastrogeral`.`codigo` = $visitante AND
			  `contatos`.`expositor` = $expositor
			";
			//echo "<hr>".$sql."<hr>";
			$linha = puxada($con,$sql);			
			
		};
	
	if ($linha['codigo'] == '')
		{
			header("Location: index.php");
			exit();			
		};
	$estrelas = $linha['estrelas'];	
	
?>

<style>
	.star-rating .fa-star {
		font-size: 2rem;
		color: #ddd;
		cursor: pointer;
	}
	
	.star-rating .fa-star.checked {
		color: #ffca28;
	}
</style>

<script>
$(document).ready(function () {
    var stars = $('.fa-star');
    var ratingValue = $('#rating-value');
    var ratingInput = $('#rating-input');
    
    var initialRating = <?php echo $estrelas; ?>; // Defina a classificação inicial aqui
    ratingValue.text(initialRating);
    ratingInput.val(initialRating);
    
    // Função para aplicar a classe 'checked' nas estrelas
    function applyStarRating(rating) {
        stars.removeClass('checked');
        for (var i = 0; i < rating; i++) {
            $(stars[i]).addClass('checked');
        }
    }
    
    // Aplica a classificação inicial
    applyStarRating(initialRating);
    
    stars.on('click', function () {
        var rating = $(this).data('rating');
        ratingValue.text(rating);
        ratingInput.val(rating);
        applyStarRating(rating);
    });

    stars.on('mouseover', function () {
        var rating = $(this).data('rating');
        applyStarRating(rating);
    });

    stars.on('mouseleave', function () {
        var rating = parseInt(ratingValue.text());
        applyStarRating(rating);
    });
});

</script>

  <div class="py-1">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h1 class="display-4">Sua lista <a href='leitura.php'><i class="fas fa-qrcode"></i></a></h1>
          <h4><?php echo $_SESSION['nome_fantasia']; ?> - <a href="passo01.php">voltar</a></h4>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
        <hr />
                <h5><b>Participante:</b> <?php echo $linha['nome']; ?></h5>
                <h5><b>Empresa:</b> <?php echo $linha['empresa']; ?></h5>
                <p><b>Classificação:</b></p> 
                <form id="rating-form" method="POST" action="ficha.php">
                <input name="visitante" value="<?php echo $visitante; ?>" type="hidden" />
                <input name="expositor" value="<?php echo $expositor; ?>" type="hidden" />
                
                    <div id="star-rating" class="star-rating">
                        <span class="fa fa-star" data-rating="1"></span>
                        <span class="fa fa-star" data-rating="2"></span>
                        <span class="fa fa-star" data-rating="3"></span>
                        <span class="fa fa-star" data-rating="4"></span>
                        <span class="fa fa-star" data-rating="5"></span>
                    </div>
                    <input type="hidden" name="rating" id="rating-input" value="<?php echo $estrelas; ?>">
                    <p>Sua avaliação: <span id="rating-value"><?php echo $estrelas; ?></span></p>
                    
                    <div class="form-group">
                        <label>Observação</label>
                        <textarea id="observacao" name="observacao" placeholder="Observações" class="form-control"><?php echo $linha['observacao']; ?></textarea>
                    </div>                     
                    <button type="submit" class="btn btn-primary">Gravar Dados</button>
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
        <h5 class="modal-title">Leitura Confirmada</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Contato adicionado a sua lista com sucesso!</strong>.</p>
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
if (@$_GET['msm']==2)
	{
?>
<div class="modal" tabindex="-1" role="dialog" id="caixa">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Contato Excluído</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>O contato foi excluído!</strong>.</p>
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