<?php
    namespace Clinica\Projeto;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Principal</title>
</head>
<body>
    <?php include('componentes/cabecalho.php'); ?>
    <h1>Bem-Vindo!</h1><br><br><br>
    <button><a href="telas/cadastrarVeterinario.php">Cadastrar Veterinário</a></button><br><br>
    <button><a href="telas/ConsultarVeterinario.php">Consultar Veterinário</a></button><br><br>
    <button><a href="telas/AtualizarVeterinario.php">Atualizar Veterinário</a></button><br><br>
    <button><a href="telas/ExcluirVeterinario.php">Excluir Veterinário</a></button><br><br>
</body>
</html>