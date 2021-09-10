<?php
if(!isset($_SESSION)){session_start();}
if (isset($_POST["pedido"])) {
	$_SESSION["pedido"]=$_POST['pedido'];
    $_SESSION["ondevoltar"]='chamaconsultar.php';
    
    $EnviaSms='N';
	include('ReciboPedido.php');
} else {include('erro.php');}
?>
