<?php

/**
 * ARQUIVO QUE VERIFICA INFORMAÇÕES DE LOGIN E CRIA UMA SESSÃO
 */

//Inicia sessão
session_start();

//Arquivo que conecta no banco
require_once 'config.php';

if (isset($_POST['user']) && isset($_POST['password'])) {
  //Se houver dados:

  //seleciona linha do banco que possui nome de usuario informado
  $select = $conn->prepare("SELECT * FROM user WHERE name = :name AND password = :password");
  $select->bindValue(':name', $_POST['user']);
  $select->bindValue(':password', $_POST['password']);
  $select->execute();

  //Se houser linha com nome de usuário e senha:
  $data_exists = ($select->fetchColumn() > 0) ? true : false;
  if ($data_exists) {

    //pega os dados (id, senha, email)
    $data = $select->fetch();
    print_r($data);
    if ($data["password"] == $_POST['password']) {
      $_SESSION["username"] = $_POST["username"];
      header("location: ./login_success.php");
    }
  } else {
      $msg = "Usuário ou senha incorreto(s)";
    header("location: ../Index.php");
  }
} else {
  $msg = "Preencha os campos necessários";
  header("location: ../Index.php");
}
