<?php
if(!isset($_SESSION)){session_start();}
if (isset($_POST["codpro"])) {
	require('coneccao.php');

	$vProduto=$_POST["codpro"];
	$vQtde=$_POST["EDqtde"];
	$vPreco=$_POST["EDpreco"];
	$vTotal=round($vQtde*$vPreco,2);

	$query = "update prodpv set qtde=".$vQtde.", val_total=".$vTotal." where pedido=".$_SESSION["pedido"]." and produto=".$vProduto;
	$Qaux=@mysqli_query($con,$query);
 
	include('IniQaux.php');
	include('Pedido.php');
} else {include('erro.php');}
?>