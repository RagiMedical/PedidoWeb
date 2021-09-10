<?php
if(!isset($_SESSION)) {session_start();}
if (isset($_POST['codpro'])) {
	require('coneccao.php');
    
	$_SESSION['guia']=$_POST["EDguia"];
	$_SESSION['entrega']=$_POST["entrega"];
	$_SESSION['observ1']=$_POST["EDobserv1"];
	$vProduto=$_POST["codpro"];
	$vGuia=$_POST["EDguia"];
    
	$_SESSION['medico']=$_POST["medcli"];
    $query1="select descri from medcli where codigo=".$_SESSION['medico'];
    $Qaux=mysqli_query($con,$query1);
    $vCampos=mysqli_fetch_array($Qaux);
	$_SESSION['nomemedico']=$vCampos['descri'];
	
	$query="select pr_unit from produto where codigo=".$vProduto;
	$Qaux=mysqli_query($con,$query);
	$vCampos = mysqli_fetch_array($Qaux);	
	$vPr_unit=$vCampos["pr_unit"];
    $guiaOK=True;
    
    if ($_SESSION['pedido']==0) {
        $query1="select codigo from venda where guia='".$vGuia."'";
        $Qaux=mysqli_query($con,$query1);
        if (@mysqli_num_rows($Qaux)>0) {
            echo "<script>alert('Guia já cadastrada Anteriormente !...');</script>";
            $guiaOK=False;
            include('chamapedidoDiu.php');
        } else {
            $query1="insert into venda (cliente,faturado,fechado,guia,entrega,observ1,diu,usuario,medico) values(".$_SESSION['cliente'].",'N','N','".$_SESSION['guia']."','".$_SESSION['entrega']."','".$_SESSION['observ1']."','S',".$_SESSION['usuario'].",".$_SESSION['medico'].")";
            $Qaux=mysqli_query($con,$query1);
            $query="select max(codigo) from venda where cliente=".$_SESSION['cliente']." and usuario=".$_SESSION['usuario']." and fechado='N'";
            $Qaux=mysqli_query($con,$query);
            $vCampos = mysqli_fetch_array($Qaux);	
            $_SESSION['pedido']=$vCampos[0];
		
            $query="insert into prodpv (pedido,ordem,produto,unid,qtde,pr_unit,val_total) values(".$_SESSION['pedido'].",1,".$vProduto.",'UN',1,".$vPr_unit.",".$vPr_unit.")";
            $Qaux=@mysqli_query($con,$query);
        }
    } else {
        $query1="select codigo from venda where codigo<>".$_SESSION['pedido']." and guia='".$vGuia."'";
        $Qaux=mysqli_query($con,$query1);
        if (@mysqli_num_rows($Qaux)>0) {
            echo "<script>alert('Número de Guia já cadastrado !...');</script>";
            $guiaOK=False;
            include('chamapedidoDiu.php');
        } else {
            $query="update venda set guia='".$_SESSION['guia']."',entrega='".$_SESSION['entrega']."',observ1='".$_SESSION['observ1']."', medico=".$_SESSION['medico']." where codigo=".$_SESSION['pedido'];
            $Qaux=mysqli_query($con,$query);
            $query="update prodpv set produto=".$vProduto.",pr_unit=".$vPr_unit.",val_total=".$vPr_unit." where pedido=".$_SESSION['pedido'];
            $Qaux=@mysqli_query($con,$query);
        }    
    }

	if ($guiaOK) {include('ReciboPedidoDiu.php');}
    
} else {include('erro.php');}    
?>
