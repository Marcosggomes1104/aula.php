<?php

$nome = readline("Informe seu nome: ");

$sem_espacos = str_replace(" ", "", $nome);

print("Quantidade de caracteres: " . mb_strlen($sem_espacos) . "\n");

print("Maiúsculas: " . strtoupper($nome) . "\n");

print("Minúsculas: " . strtolower($nome) . "\n");

$nomes = explode(" ", $nome);
print("Primeiro nome: " . $nomes[0] . "\n");

print("Nome modificado: " . str_replace("a", "@", $nome));

?>
