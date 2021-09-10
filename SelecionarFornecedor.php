<?php
if(!isset($_SESSION)){session_start();}
if (isset($_POST["codcli"])) {
	require('coneccao.php');

	$vForn=$_POST["codfor"];
	$vBusca=$_POST['Ebusca'];
    $vPedido_cli=$_POST["EDpedido_cli"];
    $vCP=$_POST["CBcp"];
    $vObserv3=$_POST["EDobserv3"];
    $vObserv1=$_POST["EDobserv1"];
    $vEntrega=$_POST["entrega"];
    
    if ($_SESSION["pedido"]==0) {
        $query = "insert into venda (cliente,faturado,fechado,pedido_cli,condpag,observ1,observ3,entrega,usuario) values (".$_SESSION["cliente"].",'N','N','".$vPedido_cli."','".$vCP."','".$vObserv1."','".$vObserv3."','".$vEntrega."',".$_SESSION["usuario"].")";
        $Qaux=@mysqli_query($con,$query);	
	    $query = "select codigo from venda where cliente=".$_SESSION["cliente"]." and fechado='N' and usuario=".$_SESSION["usuario"];
        $Qaux=mysqli_query($con,$query);
        $vCampos = mysqli_fetch_array($Qaux);	
        $_SESSION["pedido"]=$vCampos[0];
    } else {
		$query = "update venda set pedido_cli='".$vPedido_cli."', condpag='".$vCP."', observ1='".$vObserv1."', observ3='".$vObserv3."', entrega='".$vEntrega."' where codigo=".$_SESSION["pedido"];
		$Qaux=@mysqli_query($con,$query);
    }
	$_SESSION['forn']=$vForn;
	$_SESSION['busca']=$vBusca;
 
	include('IniQaux.php');
	include('Pedido.php');
 
} else {include('erro.php');} 
?>