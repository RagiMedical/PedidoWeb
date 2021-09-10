<?php
if(!isset($_SESSION)){session_start();}
?>
<html>
<head>
    <meta charset="UTF-8">
    <Title>Finaliza Pedido DIU</Title>
    <link rel="stylesheet" type="text/css" href="css/FinalizaDiu.css">
</head>
<body>
<?php
	require('coneccao.php');
	
	$vval_ped=$_POST['val_ped'];
	
	$vHora=date('H:i:s');
	$vData1=date('d-m-Y');
	$vData=date('d-m-Y');
    $vData1=$vData;
	$vData1=explode('-',$vData1);
	$vData1=$vData1[2].'-'.$vData1[1].'-'.$vData1[0];
		
	$query = "update venda set fechado='"."S', val_ped=".$vval_ped.", data='".$vData1."', pedidohora='".$vHora."', diu='S' where codigo=".$_SESSION['pedido'];
	$Qaux=@mysqli_query($con,$query);
	
	$query="select * from venda where codigo=".$_SESSION['pedido'];
	$Qaux=@mysqli_query($con,$query);
	$vCampos=mysqli_fetch_assoc($Qaux);
    
    $vPedido=$vCampos['codigo'];
	$vCliente=$vCampos['cliente'];
	$vGuia=$vCampos['guia'];
	$vEntrega=$vCampos['entrega'];
	$vEntrega=substr($vEntrega,8,2).'/'.substr($vEntrega,5,2).'/'.substr($vEntrega,0,4);
    $vObserv1=$vCampos['observ1'];
	$vCodigoMedico=$vCampos["medico"];
	$query="SELECT * FROM medcli WHERE codigo=".$vCodigoMedico; 
	$Qaux=@mysqli_query($con,$query);
	$vCampos=mysqli_fetch_assoc($Qaux);
	$vNomeMedico=$vCampos["descri"];
	
	$query="select * from prodpv where pedido=".$_SESSION['pedido'];
	$Qaux=@mysqli_query($con,$query);
	$vCampos=mysqli_fetch_assoc($Qaux);
    $vProduto=$vCampos['produto'];

	$query="select * from produto where codigo=".$vProduto;
	$Qaux=@mysqli_query($con,$query);
	$vCampos=mysqli_fetch_assoc($Qaux);
    $vNomeProduto=$vCampos['descri'];
    $vUnimed=$vCampos['unimed'];
	
	$l='<form name="FfinalizaDiu" method="post" action="escolhe.php">';
	echo $l;
	$l='<div id="bloco1">';
	echo $l;		
	$l='<label id="titulo">RAGI MEDICAL COMÉRCIO DE MATERIAIS HOSPITALARES EIRELI</label><br>';
	echo $l;
	$l='<label id="subtitulo">Seu Pedido foi Registrado com Sucesso com o</label><br>';
	echo $l;
	$l='<label id="subtitulo">Número:&nbsp;&nbsp;'.$vPedido.'</label><br>';
	echo $l;
	$l='<label id="subtitulo">O Pedido será entregue em até 2 dias úteis</label><br>';
	echo $l;
	$l='</div>';
	echo $l;

	$l='<div id="corpo">';
	echo $l;		

	$l='<div class="inf_num_ped"> <label>Número do Pedido:&nbsp;'.$vPedido.'</label></div>';
	echo $l;
	$l='<div class="inf_num_ped"><label class="lblnum_ped">Data:&nbsp;'.$vData.'</label><br>';
	echo $l;	
	$l='<label class="lblnum_ped">Hora:&nbsp;'.$vHora.'</label><br></div>';
	echo $l;

	$l='<div class="inf_num_ped"> <label class="lblnum_ped">Cliente Solicitante:&nbsp;'.$_SESSION['nomecliente'].'</label><br>';
	echo $l;
	
	$l='<label class="lblnum_ped">Endereço:&nbsp;'.$_SESSION['endereco'].'</label><br>';
	echo $l;	
	$l='<label class="lblnum_ped">Cidade:&nbsp;'.$_SESSION['cidade'].'</label><br>';
	echo $l;	
	$l='<label class="lblnum_ped">Médico Solicitante:&nbsp;'.$vNomeMedico.'</label><br> </div>';
	echo $l;
	
	$l='<div class="inf_num_ped"><label class="lblnum_ped">Guia:&nbsp;'.$vGuia.'</label><br>';
	echo $l;
	
	$l='<label class="lblnum_ped">Data do Procedimento:&nbsp;'.$vEntrega.'</label><br>';
	echo $l;
	
	$l='<label class="lblnum_ped">Observações:&nbsp;'.$vObserv1.'</label><br>';
	echo $l;
	
	$l='<label class="lblnum_ped">Código Unimed:&nbsp;'.$vUnimed.'</label><br>';
	echo $l;
	
	$l='<label class="lblnum_ped">Nome do Produto:&nbsp;'.$vNomeProduto.'</label><br></div>';
	echo $l;
	
	$l='</div>';
	echo $l;
	
	$l='<input type="submit" class="botoes" value="FECHAR" formaction="escolhe.php"/>';
	echo $l;

	$l='</form>';
	echo $l;

?>
</body>
</html>