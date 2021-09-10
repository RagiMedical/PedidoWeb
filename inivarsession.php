<?php
if  (!isset($_SESSION)){session_start();}
if  (isset($_SESSION["cliente"])) {
    require('coneccao.php');
   
	$_SESSION['usuario']=$vCampos['codigo'];
	$_SESSION['nomeusuario']=$vCampos['nome'];
	$_SESSION['login']=$vCampos['login'];
    
    
	$_SESSION['digitar']=$vCampos['digitar'];
	$_SESSION['consultar']=$vCampos['consultar'];
	$_SESSION['aprovar']=$vCampos['aprovar'];

	$_SESSION['tipo']=$vCampos['tipo'];
	// tipo=1 Cliente pedidoweb unimed
	// tipo=2 Cliente DIU unimed
	// tipo=3 Cliente Estoques DIU unimed 
    // tipo=4 Fornecedores
    // tipo=5 DIU consulta por produto
    
    //Inicializar variaveis do Cliente
    $query="SELECT * FROM cliente WHERE codigo=".$_SESSION['cliente'];   
    $Qaux=@mysqli_query($con,$query);
    $vCampos=@mysqli_fetch_assoc($Qaux);
    
    $_SESSION['SMSCLI']=$vCampos['sms'];
    
    $vCidade=$vCampos['cidade'];
	$_SESSION['nomecliente']=$vCampos['descri'];
    $_SESSION['reduzido']=$vCampos['reduzido'];	  
    $_SESSION['endereco']=$vCampos['endereco'].', '.$vCampos['num_end'];
	
	$l=$vCampos['cnpj'];
	$l=substr($l,0,2).'.'.substr($l,2,3).'.'.substr($l,5,3).'/'.substr($l,8,4).'-'.substr($l,12,2);
    $_SESSION['cnpj']=$l;
	  
	$query="SELECT descri FROM cidade WHERE codigo=".$vCidade;    
	$Qaux1=@mysqli_query($con,$query);
	$vCampos=@mysqli_fetch_array($Qaux1);	  
    $_SESSION['cidade']=$vCampos[0];	  

	$_SESSION['forn']='0';
	$_SESSION['limit1']=0;
	$_SESSION['limit2']=15;
	$_SESSION['busca']='';
	$_SESSION['mes']='';
    
} else {include('erro.php');}	
