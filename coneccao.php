<?php

// uol

$host = "pedidoweb.mysql.uhserver.com";
$db   = "pedidoweb";
$user = "ragimedical";
$pass = "Ragi@Medical2018";

// terra
//$host = "sql5c75e.carrierzone.com";
//$db   = "pedidoweb_appdtcombr711550";
//$user = "appdtcombr711550";
//$pass = "appdt2018";
// localhost

//localhost
/*$host = "localhost";
$db   = "pedidoweb";
$user = "root";
$pass = "";
*/
// conecta ao banco de dados
//$con = @mysql_pconnect($host, $user, $pass) or trigger_error(mysql_error(),E_USER_ERROR); 
// seleciona a base de dados em que vamos trabalhar
//@mysql_select_db($db, $con);

$con = mysqli_connect($host, $user, $pass, $db);
$con -> set_charset("utf8");
if (!$con) {
    echo "Error: Unable to connect to MySQL." . PHP_EOL;
    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
    exit;
}

//echo "Success: A proper connection to MySQL was made! The my_db database is great." . PHP_EOL;
//echo "Host information: " . mysqli_get_host_info($con) . PHP_EOL;

//Não altere o trecho abaixo 
//echo "parte-1";
//$con = mysql_connect($host,$user,$pass) or die ("Configuração de Banco de Dados Errada!");
//echo 'Conexão Efetuada com sucesso!';
//$con = mysql_select_db($db) or die ("Banco de Dados Inexistente!"); 
//echo 'Banco selecionado com sucesso!'; 
// transforma os dados em um array
//$linha = mysql_fetch_assoc($dados);
// calcula quantos dados retornaram
//$total = mysql_num_rows($dados);

?>