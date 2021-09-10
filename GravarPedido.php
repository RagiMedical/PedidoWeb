<?php
if(!isset($_SESSION)){session_start();}
if (isset($_POST['codcli'])) {
	require('coneccao.php');

	$vObserv1=$_POST["EDobserv1"];
	$vPedido_cli=$_POST["EDpedido_cli"];
	$vCP=$_POST["CBcp"];
	$vTotal=$_POST["total"];
	$vEntrega=$_POST["entrega"];
	$vObserv3=$_POST['EDobserv3'];

	$vData=date('d-m-Y');
	$vData=explode('-',$vData);
	$vData=$vData[2].'-'.$vData[1].'-'.$vData[0];

	$hora_atual = date('H:i:s');
		
	$query = "update venda set pedido_cli='".$vPedido_cli."',pedidohora = '".$hora_atual."', observ1='".$vObserv1."', observ3='".$vObserv3."', condpag='".$vCP."', val_ped=".$vTotal.", faturado = 'N', fechado='S', data='".$vData."', entrega='".$vEntrega."' where codigo=".$_SESSION["pedido"];
    @mysqli_autocommit($con, FALSE);
	$Qaux=@mysqli_query($con,$query);
    $EnviaSms='S';
    if (mysqli_commit($con)) {include('ReciboPedido.php');} 
} else {include('erro.php');}
?>
