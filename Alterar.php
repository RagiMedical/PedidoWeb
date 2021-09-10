<?php
echo '<script type="text/javascript"></script>';
if (!isset($_SESSION)){session_start();}
if (isset($_POST['Nova_senha'])) {
        require('coneccao.php');
        
        $login                    = addslashes($_SESSION['login']);
        $codigo_usuario           = addslashes($_SESSION['cliente']);
        $Senha_para_alterar       = addslashes($_POST['Nova_senha']);
        $Senha_para_alterar_again = addslashes($_POST['Confirma_senha']);
        
        $query = "select senha from usuario where codigo = ".$_SESSION['usuario']."";
        
        $Qaux                   = @mysqli_query($con, $query);
        $vPro1                  = @mysqli_fetch_array($Qaux);
        $md5_para_alterar       = md5($Senha_para_alterar);
        $md5_para_alterar_again = md5($Senha_para_alterar_again);
        
            if ($md5_para_alterar == $md5_para_alterar_again) {
                if ($md5_para_alterar != md5($vPro1[0])) {
                    
                    $query_update = "update usuario set senha = '" . $Senha_para_alterar . "' where codigo = ".$_SESSION['usuario']."";
                    
                    $Qaux         = @mysqli_query($con, $query_update);
                    echo "<script>alert('Senha alterada com sucesso !...');</script>";
					 header('Location:index.php');
                } else {
                    echo "<script>alert('Nova Senha NÂO pode ser igual a Senha Atual  !...');</script>";
                     header('Location:Alterar_Senha.php');
                }
            } else {
               echo "<script>alert('Nova Senha está Incorreta !...');</script>";
               header('Location:Alterar_Senha.php');
            }
            
        
} else {include('erro.php');}        
?>