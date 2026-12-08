<?php
/**
 * Delete todas as notícias e recria com imagens
 * Acesse: http://localhost/Cyber/reset_noticias.php
 */
require_once __DIR__ . '/config/database.php';

try {
    // Deletar todas as notícias
    $pdo->query('DELETE FROM noticias');
    echo "<h2 style='color: orange;'>✓ Notícias deletadas!</h2>";

    // Recriar com imagens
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

    $categorias = $pdo->query('SELECT slug, id FROM categorias')->fetchAll(PDO::FETCH_KEY_PAIR);

    // Pegar autor
    $stmt = $pdo->query('SELECT id FROM usuarios WHERE papel = "jornalista" LIMIT 1');
    $autor = $stmt->fetch();
    $autorId = $autor['id'];

    $noticias = [
        [
            'titulo' => 'Como o cyberbullying está mudando o comportamento de uma geração inteira de estudantes',
            'subtitulo' => 'Levantamento inédito do CyberWatch com psicólogos e educadores mostra como a exposição constante a ataques on-line altera rotina de sono, desempenho escolar e relações sociais de adolescentes brasileiros.',
            'categoria' => 'escolas',
            'imagem_capa' => 'https://images.pexels.com/photos/5905555/pexels-photo-5905555.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => "<p>Levantamento inédito do CyberWatch, conduzido em parceria com psicólogos escolares e educadores de doze escolas em três estados brasileiros, mostra como a exposição constante a ataques on-line está alterando profundamente a rotina de milhares de estudantes.</p><p>Segundo os dados coletados, adolescentes que relatam episódios frequentes de cyberbullying apresentam queda significativa na qualidade do sono, no desempenho escolar e nas relações sociais presenciais.</p><p>Especialistas ouvidos pela reportagem reforçam a importância de canais de escuta ativa dentro das escolas e da criação de comitês de mediação entre os próprios estudantes.</p>",
        ],
        [
            'titulo' => 'Novo projeto de lei propõe pena mais dura para assédio virtual contra menores',
            'subtitulo' => 'Câmara analisa proposta que endurece punições para casos de perseguição digital envolvendo crianças e adolescentes.',
            'categoria' => 'legislacao',
            'imagem_capa' => 'https://images.pexels.com/photos/5668882/pexels-photo-5668882.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => "<p>Está em tramitação na Câmara dos Deputados um projeto de lei que endurece as penas para crimes de assédio virtual quando as vítimas são crianças ou adolescentes.</p><p>O texto prevê aumento de pena em até dois terços quando o crime for cometido por meio de perfis falsos ou grupos de mensagens.</p>",
        ],
        [
            'titulo' => '"Fiquei um ano sem sair de casa", relata jovem vítima de perseguição on-line',
            'subtitulo' => 'Aos 16 anos, Bianca reconstruiu a autoestima após meses de ataques em grupos de mensagens.',
            'categoria' => 'depoimentos',
            'imagem_capa' => 'https://images.pexels.com/photos/3808803/pexels-photo-3808803.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => "<p>Bianca tinha 15 anos quando um grupo de colegas de escola começou a compartilhar montagens ofensivas com sua imagem em grupos de mensagens.</p><p>\"Fiquei praticamente um ano sem sair de casa. Só depois de procurar ajuda psicológica e denunciar formalmente consegui voltar a ter uma rotina normal\", relata.</p>",
        ],
        [
            'titulo' => 'Redes sociais lançam ferramenta de denúncia automática de conteúdo ofensivo',
            'subtitulo' => 'Novo recurso usa inteligência artificial para identificar comentários agressivos antes que sejam publicados.',
            'categoria' => 'tecnologia',
            'imagem_capa' => 'https://images.pexels.com/photos/267350/pexels-photo-267350.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => "<p>Uma das maiores redes sociais do país anunciou nesta semana um novo recurso de moderação automática, capaz de identificar comentários potencialmente ofensivos antes mesmo de serem publicados.</p><p>A ferramenta usa um modelo de linguagem treinado especificamente para reconhecer padrões de assédio e discurso de ódio em português.</p>",
        ],
        [
            'titulo' => 'Cinco sinais de que seu filho pode estar sendo vítima de cyberbullying',
            'subtitulo' => 'Especialistas listam mudanças de comportamento que merecem atenção dos pais.',
            'categoria' => 'prevencao',
            'imagem_capa' => 'https://images.pexels.com/photos/8363028/pexels-photo-8363028.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => "<p>Mudanças bruscas de humor, isolamento social, queda no rendimento escolar e recusa em usar o celular são alguns dos sinais que pais e responsáveis devem observar.</p><p>Especialistas reforçam que o diálogo aberto e sem julgamento é o primeiro passo para que a criança ou adolescente se sinta segura para pedir ajuda.</p>",
        ],
        [
            'titulo' => 'Escolas públicas de SP criam comitês de mediação digital entre alunos',
            'subtitulo' => 'Iniciativa reúne estudantes para mediar conflitos on-line antes que virem casos disciplinares.',
            'categoria' => 'escolas',
            'imagem_capa' => 'https://images.pexels.com/photos/8613089/pexels-photo-8613089.jpeg?w=1200&h=675&fit=crop&auto=compress',
            'conteudo' => "<p>Uma rede de escolas públicas da capital paulista passou a adotar comitês formados pelos próprios estudantes para mediar conflitos que nascem nas redes sociais.</p><p>A iniciativa já reduziu em 30% os encaminhamentos disciplinares relacionados a brigas iniciadas on-line, segundo a coordenação pedagógica.</p>",
        ],
    ];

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
        echo "✓ Criada: " . $n['titulo'] . "<br>";
    }

    echo "<h2 style='color: green;'>✓ Notícias recreadas com imagens!</h2>";
    echo "<p><a href='http://localhost/Cyber/index.php'>Voltar para o site</a></p>";

    // Atualizar avatares dos usuários para URLs confiáveis
    $avatares = [
        'admin@cyberwatch.test'      => 'https://i.pravatar.cc/100?img=12',
        'jornalista@cyberwatch.test' => 'https://i.pravatar.cc/100?img=1',
        'leitor@cyberwatch.test'     => 'https://i.pravatar.cc/100?img=47',
    ];
    foreach ($avatares as $email => $url) {
        $stmt = $pdo->prepare('UPDATE usuarios SET avatar_url = ? WHERE email = ?');
        $stmt->execute([$url, $email]);
    }
    echo "<p style='color:green;'>✓ Avatares dos usuários atualizados!</p>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>Erro: " . $e->getMessage() . "</h2>";
}
?>
