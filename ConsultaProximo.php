<?php
if (!isset($_SESSION)) {session_start();}
if (isset($_SESSION["cliente"])) {
	require('coneccao.php');

	$_SESSION['limit1']=$_SESSION['limit1']+15;
    $query="select A.codigo, A.status, A.pedido_cli, A.data, A.pedidohora, A.val_ped, A.nf, A.datanf, A.horanf, A.entregue, A.entreguehora, A.faturado, A.chave, B.descri ";
	$query=$query."from venda as A, cliente as B where A.cliente=".$_SESSION['cliente']." and A.fechado='S' and A.cliente=B.codigo and A.diu='N' order by A.codigo desc limit ".$_SESSION['limit1'].",".$_SESSION['limit2'];
	$Qaux2 = mysqli_query($con, $query);

	include('consultar.php');
} else {include('erro.php');}    
?>