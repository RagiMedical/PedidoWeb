<?php
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" charset="UTF-8" >
    <Title>PedidoWeb</Title>
    <link rel="stylesheet"  href="css/pedido.css">
    <script language="javascript" type="text/javascript">
         function OnClickProduto(vProduto) {
            gridpedido.codpro.value=vProduto;
			gridpedido.action="SelecionarProduto.php";
			gridpedido.submit;
         }
         function OnClickForn(vForn) {
            gridpedido.codfor.value=vForn;
			gridpedido.action="SelecionarFornecedor.php";
			gridpedido.submit;
         }
         function OnClickAlterar(vProduto,vQtde) {
            gridpedido.codpro.value=vProduto;
            gridpedido.qtde.value=vQtde;
			gridpedido.action="AlterarQtde.php";
			gridpedido.submit;
         }
         function OnClickExcluir(vProduto) {
            gridpedido.codpro.value=vProduto;
			gridpedido.action="ExcluirItem.php";
			gridpedido.submit;
         }
    </script>
</head>
<body> 
<?php
if (isset($_SESSION['cliente'])) {
    $_SESSION["ondevoltar"]='chamapedido.php';
	include('digitarpedido.php');
} else {include('erro.php');}
?>
</body>
</html>
