<?php
if(!isset($_SESSION)){session_start();}
if (isset($_POST["codpro"])) {
	require('coneccao.php');

	$vProduto=$_POST["codpro"];
	$vPreco=$_POST["preco"];
	$vUn=$_POST["unid"];
	$vQtde=$_POST["EDqtde"];
	$vTotal=round($vPreco*$vQtde,2);
    
    $query = "select max(ordem) from prodpv where pedido=".$_SESSION["pedido"];
    $Qaux=@mysqli_query($con,$query);
    $vCampos=mysqli_fetch_array($Qaux);	
    $vOrdem=$vCampos[0]+1;	
	$query = "insert into prodpv (pedido,ordem,produto,unid,qtde,pr_unit,val_total) values(".$_SESSION["pedido"].",".$vOrdem.",".$vProduto.",'UN',".$vQtde.",".$vPreco.",".$vTotal.")";
	$Qaux=@mysqli_query($con,$query);
    
	include('IniQaux.php');
	include('Pedido.php');
} else {include('erro.php');} 
 ?>