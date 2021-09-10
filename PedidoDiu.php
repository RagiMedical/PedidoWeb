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
                    gridpedido.action="GravarPedidoDiu.php";
                    gridpedido.submit;
                    return true;
                } else {
                    alert('FAVOR INFORMAR A PREVISÃO DA DATA DO PROCEDIMENTO, DATA TEM QUE SER SUPERIOR À 2 DÍAS ÚTEIS DA DATA ATUAL');
                    gridpedido.entrega.focus();
                    return false;
                }
            }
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
