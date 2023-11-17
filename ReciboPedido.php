<?php
if (!isset($_SESSION)) {
    session_start();
}
?>
<html>

<head>
    <meta charset="UTF-8">
    <Title>Recibo Pedido</Title>
    <link rel="stylesheet" type="text/css" href="css/Recibo.css">
</head>

<body>
    <?php
    /*function EnviaSms ($destino,$mensagem) {
      $UserID='3f9c6f24-4aa4-41c7-99b6-ee40b6bf764e';
      $Token='22852958';
      $mensagem=urlencode($mensagem);
      $URLGateway='http://www.misterpostman.com.br/gateway.aspx?UserID='.$UserID.'&Token='.$Token.'&NroDestino='.$destino.'&Mensagem='.$mensagem.'';
      $Content=file_get_contents($URLGateway);
    }*/
    function EnviaSms($destino, $mensagem)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://v5.chatpro.com.br/chatpro-82170df697/api/v1/send_message",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode([
                'number' => $destino,
                'message' => $mensagem
            ]),
            CURLOPT_HTTPHEADER => [
                "Authorization: 21a6ff1744ecdee2fc9041bcb857c2bf",
                "accept: application/json",
                "content-type: application/json"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        /*if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            echo $response;
        }*/
        
        $UserID = '3f9c6f24-4aa4-41c7-99b6-ee40b6bf764e';
        $Token = '22852958';
        $mensagem = urlencode($mensagem);
        $URLGateway = 'http://www.misterpostman.com.br/gateway.aspx?UserID=' . $UserID . '&Token=' . $Token . '&NroDestino=' . $destino . '&Mensagem=' . $mensagem . '';
        $Content = file_get_contents($URLGateway);
    }
    if (isset($_SESSION['pedido'])) {
        require('coneccao.php');

        $query = "SELECT * FROM venda WHERE codigo=" . $_SESSION['pedido'];
        $Qaux = @mysqli_query($con, $query);
        $vCampos = mysqli_fetch_assoc($Qaux);

        $vPedidoCli = $vCampos["pedido_cli"];
        $vTotal = $vCampos["val_ped"];
        $vData = $vCampos["data"];
        $vEntrega = $vCampos["entrega"];
        $vPedidoHora = $vCampos["pedidohora"];
        $vObserv1 = $vCampos["observ1"];
        $vObserv2 = $vCampos["observ2"];
        $vObserv3 = $vCampos["observ3"];
        $vCP = $vCampos["condpag"];

        $query = "SELECT a.produto,b.descri,a.unid,a.qtde,a.pr_unit,a.val_total FROM prodpv a, produto b, venda c WHERE a.pedido=c.codigo and a.produto=b.codigo and c.codigo=" . $_SESSION['pedido'] . " order by a.ordem";
        $Qaux3 = @mysqli_query($con, $query);

        $vData = Explode('-', $vData);
        $vData = $vData[2] . '/' . $vData[1] . '/' . $vData[0];

        $vEntrega = Explode('-', $vEntrega);
        $vEntrega = $vEntrega[2] . '/' . $vEntrega[1] . '/' . $vEntrega[0];

        $vTotal = number_format($vTotal, 2, ',', '.');

        $l = '<form name="fqtde" method="post" action="voltarzero.php">';
        echo $l;
        $l = '<div id="cabecalho">
            <label class="cabe">
               <p>Seu Pedido foi enviado com sucesso, em seguida daremos continuidade ao processo</p>
            </label>
            <br/>
            <label class="cabe">
               <p>Abaixo o Resumo do seu Pedido</p>
            </label>
         </div>
         <div id="ragi">
            <label class="cabe">';
        echo $l;

        $l = '<p>RAGI MEDICAL COMÉRCIO DE MATERIAIS HOSPITALARES EIRELI&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- Nº Reg:&nbsp' . $_SESSION['pedido'] . '</p></label></div>';
        echo $l;

        $l = '<div id="dados"><label class="lb1"><p>Ped Cliente:&nbsp</p></label><label class="lb2">' . $vPedidoCli . '</label>';
        echo $l;
        $l = '<label class="lb1"><p>Data:&nbsp</p></label><label class="lb2">' . $vData . '</label>';
        echo $l;
        $l = '<label class="lb1"><p>Hora:&nbsp</p></label><label class="lb2">' . $vPedidoHora . '</label>';
        echo $l;
        $l = '<label class="lb1"><p>Cliente:&nbsp</p></label><label class="lb2">' . $_SESSION['nomecliente'] . '</label>';
        echo $l;
        $l = '<label class="lb1"><p>CNPJ:&nbsp</p></label><label class="lb2">' . $_SESSION['cnpj'] . '</label><br>';
        echo $l;
        $l = '<label class="lb1"><p>Total do Pedido:&nbspR$&nbsp</p></label><label class="lb2">' . $vTotal . '</label>';
        echo $l;
        $l = '<label class="lb1"><p>Cond.de Pagto:&nbsp</p></label><label class="lb2">' . $vCP . '</label>';
        echo $l;
        $l = '<label class="lb1"><p>Observação:&nbsp</p></label><label class="lb2">' . $vObserv1 . '</label><br>';
        echo $l;
        if (!empty($vObserv2)) {
            $l = '<label class="lb1"><p>Observação 2:&nbsp</p></label><label class="lb2">' . $vObserv2 . '</label><br>';
            echo $l;
        }
        $l = '<label class="lb1"><p>Data da Entrega:&nbsp</p></label><label class="lb2">' . $vEntrega . '</label>';
        echo $l;
        $l = '<label class="lb1"><p>Local da Entrega:&nbsp</p></label><label class="lb2">' . $vObserv3 . '</label></div>';
        echo $l;

        $l = '<nav id="produtos">
            <table>
               <tr>
                  <th align="left" width="6%">Código</th>
                  <th align="left" width="48%">Nome do Produto</th>
                  <th align="center" width="3%">Unidade</th>
                  <th align="center" width="5%">Quantidade</th>
                  <th align="right" width="4%">Preço</th>
                  <th align="right" width="6%">Total</th>
               </tr>';
        echo $l;

        for ($i = 1; $i <= 100; $i++) {
            if ($vPro = @mysqli_fetch_array($Qaux3)) {
                echo "<tr>";
                $l = "<td align='left'>" . $vPro['produto'] . "</td>";
                echo $l;
                $l = "<td align='left'>" . $vPro['descri'] . "</td>";
                echo $l;
                $l = "<td align='center'>" . $vPro['unid'] . "</td>";
                echo $l;
                $vQtde = $vPro['qtde'];
                $l = "<td align='center'>" . $vQtde . "</td>";
                echo $l;
                $l = number_format($vPro['pr_unit'], 2, ',', '.');
                $l = "<td align='right'>" . $l . "</td>";
                echo $l;
                $l = number_format($vPro['val_total'], 2, ',', '.');
                $l = "<td align='right'>" . $l . "</td>";
                echo $l;
                echo "</tr>";
            }
        }
        $l = '</table></nav><input type="submit" value="FECHAR"/>';
        echo $l;

        /*
    a partir de aqui envia sms
    */
        if ($EnviaSms == 'S') {
            if ($_SESSION['SMSCLI'] == 'S') {
                $query = "SELECT * FROM sms WHERE tipo='1'";
                $Qaux = @mysqli_query($con, $query);
                while ($sms = @mysqli_fetch_array($Qaux)) {
                    $destino = $sms['fone'];
                    $mensagem = 'Foi Digitado o Pedido WEB: ' . $_SESSION['pedido'] . ' de ' . $_SESSION['nomecliente'];
                    EnviaSms($destino, $mensagem);
                }
            }
        }
        $l = $l . '</form>';
    } else {
        include('erro.php');
    }
    ?>
</body>

</html>