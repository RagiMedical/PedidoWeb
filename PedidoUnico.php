<?php
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" charset="UTF-8" >
    <Title>PedidoWeb</Title>
   
</head>
<body> 
<?php
if (isset($_SESSION['cliente'])) {include('DigitarPedidoUnico.php');
} else {include('');}
?>
</body>
</html>
