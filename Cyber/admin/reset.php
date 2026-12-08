<?php
/**
 * Script simples para diagnosticar e resetar notícias
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>";
echo "<html><head><meta charset='UTF-8'><title>Reset Notícias</title></head><body>";
echo "<h1>Diagnosticando e resetando notícias...</h1>";

// Verificar arquivo de config
$configPath = __DIR__ . '/config/database.php';
if (!file_exists($configPath)) {
    echo "<p style='color: red;'><strong>ERRO:</strong> Arquivo config/database.php não encontrado em " . $configPath . "</p>";
    exit;
}

echo "<p>✓ Arquivo de config encontrado</p>";

try {
    // Incluir conexão
    require_once $configPath;
    echo "<p>✓ Conexão com banco OK</p>";

    // Testar conexão
    $test = $pdo->query("SELECT COUNT(*) as total FROM noticias")->fetch();
    echo "<p>✓ Total de notícias ANTES: " . $test['total'] . "</p>";

    // Deletar
    $pdo->query("DELETE FROM noticias");
    echo "<p style='color: orange;'>✓ Notícias deletadas</p>";

    // Testar após delete
    $test = $pdo->query("SELECT COUNT(*) as total FROM noticias")->fetch();
    echo "<p>✓ Total de notícias DEPOIS do delete: " . $test['total'] . "</p>";

    // Pegar dados necessários
    $categorias = $pdo->query('SELECT slug, id FROM categorias')->fetchAll(PDO::FETCH_KEY_PAIR);
    $stmt = $pdo->query('SELECT id FROM usuarios WHERE papel = "jornalista" LIMIT 1');
    $autor = $stmt->fetch();

    if (!$autor) {
        echo "<p style='color: red;'><strong>ERRO:</strong> Nenhum usuário jornalista encontrado!</p>";
        exit;
    }

    $autorId = $autor['id'];
    echo "<p>✓ Autor encontrado: ID " . $autorId . "</p>";

    // Função slugify
    function slugify(string $texto): string {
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

    // Dados das notícias
    $noticias = [
        [
            'titulo' => 'Como o cyberbullying está mudando o comportamento de uma geração inteira de estudantes',
            'subtitulo' => 'Levantamento inédito do CyberWatch com psicólogos e educadores mostra como a exposição constante a ataques on-line altera rotina de sono, desempenho escolar e relações sociais de adolescentes brasileiros.',
            'categoria' => 'escolas',
            'imagem_capa' => 'https://images.pexels.com/photos/5905555/pexels-photo-5905555.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => '<p>Levantamento inédito do CyberWatch, conduzido em parceria com psicólogos escolares e educadores de doze escolas em três estados brasileiros, mostra como a exposição constante a ataques on-line está alterando profundamente a rotina de milhares de estudantes.</p>',
        ],
        [
            'titulo' => 'Novo projeto de lei propõe pena mais dura para assédio virtual contra menores',
            'subtitulo' => 'Câmara analisa proposta que endurece punições para casos de perseguição digital envolvendo crianças e adolescentes.',
            'categoria' => 'legislacao',
            'imagem_capa' => 'https://images.pexels.com/photos/5668882/pexels-photo-5668882.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => '<p>Está em tramitação na Câmara dos Deputados um projeto de lei que endurece as penas para crimes de assédio virtual.</p>',
        ],
        [
            'titulo' => '"Fiquei um ano sem sair de casa", relata jovem vítima de perseguição on-line',
            'subtitulo' => 'Aos 16 anos, Bianca reconstruiu a autoestima após meses de ataques em grupos de mensagens.',
            'categoria' => 'depoimentos',
            'imagem_capa' => 'https://images.pexels.com/photos/3808803/pexels-photo-3808803.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => '<p>Bianca tinha 15 anos quando um grupo de colegas de escola começou a compartilhar montagens ofensivas com sua imagem.</p>',
        ],
        [
            'titulo' => 'Redes sociais lançam ferramenta de denúncia automática de conteúdo ofensivo',
            'subtitulo' => 'Novo recurso usa inteligência artificial para identificar comentários agressivos antes que sejam publicados.',
            'categoria' => 'tecnologia',
            'imagem_capa' => 'https://images.pexels.com/photos/267350/pexels-photo-267350.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => '<p>Uma das maiores redes sociais do país anunciou um novo recurso de moderação automática.</p>',
        ],
        [
            'titulo' => 'Cinco sinais de que seu filho pode estar sendo vítima de cyberbullying',
            'subtitulo' => 'Especialistas listam mudanças de comportamento que merecem atenção dos pais.',
            'categoria' => 'prevencao',
            'imagem_capa' => 'https://images.pexels.com/photos/8363028/pexels-photo-8363028.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => '<p>Mudanças bruscas de humor, isolamento social são alguns dos sinais que pais devem observar.</p>',
        ],
        [
            'titulo' => 'Escolas públicas de SP criam comitês de mediação digital entre alunos',
            'subtitulo' => 'Iniciativa reúne estudantes para mediar conflitos on-line antes que virem casos disciplinares.',
            'categoria' => 'escolas',
            'imagem_capa' => 'https://images.pexels.com/photos/8613089/pexels-photo-8613089.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => '<p>Uma rede de escolas públicas da capital paulista passou a adotar comitês formados pelos próprios estudantes.</p>',
        ],
    ];

    // Inserir notícias
    $criadas = 0;
    foreach ($noticias as $n) {
        $slug = slugify($n['titulo']);
        $stmt = $pdo->prepare(
            'INSERT INTO noticias (titulo, subtitulo, slug, conteudo, imagem_capa, categoria_id, autor_id, status, publicado_em)
             VALUES (?, ?, ?, ?, ?, ?, ?, "publicado", NOW())'
        );
        $stmt->execute([
            $n['titulo'],
            $n['subtitulo'],
            $slug,
            $n['conteudo'],
            $n['imagem_capa'],
            $categorias[$n['categoria']],
            $autorId,
        ]);
        $criadas++;
        echo "<p>✓ Criada: " . substr($n['titulo'], 0, 50) . "...</p>";
    }

    // Verificar final
    $test = $pdo->query("SELECT COUNT(*) as total FROM noticias")->fetch();
    echo "<p style='color: green;'><strong>✓ Total de notícias AGORA: " . $test['total'] . "</strong></p>";

    echo "<hr>";
    echo "<p><a href='index.php'><strong>← Voltar para o site</strong></a></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'><strong>ERRO:</strong> " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>
