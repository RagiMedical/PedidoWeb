<?php		
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <Title>Consultas Fornecedor</Title>
    <link rel="stylesheet"  href="css\consultar.css">
	<script>	
         function OnClickMes(vMes) {
            f_consultar.mes.value=vMes;
			f_consultar.action="AnaliticoDiuPro.php";
			f_consultar.submit;			
         }
    </script>
</head>
<body>
<?php
if (isset($_SESSION['limit1'])) {
    require('coneccao.php');
    
    $_SESSION['mes']='';
    
	$l='<form id="f_consultar" method="post" target="_self">';
	echo $l;
	$l='<fieldset class="cab">';
	echo $l;
	$l='<img class="img" src="Logo_Ragi1.png">';
	echo $l;
	
	$l='<input type="hidden" name="mes">';
	echo $l;

	echo '<nav id="texto_cima"><p>FORNECEDOR : '.$_SESSION['nomecliente'].'</p>';
	echo '<p>Usuário : '.$_SESSION['nomeusuario'].'</p></nav>';
			
	$l='</fieldset>';
	echo $l;
	$l='<fieldset class="corpo"><br>';
	echo $l;
    
    $mes=['01'=>'Janeiro','02'=>'Fevereiro','03'=>'Março','04'=>'Abril','05'=>'Maio','06'=>'Junho','07'=>'Julho','08'=>'Agosto','09'=>'Setembro','10'=>'Outubro','11'=>'Novembro','12'=>'Dezembro'];
    $m=date('m');
    $mm=intval($m);
    $a=date('Y');
    $aini=$a;
    if ($mm==1) {$mm=12;$a=strval(intval($a)-1);}
    else {$mm=$mm-1;}
    if ($mm<10) {$m1='0'.strval($mm);}
    else {$m1=strval($mm);}
    $a1=strval($a);

    if ($mm==1) {$mm=12;$a=strval(intval($a)-1);}
    else {$mm=$mm-1;}
    if ($mm<10) {$m2='0'.strval($mm);}
    else {$m2=strval($mm);}
    $a2=strval($a);

    if ($mm==1) {$mm=12;$a=strval(intval($a)-1);}
    else {$mm=$mm-1;}
    if ($mm<10) {$m3='0'.strval($mm);}
    else {$m3=strval($mm);}
    $a3=strval($a);

    if ($mm==1) {$mm=12;$a=strval(intval($a)-1);}
    else {$mm=$mm-1;}
    if ($mm<10) {$m4='0'.strval($mm);}
    else {$m4=strval($mm);}
    $a4=strval($a);

    if ($mm==1) {$mm=12;$a=strval(intval($a)-1);}
    else {$mm=$mm-1;}
    if ($mm<10) {$m5='0'.strval($mm);}
    else {$m5=strval($mm);}
    $a5=strval($a);

    if ($mm==1) {$mm=12;$a=strval(intval($a)-1);}
    else {$mm=$mm-1;}
    if ($mm<10) {$m6='0'.strval($mm);}
    else {$m6=strval($mm);}
    $a6=strval($a);
    
    $vData1sql=$a.'-'.$m6.'-01';
    $vData1=date('d-m-Y',strtotime($vData1sql));
    $vData2=date('d-m-Y');
    
	$Xls='<table class="teste" Align="center"><thead><tr>';
	$l='<td align="center" class="cab1" colspan="11"><strong> CONSULTAR VENDAS </strong></td>';
    $Xls=$Xls.$l;
    $l='</tr></thead>';
    $Xls=$Xls.$l;
    
    
	$l='<tr>
	<th class="cab2" align="right" width="6%">Código</th>
    <th class="cab2" align="left" width="29%">Nome do Produto</th>';
    
    $l=$l."<th class='cab2' align='center' width='7%'>".$mes[$m6]."</td>";
    $l=$l."<th class='cab2' align='center' width='7%'>".$mes[$m5]."</td>";
    $l=$l."<th class='cab2' align='center' width='7%'>".$mes[$m4]."</td>";
    $l=$l."<th class='cab2' align='center' width='7%'>".$mes[$m3]."</td>";
    $l=$l."<th class='cab2' align='center' width='7%'>".$mes[$m2]."</td>";
    $l=$l."<th class='cab2' align='center' width='7%'>".$mes[$m1]."</td>";
    $l=$l."<th class='cab2' align='center' width='7%'>".$mes[$m]."</td>";
	$l=$l.'<th class="cab2" align="right" width="8%">MédiaTriAnt</th>';
	$l=$l.'<th class="cab2" align="right" width="8%">Saldo Atual</th>';
    $l=$l.'</tr>';
    $Xls=$Xls.$l;
    $prox='';
    
	for ($i=1;$i<=15;$i++) {
        if ($vPro=@mysqli_fetch_array($Qaux2)) {
            $query="SELECT saldo from stklote WHERE produto=".$vPro['codigo'];
            $Qaux4=@mysqli_query($con,$query);
            if (@mysqli_num_rows($Qaux4)>0) {$vCampos=@mysqli_fetch_assoc($Qaux4);$saldo=$vCampos['saldo'];} else {$saldo=0;}

            $query="SELECT a.qtde,date_format(b.data,'%d/%m/%Y') as data FROM prodpv a, venda b WHERE a.produto=".$vPro['codigo']." and a.pedido=b.codigo and b.fechado='S' and (b.faturado='D' or b.faturado='E' or b.faturado='F') and b.data>='".$vData1sql."'";
            $Qaux3=@mysqli_query($con,$query);
            $vnl=@mysqli_num_rows($Qaux3);
            $vTotm=0;
            $vTot1=0;
            $vTot2=0;
            $vTot3=0;
            $vTot4=0;
            $vTot5=0;
            $vTot6=0;
    
            for ($j=1;$j<=$vnl;$j++) {
                $vCampos=@mysqli_fetch_assoc($Qaux3);
                if (substr($vCampos['data'],3,2)==$m)  {$vTotm=$vTotm+$vCampos['qtde'];}
                if (substr($vCampos['data'],3,2)==$m1) {$vTot1=$vTot1+$vCampos['qtde'];}
                if (substr($vCampos['data'],3,2)==$m2) {$vTot2=$vTot2+$vCampos['qtde'];}
                if (substr($vCampos['data'],3,2)==$m3) {$vTot3=$vTot3+$vCampos['qtde'];}
                if (substr($vCampos['data'],3,2)==$m4) {$vTot4=$vTot4+$vCampos['qtde'];}
                if (substr($vCampos['data'],3,2)==$m5) {$vTot5=$vTot5+$vCampos['qtde'];}
                if (substr($vCampos['data'],3,2)==$m6) {$vTot6=$vTot6+$vCampos['qtde'];}
            }
            $vMedia=round(($vTot1+$vTot2+$vTot3)/3,2);
            if ($vTot1>0 ) {$ed1='';} else {$ed1='disabled';}
            if ($vTot2>0 ) {$ed2='';} else {$ed2='disabled';}
            if ($vTot3>0 ) {$ed3='';} else {$ed3='disabled';}
            if ($vTot4>0 ) {$ed4='';} else {$ed4='disabled';}
            if ($vTot5>0 ) {$ed5='';} else {$ed5='disabled';}
            if ($vTot6>0 ) {$ed6='';} else {$ed6='disabled';}
            if ($vTotm>0 ) {$edm='';} else {$edm='disabled';}
            $vcp=strval($vPro['codigo']);
            $l="<tr>
			<td style='font-family:calibri;font-size: 16px;' align='right'>".$vPro['cod_prod_for']."</td>
			<td style='font-family:calibri;font-size: 16px;' align='left'>".substr($vPro['descri'],0,35)."</td>
			<td style='font-family:calibri;font-size: 16px;' align='right'><input type='submit' class='btnmes' ".$ed6." onclick='OnClickMes(".$vcp.$m6.$a6.")' value='".number_format($vTot6,0,',','.')."'></td>
            <td style='font-family:calibri;font-size: 16px;' align='right'><input type='submit' class='btnmes' ".$ed5." onclick='OnClickMes(".$vcp.$m5.$a5.")' value='".number_format($vTot5,0,',','.')."'></td>
            <td style='font-family:calibri;font-size: 16px;' align='right'><input type='submit' class='btnmes' ".$ed4." onclick='OnClickMes(".$vcp.$m4.$a4.")' value='".number_format($vTot4,0,',','.')."'></td>
            <td style='font-family:calibri;font-size: 16px;' align='right'><input type='submit' class='btnmes' ".$ed3." onclick='OnClickMes(".$vcp.$m3.$a3.")' value='".number_format($vTot3,0,',','.')."'></td>
            <td style='font-family:calibri;font-size: 16px;' align='right'><input type='submit' class='btnmes' ".$ed2." onclick='OnClickMes(".$vcp.$m2.$a2.")' value='".number_format($vTot2,0,',','.')."'></td>
            <td style='font-family:calibri;font-size: 16px;' align='right'><input type='submit' class='btnmes' ".$ed1." onclick='OnClickMes(".$vcp.$m1.$a1.")' value='".number_format($vTot1,0,',','.')."'></td>
            <td style='font-family:calibri;font-size: 16px;' align='right'><input type='submit' class='btnmes' ".$edm." onclick='OnClickMes(".$vcp.$m.$aini.")' value='".number_format($vTotm,0,',','.')."'></td>
			<td style='font-family:calibri;font-size: 16px;' align='right'>".number_format($vMedia,0,',','.')."</td>
			<td style='font-family:calibri;font-size: 16px;' align='right'>".number_format($saldo,0,',','.')."</td>
            </tr>";
            $Xls=$Xls.$l;
        } else {
            $l="<tr>";
            for ($j=1;$j<=11;$j++) {$l=$l."<td>&nbsp</td>"; } 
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
	$l='<input type="submit" class="button" formnovalidate value="Voltar" formaction="escolhe.php"/>';
	echo $l;
    
	$l='<input type="submit" class="anteprox" formnovalidate '.$prox.' value="Próximo" formaction="ConsultaForProximo.php"/>';
	echo $l;
    if ($_SESSION['limit1']>14) {$ant='';} else {$ant='disabled';}
	$l='<input type="submit" class="anteprox" formnovalidate '.$ant.' value="Anterior" formaction="ConsultaForAnterior.php"/>';
	echo $l;
	$l='</div>';
    echo $l;
	$l='</form>';
    echo $l;
} else {include('erro.php');}	
?>
</body>
</html>
