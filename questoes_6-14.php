
<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

//6-
print("6-a) O livro tem " . round(strlen($livro) / 1024, 1) . " kilobytes \n\n");

print("6-b) O livro tem " . mb_strlen($livro) . " caracteres \n\n");

// 7- porque cada caractere pode ter mais de de um byte.

// 8- 
print("8. O livro tem " . substr_count($livro, "\n") . " linhas\n\n");

// 9- 
$numero_alices = substr_count($livro, "Alice");
print( "9.  \"Alice\" aparece $numero_alices vezes.\n\n");

//10-a)
$numero_alices = substr_count($livro, "alice");
print("10- a) \"alice\" aparece $numero_alices vezes.\n\n");

//b)
$livro_minusculo = mb_strtolower($livro);
$numero_alices = substr_count($livro_minusculo, "alice");
print("10- b) \"alice\" aparece $numero_alices vezes.\n\n");
// o que mudou foi que o texto em minúsculo passa a ter a palavra "alice" também em letras minúsculas.

//11-
$sufixo_mente = substr_count($livro, "mente");
print("11- \"mente\" aparece $sufixo_mente vezes.\n\n");

//12-
$quantidade_rei_substr = substr_count($livro_minusculo, "rei");
$quantidade_rei_reg = preg_match_all("/\brei\b/ui", $livro);

print("12. Usando substr_count: $quantidade_rei_substr. Usando preg_match_all: $quantidade_rei_reg\n\n");

//13-

$chapeleiro = substr_count($livro, "Chapeleiro");
print("13. \"Chapeleiro\" aparece $chapeleiro vezes \n\n");

$coelho = substr_count($livro, "Coelho");
print(" \"Coelho\" aparece $coelho vezes \n\n");

$gato = substr_count($livro, "Gato");
print(" \"Gato\" aparece $gato vezes \n\n");

$lagarta = substr_count($livro, "Lagarta");
print(" \"Lagarta\" aparece $lagarta vezes \n\n");

$duquesa = substr_count($livro, "Duquesa");
print(" \"Duquesa\" aparece $duquesa vezes \n\n");

$lebre = substr_count($livro, "Lebre");
print("\"Lebre\" aparece $lebre vezes \n\n");

$grifo = substr_count($livro, "Grifo");
print(" \"Grifo\" aparece $grifo vezes \n\n");

$tartaruga = substr_count($livro, "Tartaruga");
print("\"Tartaruga\" aparece $tartaruga vezes \n\n");

$personagens = [$Chapeleiro, $Coelho, $Gato, $Lagarta, $Duquesa, $Lebre, $Grifo, $Tartaruga];
arsort($personagens);
print("O personagem que mais aparece é $personagens")

// professor, aqui tem o mesmo problema de antes, peguei a ideia das outra questoes, mas não sei se vai rodar ou se não e se tem algum erro.
// e não entendi direito como usa o str_pad, number_format e o arsort, por isso não consegui e sem testar fica dificil saber.

//14-
$livro_limpo = str_replace(["\n", "\t", ";", ",", "!", "?"], " ", $livro);
$livro_explodido = explode(" ", $livro_limpo);

$maior_palavra = "";

foreach($livro_explodido as $palavra){
    if(mb_strlen($palavra) > mb_strlen($maior_palavra)){
        $maior_palavra = $palavra;
    }
}

print("14. A maior palavra é $maior_palavra");
