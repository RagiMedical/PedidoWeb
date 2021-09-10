<?php
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" charset="UTF-8" >
    <Title>PedidoWeb</Title>
    <link rel="stylesheet"  href="css\escolhe.css">
</head>
<body>
<?php
if (isset($_SESSION['cliente'])){
    require('coneccao.php');
    require('util.php');
	$l='<form id="f_escolhe" method="post">
		<fieldset class="img">                             
			<img src="Logo_Ragi1.png">                  
		</fieldset>
	<fieldset class="corpo">';
	$_SESSION['limit1']=0;
	$_SESSION['limit2']=15;
    
	echo $l;
		if ($_SESSION['tipo']=='2') { //menu para clientes DIU unimed
            $vAlertaDiu=False;
            $vDias=60;
            $vData=HojeMenosSql($vDias);
		    $query1="SELECT * FROM venda WHERE cliente=".$_SESSION['cliente']." and fechado='S' and diu='S' and faturado='E' and entregue<'".$vData."'";
			$Qaux=@mysqli_query($con,$query1);
            if (@mysqli_num_rows($Qaux)>0) { $vAlertaDiu=True;
            }

			if ($_SESSION['digitar']=='S') {
				$l1='formaction="chamapedidoDiu.php"';
				$l='<input type="submit" class="button" value="Digitar Pedidos"'.$l1.'/><br><br>';
				echo $l;
			}
		
			if ($_SESSION['consultar']=='S') {
				$l1='formaction="chamaconsultarDiu.php"';
				$l='<input type="submit" class="button" value="Consultar Pedidos"'.$l1.'/><br><br>';
				echo $l;
			}
		
			$l='<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l='<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;

			$l='</fieldset>';
			echo $l;
            
            if ($vAlertaDiu) {
                $l='<br><br><input type="buton" class="AlertaDiu" value="Existem Pedido(s) DIU que foram Entregue(s) há mais de '.$vDias.' Dias e não recebemos a(s) Etiqueta(s) correspondentes, Favor Verificar !..."/><br><br>';
			    echo $l;
            }   
			$l='</form>';
			echo $l;
		} else if ($_SESSION['tipo']=='1') { //menu para clientes pedidoweb unimed
			if ($_SESSION['digitar']=='S') {
				$l1='formaction="chamapedido.php"';
				$l='<input type="submit" class="button" value="Digitar Pedidos"'.$l1.'/><br><br>';
				echo $l;
			}
		
			if ($_SESSION['consultar']=='S') {
				$l1='formaction="chamaconsultar.php"';
				$l='<input type="submit" class="button" value="Consultar Pedidos / Notas"'.$l1.'/><br><br>';
				echo $l;
			}
		
			if ($_SESSION['aprovar']=='S') {
				$l='<input type="submit" class="button" value="Aprovar Pedidos" formaction="aprovar.php"/><br><br>';
				echo $l;
			}
		
			$l='<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l='<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;
		} else if ($_SESSION['tipo']=='3') { //menu para clientes DIU unimed Estoques
			$l1='formaction="consultaestoquediu.php"';
			$l='<input type="submit" class="button" value="Consultar Estoques"'.$l1.'/><br><br>';
			echo $l;
			$l='<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l='<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;
		} else if ($_SESSION['tipo']=='4') { //menu para fornecedores
			$l1='formaction="chamaconsultarFor.php"';
			$l='<input type="submit" class="button" value="Consultar Pedidos"'.$l1.'/><br><br>';
			echo $l;
		
			$l='<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l='<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;

			$l='</fieldset></form>';
			echo $l;
		} else if ($_SESSION['tipo']=='5') { //menu para consultas DIU Bayer
			$l1='formaction="ChamaConsultarDiuPro.php"';
			$l='<input type="submit" class="button" value="Consultar Pedidos"'.$l1.'/><br><br>';
			echo $l;
		
			$l='<input type="submit" class="button" value="Alterar Senha" formaction="Alterar_Senha.php"/><br><br>';
			echo $l;

			$l='<input type="submit" class="button" value="Sair" formaction="encerrar.php"/><br><br>';
			echo $l;

			$l='</fieldset></form>';
			echo $l;
		}
	$l='</fieldset></form>';
	echo $l;
} else {include('erro.php');}        
?>
</body>
</html>
