<?php
if (!isset($_SESSION)) {
    session_start();
}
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
            if (vPadrao > 1) {
                if (vQtde % vPadrao > 0) {
                    alert('Quantidade deve ser Multiplo de : ' + vPadrao);
                    fqtde.EDqtde.focus();
                    document.getElementById('btn-enviar').disabled = false;
                } else {
                    document.getElementById('btn-enviar').disabled = true;
                    return true
                };
                return false;
            } else {
                document.getElementById('btn-enviar').disabled = true;
                return true;
            }
        }
    </script>
</head>

<body>
    <?php
    if (isset($_POST['codcli']) && isset($_POST['codpro'])) {

        require('coneccao.php');
        $query = "select codigo  from venda where guia = '" . $_POST['EDguia'] . "'";

        $Qaux = @mysqli_query($con, $query);
        $vCampos = mysqli_fetch_assoc($Qaux);
        echo $vCampos['codigo'];
        if (!empty($vCampos['codigo'])) {
            $_SESSION['voltarpara'] = 'ChamaPedidoUnico.php';
            $_SESSION['tipoerro'] = 8;
            header('Refresh:0; /pedidoweb/redirect1.php');
        }

        $query = "select p.descri as 'descri' ,cad.descri as 'forn_descri' ,p.ean as 'ean' ,p.unimed as 'unimed' ,p.codforn as 'codforn' ,p.qtd_pad as 'qtd_pad'  from produto p join cliente cad on cad.codigo = p.codforn where p.codigo=" . $_POST['codpro'];

        $Qaux = @mysqli_query($con, $query);
        $vCampos = mysqli_fetch_assoc($Qaux);

        $vEan = $vCampos["ean"];
        $vUnimed = $vCampos["unimed"];
        $vDescri = $vCampos["descri"];

        $vForn = $vCampos["codforn"];
        $vQtdePad = $vCampos["qtd_pad"];
        $vNomeForn = $vCampos["forn_descri"];
        $vPrUnit = $vCampos["pr_unit"];
        $_SESSION['ondevoltar'] = 'escolhe.php';

        $l = '<section><div class="container"><form name="fqtde" method="post" action="FinalizaPedUnico.php">';
        echo $l;
        $l = '<input type="hidden" name="codpro" value="' . $_POST['codpro'] . '">';
        echo $l;
        $l = '<input type="hidden" name="preco" value="' . $vPrecoP . '">';
        echo $l;
        $l = '<input type="hidden" name="unid" value="' . $vUn . '">';
        echo $l;
        $l = '<input type="hidden" name="pr_unit" value="' . $vPrUnit . '">';
        echo $l;
        $l = '<input type="hidden" name="val_ped" value="' . $vUn . '">';
        echo $l;
        $l = '<input type="hidden" name="EDobserv1" value="' . $_POST['EDobserv1'] . '">';
        echo $l;
        $l = '<input type="hidden" name="EDobserv2" value="' . $_POST['EDobserv2'] . '">';
        echo $l;
        $l = '<input type="hidden" name="entrega" value="' . $_POST['entrega'] . '">';
        echo $l;
        $l = '<input type="hidden" name="EDnomCli" value="' . $_POST['EDnomCli'] . '">';
        echo $l;
        $l = '<input type="hidden" name="EDguia" value="' . $_POST['EDguia'] . '">';
        echo $l;


        $l = '<nav id="coluna-1"><fieldset id="campo">
            <nav id="cabecalho">
                <h3>Item Selecionado para o pedido de compra</h3>
            </nav>';
        echo $l;

        $l = '</nav><br>';
        echo $l;

        $l = '<fieldset class="parte2">
			<nav id="texto_informativo1">
                <label >Digite a quantidade do produto</label>
            </nav>
        </fieldset><br>';
        echo $l;


        $l = '<div class="center-items">';
        echo $l;

        $l = '<nav class="box_quant"><label class="lb1">Descrição do Produto</label><br>';
        echo $l;
        $l = '<input type="text" class="lb2" value="' . $vDescri . '" size="60" readonly></nav>';
        echo $l;

        $l = '<nav class="box_quant"><label class="lb1">Quantidade</label><br>';
        echo $l;
        $l = '<input type="text" name="EDqtde" id="EDqtde" required maxlength="6" value="' . $vQtde . '" size="6"/><br></nav>';
        echo $l;

        $l = '<nav class="box_quant"><label class="lb1">Fornecedor</label><br>';
        echo $l;
        $l = '<input type="text" class="lb2" value="' . $vNomeForn . '" size="15" readonly><br></nav>';
        echo $l;

        $l = '<nav class="box_quant"><label class="lb1">Código EAN</label><br>';
        echo $l;
        $l = '<input type="text" class="lb2" value="' . $vEan . '" size="12" readonly></nav>';
        echo $l;

        $l = '<nav class="box_quant"><label class="lb1">Código Unimed</label><br>';
        echo $l;
        $l = '<input type="text" class="lb2" value="' . $vUnimed . '" size="10" readonly></nav>';
        echo $l;

        $l = '</div>';
        echo $l;
        $l = '<fieldset class="parte3">';
        echo $l;
        $l = '<input id="btn-enviar" type="submit" onclick="return ValidarQtde(' . $vQtde . ')" value="Gravar Item"/>';
        echo $l;
        $l = '<input type="submit" formnovalidate value="Voltar" formaction="voltar.php"/>';
        echo $l;
        $l = '</fieldset><br>';
        echo $l;

        $l = '<nav class="coluna-2">
        <div class="display-table">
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
               </tr>';
        echo $l;

        for ($i = 1; $i <= 10; $i++) {
            if ($vPro = @mysqli_fetch_assoc($Qaux)) {
                echo "<tr>";
                $l = Date('d/m/Y', StrToTime($vPro['data']));
                $l = "<td align='center'>" . $l . "</td>";
                echo $l;
                $l = "<td align='center'>" . $vPro['nf'] . "</td>";
                echo $l;

                $l = "<td align='right'>" . $vPro['qtde'] . "</td>";
                echo $l;
                echo "</tr>";
            }
        }
        $l = '</table></div></nav></form></div></section>';
    } else {
        include('erro.php');
    }
    ?>
</body>

</html>