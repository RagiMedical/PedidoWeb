<?php
if (!isset($_SESSION)) {session_start();}
if (isset($_SESSION["cliente"])) {
	require('coneccao.php');
	
    $_SESSION['limit1']=$_SESSION['limit1']+15;
	include('FichaEstoqueDiu.php');
} else {include('erro.php');}
?>