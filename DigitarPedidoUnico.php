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
        function OnClickProduto(vProduto) {
			 gridpedido.codpro.value=vProduto;
                    gridpedido.action="PedirQtdePedUnico.php";
                    gridpedido.submit;
                    return true;
            var vDataProc=gridpedido.entrega.value;
            var vContinua=0;
            var vGuia=gridpedido.EDguia.value;
            var t=vGuia.length;
            var tt=t.toString();
            var v12=vGuia.substring(0,1);
            if (v12=='1') {
                if (tt!='9') {
                    alert('Número de Guia Inválido....!!!');
                    gridpedido.EDguia.focus();
                    vContinua=1;
                    return false;
                }
            } else if (v12=='2') {
                if (tt!='10') {
                    alert('Número de Guia Inválido....!!!');
                    gridpedido.EDguia.focus();
                    vContinua=1;
                    return false;
                }
                
            } else {
                alert('Número de Guia Inválido....!!!');
                gridpedido.EDguia.focus();
                vContinua=1;
                return false;
            }
            if (vContinua==0) {
                var hoje = new Date();
                var diaP=parseInt(vDataProc.substr(8,2));
                var mesP=parseInt(vDataProc.substr(5,2));
                var anoP=parseInt(vDataProc.substr(0,4));
                var diaH=hoje.getDate();
                var mesH=hoje.getMonth()+1;
                var anoH=hoje.getFullYear();
                var dias=0;
                var diasP=(anoP*365)+(mesP*30)+diaP;
                var diasH=(anoH*365)+(mesH*30)+diaH;
                dias=diasP-diasH;
                if (dias>1) {
                    gridpedido.codpro.value=vProduto;
                    gridpedido.action="PedirQtdePedUnico.php";
                    gridpedido.submit;
                    return true;
                } else {
                    alert('FAVOR INFORMAR A PREVISÃO DA DATA DE ENTREGA, DATA TEM QUE SER SUPERIOR À 2 DÍAS ÚTEIS DA DATA ATUAL');
                    gridpedido.entrega.focus();
                    return false;
                }
            }
        }
    </script>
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
                        <fieldset id="Box_imagem">
                            <img src="Logo_Ragi1.png">
                        </fieldset>
                        <fieldset id="box-cliente-observacoes">
                            <div class="bloco1">
                                <label class="label">Observações</label><br>
                                <input type="text" maxlength="60" size="75" name="EDobserv1" value="<?php echo $_SESSION['observ1'];?>">
                            </div>
                            <div class="bloco">
                                <label class="label">Número da Guia</label><br>
                                <input type="text" maxlength="10" size="13" name="EDguia" id="EDguia" placeholder="Só Números" required onkeypress="return SomenteNumero(event)" value="<?php echo $_SESSION['guia'];?>">
                            </div>
                            <div class="bloco">
                                <label class="label">Data de Entrega</label><br>
                                <input type="date" name="entrega" id="entrega" required value="<?php echo $_SESSION['entrega']; ?>">
                            </div>
							
                            <div class="bloco1">
                                <label class="label">Nome do Paciente</label><br>
                                <input type="text" maxlength="60" size="75" name="EDobserv2" value="<?php echo $_SESSION['observ2'];?>">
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
					for ($i=1;$i<=7;$i++) {
						if ($vPro=@mysqli_fetch_array($Qaux2)) {	  
							$l=number_format($vPro[3],2,',','.');
                                			$nome=$vPro[1].'';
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