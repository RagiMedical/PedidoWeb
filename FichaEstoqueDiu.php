<!DOCTYPE html>
<?php
	include('verifica_sessao.php');
	if(!isset($_SESSION)) {session_start();}
	$vProduto=$_POST["codpro"];
    
	require('coneccao.php');

	$query = "SELECT descri,unimed FROM produto WHERE codigo=".$vProduto;
	$Qaux=@mysqli_query($con,$query);
	$vCampos = mysqli_fetch_assoc($Qaux);
	$vNomeProduto=$vCampos["descri"].' - '.$vCampos["unimed"];
	
	$vDataIni='01/08/2019';
	$query="SELECT sum(a.qtde) as qtde from prodpv a, venda b where a.produto=".$vProduto." and a.pedido=b.codigo and b.ES='E' and b.data<'".$vDataIni."'";
	$Qaux=@mysqli_query($con,$query);
	$vCampos=@mysqli_fetch_assoc($Qaux);
	$vSaldo=$vCampos["qtde"];

	$query="SELECT sum(a.qtde) as qtde from prodpv a, venda b where a.produto=".$vProduto." and a.pedido=b.codigo and b.ES='S' and b.data<'".$vDataIni."'"; 
	$Qaux=@mysqli_query($con,$query);
	$vCampos=@mysqli_fetch_array($Qaux);
	$vSaldo=$vSaldo-$vCampos["qtde"];
	
	$query = "SELECT a.qtde,b.data,b.guia,b.ES,b.nf,b.status,c.descri FROM prodpv a, venda b, cliente c WHERE a.produto=".$vProduto." and a.pedido=b.codigo and b.cliente=c.codigo order by b.data  limit ".$_SESSION['limit1'].",".$_SESSION['limit2'];
	$Qaux=@mysqli_query($con,$query);
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, charset=UTF-8">
    <Title>Ficha Produto</Title>
    <link rel="stylesheet"  href="css/FichaEstoqueDiu.css">
</head>
<body class="fadeIn"> 
    <form id="FichaEstoqueDiu" method="post" >
        <div id="cabecalho">
            <fieldset id="Box_imagem">                             
                <img src="Logo_Ragi1.png">                  
            </fieldset>
            <fieldset id="nomeproduto">
                <label class="titulo">FICHA DE ESTOQUE DO PRODUTO</label><br><br>
                <label class="titulo"><?php echo $vNomeProduto;?></label>
            </fieldset> 
            <fieldset id="ImagemUnimed">                             
                <img src="Logo_Ragi1.png">                  
            </fieldset>
		</div>
        <input type="hidden" name="codpro" value="<?php echo $vProduto;?>">
        <div id="corpo">
			<fieldset>
				<table id="tabela" Align="center">
				    <tr>
                        <th align="center" width="10%">Data</th>
						<th align="left"   width="55%">Cliente / Fornecedor</th>
						<th align="left"   width="10%">Guia / NF</th>
                        <th align="center" width="4%">Status</th>
						<th align="right"  width="7%">Entrada</th>
						<th align="right"  width="7%">Saída</th>
						<th align="right"  width="7%">Saldo</th>
                    </tr>
					<tr>
						<td class="tdverde" align='center'><?php echo $vDataIni;?></td>
						<td class="tdverde" align='left'>Saldo Anterior</td>
						<td class="tdverde" align='left'></td>
						<td class="tdverde" align='center'></td>
						<td class="tdverde" align='right'></td>
						<td class="tdverde" align='right'></td>
						<td class="tdverde" align='right'><?php echo $vSaldo;?></td>
                    </tr>
                    <?php 
                        $prox='';
                        for ($i=1;$i<=20;$i++) {
                            if ($vPro=@mysqli_fetch_array($Qaux)) {
                                echo "<tr>";
								$d=$vPro['data'];
								$d=explode('-',$d);
	                            $d=$d[2].'/'.$d[1].'/'.$d[0];
							    if ($i%2==0) {$l1="<td class='tdverde' ";} else {$l1="<td class='tdbranco' ";}
					            $l=$l1."align='center'>".$d."</td>";
								echo $l;
								if ($vPro['ES']=='E') {	
								    $l=$l1."align='left' style='margin-left:5px;'>".$vPro['descri']."</td>";
								    echo $l;
									echo $l1."align='right'>&nbsp</td>";
								    $l=$l1."align='left'>".$vPro['nf']."</td>";
								    echo $l;
									$l=$l1."align='center'>Faturado</td>";
								    echo $l;
									$l=$l1."align='right'>".$vPro['qtde']."</td>";
									echo $l;
									echo $l1."align='right'>&nbsp</td>";
									$vSaldo=$vSaldo+$vPro['qtde'];	   
								} else {
									$l=$l1."align='left'>".$vPro['descri']."</td>";
									echo $l;
									$l=$l1."align='left'>".$vPro['guia']."</td>";
									echo $l;
									$l=$l1."align='center'>".$vPro['status']."</td>";
									echo $l;
									echo $l1."align='right'>&nbsp</td>";
									$l=$l1."align='right'>".$vPro['qtde']."</td>";
									echo $l;
									$vSaldo=$vSaldo-$vPro['qtde'];	   
								}
								$l=$l1."align='right'>".$vSaldo."</td>";
								echo $l;
								echo "</tr>"; 		   
                            } else {
								echo "<tr>";
								for ($j=1;$j<=7;$j++) { echo "<td>&nbsp</td>"; }
								echo "</tr>";
                                $prox='disabled';                                
                            }
                        }	   
                    ?>
                </table>
			</fieldset>
        </div>
		 
        <div id="rodape">
            <input type="submit" id="voltar" value="Sair / Cancelar" formaction="consultaestoquediu.php"/>
             <?php
                $l='<input type="submit" class="paginacao" formnovalidate '.$prox.' value="Próximo" formaction="EstoqueDiuProximo.php"/>';
                echo $l;
                if ($_SESSION['limit1']>14) {$ant='';} else {$ant='disabled';}
                $l='<input type="submit" class="paginacao" formnovalidate '.$ant.' value="Anterior" formaction="EstoqueDiuAnterior.php"/>';
                echo $l;
            ?>
    	</div>
		
    </form>
</body>
</html>
