<?php
if (!isset($_SESSION)){session_start();}
if (isset($_POST["codcli"])) {
	require('coneccao.php');

	$vProduto=$_POST["codpro"];
    $vPedido_cli=$_POST["EDpedido_cli"];
    $vCP=$_POST["CBcp"];
    $vObserv3=$_POST["EDobserv3"];
    $vObserv1=$_POST["EDobserv1"];
    $vEntrega=$_POST["entrega"];
    
	$query = "update venda set pedido_cli='".$vPedido_cli."', condpag='".$vCP."', observ1='".$vObserv1."', observ3='".$vObserv3."', entrega='".$vEntrega."' where codigo=".$_SESSION['pedido'];
	$Qaux=@mysqli_query($con,$query);

	$query = "delete from prodpv where pedido=".$_SESSION['pedido']." and produto=".$vProduto;
	$Qaux=@mysqli_query($con,$query);
 
	include('IniQaux.php');
	include('Pedido.php');

} else {include('erro.php');}
?>