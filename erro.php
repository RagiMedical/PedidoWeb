<?php
    if(!isset($_SESSION)){session_start();}
    echo "<script>alert('Problemas Acessando esta Pagina !...');</script>";
    include('index.php');
?>
