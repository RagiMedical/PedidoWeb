<?php
if(!isset($_SESSION)){session_start();}
?>
<html>
<head>
    <meta charset="UTF-8">
    <Title>Recibo Pedido DIU</Title>
    <link rel="stylesheet" type="text/css" href="css/ReciboDiu.css">
    
</head>
<body>
<?php
if (isset($vGuia)) {	
	require('coneccao.php');
	
    $vEntrega=$_SESSION['entrega'];
	$vEntrega=substr($vEntrega,8,2).'/'.substr($vEntrega,5,2).'/'.substr($vEntrega,0,4);
	$query = "SELECT * FROM prodpv WHERE pedido=".$_SESSION['pedido']; 
	$Qaux=@mysqli_query($con,$query);
	$vCampos=mysqli_fetch_assoc($Qaux);
        
		$vProduto=$vCampos["produto"];
		$vQtde=$vCampos["qtde"];
		$vPr_unit=$vCampos["pr_unit"];
		$vVal_total=$vCampos["val_total"];
		$vTotal=number_format($vVal_total,2,',','.');
		$query="SELECT descri,unimed FROM produto WHERE codigo=".$vProduto;    
		$Qaux=@mysqli_query($con,$query);
		$vCampos=mysqli_fetch_array($Qaux);
		$vNomeProduto=$vCampos["descri"];
		$vCodigounimed=$vCampos["unimed"];

		$vData=date('d/m/Y');
      	$vHora=date('H:i:s');
         
		$l='<form name="FreciboDiu" method="post" action="FinalizaDiu.php">';
		echo $l;
	$l='<div id="bloco1">';
	echo $l;		
	$l='<div id="cabecalho">
            <label class="cabe">
               <p>Seu Pedido será encaminhado em breve, Favor verifique se todos os dados estão Corretos e Click em CONFIRMAR PEDIDO</p>
            </label>
            <br/>
            <label class="cabe">
               <p>Abaixo o Resumo do seu Pedido</p>
            </label>
        </div>
         <div id="ragi">
            <label class="cabe">';
	echo $l;
	
	$l='<input type="hidden" name="val_ped" value="'.$vVal_total.'">';
	echo $l;
	echo $l;		
	$l='<p>RAGI MEDICAL COMÉRCIO DE MATERIAIS HOSPITALARES EIRELI</p></label></div>';
	echo $l;

	$l='</div>';
	echo $l;		
	
	$l='<div id="corpo">';
	echo $l;		
	
    $l='<label class="lb1"><p>Data:&nbsp;'.$vData.'</p></label>';
	echo $l;		
    $l='<label class="lb1"><p>Hora:&nbsp;'.$vHora.'</p></label>';
	echo $l;		
    $l='<label class="lb1"><p>Cliente:&nbsp;'.$_SESSION['nomecliente'].'</p></label>';
	echo $l;		
    $l='<label class="lb1"><p>Médico Solicitante:&nbsp;'.$_SESSION['nomemedico'].'</p></label><label class="lb2"></label><br>';
	echo $l;		
    $l='<label class="lb1"><p>Guia:</p></label><label class="lb2">&nbsp;'.$_SESSION['guia'].'</label>';
	echo $l;		
    $l='<label class="lb1"><p>Data do Procedimento:</p></label><label class="lb2">&nbsp;'.$vEntrega.'</label><br>';
	echo $l;		
    $l='<label class="lb1"><p>Codigo Unimed:</p></label><label class="lb2">&nbsp;'.$vCodigounimed.'</label>';
	echo $l;
    $l='<label class="lb1"><p>Nome do Produto:</p></label><label class="lb2">&nbsp;'.$vNomeProduto.'</label><br>';
	echo $l;		
    $l='<label class="lb1"><p>Observações:</p></label><label class="lb2">&nbsp;'.$_SESSION['observ1'].'</label>';
	echo $l;

	$l='</div>';
	echo $l;		

	$l='<div id="botoes">';
	echo $l;		
	$l='<input type="submit" class="voltar" value="VOLTAR" formaction="chamapedidoDiu.php"/>';
	echo $l;
	$l='</nav><input type="submit" class="button" value="CONFIRMAR PEDIDO"/></form>';
	echo $l;
	$l='</div>';
	echo $l;		
	$l='</form>';
	echo $l;
} else {include('erro.php');}    
?>
</body>
</html>