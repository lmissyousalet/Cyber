<?php
/**
 * Script para atualizar as imagens das notícias existentes
 * Acesse no navegador: http://localhost/Cyber/database/update_images.php
 */
require_once __DIR__ . '/../config/database.php';

function slugify(string $texto): string
{
    $texto = strtolower($texto);
    $texto = preg_replace('/[áàâãä]/u', 'a', $texto);
    $texto = preg_replace('/[éèêë]/u', 'e', $texto);
    $texto = preg_replace('/[íìîï]/u', 'i', $texto);
    $texto = preg_replace('/[óòôõö]/u', 'o', $texto);
    $texto = preg_replace('/[úùûü]/u', 'u', $texto);
    $texto = preg_replace('/[ç]/u', 'c', $texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-');
}

$noticias = [
    [
        'titulo' => 'Como o cyberbullying está mudando o comportamento de uma geração inteira de estudantes',
        'imagem_capa' => 'https://images.pexels.com/photos/5905555/pexels-photo-5905555.jpeg?w=1200&h=675&fit=crop&auto=compress',
    ],
    [
        'titulo' => 'Novo projeto de lei propõe pena mais dura para assédio virtual contra menores',
        'imagem_capa' => 'https://images.pexels.com/photos/5668882/pexels-photo-5668882.jpeg?w=1200&h=675&fit=crop&auto=compress',
    ],
    [
        'titulo' => '"Fiquei um ano sem sair de casa", relata jovem vítima de perseguição on-line',
        'imagem_capa' => 'https://images.pexels.com/photos/3808803/pexels-photo-3808803.jpeg?w=1200&h=675&fit=crop&auto=compress',
    ],
    [
        'titulo' => 'Redes sociais lançam ferramenta de denúncia automática de conteúdo ofensivo',
        'imagem_capa' => 'https://images.pexels.com/photos/267350/pexels-photo-267350.jpeg?w=1200&h=675&fit=crop&auto=compress',
    ],
    [
        'titulo' => 'Cinco sinais de que seu filho pode estar sendo vítima de cyberbullying',
        'imagem_capa' => 'https://images.pexels.com/photos/8363028/pexels-photo-8363028.jpeg?w=1200&h=675&fit=crop&auto=compress',
    ],
    [
        'titulo' => 'Escolas públicas de SP criam comitês de mediação digital entre alunos',
        'imagem_capa' => 'https://images.pexels.com/photos/8613089/pexels-photo-8613089.jpeg?w=1200&h=675&fit=crop&auto=compress',
    ],
];

$atualizadas = 0;
foreach ($noticias as $n) {
    $slug = slugify($n['titulo']);
    $stmt = $pdo->prepare('UPDATE noticias SET imagem_capa = ? WHERE slug = ?');
    $stmt->execute([$n['imagem_capa'], $slug]);

    if ($stmt->rowCount() > 0) {
        $atualizadas++;
        echo "✓ Atualizada: " . $n['titulo'] . "<br>";
    }
}

echo "<br><strong>Total de notícias atualizadas: " . $atualizadas . "</strong><br><br>";
echo "Pronto! Agora recarregue seu site e as imagens devem aparecer.";
