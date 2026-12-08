<?php
/**
 * Corrige imagens, avatares e adiciona novas notícias por categoria.
 * Acesse: http://localhost/Cyber/fix_images.php
 */
require_once __DIR__ . '/config/database.php';

$ok = 0;

echo "<!DOCTYPE html><html lang='pt-BR'><head><meta charset='UTF-8'><title>Fix Imagens</title>
<style>body{font-family:sans-serif;max-width:700px;margin:40px auto;padding:0 20px}
.ok{color:green} .err{color:red} h2{margin-top:24px}</style></head><body>";
echo "<h1>🔧 Atualizando imagens, avatares e notícias</h1>";

// ------------------------------------------------------------------
// 1) Atualiza imagens de capa das notícias existentes
// ------------------------------------------------------------------
$novasImagens = [
    'como-o-cyberbullying-esta-mudando-o-comportamento-de-uma-geracao-inteira-de-estudantes'
        => 'https://images.pexels.com/photos/5905555/pexels-photo-5905555.jpeg?w=1200&h=675&fit=crop&auto=compress',
    'novo-projeto-de-lei-propoe-pena-mais-dura-para-assedio-virtual-contra-menores'
        => 'https://images.pexels.com/photos/5668882/pexels-photo-5668882.jpeg?w=1200&h=675&fit=crop&auto=compress',
    'fiquei-um-ano-sem-sair-de-casa-relata-jovem-vitima-de-perseguicao-on-line'
        => 'https://images.pexels.com/photos/3808803/pexels-photo-3808803.jpeg?w=1200&h=675&fit=crop&auto=compress',
    'redes-sociais-lancam-ferramenta-de-denuncia-automatica-de-conteudo-ofensivo'
        => 'https://images.pexels.com/photos/267350/pexels-photo-267350.jpeg?w=1200&h=675&fit=crop&auto=compress',
    'cinco-sinais-de-que-seu-filho-pode-estar-sendo-vitima-de-cyberbullying'
        => 'https://images.pexels.com/photos/8363028/pexels-photo-8363028.jpeg?w=1200&h=675&fit=crop&auto=compress',
    'escolas-publicas-de-sp-criam-comites-de-mediacao-digital-entre-alunos'
        => 'https://images.pexels.com/photos/8613089/pexels-photo-8613089.jpeg?w=1200&h=675&fit=crop&auto=compress',
];

echo "<h2>Imagens existentes</h2>";
foreach ($novasImagens as $slug => $url) {
    $stmt = $pdo->prepare('UPDATE noticias SET imagem_capa = ? WHERE slug = ?');
    $stmt->execute([$url, $slug]);
    if ($stmt->rowCount() > 0) { echo "<p class='ok'>✓ $slug</p>"; $ok++; }
    else { echo "<p style='color:#888'>— não encontrado: $slug</p>"; }
}

// ------------------------------------------------------------------
// 2) Atualiza avatares dos usuários de teste
// ------------------------------------------------------------------
$avatares = [
    'admin@cyberwatch.test'      => 'https://i.pravatar.cc/100?img=12',
    'jornalista@cyberwatch.test' => 'https://i.pravatar.cc/100?img=1',
    'leitor@cyberwatch.test'     => 'https://i.pravatar.cc/100?img=47',
];

echo "<h2>Avatares</h2>";
foreach ($avatares as $email => $url) {
    $stmt = $pdo->prepare('UPDATE usuarios SET avatar_url = ? WHERE email = ?');
    $stmt->execute([$url, $email]);
    if ($stmt->rowCount() > 0) { echo "<p class='ok'>✓ $email</p>"; $ok++; }
    else { echo "<p style='color:#888'>— não encontrado: $email</p>"; }
}

// ------------------------------------------------------------------
// 3) Insere novas notícias por categoria (pula duplicatas pelo slug)
// ------------------------------------------------------------------
echo "<h2>Novas notícias</h2>";

