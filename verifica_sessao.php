<?php
if(!isset($_SESSION)){
	session_start();
}
if(empty($_SESSION['cliente'])){
	
//	$_SESSION['tipoerro']=2;
	//$_SESSION['voltarpara']="index.php";
    //header('Refresh:0; /pedidoweb/redirect1.php');	
}
?>