<?php
if(!isset($_SESSION)){session_start();}
if (isset($_SESSION["cliente"])) {
	$_SESSION['pedido']=0;
	$_SESSION['forn']='0';
	
    include($_SESSION["ondevoltar"]);
} else {include('erro.php');}
?>
