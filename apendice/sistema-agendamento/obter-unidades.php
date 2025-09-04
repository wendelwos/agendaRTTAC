<?php
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
global $wpdb;

$sql = "
    SELECT u.IdUnidade, u.Nome, e.Uf, e.Logradouro,  e.Bairro, e.Telefone1
	FROM $sigop_prefix.dbo.Unidade u
	JOIN $sigop_prefix.dbo.Endereco e ON e.IdEndereco = u.IdEndereco
	WHERE u.Ativo = 1 
	AND U.IdStatus = 326
    AND U.IdUnidade NOT IN (214)
	ORDER BY e.Uf, u.Nome
";

$results = $wpdb->get_results($sql, ARRAY_A);
$data = [];

foreach ($results as $row) {
    $data[] = [
        'id' => $row['IdUnidade'],
        'nome' => "{$row['Uf']} - {$row['Nome']} ({$row['Logradouro']}, {$row['Bairro']}, {$row['Telefone1']} )"
    ];
}

echo json_encode($data);