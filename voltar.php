<?php
if(!isset($_SESSION)){session_start();}
if (isset($_SESSION["cliente"])) {
	//echo $_SESSION["forn"];
    include($_SESSION["ondevoltar"]);
} else {include('erro.php');}
?>
