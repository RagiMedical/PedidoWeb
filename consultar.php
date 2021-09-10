<?php
if(!isset($_SESSION)){session_start();}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <Title>Consultar Pedidos Web</Title>
    <link rel="stylesheet"  href="css\consultar.css">
	<script>	
         function OnClickPedido(vPedido) {
            f_consultar.pedido.value=vPedido;
			f_consultar.action="selecionarpedido.php";
			f_consultar.submit;			
         }
         function OnClickDownLoadXml(vArquivo) {
            f_consultar.nf.value=vArquivo;
			f_consultar.tipo.value = "XML"
			f_consultar.action="download.php";
			f_consultar.submit;
         }
         function OnClickDownLoadPdf(vArquivo) {
            f_consultar.nf.value=vArquivo;
			f_consultar.tipo.value = "PDF"
			f_consultar.action="download.php";
			f_consultar.submit;
         }
         function OnClickDownLoadBoleto(vArquivo) {
            f_consultar.nf.value=vArquivo;
			f_consultar.tipo.value = "BOLETO"
			f_consultar.action="download.php";
			f_consultar.submit;
         }
    </script>
</head>
<body>
<?php		
if (isset($_SESSION['limit1'])) {
	$_SESSION['ondevoltar']='consultar.php';
	$l='<form id="f_consultar" method="post" target="_self">';
	echo $l;
	$l='<fieldset class="cab">';
	echo $l;
	$l='<img class="img" src="Logo_Ragi1.png">';
	echo $l;
	
    $_SESSION['ondevoltar']='chamaconsultar.php';
	$l='<input type="hidden" name="pedido">';
	echo $l;
	$l='<input type="hidden" name="nf" maxlength="70">';
	echo $l;
	$l='<input type="hidden" name="tipo" maxlength="70">';
	echo $l;
	$l='<input type="hidden" name="ondevoltar" value="consultar">';
	echo $l;
	echo '<nav id="texto_cima"><p>CLIENTE : '.$_SESSION['nomecliente'].'</p>';
	echo '<p>CNPJ : '.$_SESSION['cnpj'].'&nbsp&nbsp&nbsp&nbsp&nbspUsuário : '.$_SESSION['nomeusuario'].'</p></nav>';
		$l='</fieldset>';
		echo $l;
		$l='<fieldset class="corpo"><br>';
		echo $l;
		$l='<table class="teste" Align="center"><thead><tr>';
		echo $l;
		$l='<td align="center" class="cab1" colspan="10"><strong> CONSULTAR PEDIDOS </strong></td>';
		echo $l;
        $l='</tr></thead>';
		echo $l;
		echo '<tr>
		    <th class="cab2" align="center" width="12%">Status</th>
            <th class="cab2" align="center" width="8%">Pedido</th>
            <th class="cab2" align="center" width="13%">Data-Hora Ped</th>
            <th class="cab2" align="center" width="9%">Valor</th>
            <th class="cab2" align="center" width="8%">Nf Nº</th>
            <th class="cab2" align="center" width="13%">Emissão</th>
            <th class="cab2" align="center" width="13%">Data-Hora Entrega</th>
            <th class="cab2" align="center" width="8%">NF-XML</th>                     
            <th class="cab2" align="center" width="8%">NF-PDF</th>
			<th class="cab2" align="center" width="8%">Boleto-PDF</th>
            </tr>';
            $prox='';
					for ($i=1;$i<=15;$i++) {
                      if ($vPro=@mysqli_fetch_array($Qaux2)) {
						 $dp=Explode('-',$vPro[3]); 
						 $dp=$dp[2].'/'.$dp[1].'/'.$dp[0];
						 $dp=$dp.' - '.$vPro[4];
                         $l=number_format($vPro[5],2,',','.');
						 if ($vPro[7]=='') {
							 $dnf='';
						 } else {
						 $dnf=Explode('-',$vPro[7]); 
						 $dnf=$dnf[2].'/'.$dnf[1].'/'.$dnf[0];
						 $dnf=$dnf;
						 }
						 if ($vPro[9]=='') {
							 $de='';
						 } else {
						 $de=Explode('-',$vPro[9]); 
						 $de=$de[2].'/'.$de[1].'/'.$de[0];
						 $de=$de.' - '.$vPro[10];
						 }
						 if($vPro[11]=='E'){
							 $vPro[1]='Pedido Entregue';
						 }
						 if($vPro[11]=='F'){
							 $vPro[1]='Pedido Faturado';
						 }
						 if($vPro[11]=='D'){
							 $vPro[1]='Ped em Andamento';
						 }
						 if($vPro[11]=='N'){
							 $vPro[1]='Pedido Enviado';
						 }
						 if($vPro[6] == null)
						 {
                         echo "<tr>
						<td class='grid_l' align='center'>".$vPro[1]."</td>
                        <td class='grid_l' align='center'><input type='submit' class='btn_selec_pedido' onclick='OnClickPedido(".$vPro[0].")' value='".$vPro[0]."'></td> 
                     	<td class='grid_l' align='center'>".$dp."</td>
                     	<td class='grid_l' align='right'>".$l."</td>
                        <td class='grid_l' align='center'>".$vPro[6]."</td>		
                     	<td class='grid_l' align='center'>".$dnf."</td>
                     	<td class='grid_l' align='center'>".$de."</td>
						<td class='grid_l' align='center'></td>
						<td class='grid_l' align='center'></td>
						<td class='grid_l' align='center'></td>						
						 </tr>";
						 }
						 else{
							 echo '<tr>
							 
								<td class="grid_l" align="center">'.$vPro[1].'</td>
								<td class="grid_l" align="center"><input type="submit" class="btn_selec_pedido" onclick="OnClickPedido('.$vPro[0].')" value="'.$vPro[0].'"></td> 
								<td class="grid_l" align="center">'.$dp.'</td>
								<td class="grid_l" align="right">'.$l.'</td>
								<td class="grid_l" align="center">'.$vPro[6].'</td>		
								<td class="grid_l" align="center">'.$dnf.'</td>
								<td class="grid_l" align="center">'.$de.'</td>																	
								<td class="grid_l" align="center"><input type="submit" class="btn_selec_pedido" onclick="OnClickDownLoadXml('.$vPro[6].')" value="X"></td> 
								<td class="grid_l" align="center"><input type="submit" class="btn_selec_pedido" onclick="OnClickDownLoadPdf('.$vPro[6].')" value="X"></td> 
								<td class="grid_l" align="center"><input type="submit" class="btn_selec_pedido" onclick="OnClickDownLoadBoleto('.$vPro[6].')" value="X"></td> 
								</tr>';
							 }
                      }
                       else {
                       echo "<tr>";
                       for ($j=1;$j<=10;$j++) { echo "<td>&nbsp</td>"; }
                       echo "</tr>"; 	
                       $prox='disabled';
                      }
                     }
    $l='</table><br>';
    echo $l;
	$l='</fieldset>';
    echo $l;
	
	$l='<div style="text-align: center;" id="teste">';
    echo $l;
	$l='<input type="submit" class="button" formnovalidate value="Voltar" formaction="escolhe.php"/>';
	echo $l;
    
	$l='<input type="submit" class="anteprox" formnovalidate '.$prox.' value="Próximo" formaction="ConsultaProximo.php"/>';
	echo $l;
    if ($_SESSION['limit1']>14) {$ant='';} else {$ant='disabled';}
	$l='<input type="submit" class="anteprox" formnovalidate '.$ant.' value="Anterior" formaction="ConsultaAnterior.php"/>';
	echo $l;
	$l='</div>';
    echo $l;
} else {include('erro.php');}	
?>
</body>
</html>
