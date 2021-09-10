<?php
if(!isset($_SESSION)){session_start();}
if (isset($_SESSION['cliente'])) {
    $nfe = strval($_POST["nf"]);
    $tipo= strval($_POST["tipo"]);
    
	require('coneccao.php');		
			if($tipo=="XML")
			{
				$query = "select chave from venda  where nf like '".$nfe."'";
				$Qaux=mysqli_query($con,$query);
				$vCampos = mysqli_fetch_array($Qaux);
				echo $vCampos[0];
				$caminho ="arquivos/xml/".$vCampos[0]."-nfe.xml";	
				download($caminho,".xml");
			} 
			elseif($tipo=="BOLETO")
			{
				$caminho="arquivos/boleto/Boleto_".$nfe.".pdf";
				download($caminho,".pdf");
			}
			elseif($tipo=="PDF")
			{
				$caminho="arquivos/pdf/Nfe_".$nfe.".pdf";
                echo $caminho;
				download($caminho,".pdf");
			}

} else {include('erro.php');}        

function download($caminho,$tipo){
	if(isset($caminho) &&file_exists($caminho))
	{
		if(isset($caminho) && file_exists($caminho))
		{
			switch(strtolower(substr(strrchr(basename($caminho),"."),1)))
			{
				case "pdf": $tipo="application/pdf"; break;
				case "xml": $tipo="text/xml"; break;
				case "php": // deixar vazio por seurança
				case "htm": // deixar vazio por seurança
				case "html": // deixar vazio por seurança
			}
			header("Content-Type:".$tipo); // informa o tipo do arquivo ao navegador
			header("Content-Length:".filesize($caminho)."; charset='utf8'"); // informa o tamanho do arquivo ao navegador
			header("Content-Disposition: attachment; filename=".basename($caminho)); // informa ao navegador que é tipo anexo e faz abrir a janela de download, tambem informa o nome do arquivo
			ob_end_clean(); //essas duas linhas antes do readfile
			flush();
			readfile($caminho); // lê o arquivo
			exit; // aborta pós-ações			
		}else
		{
			echo 'O arquivo '.$caminho.'  não existe';			
		}
		echo 'O arquivo '.$caminho.'  não existe';		
	}
	echo 'O arquivo '.$caminho.'  não existe';
}
?>