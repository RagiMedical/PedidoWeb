<?php		
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <Title>Analítico das Vendas DIU</Title>
    <link rel="stylesheet" href="css\consultar.css">
</head>
<body>
<?php
if (isset($_POST['mes'])) {
    require('coneccao.php');
    require('util.php');
    
    if ($_SESSION['mes']=='') {$vMA=strval($_POST['mes']);}
    else {$vMA=$_SESSION['mes'];}
    $_SESSION['mes']=$vMA;
    
    $Produto=substr($vMA,0,3);
    $NomeProduto=TrazCampoC('produto','descri',$Produto);

    $vMes=substr($vMA,3,2);
    $vAnoi=substr($vMA,5,4);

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
    $query="SELECT a.pedido,a.qtde,a.lote,date_format(b.data,'%d/%m/%Y') as data,b.guia,b.faturado,c.descri as nomecliente, d.descri as nomemedico, d.crm FROM prodpv a, venda b, cliente c, medcli d WHERE a.produto=".$Produto." and a.pedido=b.codigo and b.fechado='S' and b.cliente=c.codigo and b.medico=d.codigo and b.cliente=d.cliente and b.data>='".$vData1Sql."' and b.data<'".$vData2Sql."' order by b.data limit ".$_SESSION['limit1'].",".$_SESSION['limit2'];
    $Qaux3=@mysqli_query($con,$query);
    
	$Xls='<table Align="center"><thead><tr>';
	$l='<td align="center" class="cab1" colspan="9"><strong>Vendas de '.$vNomeMes.' / '.$vAnoi.' -- Produto: '.$NomeProduto.'</strong></td>';
    $Xls=$Xls.$l;
    $l='</tr></thead>';
    $Xls=$Xls.$l;
    
	$l='<tr>';
    $l=$l.'<th class="cab2" align="left" width="4%">PedWeb</th>';
    $l=$l.'<th class="cab2" align="left" width="27%">Nome do Medico</th>';
	$l=$l.'<th class="cab2" align="left" width="6%">CRM</th>';
	$l=$l.'<th class="cab2" align="left" width="20%">Nome da Clínica</th>';
	$l=$l.'<th class="cab2" align="left" width="9%">Guia</th>';
	$l=$l.'<th class="cab2" align="center" width="8%">Data</th>';
	$l=$l.'<th class="cab2" align="right" width="4%">Qtde</th>';
	$l=$l.'<th class="cab2" align="left" width="9%">Lote</th>';
    $l=$l.'<th class="cab2" align="center" width="13%">Status</th>';
    $l=$l.'</tr>';
    $Xls=$Xls.$l;
    $prox='';
    
	for ($i=1;$i<=15;$i++) {
        if ($vPro=@mysqli_fetch_array($Qaux3)) {
            if ($vPro['faturado']=='N') {$Status='Digitado';}
            if ($vPro['faturado']=='D') {$Status='Em Andamento';}
            if ($vPro['faturado']=='E') {$Status='Entregue';}
            if ($vPro['faturado']=='F') {$Status='Faturado';}
            if ($vPro['faturado']=='C') {$Status='Cancelado';}
            if ($vPro['faturado']=='2') {$Status='Duplicidade';}
            if ($vPro['faturado']=='U') {$Status='Unimed Entregou';}
            $l="<tr>
			<td style='font-family:calibri;font-size:14px;' align='left'>".$vPro['pedido']."</td>
			<td style='font-family:calibri;font-size:14px;' align='left'>".$vPro['nomemedico']."</td>
			<td style='font-family:calibri;font-size:14px;' align='left'>".$vPro['crm']."</td>
			<td style='font-family:calibri;font-size:14px;' align='left'>".substr($vPro['nomecliente'],0,30)."</td>
			<td style='font-family:calibri;font-size:14px;' align='left'>".$vPro['guia']."</td>
			<td style='font-family:calibri;font-size:14px;' align='center'>".$vPro['data']."</td>
			<td style='font-family:calibri;font-size:14px;' align='right'>".number_format($vPro['qtde'],0,',','.')."</td>
			<td style='font-family:calibri;font-size:14px;' align='left'>".$vPro['lote']."</td>
			<td style='font-family:calibri;font-size:14px;' align='center'>".$Status."</td>
            </tr>";
			
            $Xls=$Xls.$l;
        } else {
            $l="<tr>";
            for ($j=1;$j<=9;$j++) {$l=$l."<td>&nbsp</td>"; }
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
	$l='<input type="submit" class="button" formnovalidate value="Gerar Planilha" formaction="GeraPlanilhaExcelDiu.php"/>';
	echo $l;
	$l='<input type="submit" class="button" formnovalidate value="Voltar" formaction="ChamaConsultarDiuPro.php"/>';
	echo $l;
    
	$l='<input type="submit" class="anteprox" formnovalidate '.$prox.' value="Próximo" formaction="ConsultaDiuProProximoAnalitico.php"/>';
	echo $l;
    if ($_SESSION['limit1']>14) {$ant='';} else {$ant='disabled';}
	$l='<input type="submit" class="anteprox" formnovalidate '.$ant.' value="Anterior" formaction="ConsultaDiuProAnteriorAnalitico.php"/>';
	echo $l;
	$l='</div>';
    echo $l;
	$l='</form>';
    echo $l;
} else {include('erro.php');}	
?>
</body>
</html>
