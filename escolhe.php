<?php
if (!isset($_SESSION)) {
	session_start();
}
?>
<!DOCTYPE html>
<html>

<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" charset="UTF-8">
	<Title>PedidoWeb</Title>
	<link rel="stylesheet" href="css\escolhe.css">
</head>

<body>
	<?php
	function TimerEnviaSms($destino, $mensagem)
	{
		/*$UserID='3f9c6f24-4aa4-41c7-99b6-ee40b6bf764e';
      $Token='20670665';
      echo $mensagem;
      $mensagem=urlencode($mensagem);
      $URLGateway='http://www.misterpostman.com.br/gateway.aspx?UserID='.$UserID.'&Token='.$Token.'&NroDestino='.$destino.'&Mensagem='.$mensagem.'';
      $Content=file_get_contents($URLGateway);
      echo '-'.$Content.'-'.'<br>';
      return($Content);*/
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
	}

	if (isset($_SESSION['cliente'])) {
		require('coneccao.php');
		require('util.php');

		$l = '<form id="f_escolhe" method="post">
		<fieldset class="img">                             
			<img id="logo-principal" src="Logo_Ragi1.png">                  
		</fieldset>
	<fieldset class="corpo">';
		$_SESSION['limit1'] = 0;
		$_SESSION['limit2'] = 15;

		//aqui verifica se tem sms a serem enviados
		$vHora = date('H:i:s');
		$vData1 = date('d-m-Y');
		$vData1 = explode('-', $vData1);
		$vData1 = $vData1[2] . '-' . $vData1[1] . '-' . $vData1[0];
		$query1 = "SELECT * FROM mensagemmsm WHERE isnull(data)";
		$Qaux = @mysqli_query($con, $query1);
		if (@mysqli_num_rows($Qaux) > 0) {
			while ($vCampos = @mysqli_fetch_assoc($Qaux)) {
				TimerEnviaSms($vCampos['fone'], $vCampos['mensagem']);
				$query2 = "update mensagemmsm set data='" . $vData1 . "', hora='" . $vHora . "' where Id=" . $vCampos['Id'];
				@mysqli_query($con, $query2);
			}
		}
		//Até aqui
		echo $l;
		if ($_SESSION['tipo'] == '2') { //menu para clientes DIU unimed
			$vAlertaDiu = False;
			$vDias = 60;
			$vData = HojeMenosSql($vDias);

			$query1 = "SELECT * FROM venda WHERE cliente=" . $_SESSION['cliente'] . " and fechado='S' and diu='S' and faturado='E' and entregue<'" . $vData . "'";
			$Qaux = @mysqli_query($con, $query1);
			if (@mysqli_num_rows($Qaux) > 0) {
				$vAlertaDiu = True;
			}

			if ($_SESSION['digitar'] == 'S') {
				$l1 = 'formaction="chamapedidoDiu.php"';
				$l = '<input type="submit" class="button" value="Digitar Pedidos"' . $l1 . '/><br><br>';
				echo $l;
			}

			if ($_SESSION['consultar'] == 'S') {
				$l1 = 'formaction="chamaconsultarDiu.php"';
				$l = '<input type="submit" class="button" value="Consultar Pedidos"' . $l1 . '/><br><br>';
				echo $l;
			}

			$l = '<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l = '<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;

			$l = '</fieldset>';
			echo $l;

			if ($vAlertaDiu) {
				$l = '<br><br><input type="buton" class="AlertaDiu" value="Existem Pedido(s) DIU que foram Entregue(s) há mais de ' . $vDias . ' Dias e não recebemos a(s) Etiqueta(s) correspondentes, Favor Verificar !..."/><br><br>';
				echo $l;
			}
			$l = '</form>';
			echo $l;
		} else if ($_SESSION['tipo'] == '1') { //menu para clientes pedidoweb unimed
			if ($_SESSION['digitar'] == 'S') {
				$l1 = 'formaction="chamapedido.php"';
				$l = '<input type="submit" class="button" value="Digitar Pedidos"' . $l1 . '/><br><br>';
				echo $l;
			}

			if ($_SESSION['consultar'] == 'S') {
				$l1 = 'formaction="chamaconsultar.php"';
				$l = '<input type="submit" class="button" value="Consultar Pedidos / Notas"' . $l1 . '/><br><br>';
				echo $l;
			}

			if ($_SESSION['aprovar'] == 'S') {
				$l = '<input type="submit" class="button" value="Aprovar Pedidos" formaction="aprovar.php"/><br><br>';
				echo $l;
			}

			$l = '<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l = '<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;
		} else if ($_SESSION['tipo'] == '3') { //menu para clientes DIU unimed Estoques
			$l1 = 'formaction="consultaestoquediu.php"';
			$l = '<input type="submit" class="button" value="Consultar Estoques"' . $l1 . '/><br><br>';
			echo $l;
			$l = '<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l = '<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;
		} else if ($_SESSION['tipo'] == '4') { //menu para fornecedores
			$l1 = 'formaction="chamaconsultarFor.php"';
			$l = '<input type="submit" class="button" value="Consultar Pedidos"' . $l1 . '/><br><br>';
			echo $l;

			$l = '<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l = '<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;

			$l = '</fieldset></form>';
			echo $l;
		} else if ($_SESSION['tipo'] == '5') { //menu para consultas DIU Bayer
			$l1 = 'formaction="ChamaConsultarDiuPro.php"';
			$l = '<input type="submit" class="button" value="Consultar Pedidos"' . $l1 . '/><br><br>';
			echo $l;

			$l = '<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l = '<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;

			$l = '</fieldset></form>';
			echo $l;
		} else if ($_SESSION['tipo'] == '6') { //menu para clientes IMUNO unimed

			if ($_SESSION['digitar'] == 'S') {
				$l1 = 'formaction="ChamaPedidoUnico.php"';
				$l = '<input type="submit" class="button" value="Digitar Pedidos"' . $l1 . '/><br><br>';
				echo $l;
			}

			if ($_SESSION['consultar'] == 'S') {
				$l1 = 'formaction="chamaconsultarPedUnico.php"';
				$l = '<input type="submit" class="button" value="Consultar Pedidos"' . $l1 . '/><br><br>';
				echo $l;
			}

			$l = '<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l = '<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;

			$l = '</fieldset>';
			echo $l;
			$l = '</form>';
			echo $l;
		}
		$l = '</fieldset></form>';
		echo $l;
	} else {
		include('erro.php');
	}
	?>
</body>

</html>