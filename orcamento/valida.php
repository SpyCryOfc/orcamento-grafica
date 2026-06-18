<?php

    include "conexao.php";

    if(isset($_POST['login'])){
        $login = trim($_POST['login']);
        $senha = trim($_POST['senha']);
        
        $sql = "select * from usuario where login = '$login'";
        $testeLogin = mysqli_query($conexao,$sql);
        $exite = mysqli_num_rows($testeLogin);

        if($exite){
            $dados = mysqli_fetch_array($testeLogin);
            $hash = $dados['senha'];
            if ($senha == $hash){
                $nivel = $dados['nivel'];
                $email = $dados['email'];

                if(!isset($_SESSION)){
                    session_start();
                }
                $_SESSION['login'] = $login;
                $_SESSION['nome'] = $nome;                
                $_SESSION['nivel'] = $nivel;

                if($nivel == 'adm'){
                    header('location: gerar.php');
                }
                else{
                    header('location: login.php');
                }
            }
            else{
              echo "Senha Inválida";  
            }
        }else{
            echo "Usuário não Cadastrado.";
        }
    }

?>