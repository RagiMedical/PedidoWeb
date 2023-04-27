<?php
if (!isset($_SESSION)) {session_start();}
if (isset($_SESSION["cliente"])) {
	require('coneccao.php');
	
    $_SESSION['limit1']=$_SESSION['limit1']-15;
    $query = "select * from venda where cliente=".$_SESSION['cliente']." and PedUnico='S' and fechado='S' and faturado<>'X' and (datanf IS NULL or datanf > DATE_ADD(now(),INTERVAL  -2 MONTH) ) order by codigo desc limit ".$_SESSION['limit1'].",".$_SESSION['limit2'];
    $Qaux2 = mysqli_query($con, $query);
	include('consultarPedUnico.php');
} else {include('erro.php');}
?>