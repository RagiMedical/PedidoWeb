<?php
if(!isset($_SESSION)){session_start();}
if (isset($_SESSION['tipo'])) {
	require('coneccao.php');
		
	$_SESSION['limit1']=0;
	$_SESSION['limit2']=15;
	$query="select codigo, cod_prod_for, descri from produto where diu='S' order by descri";
	$Qaux2=mysqli_query($con, $query);
        
	include('ConsultarDiuPro.php');
} else {include('erro.php');}
?>