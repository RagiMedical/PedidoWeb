<?php
if (!isset($_SESSION)) {session_start();}
if (isset($_SESSION['tipo'])) {

	include('IniQaux.php');
	include('PedidoDiu.php');
} else {include('erro.php');} 
?>