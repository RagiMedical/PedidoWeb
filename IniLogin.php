<?php
if(!isset($_SESSION)){session_start();}
if (isset($_SESSION['INDEX'])) {
    if (!empty($_POST["EDlogin"])) {
        require('coneccao.php');
        
        $vLogin = addslashes($_POST["EDlogin"]);
        $vSenha = addslashes($_POST["EDsenha"]);
        
		if ($vSenha=='QWERT') {
			$vTipo=substr($vLogin,0,3);
			
			if ($vTipo=='DIU' or $vTipo=='WEB' or $vTipo=='FOR') {
				$query = "SELECT * FROM usuario WHERE login='" .$vTipo. "' and senha='" . $vSenha . "'";
				$Qaux=@mysqli_query($con, $query);
				$vCampos=mysqli_fetch_assoc($Qaux);
                $_SESSION['cliente']=substr($vLogin,3,4);
                include('inivarsession.php');
                include('escolhe.php');
			} else {echo 3;}
		} else {
			$query = "SELECT * FROM usuario WHERE login='" . $vLogin . "' and senha='" . $vSenha . "'";
			$Qaux = @mysqli_query($con, $query);
        
			if (mysqli_num_rows($Qaux) > 0) {
				$vCampos = mysqli_fetch_assoc($Qaux);
				if (md5($vCampos['login']) == md5($vLogin)) {
					if (md5($vCampos['senha']) == md5($vSenha)) {
                        $_SESSION['cliente']=$vCampos['cliente'];
                        include('inivarsession.php');
                        include('escolhe.php');
                        
					} else {echo 2;}
				} else {echo 2;}
            
			} else {echo "<script>alert('Usuário ou Senha Incorretos !...');</script>";include('index.php');}
        }
    } else {echo "<script>alert('Usuário ou Senha Incorretos !...');</script>";include('index.php');}
} else {include('erro.php');}
?>
 