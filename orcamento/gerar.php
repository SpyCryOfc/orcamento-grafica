<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Millord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/gerar.css">
  </head>
  <body>
        <header>
            <div class="logo">
                <img style="width: 180px;" src="img/logo-millord-branco.png" alt="">
            </div>
            <nav class="nav">
              <?php
                  session_start();
                  if(isset($_SESSION['login'])){
                      $login = $_SESSION['login'];
                      $nome = $_SESSION['nome'];
                      $nivel = $_SESSION['nivel'];

                      echo "Bem vindo, Millord | ";
                      if($nivel == 'adm'){
                        echo "<a href='adm.php'> Admin </a> | ";
                      }
                      echo "<a href='logout.php'> Logout </a>";
                  }else{
                    echo"
                        <a href='login.php'> LOGIN </a> |
                    ";
                  }
              ?>
            </nav>
        </header>

        <main>
          <form class="data-form" action="gerarPdf.php" method="post" name="dados-do-cliente">

            <div class="data-title">
              <select name="escolha" id="escolha">
                <option value="orcamento">Orçamento</option>
                <option value="pedido">Pedido</option>
              </select>
              <input type="submit" value="Gerar">
            </div>
              
            <fieldset>

              <div>
                <section class="double-form-group">
                  <div class="form-group">
                    <label for="cliente">Cliente:</label>
                    <input type="text" name="cliente" id="cliente" placeholder="nome">
                  </div>
                  <div class="form-group">
                    <label for="responsavel">Responsável:</label>
                    <input type="text" name="responsavel" id="responsavel" placeholder="responsavel">
                  </div>
                  <div class="form-group">
                    <label for="atendente">Atendente:</label>
                    <input type="text" name="atendente" id="atendente" placeholder="atendente">
                  </div>
                </section>
                <section class="double-form-group">
                  <div class="form-group">
                    <label for="endereco">Endereço:</label>
                    <input type="text" name="endereco" id="endereco" placeholder="rua augustus">
                  </div>
                  <div class="form-group">
                    <label for="numero-da-residencia">n°:</label>
                    <input type="text" name="numero-da-residencia" id="numero-da-residencia" placeholder="156">
                  </div>
                  <div class="form-group">
                    <label for="bairro">Bairro:</label>
                    <input type="text" name="bairro" id="bairro" placeholder="Campo Grande">
                  </div>
                </section>
                <section class="double-form-group">
                  <div class="form-group">
                    <label for="whatsapp">Whatsapp:</label>
                    <input type="tel" name="whatsapp" id="whatsapp" placeholder="(21)99645-2725">
                  </div>
                  <div class="form-group">
                    <label for="data-de-orcamento">Data de orcamento:</label>
                    <input style="width: 40%;" type="date" name="data-de-orcamento" id="data-de-orcamento" placeholder="21/04/2025">
                  </div>
                  
                </section>
                  
              </div>


              <div class="data-form-product">
                <section class="produto-title">
                  <legend >Dados dos Produtos</legend>
                  <button id="addButton">Adicionar Produto</button>
                </section>
                <section class="produto-content">
                  <div class="produtos" id="produtos">
                  </div>
                  <div class="precos" id="precos">
                  </div>
                  <div class="quantidades" id="quantidades">
                  </div>
                </section>  
              </div>
              <div class="form-group" style="width: 100%;">
                  <label for="observacao">Observação:</label>
                  <input type="text" style="width: 100%;" class="obs" name="observacao" maxlength="255">
                </div>
            </fieldset>
          </form>

        </main>


<?php include "rodape.php"; ?>

<script src="js/script.js"></script>