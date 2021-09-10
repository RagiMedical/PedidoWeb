<?php
if (!isset($_SESSION))
{
    session_start();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <Title>PedidoWeb</Title>
    <link rel="stylesheet" href="css\consultar.css">
    <script>
    function OnClickProximo(vLimit1) {
        f_consultar.limit1.value = vLimit1;
        f_consultar.action = "ConsultaDiuProximo.php";
        f_consultar.submit;
    }

    function OnClickPedido(vPedido) {
        f_consultar.pedido.value = vPedido;
        f_consultar.action = "DetalhePedidoDiu.php";
        f_consultar.submit;
    }

    function OnClickAnterior(vLimit1) {
        f_consultar.limit1.value = vLimit1;
        f_consultar.action = "ConsultaDiuAnterior.php";
        f_consultar.submit;
    }
    </script>
</head>

<body>
    <?php
function Retorna_string_dados($Status, $codigo, $dp, $dpr, $guia, $NomeMedico, $vNomeProduto, $de)
{
    return "<tr>
	<td style='font-family:calibri;font-size:14px;' align='center'>" . $Status . "</td>
	<td style='font-family:calibri;font-size:14px;' align='center'><input type='submit' class='btn_selec_pedido' onclick='OnClickPedido(" . $codigo . ")' value='" . $codigo . "'></td> 
	<td style='font-family:calibri;font-size:14px;' align='center'>" . $dp . "</td>
	<td style='font-family:calibri;font-size:14px;' align='center'>" . $dpr . "</td>
	<td style='font-family:calibri;font-size:14px;' align='center'>" . $guia . "</td> 
	<td style='font-family:calibri;font-size:14px;' align='left'>" . $NomeMedico . "</td>
	<td style='font-family:calibri;font-size:14px;' align='left'>" . $vNomeProduto . "</td>
	<td style='font-family:calibri;font-size:14px;' align='center'>" . $de . "</td>
	</tr>";
    
}
if (isset($_SESSION['limit1']))
{
    require ('coneccao.php');

    $_SESSION['ondevoltar'] = 'consultar.php';
    $l = '<form id="f_consultar" method="post" target="_self">';
    echo $l;
    $l = '<fieldset class="cab">';
    echo $l;
    $l = '<img class="img" src="Logo_Ragi1.png">';
    echo $l;

    $_SESSION['ondevoltar'] = 'chamaconsultar.php';
    $l = '<input type="hidden" name="pedido">';
    echo $l;
    $l = '<input type="hidden" name="nf" maxlength="70">';
    echo $l;
    $l = '<input type="hidden" name="tipo" maxlength="70">';
    echo $l;
    $l = '<input type="hidden" name="ondevoltar" value="consultar">';
    echo $l;

    echo '<nav id="texto_cima"><p>CLIENTE : ' . $_SESSION['nomecliente'] . '</p>';
    echo '<p>Usuário : ' . $_SESSION['nomeusuario'] . '</p></nav>';

    $l = '</fieldset>';
    echo $l;
    $l = '<fieldset class="corpo"><br>';
    echo $l;
    $l = '<table class="teste" Align="center"><thead><tr>';
    echo $l;
    $l = '<td align="center" class="cab1" colspan="8"><strong> CONSULTAR PEDIDOS </strong></td>';
    echo $l;
    $l = '</tr></thead>';
    echo $l;
    echo '<tr>
		    <th class="cab2" align="center" width="7%">Status</th>
            <th class="cab2" align="center" width="5%">Pedido</th>
            <th class="cab2" align="center" width="11%">Data da Solicitação</th>
            <th class="cab2" align="center" width="8%">Procedimento</th>
            <th class="cab2" align="center" width="8%">Guia</th>
			<th class="cab2" align="left" width="20%">Médico Solicitante</th>
			<th class="cab2" align="left" width="30%">Nome do Produto</th>
            <th class="cab2" align="center" width="11%">Data da Entrega</th>						
            </tr>';
	$prox = '';
    for ($i = 1;$i <= 15;$i++)
    {
        if ($vPro = @mysqli_fetch_array($Qaux2))
        {

            $dp = Explode('-', $vPro['data']);
            $dp = $dp[2] . '/' . $dp[1] . '/' . $dp[0];
            $dp = $dp . ' - ' . substr($vPro['pedidohora'], 0, 5);
            $dpr = Explode('-', $vPro['entrega']);
            $dpr = $dpr[2] . '/' . $dpr[1] . '/' . $dpr[0];
            if ($vPro['entregue'] == '')
            {
                $de = '';
            }
            else
            {
                $de = Explode('-', $vPro['entregue']);
                $de = $de[2] . '/' . $de[1] . '/' . $de[0];
                $de = $de . ' - ' . $vPro['entreguehora'];
            }
            $vStatus = '';
            if ($vPro['faturado'] == 'N')$Status = 'Digitado';
            if ($vPro['faturado'] == 'A')$Status = 'Em Auditoria';
            if ($vPro['faturado'] == 'D')$Status = 'Em Análise';
            if ($vPro['faturado'] == 'L')$Status = 'Guia Liberada';
			if ($vPro['faturado'] == 'E')$Status = 'Entregue';
			if ($vPro['faturado'] == 'F')$Status = 'Concluído';
            if ($vPro['faturado'] == 'C')$Status = 'Cancelado';
            if ($vPro['faturado'] == '2')$Status = 'Duplicidade';
            if ($vPro['faturado'] == 'G')$Status = 'Em Andamento';

            $query = 'select produto from prodpv where pedido=' . $vPro['codigo'];
            $Qaux3 = mysqli_query($con, $query);
            $vCampos = mysqli_fetch_array($Qaux3);
            $query = 'select descri from produto where codigo=' . $vCampos[0];
            $Qaux3 = mysqli_query($con, $query);
            $vCampos = mysqli_fetch_array($Qaux3);
            $vNomeProduto = $vCampos[0];
            $query = 'select descri from medcli where codigo=' . $vPro['medico'];
            $Qaux3 = mysqli_query($con, $query);
            $vCampos = mysqli_fetch_array($Qaux3);
			$NomeMedico = substr($vCampos[0], 0, 30);
			
			echo Retorna_string_dados($Status, $vPro[0], $dp, $dpr, $vPro['guia'], $NomeMedico, $vNomeProduto, $de);	
			
            /*if ($vPro['faturado'] <> 'F')
				echo Retorna_string_dados($Status, $vPro[0], $dp, $dpr, $vPro['guia'], $NomeMedico, $vNomeProduto, $de);	
            elseif ($vPro['faturado'] == 'F' and $vPro['datanf'] > date('Y-m-d', strtotime('-2 month')))
            {
                echo Retorna_string_dados($Status, $vPro[0], $dp, $dpr, $vPro['guia'], $NomeMedico, $vNomeProduto, $de);
            }*/
        }
        else
        {
            echo "<tr>";
            for ($j = 1;$j <= 8;$j++)
            {
                echo "<td>&nbsp</td>";
            }
            echo "</tr>";
            $prox = 'disabled';
        }
    }
    $l = '</table><br>';
    echo $l;
    $l = '</fieldset>';
    echo $l;

    $l = '<div style="text-align: center;" id="teste">';
    echo $l;
    $l = '<input type="submit" class="button" formnovalidate value="Voltar" formaction="escolhe.php"/>';
    echo $l;
    $l = '<input type="submit" class="anteprox" value="Próximo" formaction="ConsultaDiuProximo.php" ' . $prox . '/>';
    echo $l;
    if ($_SESSION['limit1'] > 14)
    {
        $ant = '';
    }
    else
    {
        $ant = 'disabled';
    }
    $l = '<input type="submit" class="anteprox" value="Anterior" formaction="ConsultaDiuAnterior.php" ' . $ant . '/>';
    echo $l;
    $l = '</div>';
    echo $l;
    $l = '</form>';
    echo $l;
}
else
{
    include ('erro.php');
}

?>
</body>

</html>
