<?php
	if(!isset($_SESSION)) {session_start();}
?>
    <!DOCTYPE html>
    <html>

    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, charset=UTF-8">
        <Title>Pedido DIU</Title>
        <link rel="stylesheet" href="css/pedidodiu.css">
        <script language="javascript" type="text/javascript">
            function SomenteNumero(e){
                var tecla=(window.event)?event.keyCode:e.which;   
                if((tecla>47 && tecla<58)) return true;
                else{
                if (tecla==8 || tecla==0) return true;
                else  return false;
                }
            }
    </script>
    </head>

    <body>
        <form id="gridpedido" method="post">
            <nav id="box-cima">
                <input type="hidden" name="codcli" value="<?php echo $_SESSION['cliente']; ?>">
                <input type="hidden" name="total" value="<?php echo $_SESSION['total']; ?>">
                <input type="hidden" name="pedido" value="<?php echo $_SESSION['pedido']; ?>">
                <input type="hidden" name="codpro">
                <input type="hidden" name="codfor">
                <input type="hidden" name="qtde">
                <datalist id="medcli">
                <?php
				require('coneccao.php');
				$query="SELECT * FROM medcli WHERE cliente=".$_SESSION['cliente']." order by descri"; 
				$Qaux=@mysqli_query($con,$query);
                if ($_SESSION['pedido']>0) {
                }
                ?>
                </datalist>
                        <fieldset id="Box_imagem">
                            <img src="Logo_Ragi1.png">
                        </fieldset>
                        <fieldset id="box-cliente-observacoes">
                            <div class="bloco1">
                                <label class="label">Médico Solicitante</label>
                                <br>
                                <select name="medcli" id="medcli">
                                    <?php
                                    $sele='';
                                    while ($vCP=@mysqli_fetch_array($Qaux)) {
                                        if ($_SESSION['pedido']==0) {
                                            if ($sele=='') {$sele='selected';}
                                            else {$sele='';}
                                        } else {
                                            if ($vCP['codigo']==$_SESSION['medico']) {$sele='selected';}
                                            else {$sele='';}
                                        }
                                        echo "<option ".$sele." value='".$vCP['codigo']."'>".$vCP['descri']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="bloco1">
                                <label class="label">Observações</label><br>
                                <input type="text" maxlength="60" size="75" name="EDobserv1" value="<?php echo $_SESSION['observ1'];?>">
                            </div>
                            <div class="bloco">
                                <label class="label">Número da Guia</label><br>
                                <input type="text" maxlength="10" size="13" name="EDguia" id="EDguia" placeholder="Só Números" required onkeypress="return SomenteNumero(event)" value="<?php echo $_SESSION['guia'];?>">
                            </div>
                            <div class="bloco">
                                <label class="label">Data do Procedimento</label><br>
                                <input type="date" name="entrega" id="entrega" required value="<?php echo $_SESSION['entrega']; ?>">
                            </div>
                        </fieldset>
                        <fieldset id="box-cliente">
                            <div class="bloco1">
                                <label class="label">Local de Entrega</label>
                                <br>
                                <input type="text" name="EDnomCli" size="56" id="EDnomCli" readonly value="<?php echo $_SESSION['nomecliente'];?>">
                            </div>
                            <div class="bloco1">
                                <label class="label">Endereço</label>
                                <br>
                                <input type="text" name="EDendCli" size="56" readonly value="<?php echo $_SESSION['endereco']; ?>">
                            </div>
                            <nav class="nav_dados">
                                <label class="label">Cidade</label>
                                <br>
                                <input type="text" name="EDcidCli" id="EDcidCli" size="19" readonly value="<?php echo $_SESSION['cidade']; ?>">
                            </nav>

                            <nav class="nav_dados">
                                <label class="label">Usuário</label>
                                <br>
                                <input type="text" name="EDnomUsu" readonly value="<?php echo $_SESSION['nomeusuario']; ?>">
                            </nav>
                        </fieldset>
            </nav>

            <fieldset>
                <nav id="coluna-2">
                    <div class="titpro">
                        <label class="labelpro">SELECIONE O PRODUTO ABAIXO</label>
                    </div>
                    <div class="corpobuttons">
                        <?php
						for ($i=1;$i<=6;$i++) {
							if ($vPro=@mysqli_fetch_array($Qaux2)) {	  
								$l=number_format($vPro[3],2,',','.');
                                $nome=$vPro[1].' ('.$vPro[4].')';
								echo "<input type='submit' class='buttonProduto' onclick='return OnClickProduto($vPro[0])' value='$nome'>";
							}
						}
                    ?>
                    </div>
                </nav>
                <div class="clearfix"></div>
            </fieldset>
            <fieldset>
                <nav id="box-baixo">
                    <input type="submit" class="btn_amarelo" formnovalidate value="Sair / Cancelar" formaction="sair.php" />
                </nav>
            </fieldset>
        </form>
    </body>

    </html>