<?php
if(!isset($_SESSION)){session_start();}
if (isset($_POST['mes'])) {
    require('coneccao.php');
    require('util.php');

    if ($_SESSION['mes']=='') {$vMA=strval($_POST['mes']).strval($_POST['ano']);}
    else {$vMA=$_SESSION['mes'];}
    if (strlen($vMA)<6) {$vMA='0'.$vMA;}
    $_SESSION['mes']=$vMA;
    $vMesi=substr($vMA,0,2);
    $vAnoi=substr($vMA,2,4);
    
    if ($vMesi=='12') {
        $vMesf='01';
        $vAnof=strval(intval($vAnoi))+1;
    } else {
        $vMesf=(intval($vMesi))+1;
        $vMesf=StrZero($vMesf,2);
        //if ($vMesf<10) {
        //   $vMesf='0'.strval($vMesf) ;
        //} else {
        //   $vMesf=strval($vMesf) ;
        //}
        $vAnof=$vAnoi;
    }
    
    $mes=['01'=>'Janeiro','02'=>'Fevereiro','03'=>'Março','04'=>'Abril','05'=>'Maio','06'=>'Junho','07'=>'Julho','08'=>'Agosto','09'=>'Setembro','10'=>'Outubro','11'=>'Novembro','12'=>'Dezembro'];
    $vNomeMes=$mes[$vMesi];
    $Arquivo='Planilha_Vendas_'.$vNomeMes.'_de_'.$vAnoi.'.xls';
    
    $vData1Sql=$vAnoi.'-'.$vMesi.'-01';
    $vData2Sql=$vAnof.'-'.$vMesf.'-01';
    $query="SELECT date_format(a.data,'%d/%m/%Y') as data,a.qtde,a.produto,a.cliente,a.nf,b.descri as nomecliente,b.cnpj,c.descri as nomeproduto,c.unimed,b.cidade FROM prodnota a, cliente b, produto c WHERE a.produto=c.codigo and a.cliente=b.codigo and c.codforn=".$_SESSION['cliente']." and data>='".$vData1Sql."' and data<'".$vData2Sql."' order by c.descri,a.data";
    
    $Qaux3=@mysqli_query($con,$query);
    $vnl=@mysqli_num_rows($Qaux3);
    
    $Xls='<table>';
    $l='<tr>
    <th align="left" >Nome do Produto</th>
    <th align="right">Codigo</th>
    <th align="right">Quantidade</th>
    <th align="center">Data</th>
    <th align="left" >CNPJ</th>
    <th align="left" >Nome do Cliente</th>
    <th align="left" >Cidade</th>
    <th align="left" >UF</th>
    <th align="center">NF</th></tr>';
    $Xls=$Xls.$l;

    for ($j=1;$j<=$vnl;$j++) {
        $vCampos=@mysqli_fetch_assoc($Qaux3);
        $vCnpj=substr($vCampos['cnpj'],0,2).'.'.substr($vCampos['cnpj'],2,3).'.'.substr($vCampos['cnpj'],5,3).'/'.substr($vCampos['cnpj'],8,4).'-'.substr($vCampos['cnpj'],12,2);
        $query="SELECT descri,uf from cidade where codigo=".$vCampos['cidade'];
        $Qaux4=@mysqli_query($con,$query);
        $vCidade=@mysqli_fetch_assoc($Qaux4);
        
        $l="<tr><td align='left'>".$vCampos['nomeproduto']."</td>";
        $l=$l."<td align='left'>".$vCampos['unimed']."</td>";
        $l=$l."<td align='left'>".$vCampos['qtde']."</td>";
        $l=$l."<td align='left'>".$vCampos['data']."</td>";
        $l=$l."<td align='left'>".$vCnpj."</td>";
        $l=$l."<td align='left'>".$vCampos['nomecliente']."</td>";
        $l=$l."<td align='left'>".$vCidade['descri']."</td>";
        $l=$l."<td align='left'>".$vCidade['uf']."</td>";
        $l=$l."<td align='left'>".$vCampos['nf']."</td>";
        $l=$l."</tr>";
        $Xls=$Xls.$l;
    }
    
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="'.$Arquivo.'"');
    header('Cache-Control: max-age=0');
    echo $Xls;
    
} else {include('erro.php');}	
?>