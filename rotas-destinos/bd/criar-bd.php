<?php
require __DIR__ . "/ligacao.php";

// 1. Criar as tabelas a partir de esquema.sql
$esquema = file_get_contents(__DIR__ . "/esquema.sql");
$bd->exec($esquema);

// 2. Inserir os dados iniciais a partir de dados.sql
$dados = file_get_contents(__DIR__ . "/dados.sql");
$bd->exec($dados);

echo "<h2>Base de dados criada com sucesso!</h2>";
echo "<p><strong>Conta Cliente:</strong> cliente@rotas.pt | Pass: password</p>";
echo "<p><strong>Conta Admin:</strong> admin@rotas.pt | Pass: password</p>";
echo "<p><a href='../index.php'>Ir para o site</a></p>";