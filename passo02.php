<?php
	session_start();
	$pagina = 'index.php';
	include('class_label.php');
	$evento = 10;
	include('lvn_fnc.php');
	include('hermes_func.php');	
	$webapp = $_SESSION['webapp']+0;
	
	if ($_SESSION['codigo'] == '')
		{
			header("Location: index.php?msm=2");
			exit();
		} else {
			$codigo = $_SESSION['codigo'];
		};	
	
	if (isset($_GET['del']))	
		{
			$sql = "DELETE FROM contatos WHERE Id=".$_GET['del'];
			executar($con, $sql);
			
			header("Location: passo02.php?msm=2");
			exit();
		};
	
	include("topo.php");
?>
  <div class="py-1">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <h1 class="display-4">Sua lista <?php if ($webapp == 1) { echo "<a href='leitura.php'><i class='fas fa-qrcode'></i></a>";};?></h1>
          <h4><?php echo $_SESSION['nome_fantasia']; ?> - <a href="passo01.php">voltar</a></h4>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="table-responsive">
          <?php
				include("SimpleXLSXGen.php");
				use Shuchkin\SimpleXLSXGen;
				
				$planilha = [];
				
				/////////////////////////////////////////////////////
				//Monta a primeira linha com os títulos
				/////////////////////////////////////////////////////
				//Abro a linha
				$planilha[] = ['N','Id','Nome','Empresa','Cargo','E-mail','Telefone','Celular','CEP','Endereco','Numero','Cidade','Estado','Pais','Estrelas','Observacao'];	
								  
		  ?>
            <table class="table table-bordered ">
              <thead class="thead-dark">
                <tr>
                  <th>#</th>
                  <th>Nome - Empresa</th>
                </tr>
              </thead>
              <tbody>
              <?php
				$sql = "
					SELECT
					  `contatos`.`expositor`,
					  `contatos`.`estrelas`,
					  `contatos`.`observacao`,
					  `contatos`.`contato` AS `cod_contato`,
					  Upper(`cadastrogeral`.`nomecracha`) AS `nomecracha`,
					  `contatos`.`expositor`,
					  `cadastrogeral`.`codigo` AS `contato`,
					  `cadastrogeral`.`celular`,
					  `cadastrogeral`.`dddcel`,
					  `contatos`.`Id`,
					  Upper(`cadastrogeral`.`nome`) AS `nome`,
					  Upper(`cadastrogeral`.`cargo`) AS `cargo`,
					  Upper(`cadastrogeral`.`sobrenome`) AS `sobrenome`,
					  Lower(`cadastrogeral`.`email`) AS `email`,
					  `cadastrogeral`.`cep`,
					  `cadastrogeral`.`logradouro`,
					  `cadastrogeral`.`numero`,
					  `cadastrogeral`.`complemento`,
					  `cadastrogeral`.`bairro`,
					  Upper(`cadastrogeral`.`cidade`) AS `cidade`,
					  `cadastrogeral`.`estado`,
					  Upper(`cadastrogeral`.`nomefantasia`) AS `nomefantasia`,
					  `paises`.`pais`
					FROM
					  `contatos`
					  LEFT JOIN `cadastrogeral` ON `cadastrogeral`.`codigo` = `contatos`.`contato`
					  LEFT JOIN `paises` ON `paises`.`codigo` = `cadastrogeral`.`pais`
					WHERE
					  `contatos`.`expositor` = '$codigo'
					ORDER BY
					  `cadastrogeral`.`nome`			
				";
				$linha = npuxada($con, $sql);
				$conta = 0;
				foreach ($linha as $ret)
					{
						$conta = $conta + 1;
						$complemento = $ret['numero']." ".$ret['complemento'];
						
						if (trim($ret['nome']) == '')
							{
								$nome_final = 'NOVO INSCRITO - AGUARDE ATUALIZACAO';
								$cracha = 'NOVO INSCRITO - AGUARDE ATUALIZACAO';
							} else {
								$nome_final = $ret['nome'];
								$cracha = $ret['nomecracha'];
							};
											
			$planilha[] = [$conta,$codigo,$nome_final." ".$ret['sobrenome'],$ret['nomefantasia'],$ret['cargo'],$ret['email'],$ret['dddcel'].$ret['telefone'],$ret['dddcel'].$ret['celular'],$ret['cep'],$ret['logradouro'],$complemento,$ret['cidade'],$ret['estado'],$ret['pais'],$ret['estrelas'],$ret['observacao']];
			$senha = base64_encode($codigo.";".$ret['cod_contato']);
			  ?>
                <tr>
                  <th><?php echo $conta; ?> <a href="passo02.php?del=<?php echo $ret['Id']; ?>"><i class="fas fa-trash-alt"></i></a></th>
                  <td><?php echo $cracha."<br>".$ret['nomefantasia']; ?><br />
                  		<a target="_blank" href="https://api.whatsapp.com/send?phone=55<?php echo $ret['dddcel'].$ret['celular']; ?>"><i class="fab fa-whatsapp"></i></a>&nbsp;|&nbsp;
                        <a target="_blank" href="tel:+55<?php echo $ret['dddcel'].$ret['celular']; ?>" class="phone-link"><i class="fas fa-phone-alt"></i></a>&nbsp;|&nbsp;
                        <a href="ficha.php?rec=<?php echo $senha;?>"><i class="fas fa-star-half-alt"></i></a>&nbsp;|&nbsp;
                  </td>
                </tr>
              <?php
					};
					
				$xlsx = SimpleXLSXGen::fromArray($planilha);
				
				// Define o caminho da subpasta onde o arquivo será salvo
				$subpasta = 'excel';
				
				// Verifica se a subpasta existe, se não, cria a subpasta
				if (!file_exists($subpasta)) {
					mkdir($subpasta, 0777, true);
				}
				
				// Salva o arquivo Excel na subpasta
				$filepath = $subpasta . '/relatorio_'.$codigo.'.xlsx';
				$xlsx->saveAs($filepath);					
					
			  ?>  
              </tbody>
            </table>
            <hr />
			<h6 class=""><a href='<?php echo $filepath; ?>' target='_blank'>Salvar Planilha em Excel</a><b><font face='Verdana' size='1'> - Obs: Salve a planilha no seu disco e depois trabalhe diretamente no excel</font></h6>            
          </div>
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
if (@$_GET['msm']==3)
	{
?>
<div class="modal" tabindex="-1" role="dialog" id="caixa">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">DADOS GRAVADOS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Os dados referentes ao participante foram armazenados!</strong>.</p>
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