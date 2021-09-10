<?php
    if(!isset($_SESSION)){session_start();}
    $_SESSION["INDEX"]='INDEX';
?>
<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" charset="UTF-8" >
    <Title>Login</Title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
</head>

<body class="fadeIn">
    <div id="errolog"></div>
    <form id ="principal" name="principal" method="post" action="IniLogin.php">
        <div id="login-box">
            <div id="login-box-interno">
                <div id="login-box-label"> Área restrita para Clientes Cadastrados Ver:1.05</div>
                <div class="input-div" id="input-usuario">
                    <input type="text" NAME="EDlogin" id="EDlogin" maxlength="20" placeholder="Usuário / Login" />
                </div>
                <div class="input-div" id="input-senha">
                    <input type="password" name="EDsenha" id="EDsenha" maxlength="10" placeholder="Digite sua Senha" />
                </div>

                <div id="botoes">
                    <div>
                        <input id="botao" type="submit" value="LOGIN" />
                        <input id="botaov" type="submit" value="VOLTAR" formaction="..\"/>
                    </div>
                </div>
            </div>
        </div>
    </form>
</body>

</html>	