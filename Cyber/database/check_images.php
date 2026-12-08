<?php
/**
 * Script para verificar as imagens no banco de dados
 */
require_once __DIR__ . '/../config/database.php';

?>
<!DOCTYPE html>
<html>
<head>
    <title>Verificar Imagens</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
        .vazio { color: red; }
        .preenchido { color: green; }
    </style>
</head>
<body>

<h1>Verificando Imagens no Banco</h1>

<?php
$stmt = $pdo->query('SELECT id, titulo, slug, imagem_capa FROM noticias ORDER BY id');
$noticias = $stmt->fetchAll();

if (count($noticias) > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Título</th><th>Slug</th><th>Imagem</th></tr>";

    foreach ($noticias as $n) {
        $status = $n['imagem_capa'] ? '<span class="preenchido">✓ Tem imagem</span>' : '<span class="vazio">✗ Sem imagem</span>';
        $imagem_text = $n['imagem_capa'] ? substr($n['imagem_capa'], 0, 60) . '...' : 'VAZIO';

        echo "<tr>";
        echo "<td>" . $n['id'] . "</td>";
        echo "<td>" . substr($n['titulo'], 0, 50) . "</td>";
        echo "<td>" . $n['slug'] . "</td>";
        echo "<td>" . $status . "<br><small>" . htmlspecialchars($imagem_text) . "</small></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'><strong>Nenhuma notícia encontrada no banco!</strong></p>";
}
?>

</body>
</html>
