<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt?utm_source=chatgpt.com");

$minusculo = mb_strtolower($livro, "UTF-8");


print("\nQUESTÃO 6\n");
print("Bytes: " . strlen($livro) . "\n");
print("Caracteres: " . mb_strlen($livro) . "\n");


print("\nQUESTÃO 7\n");
print("Na codificação UTF-8, alguns caracteres ocupam mais de um byte.\n");


print("\nQUESTÃO 8\n");
print("Quebras de linha: " . substr_count($livro, "\n") . "\n");


print("\nQUESTÃO 9\n");
print('"Alice" aparece ' . substr_count($livro, "Alice") . " vezes.\n");


print("\nQUESTÃO 10\n");
print("Texto original: " . substr_count($livro, "alice") . "\n");
print("Texto minúsculo: " . substr_count($minusculo, "alice") . "\n");


print("\nQUESTÃO 11\n");
print("Ocorrências de mente: " . substr_count($minusculo, "mente") . "\n");


print("\nQUESTÃO 12\n");

$palavras = ["rei", "gato", "a"];

foreach ($palavras as $palavra) {
    print("\nPalavra: " . $palavra . "\n");
    print("substr_count: " . substr_count($minusculo, $palavra) . "\n");
    print("preg_match_all: " . preg_match_all("/\b$palavra\b/u", $minusculo) . "\n");
}


print("\nQUESTÃO 13\n");

$personagens = [
    "Chapeleiro",
    "Coelho",
    "Gato",
    "Lagarta",
    "Duquesa",
    "Lebre",
    "Grifo",
    "Tartaruga"
];

$resultados = [];

foreach ($personagens as $personagem) {
    $resultados[$personagem] = substr_count(
        $minusculo,
        mb_strtolower($personagem)
    );
}

arsort($resultados);

print(str_pad("Personagem", 20) . "Ocorrências\n");
print("--------------------------------\n");

foreach ($resultados as $personagem => $quantidade) {
    print(str_pad($personagem, 20));
    print(number_format($quantidade, 0, ",", ".") . "\n");
}


print("\nQUESTÃO 14\n");

$palavras = preg_split("/[^\p{L}]+/u", $livro);
$maior = "";

foreach ($palavras as $palavra) {
    if (mb_strlen($palavra) > mb_strlen($maior)) {
        $maior = $palavra;
    }
}

print("Maior palavra: " . $maior . "\n");
print("Quantidade de letras: " . mb_strlen($maior) . "\n");


print("\nQUESTÃO 15\n");

$exclamacoes = substr_count($livro, "!");
$interrogacoes = substr_count($livro, "?");

print("Exclamações: " . $exclamacoes . "\n");
print("Interrogações: " . $interrogacoes . "\n");

if ($exclamacoes > $interrogacoes) {
    print("O livro é mais exclamativo.\n");
} elseif ($interrogacoes > $exclamacoes) {
    print("O livro é mais interrogativo.\n");
} else {
    print("As quantidades são iguais.\n");
}

?>
