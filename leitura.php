<?php
	session_start();
	
	if ($_SESSION['codigo'] == '')
		{
			header("Location: index.php?msm=2");
			exit();
		} else {
			$codigo = $_SESSION['codigo'];
		};	
	
	if (isset($_POST['leitura']))
		{
			$codigo = $_SESSION['codigo'];
			header("Location: entrada.php?cod=".$codigo."&leit=".$_POST['leitura']);
			exit();
		};

	include("topo2.php");	
?>
  <div class="text-center py-3" style="	background-image: url(imagens/web.png);	background-position: top left;	background-size: 100%;	background-repeat: repeat;">
    <div class="container">
      <div class="row">
        <div class="mx-auto col-md-12">
          <h2 class="mb-3">REGISTRAR PARTICIPANTE</h2>
          <h4><?php echo $_SESSION['nome_fantasia']; ?> - <a href="passo01.php">voltar</a></h4>
        </div>
      </div>
          <form method="post" class="form-inline mb-0">
            <div class="input-group"> <input type="text" name="leitura" class="form-control" placeholder="ENTRE O CÓDIGO" id="form2">
              <div class="input-group-append"> <button class="btn btn-primary" type="submit">ENVIAR</button> </div>
            </div>
          </form>
          <hr />      
  <input class="form-control" id="single2" type="text" size="50"> 
  <button class="form-control" type="button" id="openreader-single2" 
    data-qrr-target="#single2" 
    data-qrr-audio-feedback="true">Clique aqui para acessar o leitor</button>
</div>
<script src="demo/dist/js/qrcode-reader.min.js?v=20190604"></script>

<script>
  
  $(function(){

    // overriding path of JS script and audio 
    $.qrCodeReader.jsQRpath = "demo/dist/js/jsQR/jsQR.min.js";
    $.qrCodeReader.beepPath = "demo/dist/audio/beep.mp3";

    // bind all elements of a given class
    $(".qrcode-reader").qrCodeReader();

    // bind elements by ID with specific options
    $("#openreader-multi2").qrCodeReader({multiple: true, target: "#multiple2", skipDuplicates: false});
    $("#openreader-multi3").qrCodeReader({multiple: true, target: "#multiple3"});

    // read or follow qrcode depending on the content of the target input
    $("#openreader-single2").qrCodeReader({callback: function(code) {
      if (code) {
        window.location.href = 'entrada.php?cod=<?php echo $codigo;?>&leit='+code;
      }  
    }}).off("click.qrCodeReader").on("click", function(){
      var qrcode = $("#single2").val().trim();
      if (qrcode) {
        window.location.href = 'entrada.php?cod'+qrcode;
      } else {
        $.qrCodeReader.instance.open.call(this);
      }
    });


  });

</script>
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
        <h5 class="modal-title">PROBLEMAS DE LEITURA</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Esse código não é válido, esse não é um código de um participante!</strong>.</p>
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
