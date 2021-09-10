<?php
if (!isset($_SESSION)) {session_start();}
if (isset($_SESSION["cliente"])) {
	require('coneccao.php');

	$_SESSION['limit1']=$_SESSION['limit1']+15;
	$query="select codigo, descri from produto where codforn=".$_SESSION["cliente"]." order by descri desc limit ".$_SESSION['limit1'].",".$_SESSION['limit2'];
	$Qaux2 = mysqli_query($con, $query);

	include('consultarFor.php');
} else {include('erro.php');}    
?>