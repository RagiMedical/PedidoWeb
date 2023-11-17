<?php
if (!isset($_SESSION)) {
	session_start();
}
?>
<html>

<head>
	<meta charset="UTF-8">
	<Title>Finaliza Pedido</Title>
	<link rel="stylesheet" type="text/css" href="css/FinalizaPedUnico.css">
</head>

<body>
	<?php
	require('coneccao.php');

	$query = "select codigo  from venda where guia = '" . $_POST['EDguia'] . "'";

	$Qaux = @mysqli_query($con, $query);
	$vCampos = mysqli_fetch_assoc($Qaux);

	if (!empty($vCampos['codigo'])) {
		$_SESSION['voltarpara'] = 'ChamaPedidoUnico.php';
		$_SESSION['tipoerro'] = 8;
		header('Refresh:0; /pedidoweb/redirect1.php');
	}

	$vGuia = $_POST['EDguia'];
	$query = "select id from venda where guia = '".$vGuia."'";
	$Qaux = @mysqli_query($con, $query);
	if(!empty($Qaux)){
		$_SESSION['voltarpara'] = 'ChamaPedidoUnico.php';
        $_SESSION['tipoerro'] = 8;
        header('Refresh:0; /pedidoweb/redirect1.php');
	}


	$vval_ped = $_POST['val_ped'];
	$vQtde = $_POST['EDqtde'];
	$vval_ped = $_POST['val_ped'];
	$vCodpro = $_POST['codpro'];

	$query = "select * from produto where codigo=" . $vCodpro;
	$Qaux = @mysqli_query($con, $query);
	$vCampos = mysqli_fetch_assoc($Qaux);
	$vNomeProduto = $vCampos['descri'];
	$vUnimed = $vCampos['unimed'];
	$vPrUnit = $vCampos['pr_unit'];
	$vReduzido = $vCampos['reduzido'];

	$vObserv1 = $_POST['EDobserv1'];
	$vObserv2 = $_POST['EDobserv2'];

	$vTotal = $vPrUnit * $vQtde;

	$vHora = date('H:i:s');
	$vData1 = date('d-m-Y');
	$vData = date('d-m-Y');
	$vData1 = $vData;
	$vData1 = explode('-', $vData1);
	$vData1 = $vData1[2] . '-' . $vData1[1] . '-' . $vData1[0];

	$vEntrega = $_POST['entrega'];

	

	$query = "insert into venda (cliente,guia,faturado,fechado,observ1,observ2,entrega,usuario,val_ped,data,pedidohora,diu,PedUnico) values (" . $_SESSION["cliente"] . ",'" . $_POST['EDguia'] . "','N','S','" . $vObserv1 . "','" . $vObserv2 . "','" . $vEntrega . "'," . $_SESSION["usuario"] . "," . $vTotal . ",'" . $vData1 . "','" . $vHora . "','N','S')";

	$Qaux = @mysqli_query($con, $query);


	$query = "select * from venda where PedUnico ='S' and val_ped=" . $vTotal . " and data='" . $vData1 . "' and cliente=" . $_SESSION["cliente"] . " ORDER BY codigo DESC";
	$Qaux = @mysqli_query($con, $query);
	$vCampos = mysqli_fetch_assoc($Qaux);

	$vPedido = $vCampos['codigo'];
	$vCliente = $vCampos['cliente'];
	$vGuia = $vCampos['guia'];
	$vEntrega = $vCampos['entrega'];
	$vEntrega = substr($vEntrega, 8, 2) . '/' . substr($vEntrega, 5, 2) . '/' . substr($vEntrega, 0, 4);
	$vObserv1 = $vCampos['observ1'];
	$vObserv2 = $vCampos['observ2'];
	$vCodigoMedico = $vCampos["medico"];


	$query = "insert into prodpv (pedido,ordem,produto,qtde,pr_unit,unid,val_total) values (" . $vPedido . ",1," . $vCodpro . "," . $vQtde . "," . $vPrUnit . ",'UN'," . $vTotal . ")";

	$Qaux = @mysqli_query($con, $query);

	function TimerEnviaSms($destino, $mensagem)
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


		$UserID = '3f9c6f24-4aa4-41c7-99b6-ee40b6bf764e';
		$Token = '20670665';
		echo $mensagem;
		$mensagem1 = urlencode($mensagem);
		$URLGateway = 'http://www.misterpostman.com.br/gateway.aspx?UserID=' . $UserID . '&Token=' . $Token . '&NroDestino=' . $destino . '&Mensagem=' . $mensagem1 . '';
		$Content = file_get_contents($URLGateway);
		echo '-' . $Content . '-' . '<br>';
	}
	$query1 = "SELECT * FROM mensagemmsm WHERE tiposms = 1";
	$Qaux = @mysqli_query($con, $query1);
	if (@mysqli_num_rows($Qaux) > 0) {
		while ($vCampos = @mysqli_fetch_assoc($Qaux)) {
			TimerEnviaSms($vCampos['fone'], 'Ped Web ' . $vPedido . ' prod ' . $vCodpro . ' - ' . $vReduzido . ' qtde ' . $vQtde . '  Guia:' . $_POST['EDguia'] . '  - ' . $_SESSION['nomecliente'] . ';');
		}
	}


	$l = '<form name="FfinalizaDiu" method="post" action="escolhe.php">';
	echo $l;
	$l = '<div id="bloco1">';
	echo $l;
	$l = '<label id="titulo">RAGI MEDICAL COMÉRCIO DE MATERIAIS HOSPITALARES EIRELI</label><br>';
	echo $l;
	$l = '<label id="subtitulo">Seu Pedido foi Registrado com Sucesso com o</label><br>';
	echo $l;
	$l = '<label id="subtitulo">Número:&nbsp;&nbsp;' . $vPedido . '</label><br>';
	echo $l;
	$l = '<label id="subtitulo">O pedido será entregue após autorização da guia</label><br>';
	echo $l;
	$l = '</div>';
	echo $l;

	$l = '<div id="corpo">';
	echo $l;

	$l = '<div class="inf_num_ped"> <label>Número do Pedido:&nbsp;' . $vPedido . '</label></div>';
	echo $l;
	$l = '<div class="inf_num_ped">';
	echo $l;
	$l = '<label class="lblnum_ped">Usuário Solicitante:&nbsp;' . $_SESSION['nomeusuario'] . '</label><br>';
	echo $l;
	$l = '<label class="lblnum_ped">Data:&nbsp;' . $vData . '</label><br>';
	echo $l;
	$l = '<label class="lblnum_ped">Hora:&nbsp;' . $vHora . '</label><br></div>';
	echo $l;

	$l = '<div class="inf_num_ped"> <label class="lblnum_ped">Hospital/Clínica:&nbsp;' . $_SESSION['nomecliente'] . '</label><br>';
	echo $l;

	$l = '<label class="lblnum_ped">Endereço:&nbsp;' . $_SESSION['endereco'] . '</label><br>';
	echo $l;
	$l = '<label class="lblnum_ped">Cidade:&nbsp;' . $_SESSION['cidade'] . '</label><br>';
	echo $l;

	$l = '<label class="lblnum_ped">Guia:&nbsp;' . $vGuia . '</label><br>';
	echo $l;


	$l = '<label class="lblnum_ped">Observações:&nbsp;' . $vObserv1 . '</label><br>';
	echo $l;

	if ($vObserv2 <> '') {
		$l = '<label class="lblnum_ped">Nome do Paciente:' . $vObserv2 . '</label><br>';
		echo $l;
	}
	if ($vUnimed <> '') {
		$l = '<label class="lblnum_ped">Código Unimed:&nbsp;' . $vUnimed . '</label><br>';
		echo $l;
	}
	$l = '<label class="lblnum_ped">Nome do Produto:&nbsp;' . $vNomeProduto . '</label><br>';
	echo $l;
	$l = '<label class="lblnum_ped">Quantidade Solicitada:&nbsp;' . $vQtde . '</label><br>';
	echo $l;

	$l = '</div>';

	$l = '</div>';
	echo $l;

	echo $l;
	$l = '<div class="fechar-imprimir">';
	echo $l;


	$l = '<input type="submit" class="botoes" value="FECHAR" formaction="chamaconsultarPedUnico.php"/>';
	echo $l;

	$l = '<input type="button" class="botoes" value="Imprimir" onclick="window.print()">';
	echo $l;

	$l = '</div>';
	echo $l;

	$l = '</form>';
	echo $l;

	?>
</body>

</html>