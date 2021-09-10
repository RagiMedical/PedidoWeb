<?php		
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <Title>Solicitar Quantidade</Title>
    <link rel="stylesheet" type="text/css" href="css/PedirQtde.css">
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
    $l='<section><form name="fqtde" method="post" action="GravarItem.php">';
	echo $l;
    $l='<input type="hidden" name="codpro" value="'.$vProduto.'">';
	echo $l;
    $l='<input type="hidden" name="preco" value="'.$vPrecoP.'">';
	echo $l;
	$l='<input type="hidden" name="unid" value="'.$vUn.'">';
	echo $l;

	$l='<nav id="coluna-1"><fieldset id="campo">
            <nav id="cabecalho">
                <h3>Item Selecionado para o pedido de compra</h3>
            </nav>';
	echo $l;

	$l='</nav><br>';
	echo $l;
	
	$l='<fieldset class="parte2">
			<nav id="texto_informativo1">
                <label >Digite a quantidade do produto</label>
            </nav>
        </fieldset><br>';
	echo $l;
		
    $l='<nav class="box_quant"><label class="lb1">Cód.Cliente</label><br>';
	echo $l;
    $l='<input type="text" class="lb2" value="'.$vCodCliente.'" size="7" readonly></nav>';
	echo $l;
    $l='<nav class="box_quant"><label class="lb1">Descrição do Produto</label><br>';
	echo $l;
    $l='<input type="text" class="lb2" value="'.$vDescri.'" size="60" readonly></nav>';
	echo $l;

    $l='<nav class="box_quant"><label class="lb1">Quantidade</label><br>';
	echo $l;
    $l='<input type="text" name="EDqtde" id="EDqtde" required maxlength="6" value="'.$vQtde.'" size="6"/><br></nav>';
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
    $l='<input type="text" class="lb2" value="'.$vForn.' - '.$vNomeForn.'" size="15" readonly><br></nav>';
	echo $l;

	$l='<nav class="box_quant"><label class="lb1">Código EAN</label><br>';
	echo $l;
    $l='<input type="text" class="lb2" value="'.$vEan.'" size="12" readonly></nav>';
	echo $l;
	
    $l='<nav class="box_quant"><label class="lb1">Cód Ragi</label><br>';
	echo $l;
    $l='<input type="text" class="lb2" value="'.$vProduto.'" size="6" readonly></nav>';
	echo $l;
	
    $l='<nav class="box_quant"><label class="lb1">Código Unimed</label><br>';
	echo $l;
    $l='<input type="text" class="lb2" value="'.$vUnimed.'" size="10" readonly></nav>';
	echo $l;
            
	$l='<fieldset class="parte3">';
	echo $l;
    $l='<input type="submit" onclick="return ValidarQtde('.$vQtde.')" value="Gravar Item"/>';
	echo $l;
    $l='<input type="submit" formnovalidate value="Voltar" formaction="voltar.php"/>';
	echo $l;
    $l='</fieldset><br>';
	echo $l;
       		 
    $l='<nav class="coluna-2">
            <table>
               <thead>
                  <tr>
                     <td align="center" colspan="6"><strong> Últimos Pedidos Faturados deste item</strong></td>
                  </tr>
               </thead>
               <tr>
                  <th align="center" width="17%">Data</th>
                  <th align="center" width="15%">NF nº</th>
                  <th align="center" width="15%">Quant</th>
				  <th align="center" width="10%">Unid</th>
                  <th align="right" width="20%">Preço Unit</th>
                  <th align="right">Total</th>
               </tr>';
	echo $l;
	
    for ($i=1;$i<=10;$i++) {
        if ($vPro=@mysqli_fetch_assoc($Qaux)) {
            echo "<tr>";
            $l=Date('d/m/Y',StrToTime($vPro['data']));
            $l="<td align='center'>".$l."</td>";
            echo $l;
            $l="<td align='center'>".$vPro['nf']."</td>";
            echo $l; 
                  				  
            $l="<td align='right'>".$vPro['qtde']."</td>";
            echo $l;
            $l="<td align='right'>".$vPro['unid']."</td>";
            echo $l;
            $l=number_format($vPro['pr_unit'],2,',','.');
            $l="<td align='right'>".$l."</td>";
            echo $l;
            $l=number_format($vPro['total'],2,',','.');
            $l="<td align='right'>".$l."</td>";
            echo $l;  
            echo "</tr>"; 		   
        }
    }
	$l='</table></nav></form></section>';
} else {include('erro.php');}	
?>
</body>
</html>