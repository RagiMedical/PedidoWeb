<?php
if(!isset($_SESSION)){session_start();}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, charset=UTF-8">
    <Title>PedidoWeb</Title>
    <link rel="stylesheet" href="css/pedido.css">
</head>
    <body> 
        <form id="gridpedido" method="post" >
            <nav id="box-cima">
                <fieldset id="Box_imagem">                             
                    <img src="Logo_Ragi1.png">                  
                </fieldset>
                <fieldset id="box-cliente-observacoes">
			        <input type="hidden" name="codcli" value="<?php echo $_SESSION['cliente']; ?>">
			        <input type="hidden" name="pedido" value="<?php echo $_SESSION['pedido']; ?>">
			        <input type="hidden" name="total" value="<?php echo $_SESSION['total']; ?>">
                    <input type="hidden" name="codpro">
                    <input type="hidden" name="codfor">
                    <input type="hidden" name="qtde">
                    <nav class="nav_dados">
                        <label  >Condição Pagamento</label><br>
                        <input list="cp" name="CBcp" id="CBcp" required size="18" maxlength="20" value="<?php echo $_SESSION['condpag']; ?>" >
                    </nav>
                    <nav class="nav_dados">
                        <label>Entregar Até</label><br>
                        <input type="date" name="entrega" id="DTate" value="<?php echo $_SESSION['entrega'];?>">
                    </nav>
                    <nav class="nav_dados">
                        <label>Pedido/Ordem</label><br>
                        <input type="text" name="EDpedido_cli" maxlength="15" required size="19" value="<?php echo $_SESSION['pedido_cli']; ?>">
                    </nav>                  
                    <nav class="nav_dados">
                        <label >Observações</label><br>
                        <input type="text" name='EDobserv1' size="60" maxlength="60" value="<?php echo $_SESSION['observ1']; ?>">
                    </nav>
                    <nav class="nav_dados">
                        <label >Local de Entrega</label><br>
                        <input type="text" name="EDobserv3" size="60" maxlength="60" required value="<?php echo $_SESSION['observ3']; ?>">
                    </nav>
                    <datalist id="cp" value="<?php echo $_SESSION['condpag']; ?>">
                    <?php
                        $vTotal=number_format($_SESSION['total'],2,',','.');
                        $vCliente=$_SESSION['cliente'];	 
                        $vData=date('d/m/Y');	 
                        while ($vCP=@mysqli_fetch_array($Qaux1)) {	     
                            echo "<option value='". $vCP['descri']. "'</option>";
                        }
                    ?>
                    </datalist>
                </fieldset>
             
                <fieldset id="box-cliente">                
                    <nav class="nav_dados">
                        <label >Cliente</label><br>
                        <input type="text" name="EDnomCli" id="EDnomCli" size="64" readonly value="<?php echo $_SESSION['nomecliente'];?>">
                    </nav> 
                    <nav class="nav_dados">
                        <label>Endereço</label><br>
                        <input type="text" name="EDendCli" size="64" readonly value="<?php echo $_SESSION['endereco']; ?>" >
                    </nav>

                    <nav class="nav_dados">
				        <label >CNPJ</label><br>
                        <input type="text" name="EDcnpjCli" size="20" readonly value="<?php echo $_SESSION['cnpj']; ?>">    
                    </nav>

                    <nav class="nav_dados">
                        <label >Cidade</label><br>               
                        <input type="text" name="EDcidCli" id="EDcidCli" size="19" readonly value="<?php echo $_SESSION['cidade']; ?>">
                    </nav>                
			   
				    <nav class="nav_dados">
                        <label>Usuário</label><br>
                        <input type="text" name="EDnomUsu" size="14" value="<?php echo $_SESSION['nomeusuario']; ?>">     
                    </nav>
                </fieldset>
                <nav class="box">
                    <label class="totalpedido">Total do Pedido</label><br>
                    <label class="total"><?php echo $vTotal; ?></label><br><br>
                    <input type="submit" value="Enviar Pedido" formaction="GravarPedido.php"/>  
                </nav>
            </nav>
            <fieldset>
                <nav id="coluna-1">
                    <table class="teste" Align="center">
                        <thead>
                            <tr> 
                                <td align="center" colspan="8"><strong> PRODUTOS INCLUÍDOS NO PEDIDO </strong></td>
                            </tr>
                        </thead>
                        <tr>
                            <th align="center" width="6%">Cód.</th>
							<th align="left" width="48%">Nome do Produto</th>
							<th align="center" width="3%">Un</th>
							<th align="center" width="5%">Qtde.</th>
							<th align="center" width="4%">Preço</th>
							<th align="center" width="6%">Total</th>
							<th align="center" width="1%">Alt</th>
							<th align="center" width="1%">Exc</th>
                        </tr>
                        <?php 
						 
                            for ($i=1;$i<=20;$i++) {
                                if ($vPro=@mysqli_fetch_array($Qaux3)) {
                                    echo "<tr>";
									$l="<td align='center'>".$vPro['produto']."</td>";
									echo $l;
									$l="<td align='left'>".$vPro['descri']."</td>";
									echo $l; 
									$l="<td align='center'>".$vPro['unid']."</td>";
									echo $l;
									$vQtde=$vPro['qtde'];	   
									$l="<td align='center'>".$vQtde."</td>";
									echo $l;
									$l=number_format($vPro['pr_unit'],2,',','.');
									$l="<td align='right'>".$l."</td>";
									echo $l;
									$l=number_format($vPro['val_total'],2,',','.');
									$l="<td align='right'>".$l."</td>";
									echo $l;
									$l="<td align='center'><input type='submit' class='btn_alterar' formnovalidate onclick='OnClickAlterar(".$vPro[0].",".$vQtde.")' value='&nbsp'></td>"; 
									echo $l;                          
									$l="<td align='center'><input type='submit' class='btn_excluir' formnovalidate onclick='OnClickExcluir(".$vPro[0].")' value='&nbsp'></td>"; 
									echo $l;                          
									echo "</tr>"; 		   
                                } else {
									echo "<tr>";
									for ($j=1;$j<=8;$j++) { echo "<td>&nbsp</td>"; }
									echo "</tr>"; 	
                                }
                            }	   
                        ?>
                    </table>
                    <br>
                    <input type="submit" class="btn_amarelo" formnovalidate value="Sair" formaction="sair.php"/>
                    <input type="submit" class="btn_amarelo_enviar" value="Enviar Pedido" formaction="GravarPedido.php"/>  
                </nav>
                <nav id="coluna-2">
                    <table class="teste" Align="center" >
                        <thead>
                            <tr>
                                <td align="center" colspan="5"><strong> PRODUTOS AUTORIZADOS </strong></td>
                            </tr>
                        </thead>
						<tr>
							<th align="center" width="3%">Sel</th>
							<th align="center" width="7%">Código</th>
							<th align="left" width="72%">Nome do Produto</th>
							<th align="center" width="5%">Un</th>
							<th align="right">Preço </th>
						</tr>
						<?php
						for ($i=1;$i<=20;$i++) {
							if ($vPro=@mysqli_fetch_array($Qaux2)) {	  
								$l=number_format($vPro[3],2,',','.');
								echo "<tr>
								<td align='center'><input type='submit' class='btn_selec_prod' formnovalidate onclick='OnClickProduto(".$vPro[0].")' value='&nbsp&nbsp'></td> 
								<td align='center'>$vPro[0]</td>
								<td align='left'>$vPro[1]</td>		
								<td align='center' width='7%'>$vPro[2]</td>		
								<td align='right'>$l</td>		
								</tr>";
							} else {
								echo "<tr>";
								for ($j=1;$j<=5;$j++) { echo "<td>&nbsp</td>"; }
								echo "</tr>"; 	
							}
						}
                        ?>
                    </table>
			        <div>
						<input type="text" class="edit" name="Ebusca" placeholder="Busca">
					</div>
					<?php
					$l="<input type='submit' formnovalidate id='forn' class='btn_amarelo' value='TODOS' onclick='OnClickForn(0)'"."/>";
					echo $l; 
					for ($i=1;$i<=11;$i++) {
						if ($vPro=@mysqli_fetch_array($Qaux4)) {
							if ($i==6) {echo "<br>";}  
							$l="<input type='submit' formnovalidate id='forn' class='btn_amarelo' value='".$vPro[1]."'".' onclick="OnClickForn('.$vPro[0].')"'."/>";
							echo $l; 
						}
					}
					?>  
                </nav>
                <div class="clearfix"></div>
            </fieldset>
        </form>
    </body>
</html>
