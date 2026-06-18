<?php
    if(!isset($_SESSION)){
        session_start();
    }  
    $nivel = $_SESSION['nivel'];
    $nome = $_SESSION['nome'];
    if($nivel != 'adm'){
        echo "
            <script> 
                alert('$nome, Área restrita a Administradores');
                window.location = 'login.php';
            </script>
            ";
        }
    
?>