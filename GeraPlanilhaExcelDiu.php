<?php
if(!isset($_SESSION)){session_start();}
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
    $Arquivo='Planilha_DIU_'.$vNomeMes.'.xls';
    
    $vData1Sql=$vAnoi.'-'.$vMes.'-01';
    $vData2Sql=$vAnof.'-'.$vMesf.'-01';
    $query="SELECT a.pedido,a.qtde,a.lote,date_format(b.data,'%d/%m/%Y') as data,b.guia,b.faturado,c.descri as nomecliente, d.descri as nomemedico, d.crm FROM prodpv a, venda b, cliente c, medcli d WHERE a.produto=".$Produto." and a.pedido=b.codigo and b.fechado='S' and b.cliente=c.codigo and b.medico=d.codigo and b.cliente=d.cliente and b.data>='".$vData1Sql."' and b.data<'".$vData2Sql."' order by b.data";
    
    $Qaux3=@mysqli_query($con,$query);
    $vnl=@mysqli_num_rows($Qaux3);
    
    $Xls='<table>';
    $l='<tr>
    <th align="left" >PedWeb</th>
    <th align="left" >Nome do Medico</th>
    <th align="right">CRM</th>
    <th align="left" >Nome da Clinica</th>
    <th align="left" >Guia</th>
    <th align="center">Data</th>
    <th align="right">Quantidade</th>
    <th align="left" >Lote</th>
    <th align="left" >Status</th>';
    $l=$l."</tr>";
    $Xls=$Xls.$l;
    
    for ($j=1;$j<=$vnl;$j++) {
        $vCampos=@mysqli_fetch_assoc($Qaux3);
        if ($vCampos['faturado']=='N') {$Status='Digitado';}
        if ($vCampos['faturado']=='D') {$Status='Em Andamento';}
        if ($vCampos['faturado']=='E') {$Status='Entregue';}
        if ($vCampos['faturado']=='F') {$Status='Faturado';}
        if ($vCampos['faturado']=='C') {$Status='Cancelado';}
        if ($vCampos['faturado']=='2') {$Status='Duplicidade';}
        if ($vCampos['faturado']=='G') {$Status='Em Andamento';}
        
        $l="<tr><td align='left'>".$vCampos['pedido']."</td>";
        $l=$l."<td align='left'>".$vCampos['nomemedico']."</td>";
        $l=$l."<td align='left'>".$vCampos['crm']."</td>";
        $l=$l."<td align='left'>".$vCampos['nomecliente']."</td>";
        $l=$l."<td align='left'>".$vCampos['guia']."</td>";
        $l=$l."<td align='left'>".$vCampos['data']."</td>";
        $l=$l."<td align='left'>".$vCampos['qtde']."</td>";
        $l=$l."<td align='left'>".$vCampos['lote']."</td>";
        $l=$l."<td align='left'>".$Status."</td>";
        $l=$l."</tr>";
        $Xls=$Xls.$l;
    }
    
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="'.$Arquivo.'"');
    header('Cache-Control: max-age=0');
    echo $Xls;
    
} else {include('erro.php');}	
?>