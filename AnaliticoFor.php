<?php		
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <Title>Analítico das Vendas</Title>
    <link rel="stylesheet"  href="css\consultar.css">
</head>
<body>
<?php
if (isset($_POST['mes'])) {
    require('coneccao.php');
    require('util.php');
    
    
    if ($_SESSION['mes']=='') {$vMA=strval($_POST['mes']).strval($_POST['ano']);}
    else {$vMA=$_SESSION['mes'];}
    
    //$vMA=strval($_POST['mes']).strval($_POST['ano']);
    if (strlen($vMA)<6) {$vMA='0'.$vMA;}
    $_SESSION['mes']=$vMA;
    
    $vMes=substr($vMA,0,2);
    $vAnoi=substr($vMA,2,4);
    $vAnof=$vAnoi;
    $vMesf=intval($vMes)+1;
    if ($vMesf<10) {$vMesf='0'.strval($vMesf);}
    else {
       if ($vMesf>12) {$vMesf='01';$vAnof=strval(intval($vAnoi)+1);}
       else {$vMesf=strval($vMesf);}
    }
    if (strlen($vMes)==1) {$vMes='0'.$vMes;}
    $mes=['01'=>'Janeiro','02'=>'Fevereiro','03'=>'Março','04'=>'Abril','05'=>'Maio','06'=>'Junho','07'=>'Julho','08'=>'Agosto','09'=>'Setembro','10'=>'Outubro','11'=>'Novembro','12'=>'Dezembro'];
    $vNomeMes=$mes[$vMes];
    
	$l='<form id="f_consultar" method="post" target="_self">';
	echo $l;
	$l='<fieldset class="cab">';
	echo $l;
	$l='<img class="img" src="Logo_Ragi1.png">';
	echo $l;
	
	$l='<input type="hidden" name="mes" value="'.$vMes.'">';
	echo $l;

	echo '<nav id="texto_cima"><p>FORNECEDOR : '.$_SESSION['nomecliente'].'</p>';
	echo '<p>Usuário : '.$_SESSION['nomeusuario'].'</p></nav>';
			
	$l='</fieldset>';
	echo $l;
	$l='<fieldset class="corpo"><br>';
	echo $l;

    $vData1Sql=$vAnoi.'-'.$vMes.'-01';
    $vData2Sql=$vAnof.'-'.$vMesf.'-01';
    $query="SELECT date_format(a.data,'%d/%m/%Y') as data,a.qtde,a.produto,a.cliente,a.nf,b.descri as nomecliente,b.cnpj,c.descri as nomeproduto,c.cod_prod_for,b.cidade FROM prodnota a, cliente b, produto c WHERE a.produto=c.codigo and a.cliente=b.codigo and c.codforn=".$_SESSION['cliente']." and data>='".$vData1Sql."' and data<'".$vData2Sql."' order by c.descri,a.data limit ".$_SESSION['limit1'].",".$_SESSION['limit2'];
    $Qaux3=@mysqli_query($con,$query);
    
	$Xls='<table Align="center"><thead><tr>';
	$l='<td align="center" class="cab1" colspan="9"><strong>Vendas de '.$vNomeMes.' / '.$vAnoi.'</strong></td>';
    $Xls=$Xls.$l;
    $l='</tr></thead>';
    $Xls=$Xls.$l;
    
	$l='<tr><th class="cab2" align="left" width="25%">Nome do Produto</th>';
	$l=$l.'<th class="cab2" align="left" width="5%">Código</th>';
	$l=$l.'<th class="cab2" align="right" width="3%">Qtde</th>';
	$l=$l.'<th class="cab2" align="center" width="8%">Data</th>';
	$l=$l.'<th class="cab2" align="left" width="10%">CNPJ</th>';
	$l=$l.'<th class="cab2" align="left" width="34%">Nome do Cliente</th>';
	$l=$l.'<th class="cab2" align="left" width="12%">Cidade</th>';
	$l=$l.'<th class="cab2" align="center" width="3%">UF</th>';
	$l=$l.'<th class="cab2" align="center" width="4%">NF</th>';
    $l=$l.'</tr>';
    $Xls=$Xls.$l;
    $prox='';
    
	for ($i=1;$i<=15;$i++) {
        if ($vPro=@mysqli_fetch_array($Qaux3)) {
            $vCnpj=substr($vPro['cnpj'],0,2).'.'.substr($vPro['cnpj'],2,3).'.'.substr($vPro['cnpj'],5,3).'/'.substr($vPro['cnpj'],8,4).'-'.substr($vPro['cnpj'],12,2);
            $query="SELECT descri,uf from cidade where codigo=".$vPro['cidade'];
            $Qaux4=@mysqli_query($con,$query);
            $vCidade=@mysqli_fetch_assoc($Qaux4);

            $l="<tr>
			<td style='font-family:calibri;font-size:14px;' align='left'>".$vPro['nomeproduto']."</td>
			<td style='font-family:calibri;font-size:14px;' align='center'>".$vPro['cod_prod_for']."</td>
			<td style='font-family:calibri;font-size:14px;' align='right'>".number_format($vPro['qtde'],0,',','.')."</td>
			<td style='font-family:calibri;font-size:14px;' align='center'>".$vPro['data']."</td>
			<td style='font-family:calibri;font-size:14px;' align='center'>".$vCnpj."</td>
			<td style='font-family:calibri;font-size:14px;' align='left'>".$vPro['nomecliente']."</td>
			<td style='font-family:calibri;font-size:14px;' align='left'>".substr($vCidade['descri'],0,25)."</td>
			<td style='font-family:calibri;font-size:14px;' align='center'>".$vCidade['uf']."</td>
			<td style='font-family:calibri;font-size:14px;' align='center'>".$vPro['nf']."</td>
            </tr>";
			
            $Xls=$Xls.$l;
        } else {
            $l="<tr>";
            for ($j=1;$j<=10;$j++) {$l=$l."<td>&nbsp</td>"; }
            $l=$l."</tr>"; 	
            $Xls=$Xls.$l;
            $prox='disabled';
        }
    }
    $l='</table><br>';
    $Xls=$Xls.$l;
    echo $Xls;
    
	$l='</fieldset>';
    echo $l;
	
	$l='<div style="text-align: center;" id="teste">';
    echo $l;
	$l='<input type="submit" class="button" formnovalidate value="Gerar Planilha" formaction="GeraPlanilhaExcel.php"/>';
	echo $l;
	$l='<input type="submit" class="button" formnovalidate value="Voltar" formaction="chamaconsultarFor.php"/>';
	echo $l;
    
	$l='<input type="submit" class="anteprox" formnovalidate '.$prox.' value="Próximo" formaction="ConsultaForProximoAnalitico.php"/>';
	echo $l;
    if ($_SESSION['limit1']>14) {$ant='';} else {$ant='disabled';}
	$l='<input type="submit" class="anteprox" formnovalidate '.$ant.' value="Anterior" formaction="ConsultaForAnteriorAnalitico.php"/>';
	echo $l;
	$l='</div>';
    echo $l;
	$l='</form>';
    echo $l;
} else {include('erro.php');}	
?>
</body>
</html>
