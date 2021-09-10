<?php
if(!isset($_SESSION)){session_start();}
?>
<html>
<head>
    <meta charset="UTF-8">
    <Title>Solicitar Quantidade</Title>
    <link rel="stylesheet"  href="css/PedirQtde.css">
    <script language="javascript" type="text/javascript">
        function ValidarQtde(vPadrao) {
			var vQtde = fqtde.EDqtde.value;
			if (vPadrao>1) {
				if (vQtde%vPadrao>0) {
					alert('Quantidade deve ser Multiplo de : '+vPadrao);
					fqtde.EDqtde.focus();
				} else return true;
				return false;
			} else return true; 
		}
	</script>
</head>
<body>
<?php 
    if (isset($_POST['codcli'])) {
        require('coneccao.php');

        $vProduto=$_POST["codpro"];
        $vQtde=$_POST["qtde"];
		$vPedido_cli=$_POST["EDpedido_cli"];
		$vCP=$_POST["CBcp"];
		$vObserv3=$_POST["EDobserv3"];
		$vObserv1=$_POST["EDobserv1"];
		$vEntrega=$_POST["entrega"];
		 
		$query = "update venda set pedido_cli='".$vPedido_cli."', condpag='".$vCP."', observ1='".$vObserv1."', observ3='".$vObserv3."', entrega='".$vEtrega."' where codigo=".$_SESSION["pedido"];
		$Qaux=@mysqli_query($con,$query);
   
        $query = "SELECT * FROM produto WHERE codigo=".$vProduto;
        $Qaux=@mysqli_query($con,$query);
        $vCampos = mysqli_fetch_assoc($Qaux);
         
        $vEan=$vCampos["ean"];
        $vUnimed=$vCampos["unimed"];
        $vDescri=$vCampos["descri"];
         
        $vForn=$vCampos["codforn"];
        $vQtdePad=$vCampos["qtd_pad"];
         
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
         
        $query = "SELECT a.unid,a.qtde,a.pr_unit,a.val_total,b.data,b.pedido_cli,b.condpag FROM prodpv  a, venda b WHERE a.pedido=b.codigo and b.cliente=".$_SESSION["cliente"]." and a.produto=".$vProduto." and b.faturado='S' order by b.data desc limit 5";
        $Qaux=@mysqli_query($con,$query);
		
		// começa a tela
    	$l='<form name="fqtde" method="post" action="GravarQtde.php">';
		echo $l;
        $l='<input type="hidden" name="codpro" value="'.$vProduto.'">';
		echo $l;
		$l='<input type="hidden" name="EDpreco" value="'.$vPrecoP.'">';
		echo $l;

        $l='<nav id="coluna-1">
            <fieldset id="campo">
                <nav id="cabecalho">
					<h3>Alterar quantidade no Item Selecionado para o pedido de compra</h3>
                </nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Cód.Cliente</label><br>';
		echo $l;
		$l='<input type="text" class="lb2" value="'.$vCodCliente.'" size="10" readonly></nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Descrição do Produto</label><br>';
		echo $l;
		$l='<input type="text" class="lb2" value="'.$vDescri.'" size="60" readonly></nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Quantidade</label><br>';
		echo $l;
		$l='<input type="text" name="EDqtde" required maxlength="6" value="'.$vQtde.'" size="6"/><br></nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Unid</label><br>';
		echo $l;
		$l='<input type="text" class="lb2" value="'.$vUn.'" size="3" readonly></nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Preço</label><br>';
		echo $l;
		$l='<input type="text" class="lb2" value="'.$vPreco.'" size="6" readonly><br></nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Fornecedor</label><br>';
		echo $l;
		$l='<input type="text" class="lb2" value="'.$vForn.' - '.$vNomeForn.'" size="15" readonly></nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Código EAN</label><br>';
		echo $l;
		$l='<input type="text" class="lb2" value="'.$vEan.'" size="12" readonly></nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Código Ragi</label><br>';
		echo $l;
		$l='<input type="text" class="lb2" value="'.$vProduto.'" size="7" readonly></nav>';
		echo $l;
		$l='<nav class="box_quant"><label class="lb1">Código Unimed</label><br>';
		echo $l;
		$l='<input type="text" class="lb2" value="'.$vUnimed.'" size="10" readonly></nav>';
		echo $l;
		$l='</fieldset></nav>';
		echo $l;

		$l='<fieldset class="parte2">
            <nav id="texto_informativo1">
                 <label >Texto deve vir do cadastro do produto ou estudar se deve vir da tabela do cliente vamos gravar como memo na tabcli ?</label>
            </nav>
        </fieldset>';
		echo $l;
		$l='<fieldset class="parte3">';
		echo $l;
        $l='<input type="submit" onclick="return ValidarQtde('.$vQtdePad.')" value="Gravar Item"/>';
		echo $l;
        $l='<input type="submit" formnovalidate value="Voltar" formaction="voltar.php"/></fieldset><br>';
		echo $l;
      	 
        $l='<nav class="coluna-2">
            <table>
               <thead>
                  <tr>
                     <td align="center" colspan="6"><strong> Ùltimos Pedidos Faturados </strong></td>
                  </tr>
               </thead>
               <tr>
                  <th align="center" width="17%">Data</th>
                  <th align="center" width="15%">NF nº</th>
                  <th align="center" width="15%">Quant</th>
                  <th align="center" width="10%">Unid</th>				  
                  <th align="center" width="20%">Preço Unit</th>
                  <th align="center">Valor Total</th>
               </tr>';
		echo $l;
		
        for ($i=1;$i<=10;$i++) {
            if ($vPro=@mysqli_fetch_array($Qaux)) {
                echo "<tr>";
                $l=Date('d/m/Y',StrToTime($vPro['data']));
                $l="<td align='center'>".$l."</td>";
                echo $l;
                $l="<td align='center'>".$vPro['pedido_cli']."</td>";
                echo $l; 
                $l="<td align='right'>".$vPro['qtde']."</td>";
                echo $l;
                $l=number_format($vPro['pr_unit'],2,',','.');
                $l="<td align='right'>".$l."</td>";
                echo $l;
                $l=number_format($vPro['val_total'],2,',','.');
                $l="<td align='right'>".$l."</td>";
                echo $l;  
                echo "</tr>"; 		   
            }
        }
        $l='</table></nav></form>';
		echo $l;
	} else {include('erro.php');}	
?>
</body>
</html>