<?php
if(!isset($_SESSION)){session_start();}
if (isset($_POST["codcli"])) {
    require('coneccao.php');
		 
    $vProduto=$_POST["codpro"];
    $vPedido_cli=$_POST["EDpedido_cli"];
    $vCP=$_POST["CBcp"];
    $vObserv3=$_POST["EDobserv3"];
    $vObserv1=$_POST["EDobserv1"];
    $vEntrega=$_POST["entrega"];
    
	$vContinua=True;	
    if ($_SESSION["pedido"]=='' or $_SESSION["pedido"]==0 ) {
        if ($vEntrega=='') {
            $query="insert into venda (cliente,faturado,fechado,pedido_cli,condpag,observ1,observ3,usuario) values (".$_SESSION["cliente"].",'N','N','".$vPedido_cli."','".$vCP."','".$vObserv1."','".$vObserv3."',".$_SESSION["usuario"].")";
        } else {
            $query="insert into venda (cliente,faturado,fechado,pedido_cli,condpag,observ1,observ3,entrega,usuario) values (".$_SESSION["cliente"].",'N','N','".$vPedido_cli."','".$vCP."','".$vObserv1."','".$vObserv3."','".$vEntrega."',".$_SESSION["usuario"].")";
        }
        $Qaux=@mysqli_query($con,$query);	
	    $query="select max(codigo) from venda where cliente=".$_SESSION["cliente"]." and fechado='N' and usuario=".$_SESSION["usuario"];
        $Qaux=mysqli_query($con,$query);
        $vCampos = mysqli_fetch_array($Qaux);	
        $_SESSION["pedido"]=$vCampos[0];
    } else {
        if ($vEntrega=='') {
            $query="update venda set pedido_cli='".$vPedido_cli."', condpag='".$vCP."', observ1='".$vObserv1."', observ3='".$vObserv3."' where codigo=".$_SESSION["pedido"];
        } else {
            $query="update venda set pedido_cli='".$vPedido_cli."', condpag='".$vCP."', observ1='".$vObserv1."', observ3='".$vObserv3."', entrega='".$vEntrega."' where codigo=".$_SESSION["pedido"];
        }
		$Qaux=@mysqli_query($con,$query);
 		$query = "select codigo from prodpv where pedido=".$_SESSION["pedido"]." and produto=$vProduto";
        $Qaux=mysqli_query($con,$query);
        if (mysqli_num_rows($Qaux)>0) {
		    echo "<script>alert('Produto JÁ Selecionado !...');</script>";
		    $vContinua=False;
		} else {$vContinua=True;}   
    }
	
	if ($vContinua) {	 
 
         $query = "SELECT * FROM produto WHERE codigo=".$vProduto;
         $Qaux=@mysqli_query($con,$query);
         $vCampos = mysqli_fetch_assoc($Qaux);
         
         $vEan=$vCampos["ean"];
         $vUnimed=$vCampos["unimed"];
         $vDescri=$vCampos["descri"];
         
         $vForn=$vCampos["codforn"];
         $vQtde=$vCampos["qtd_pad"];
         
         $query = "SELECT * FROM tabcli WHERE cliente=".$_SESSION["cliente"]." and produto=".$vProduto;
         $Qaux=@mysqli_query($con,$query);
         $vCampos = mysqli_fetch_assoc($Qaux);
         
         $vCodCliente=$vCampos["prod_cli"];
         $vPrecoP=$vCampos['pr_unit'];
         $vPreco=number_format($vPrecoP,2,',','.');
         $vPrecoP=strval($vPrecoP);
         $vPrecoP=str_replace(',','.',$vPrecoP);
         $vUn=$vCampos["unid"];
         
         $query = "SELECT * FROM fornec WHERE codigo=".$vForn;
         $Qaux=@mysqli_query($con,$query);
         $vCampos = mysqli_fetch_assoc($Qaux);
         
         $vNomeForn=$vCampos["descri"];
         
         $query = "SELECT * FROM prodnota WHERE cliente=".$_SESSION["cliente"]." and produto=".$vProduto." order by data desc";
         $Qaux=@mysqli_query($con,$query);
		 
		 include('PedirQtde.php');
		 
    } else {include('voltar.php');}		 
} else {include('erro.php');} 
?>
