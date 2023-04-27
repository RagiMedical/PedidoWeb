<?php
if(!isset($_SESSION)){session_start();}
?>
<html>
<head>
    <meta charset="UTF-8">
    <Title>Resumo Pedido <?php echo $_POST['pedido'];  ?></Title>
    <link rel="stylesheet" type="text/css" href="css/FinalizaPedUnico.css">
</head>
<body>
<?php
	require('coneccao.php');
	
	$vPedido=$_POST['pedido'];

	$query="select * from venda venda where codigo=".$vPedido;
	$Qaux=@mysqli_query($con,$query);
	$vCampos=mysqli_fetch_assoc($Qaux);
	$vHora=$vCampos['pedidohora'];
	$vData=$vCampos['data'];
	$vGuia=$vCampos['guia'];
	$vEntrega=$vCampos['entrega'];
	$vObserv1=$vCampos['observ1'];
	$vObserv2=$vCampos['observ2'];

	$vEntrega=explode('-',$vEntrega);
	$vEntrega=$vEntrega[2].'-'.$vEntrega[1].'-'.$vEntrega[0];

	$vData=explode('-',$vData);
	$vData=$vData[2].'-'.$vData[1].'-'.$vData[0];
		
	$query="select * from prodpv where pedido=".$vPedido;
	$Qaux=@mysqli_query($con,$query);
	$vCampos=mysqli_fetch_assoc($Qaux);
    $vProduto=$vCampos['produto'];
    $vQtde=$vCampos['qtde'];

	$query="select * from produto where codigo=".$vProduto;
	$Qaux=@mysqli_query($con,$query);
	$vCampos=mysqli_fetch_assoc($Qaux);
    $vNomeProduto=$vCampos['descri'];
    $vUnimed=$vCampos['unimed'];
	
	$l='<form name="FfinalizaDiu" method="post" action="chamaconsultarDiu.php">';
	echo $l;
	$l='<div id="bloco1">';
	echo $l;		
	$l='<label id="titulo">RAGI MEDICAL COMÉRCIO DE MATERIAIS HOSPITALARES EIRELI</label><br>';
	echo $l;
	$l='<label id="subtitulo">Seu Pedido foi Registrado com Sucesso com o</label><br>';
	echo $l;
	$l='<label id="subtitulo">Número:&nbsp;&nbsp;'.$vPedido.'</label><br>';
	echo $l;
	$l='<label id="subtitulo">Resumo do Seu Pedido</label><br>';
	echo $l;
	$l='</div>';
	echo $l;

	$l='<div id="corpo">';
	echo $l;		

	$l='<div class="inf_num_ped"> <label>Número do Pedido:&nbsp;'.$vPedido.'</label></div>';
	echo $l;
	
	$l='<div class="inf_num_ped">';
	echo $l;
	$l='<label class="lblnum_ped">Usuário Solicitante:&nbsp;'.$_SESSION['nomeusuario'].'</label><br>';
	echo $l;	
	$l='<label class="lblnum_ped">Data:&nbsp;'.$vData.'</label><br>';
	echo $l;	
	$l='<label class="lblnum_ped">Hora:&nbsp;'.$vHora.'</label><br></div>';
	echo $l;

	$l='<div class="inf_num_ped"> <label class="lblnum_ped">Hospital/Clínica:&nbsp;'.$_SESSION['nomecliente'].'</label><br>';
	echo $l;
	
	$l='<label class="lblnum_ped">Endereço:&nbsp;'.$_SESSION['endereco'].'</label><br>';
	echo $l;	
	$l='<label class="lblnum_ped">Cidade:&nbsp;'.$_SESSION['cidade'].'</label><br>';
	echo $l;	
	
	$l='<label class="lblnum_ped">Guia:&nbsp;'.$vGuia.'</label><br>';
	echo $l;
	
	
	$l='<label class="lblnum_ped">Observações:&nbsp;'.$vObserv1.'</label><br>';
	echo $l;
	
    if ($vObserv2<>'') {
        $l='<label class="lblnum_ped">Nome do Paciente:'.$vObserv2.'</label><br>';
        echo $l;
    }
    if ($vUnimed<>'') {
	$l='<label class="lblnum_ped">Código Unimed:&nbsp;'.$vUnimed.'</label><br>';
	echo $l;
	}
	$l='<label class="lblnum_ped">Nome do Produto:&nbsp;'.$vNomeProduto.'</label><br>';
	echo $l;
	$l='<label class="lblnum_ped">Quantidade Solicitada:&nbsp;'.$vQtde.'</label><br>';
	echo $l;
	
	$l='</div>';
	echo $l;
	$l='<div class="fechar-imprimir">';
	echo $l;
	
    
	$l='<input type="submit" class="botoes" value="FECHAR" formaction="chamaconsultarPedUnico.php"/>';
	echo $l;
	
	$l='<input type="button" class="botoes" value="Imprimir" onclick="window.print()">';
	echo $l;

	$l='</div>';
	echo $l;
	$l='</form>';
	echo $l;

?>
</body>
</html>