<?php
    namespace Cafeteria\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');

    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\atualizar;

    $conexao = new Conexao();
    $atualizar = new atualizar();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Veterinário</title>
</head>
<body>
    <?php include('../componentes/cabecalho.php'); ?>
    <h1>Menu de bebidas quentes</h1>
    <form method="POST">
        <label>Código: </label>
        <input type="text" name="codigo" id="codigo"/><br><br>
