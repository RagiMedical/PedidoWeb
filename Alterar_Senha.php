<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<script language="javascript" type="text/javascript"></script>
	<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
	
    <Title>Login</Title>
    <link rel="stylesheet" type="text/css" href="css/alterar_senha.css">
    
    <script type="text/javascript">
        function myFunction() {
            location.replace("../pedidoweb/escolhe.php")
        }
    </script>    
</head>
<body class="fadeIn">
    <?php
	
   include('verifica_sessao.php');
		if(!isset($_SESSION)){
		session_start();
		}
		echo '<div id="Title-Top"><div id="div-top"><a id="Title-a">Bem Vindo '.$_SESSION['nomeusuario'].' &ensp; Login:'.$_SESSION['login'].'</a></div></div>';
	 
		$l='<form name="principal" method="post" action="Alterar.php">
            <div id="login-box">
                <div id="login-box-interno">
                    <div id="login-box-label"> Alterar senha</div>					
                    <div class="input-div" >
                        <input type="password" name="Nova_senha" id="Nova_senha" maxlength="20" placeholder="Digite uma nova senha" minlength="5" required />
                    </div>
					<div class="input-div" >
                        <input type="password" name="Confirma_senha" id="Confirma_senha" maxlength="20" placeholder="Confirme a nova senha" minlength="5" required />
                    </div>
                    <div id="botoes">
                        <div>
							<button id="botao-left" onclick="myFunction()" type="button" ">Voltar</button>
                        </div>
						<div>
                            <input id="botao-right" type="submit" value="Alterar" />
                        </div>
					</div>
                </div>
            </div>
        </form>';
	echo $l;
	  
	?>
</body>

</html>