$categorias = $pdo->query('SELECT slug, id FROM categorias')->fetchAll(PDO::FETCH_KEY_PAIR);
$autor = $pdo->query('SELECT id FROM usuarios WHERE papel = "jornalista" LIMIT 1')->fetch();
if (!$autor) {
    echo "<p class='err'>Usuário jornalista não encontrado. Execute o seed primeiro.</p>";
    echo "</body></html>"; exit;
}
$autorId = $autor['id'];

function slugify_fix(string $t): string {
    $m = ['á'=>'a','à'=>'a','â'=>'a','ã'=>'a','é'=>'e','è'=>'e','ê'=>'e','í'=>'i','ì'=>'i',
          'î'=>'i','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ú'=>'u','ù'=>'u','û'=>'u','ç'=>'c',
          "\u{201C}"=>'',"\u{201D}"=>'',"\u{2018}"=>'',"\u{2019}"=>''];
    $t = strtolower(strtr($t, $m));
    $t = preg_replace('/[^a-z0-9]+/', '-', $t);
    return trim($t, '-');
}

$novas = [
    // ---- PREVENÇÃO ----
    ['titulo'=>'Como falar com seu filho sobre cyberbullying: guia para pais e responsáveis',
     'subtitulo'=>'Especialistas ensinam como abordar o tema sem gerar medo ou constrangimento nas crianças e adolescentes.',
     'categoria'=>'prevencao',
     'imagem_capa'=>'https://images.pexels.com/photos/3807517/pexels-photo-3807517.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>Falar sobre cyberbullying com filhos pode parecer difícil, mas especialistas garantem que a conversa aberta é a melhor proteção. O primeiro passo é criar um ambiente de confiança, onde a criança sinta que pode relatar situações sem ser julgada ou ter o celular confiscado.</p><p>"Muitos pais reagem tirando o aparelho do filho quando ele relata um problema on-line. Isso faz com que as crianças deixem de pedir ajuda", explica a psicóloga infantil Fernanda Lins.</p><p>O ideal é estabelecer um diálogo regular sobre o uso das redes, perguntar quem são os amigos virtuais e demonstrar interesse genuíno pelo que acontece no universo digital do filho.</p>'],
    ['titulo'=>'Aplicativos de controle parental: o que realmente funciona para proteger adolescentes',
     'subtitulo'=>'Ferramentas digitais podem ajudar pais a monitorar o uso das redes, mas especialistas alertam para o equilíbrio entre proteção e privacidade.',
     'categoria'=>'prevencao',
     'imagem_capa'=>'https://images.pexels.com/photos/4145153/pexels-photo-4145153.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>Aplicativos como Family Link, Qustodio e Screen Time permitem que pais acompanhem o tempo de tela e bloqueiem conteúdos inadequados. Mas o uso dessas ferramentas precisa ser feito com transparência.</p><p>Especialistas recomendam que os pais expliquem aos filhos que o monitoramento existe e por quê, transformando a ferramenta em um instrumento de proteção e não de vigilância.</p><p>"A tecnologia ajuda, mas não substitui a conversa", reforça o educador digital Carlos Menezes. "O adolescente que sabe que pode contar com os pais será sempre mais protegido."</p>'],
    // ---- LEGISLAÇÃO ----
    ['titulo'=>'Marco Civil da Internet: o que a lei diz sobre crimes digitais contra jovens',
     'subtitulo'=>'Entenda os direitos garantidos pela legislação brasileira e como acionar as autoridades em casos de cyberbullying.',
     'categoria'=>'legislacao',
     'imagem_capa'=>'https://images.pexels.com/photos/5668858/pexels-photo-5668858.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>Aprovado em 2014, o Marco Civil da Internet estabelece direitos e deveres para usuários e plataformas digitais no Brasil. Entre as garantias previstas está a proteção da privacidade e o direito à remoção de conteúdo ofensivo mediante ordem judicial.</p><p>No caso de menores de idade, o ECA reforça a proteção, tornando crimes como ameaça e divulgação de imagens íntimas sem consentimento passíveis de punição mais severa.</p><p>Para acionar as autoridades, a vítima ou seu responsável deve registrar boletim de ocorrência em uma delegacia comum ou em Delegacias Especializadas em Crimes Cibernéticos (DEIC).</p>'],
    ['titulo'=>'Delegacias especializadas em crimes digitais crescem no Brasil para atender vítimas de cyberbullying',
     'subtitulo'=>'Unidades policiais voltadas para crimes cibernéticos ampliam atendimento e registram aumento de denúncias envolvendo adolescentes.',
     'categoria'=>'legislacao',
     'imagem_capa'=>'https://images.pexels.com/photos/6077326/pexels-photo-6077326.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>O número de Delegacias Especializadas em Crimes Cibernéticos no Brasil cresceu 40% nos últimos três anos. Dados do último levantamento indicam que casos de cyberbullying representam 28% das ocorrências registradas nessas unidades.</p><p>Além das delegacias físicas, o governo federal mantém o canal SaferNet Brasil e o Disque 100, que recebe relatos de violações contra crianças e adolescentes 24 horas por dia.</p>'],
    // ---- DEPOIMENTOS ----
    ['titulo'=>'"Sofri cyberbullying por dois anos e aprendi a me defender": a história de Lucas, 17 anos',
     'subtitulo'=>'Estudante relata como um grupo de colegas usou perfis falsos para espalhar boatos e como encontrou força para reagir.',
     'categoria'=>'depoimentos',
     'imagem_capa'=>'https://images.pexels.com/photos/4101143/pexels-photo-4101143.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>Lucas tinha 15 anos quando um grupo de colegas criou um perfil falso usando seu nome para espalhar boatos na escola. Durante dois anos, ele tentou ignorar. A situação só mudou quando um professor percebeu a mudança no seu comportamento e iniciou uma conversa.</p><p>"Foi a primeira vez que senti que alguém adulto estava do meu lado." Hoje Lucas participa de um grupo de apoio a vítimas de cyberbullying na sua cidade. "Aprendi que ficar em silêncio não resolve. Falar faz diferença — tanto para você quanto para quem ainda está sofrendo."</p>'],
    ['titulo'=>'Mãe que perdeu filha para o cyberbullying cria projeto de conscientização nas escolas',
     'subtitulo'=>'Ana Beatriz transformou a dor da perda em ação, levando palestras e rodas de conversa para mais de 50 escolas públicas.',
     'categoria'=>'depoimentos',
     'imagem_capa'=>'https://images.pexels.com/photos/3755824/pexels-photo-3755824.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>Em 2022, Ana Beatriz perdeu sua filha de 14 anos após meses de assédio virtual sistemático por um grupo de colegas. O luto a paralisou por quase um ano. Depois, ela encontrou na ação o único caminho possível.</p><p>"Eu não queria que nenhuma outra mãe passasse pelo que eu passei." Ela criou o projeto Voz Ativa, que já realizou oficinas em mais de 50 escolas públicas de quatro estados, alcançando cerca de 8.000 estudantes.</p>'],
    // ---- TECNOLOGIA ----
    ['titulo'=>'Instagram e TikTok ativam filtros automáticos contra mensagens de ódio direcionadas a menores',
     'subtitulo'=>'Plataformas anunciam novos recursos de proteção para usuários com menos de 18 anos, incluindo bloqueio automático de comentários ofensivos.',
     'categoria'=>'tecnologia',
     'imagem_capa'=>'https://images.pexels.com/photos/5473958/pexels-photo-5473958.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>Instagram e TikTok anunciaram a ativação automática de filtros avançados para contas de usuários menores de 18 anos. Os recursos bloqueiam comentários com linguagem ofensiva e conteúdo que incentive automutilação.</p><p>No Instagram, a novidade inclui o "Modo Silencioso Reforçado", que limita quem pode enviar mensagens diretas a adolescentes que não seguem o remetente.</p><p>Especialistas avaliaram positivamente as mudanças, mas alertam que nenhum algoritmo substitui a educação digital e o diálogo familiar.</p>'],
    ['titulo'=>'Como a inteligência artificial está sendo usada para detectar cyberbullying em tempo real',
     'subtitulo'=>'Pesquisadores brasileiros desenvolvem modelo de linguagem capaz de identificar padrões de assédio antes que o conteúdo cause dano.',
     'categoria'=>'tecnologia',
     'imagem_capa'=>'https://images.pexels.com/photos/3862132/pexels-photo-3862132.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>Uma equipe de pesquisadores da USP desenvolveu um modelo de inteligência artificial capaz de detectar padrões de cyberbullying com 94% de precisão. O sistema foi treinado com mais de dois milhões de interações em português coletadas em plataformas públicas e anonimizadas.</p><p>"O grande avanço é detectar o assédio antes que ele escale", explica a pesquisadora Mariana Souza. "Muitos casos graves começam com sinais que passam despercebidos por moderadores humanos."</p>'],
    // ---- ESCOLAS ----
    ['titulo'=>'Professores relatam dificuldade em identificar vítimas de cyberbullying em sala de aula',
     'subtitulo'=>'Pesquisa ouviu 1.200 educadores de todo o Brasil e revelou que 67% nunca receberam formação específica sobre o tema.',
     'categoria'=>'escolas',
     'imagem_capa'=>'https://images.pexels.com/photos/5905886/pexels-photo-5905886.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>Uma pesquisa realizada com 1.200 professores da educação básica revelou que 67% nunca receberam formação específica sobre cyberbullying em sua carreira. Apenas 23% disseram sentir confiança para identificar e abordar situações de assédio virtual envolvendo alunos.</p><p>"O professor é muitas vezes o primeiro adulto fora da família a perceber que algo está errado. Precisamos prepará-lo melhor para isso", defende a pedagoga Rosa Carneiro, coordenadora da pesquisa.</p>'],
    ['titulo'=>'Programa nacional quer capacitar 50 mil educadores para combater o cyberbullying até 2027',
     'subtitulo'=>'Iniciativa do MEC em parceria com ONGs prevê formação continuada e material didático sobre segurança digital para professores da rede pública.',
     'categoria'=>'escolas',
     'imagem_capa'=>'https://images.pexels.com/photos/8364026/pexels-photo-8364026.jpeg?w=1200&h=675&fit=crop&auto=compress',
     'conteudo'=>'<p>O Ministério da Educação lançou o programa Escola Segura Digital, com o objetivo de capacitar 50 mil professores da rede pública até 2027. O programa oferece cursos de formação continuada à distância, material didático adaptado por faixa etária e suporte de especialistas em tempo real.</p><p>A primeira turma, com 3.000 professores de cinco estados piloto, já iniciou as atividades. O programa prevê ainda a criação de um canal de denúncias exclusivo para escolas, integrado às delegacias especializadas em crimes digitais.</p>'],
];

