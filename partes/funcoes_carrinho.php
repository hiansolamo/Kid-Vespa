<?php
function buscarProdutos($con) {
    $sql = "SELECT produtos.*, GROUP_CONCAT(sabores.nome ORDER BY sabores.id SEPARATOR '|') AS sabores
            FROM produtos
            LEFT JOIN sabores ON sabores.produto_id = produtos.id
            GROUP BY produtos.id";
    $resultado = mysqli_query($con, $sql);

    $produtos = [];
    while ($produto = mysqli_fetch_assoc($resultado)) {
        $produto["lista_sabores"] = $produto["sabores"] ? explode("|", $produto["sabores"]) : [];
        $produtos[$produto["codigo"]] = $produto;
    }
    return $produtos;
}

function validarItem($produtos, $codigo, $sabor, $adicionais) {
    if (!isset($produtos[$codigo]) || $produtos[$codigo]["categoria"] == "adicional") {
        return "Produto inválido.";
    }

    $produto = $produtos[$codigo];

    if (count($produto["lista_sabores"]) > 0) {
        if (!in_array($sabor, $produto["lista_sabores"])) {
            return "Escolha um sabor válido para " . $produto["nome"] . ".";
        }
    } elseif ($sabor != "") {
        return "Este produto não tem sabores.";
    }

    if (count($adicionais) > 0 && $produto["categoria"] != "lanche") {
        return "Adicionais só podem ser escolhidos para lanches.";
    }

    foreach ($adicionais as $adicional) {
        if (!isset($produtos[$adicional]) || $produtos[$adicional]["categoria"] != "adicional") {
            return "Adicional inválido.";
        }
    }

    return "";
}

function montarCarrinho($con, $carrinho) {
    $produtos = buscarProdutos($con);
    $linhas = [];
    $total = 0;

    foreach ($carrinho as $chave => $item) {
        if (!is_array($item)) {
            continue;
        }
        if (validarItem($produtos, $item["codigo"], $item["sabor"], $item["adicionais"]) != "") {
            continue;
        }

        $produto = $produtos[$item["codigo"]];
        $precoUnitario = $produto["preco"];
        $nomesAdicionais = [];

        foreach ($item["adicionais"] as $adicional) {
            $precoUnitario = $precoUnitario + $produtos[$adicional]["preco"];
            $nomesAdicionais[] = $produtos[$adicional]["nome"];
        }

        $subtotal = $precoUnitario * $item["quantidade"];
        $total = $total + $subtotal;

        $linhas[] = [
            "chave"            => $chave,
            "produto"          => $produto,
            "sabor"            => $item["sabor"],
            "adicionais"       => $item["adicionais"],
            "nomes_adicionais" => $nomesAdicionais,
            "quantidade"       => $item["quantidade"],
            "preco_unitario"   => $precoUnitario,
            "subtotal"         => $subtotal
        ];
    }

    return ["linhas" => $linhas, "total" => $total, "produtos" => $produtos];
}

function descreverItem($linha) {
    $texto = $linha["produto"]["nome"];
    if ($linha["sabor"] != "") {
        $texto = $texto . " (" . $linha["sabor"] . ")";
    }
    if (count($linha["nomes_adicionais"]) > 0) {
        $texto = $texto . " + " . implode(", ", $linha["nomes_adicionais"]);
    }
    return $texto;
}
?>
