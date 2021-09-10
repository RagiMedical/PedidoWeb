<!DOCTYPE html>
<?php
	include('verifica_sessao.php');
	if(!isset($_SESSION)) {session_start();}
    require('coneccao.php');
	$query = "SELECT codigo,descri,unid,pr_unit FROM produto WHERE diu='S' order by descri";
	$Qaux2=@mysqli_query($con,$query);
?>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, charset=UTF-8">
    <Title>PedidoWeb</Title>
    <link rel="stylesheet"  href="css/pedidodiu.css">
    <script language="javascript" type="text/javascript">
        function OnClickProduto(vProduto) {
            gridpedido.codpro.value=vProduto;
			gridpedido.action="FichaEstoqueDiu.php";
			gridpedido.submit;
        }
    </script>
</head>
<body class="fadeIn"> 
    <form id="gridpedido" method="post" >
        <nav id="box-cima">
            <fieldset id="Box_imagem">                             
                <img src="Logo_Ragi1.png">                  
            </fieldset>
            <fieldset id="boxdadoscliente">                
                <nav class="nav_dados">
                    <label class="label">Cliente</label><br>
                    <input type="text" name="EDnomCli" id="EDnomCli" size="64" readonly value="<?php echo $_SESSION['nomecliente'];?>">
                </nav> 
                <nav class="nav_dados">
                    <label class="label">Endereço</label><br>
                    <input type="text" name="EDendCli" size="64" readonly value="<?php echo $_SESSION['endereco']; ?>" >
                </nav>

                <nav class="nav_dados">
			        <label class="label">CNPJ</label><br>
                    <input type="text" name="EDcnpjCli" size="20" readonly value="<?php echo $_SESSION['cnpj']; ?>">    
                </nav>

                <nav class="nav_dados">
                    <label class="label">Cidade</label><br>               
                    <input type="text" name="EDcidCli" id="EDcidCli" size="19" readonly value="<?php echo $_SESSION['cidade']; ?>">
                </nav>                
			   
				<nav class="nav_dados">
                    <label class="label">Usuário</label><br>
                    <input type="text" name="EDnomUsu" size="14" value="<?php echo $_SESSION['login']; ?>">     
                </nav>
			   
                <input type="hidden" name="codcli" value="<?php echo $_SESSION['cliente']; ?>">
                <input type="hidden" name="codpro">
            </fieldset>
            <fieldset id="ImagemUnimed">                             
                <img src="Logo_Ragi1.png">                  
            </fieldset>
		</nav>	
		
        <fieldset>
            <nav id="coluna-2">
				<div class="corpobuttons">
					<?php
						for ($i=1;$i<=6;$i++) {
							if ($vPro=@mysqli_fetch_array($Qaux2)) {	  
								$l=number_format($vPro[3],2,',','.');
								echo "<input type='submit' class='buttonProduto' onclick='OnClickProduto($vPro[0])' value='$vPro[1]'>";
							}
						}
                    ?>
				</div>	
            </nav>
            <div class="clearfix"></div>
         </fieldset>
        <fieldset>
            <nav id="box-baixo">
                <input type="submit" class="btn_amarelo" formnovalidate value="Sair / Cancelar" formaction="sair.php"/>
			</nav>
        </fieldset>
    </form>
</body>
</html>
