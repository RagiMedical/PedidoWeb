<?php
if(!isset($_SESSION)){session_start();}
if (isset($_SESSION['tipo'])) {
	require('coneccao.php');
		
	//$_SESSION['limit1']=0;
	//$_SESSION['limit2']=15;
	$query="select codigo, cod_prod_for, descri from produto where codforn=".$_SESSION["cliente"]." order by descri limit ".$_SESSION['limit1'].",".$_SESSION['limit2'];
	$Qaux2=mysqli_query($con, $query);
        
	include('consultarFor.php');
} else {include('erro.php');}
?>