<?php
if(!isset($_SESSION)){session_start();}
    require('coneccao.php');
    $f=$_SESSION['forn'];
	$f=intval($f);
    
	if ($_SESSION['tipo']=='1') { //pedidoweb
		$query = "SELECT a.condpag,b.descri FROM tabpag a, condpag b WHERE a.cliente=".$_SESSION['cliente']." and a.condpag=b.codigo order by a.codigo";    
		$Qaux1=@mysqli_query($con,$query);
	
		$o=" order by b.descri";
		if ($f>0) { 	
			$query = "SELECT a.produto,b.descri,a.unid,a.pr_unit FROM tabcli a, produto b WHERE a.cliente=".$_SESSION['cliente']." and a.produto=b.codigo and b.ativo='S' and b.codforn=".$f;	
		} else {
			$query="SELECT a.produto,b.descri,a.unid,a.pr_unit FROM tabcli a, produto b WHERE a.cliente=".$_SESSION['cliente']." and a.produto=b.codigo and b.ativo='S'"; 
		}
		if ($_SESSION['busca']<>'') { $query=$query.' and b.descri like "'.strtoupper($_SESSION['busca']).'%"';}
		$query=$query.$o;
		$Qaux2=@mysqli_query($con,$query);
	} else if ($_SESSION['tipo']=='2' or $_SESSION['tipo']=='3') {  //diu 
		$query = "SELECT codigo,descri,unid,pr_unit,unimed FROM produto WHERE diu='S' order by ordem";
		$Qaux2=@mysqli_query($con,$query);
	}else if ($_SESSION['tipo']=='6') {  //diu 
		$query = "SELECT codigo,descri,unid,pr_unit,unimed FROM produto WHERE PedUnico='S' order by ordem";
		$Qaux2=@mysqli_query($con,$query);
	}
	
	$query="SELECT * FROM venda WHERE cliente=".$_SESSION["cliente"]." and fechado='N' and usuario=".$_SESSION['usuario'];
	$Qaux3=@mysqli_query($con,$query);
	$vCampos=@mysqli_fetch_assoc($Qaux3);	  
	if (@mysqli_num_rows($Qaux3)>0) {
        $_SESSION['pedido']=$vCampos["codigo"];
        $_SESSION['condpag']=$vCampos['condpag'];
        $_SESSION['pedido_cli']=$vCampos['pedido_cli'];
        $_SESSION['observ1']=$vCampos['observ1'];
        $_SESSION['observ3']=$vCampos['observ3'];
        $_SESSION['entrega']=$vCampos['entrega'];
        if ($_SESSION['tipo']=='2') {
            $_SESSION['guia']=$vCampos['guia'];
            $_SESSION['observ1']=$vCampos['observ1'];
            $_SESSION['medico']=$vCampos['medico'];
            $query="SELECT descri FROM medcli WHERE codigo=".$vCampos['medico'];
            $Qaux3=@mysqli_query($con,$query);
            $vCampos=@mysqli_fetch_array($Qaux3);
            $_SESSION['nomemedico']=$vCampos[0];
        }
	} else {
        $_SESSION['pedido']=0;
        $_SESSION['condpag']='';
        $_SESSION['pedido_cli']='';
        $_SESSION['observ1']='';
        $_SESSION['observ3']='';
        $_SESSION['entrega']=date('Y-m-d');
        if ($_SESSION['tipo']=='2') {
            $_SESSION['guia']='';
            $_SESSION['observ1']='';
            $_SESSION['medico']=0;
            $_SESSION['nomemedico']='';
        }
    }
    
	$query = "SELECT a.produto,b.descri,a.unid,a.qtde,a.pr_unit,a.val_total,c.condpag,c.pedido_cli,c.observ1,c.observ3 FROM prodpv a, produto b, venda c WHERE a.pedido=c.codigo and a.produto=b.codigo and a.pedido=".$_SESSION['pedido']." order by a.ordem desc";    
	$Qaux3=@mysqli_query($con,$query);

	$query = "SELECT b.codforn,c.descri FROM tabcli a, produto b, fornec c WHERE a.cliente=".$_SESSION['cliente']." and a.produto=b.codigo and b.ativo='S' and b.codforn=c.codigo  group by b.codforn,c.descri order by c.descri";    
	$Qaux4=@mysqli_query($con,$query);

	$query = "SELECT sum(val_total) FROM prodpv WHERE pedido=".$_SESSION['pedido']; 
	$Qaux=@mysqli_query($con,$query);
    $vCampos=@mysqli_fetch_array($Qaux);
	$_SESSION['total']=$vCampos[0];

?>