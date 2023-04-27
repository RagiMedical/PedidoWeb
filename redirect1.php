<html>
	<head>
		
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script type="text/javascript">
		var Contador = -1;
function atualizaContador(segundos) 
{
  Contador = (Contador==-1) ? segundos  : Contador;
  <?php
	
	  if(!isset($_SESSION))
	{
	   session_start();
	}
	$mensagem = "";
	if($_SESSION['tipoerro']==1){
		$mensagem = "Requisição inválida";
	}elseif($_SESSION['tipoerro']==0){
		$mensagem="Este Login não consta em nosso banco de dados";		
	}elseif($_SESSION['tipoerro']==2){
		$mensagem="É necessário fazer login antes de acessar essa página";
	}elseif($_SESSION['tipoerro']==3){
		$mensagem="Sua senha foi alterada com sucesso!";
	}elseif($_SESSION['tipoerro']==4){
		$mensagem="A nova senha não pode ser igual a  atual";
	}elseif($_SESSION['tipoerro']==5){
		$mensagem="A nova senha não confere";
	}elseif($_SESSION['tipoerro']==6){
		$mensagem="A senha atual está incorreta";
	}elseif($_SESSION['tipoerro']==7){
		$mensagem="usuario ou senha incorretos";
	}elseif($_SESSION['tipoerro']==8){
		$mensagem="Guia inválida ou já está em uso";
	}
	
	
	echo "var faltam =  '".$mensagem." </br> Você será redirecionado em: '+Contador+' segundos.';";	
	?>
  if (Contador > -1) {
	document.getElementById('contador').innerHTML = faltam;
	Contador--;
	setTimeout(atualizaContador,1000);	
  } else {
	  <?php 
	  if(empty($_SESSION['voltarpara'])){
		  echo	'location.href="index.php";';
	  }else{
		echo	'location.href="'.$_SESSION['voltarpara'].'";';
	  }
	?>
  }
}
</script>


<body onLoad="atualizaContador(5);">
<div id="contador"> </div>
</body>

</html>