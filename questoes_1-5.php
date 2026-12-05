<?php

$nome = readline("informe seu nome: ");

//1-

$nome_sem_espaco = str_replace(" ", "", $nome);

print("\n1. o nome possui " . mb_strlen($nome_sem_espaco). " caracteres.\n\n");

//2-

print("2. maiúsculo: " . strtoupper($nome) . "\n\n");

//3-

print("3. minúsculo: " . strtolower($nome) . "\n\n");

//4-

$nome_explodido = explode(" ", $nome);

print("4. o primeiro nome é: " . $nome_explodido[0]) . "\n\n";

//5-

print("5. " . str_replace("a", "@", mb_strtolower($nome)) . "\n\n");
