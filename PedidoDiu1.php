<?php
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" charset="UTF-8" >
    <Title>PedidoWeb</Title>
    <script language="javascript" type="text/javascript">
        function OnClickProduto(vProduto) {
            gridpedido.codpro.value=vProduto;
			gridpedido.action="GravarPedidoDiu.php";
			gridpedido.submit;
        }
    </script>
</head>
<body> 
<?php
if (isset($_SESSION['cliente'])) {include('digitarpedidodiu.php');
} else {include('');}
?>
</body>
</html>