$stmt_check  = $pdo->prepare('SELECT id FROM noticias WHERE slug = ?');
$stmt_insert = $pdo->prepare(
    'INSERT INTO noticias (titulo, subtitulo, slug, conteudo, imagem_capa, categoria_id, autor_id, status, publicado_em)
     VALUES (?, ?, ?, ?, ?, ?, ?, "publicado", NOW())'
);

foreach ($novas as $n) {
    $slug = slugify_fix($n['titulo']);
    $stmt_check->execute([$slug]);
    if ($stmt_check->fetch()) {
        echo "<p style='color:#888'>— já existe: " . htmlspecialchars(substr($n['titulo'], 0, 55)) . "…</p>";
        continue;
    }
    $stmt_insert->execute([
        $n['titulo'], $n['subtitulo'], $slug, $n['conteudo'],
        $n['imagem_capa'], $categorias[$n['categoria']], $autorId,
    ]);
    echo "<p class='ok'>✓ " . htmlspecialchars(substr($n['titulo'], 0, 55)) . "…</p>";
    $ok++;
}

echo "<h2 style='color:green'>✓ Concluído — $ok registros atualizados/inseridos</h2>";
echo "<p><a href='http://localhost/Cyber/index.php'>→ Ver o site</a></p>";
echo "</body></html>";
