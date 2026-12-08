<?php
/**
 * Script para verificar as imagens no banco de dados
 * Coloque na RAIZ do projeto
 */
require_once __DIR__ . '/config/database.php';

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
        .vazio { color: red; font-weight: bold; }
        .preenchido { color: green; font-weight: bold; }
    </style>
</head>
<body>

<h1>Verificando Imagens no Banco de Dados</h1>

<?php
try {
    $stmt = $pdo->query('SELECT id, titulo, slug, imagem_capa FROM noticias ORDER BY id');
    $noticias = $stmt->fetchAll();

    if (count($noticias) > 0) {
        echo "<p>Total de notícias: <strong>" . count($noticias) . "</strong></p>";
        echo "<table>";
        echo "<tr><th>ID</th><th>Título</th><th>Slug</th><th>Status Imagem</th><th>URL</th></tr>";

        foreach ($noticias as $n) {
            $status = $n['imagem_capa'] ? '<span class="preenchido">✓ COM IMAGEM</span>' : '<span class="vazio">✗ SEM IMAGEM</span>';
            $url = $n['imagem_capa'] ? htmlspecialchars(substr($n['imagem_capa'], 0, 50)) . '...' : 'VAZIO';

            echo "<tr>";
            echo "<td>" . $n['id'] . "</td>";
            echo "<td>" . htmlspecialchars(substr($n['titulo'], 0, 50)) . "</td>";
            echo "<td>" . htmlspecialchars($n['slug']) . "</td>";
            echo "<td>" . $status . "</td>";
            echo "<td><small>" . $url . "</small></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'><strong>❌ Nenhuma notícia encontrada no banco!</strong></p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Erro:</strong> " . $e->getMessage() . "</p>";
}
?>

</body>
</html>