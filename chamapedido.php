<?php
if (!isset($_SESSION)) {session_start();}
if (isset($_SESSION['tipo'])) {
		
	include('IniQaux.php');
	include('Pedido.php');
} else {include('erro.php');} 
?>