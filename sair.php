<?php
if (isset($_POST['codcli'])) {

	require('coneccao.php');
	include('escolhe.php');

	if ($_SESSION['pedido']>0) {
        if ($_SESSION['tipo']=='1') {
            $vPedido_cli=$_POST["EDpedido_cli"];
            $vCP=$_POST["CBcp"];
            $vObserv3=$_POST["EDobserv3"];
            $vObserv1=$_POST["EDobserv1"];
            $vEntrega=$_POST["entrega"];
		
            $query="update venda set pedido_cli='".$vPedido_cli."', condpag='".$vCP."', observ1='".$vObserv1."', observ3='".$vObserv3."', entrega='".$vEntrega."' where codigo=".$_SESSION['pedido'];
            $Qaux=@mysqli_query($con,$query);
        }
        echo "<script>alert('Pedido ainda NÃO Enviado !..., Entre de novo em DIGITAR PEDIDO para ENVIAR O PEDIDO');</script>";		 
	}
} else {include('erro.php');}
?>