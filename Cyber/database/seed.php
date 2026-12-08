<?php
/**
 * Executar UMA VEZ pelo navegador (ex: http://localhost/Cyber/database/seed.php)
 * depois de importar schema.sql. Cria usuários de teste e algumas notícias
 * de exemplo já publicadas, para o feed da home não nascer vazio.
 */
require_once __DIR__ . '/../config/database.php';

function slugify(string $texto): string
{
    $mapa = [
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n',
        "\u{201C}" => '', "\u{201D}" => '',
        "\u{2018}" => '', "\u{2019}" => '',
    ];
    $texto = strtolower(strtr($texto, $mapa));
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-');
}

$usuarios = [
    ['nome' => 'Admin CyberWatch', 'email' => 'admin@cyberwatch.test', 'senha' => 'admin123', 'papel' => 'admin', 'avatar' => 'https://i.pravatar.cc/100?img=12'],
    ['nome' => 'Juliana Prado',    'email' => 'jornalista@cyberwatch.test', 'senha' => 'jornalista123', 'papel' => 'jornalista', 'avatar' => 'https://i.pravatar.cc/100?img=1'],
    ['nome' => 'Bianca Ferreira',  'email' => 'leitor@cyberwatch.test', 'senha' => 'leitor123', 'papel' => 'leitor', 'avatar' => 'https://i.pravatar.cc/100?img=47'],
];

$idsUsuarios = [];
foreach ($usuarios as $u) {
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
    $stmt->execute([$u['email']]);
    $existente = $stmt->fetch();
    if ($existente) {
        $idsUsuarios[$u['papel']] = $existente['id'];
        continue;
    }
    $hash = password_hash($u['senha'], PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash, papel, avatar_url) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$u['nome'], $u['email'], $hash, $u['papel'], $u['avatar'] ?? null]);
    $idsUsuarios[$u['papel']] = $pdo->lastInsertId();
}

$categorias = $pdo->query('SELECT slug, id FROM categorias')->fetchAll(PDO::FETCH_KEY_PAIR);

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
    // --- PREVENÇÃO ---
    [
        'titulo' => 'Como falar com seu filho sobre cyberbullying: guia para pais e responsáveis',
        'subtitulo' => 'Especialistas ensinam como abordar o tema sem gerar medo ou constrangimento nas crianças e adolescentes.',
        'categoria' => 'prevencao',
        'imagem_capa' => 'https://images.pexels.com/photos/3807517/pexels-photo-3807517.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>Falar sobre cyberbullying com filhos pode parecer difícil, mas especialistas garantem que a conversa aberta é a melhor proteção. O primeiro passo é criar um ambiente de confiança, onde a criança sinta que pode relatar situações sem ser julgada ou ter o celular confiscado.</p><p>\"Muitos pais reagem tirando o aparelho do filho quando ele relata um problema on-line. Isso faz com que as crianças deixem de pedir ajuda\", explica a psicóloga infantil Fernanda Lins.</p><p>O ideal é estabelecer um diálogo regular sobre o uso das redes, perguntar quem são os amigos virtuais e demonstrar interesse genuíno pelo que acontece no universo digital do filho.</p>",
    ],
    [
        'titulo' => 'Aplicativos de controle parental: o que realmente funciona para proteger adolescentes',
        'subtitulo' => 'Ferramentas digitais podem ajudar pais a monitorar o uso das redes, mas especialistas alertam para o equilíbrio entre proteção e privacidade.',
        'categoria' => 'prevencao',
        'imagem_capa' => 'https://images.pexels.com/photos/4145153/pexels-photo-4145153.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>Aplicativos como Family Link, Qustodio e Screen Time permitem que pais acompanhem o tempo de tela e bloqueiem conteúdos inadequados. Mas o uso dessas ferramentas precisa ser feito com transparência.</p><p>Especialistas recomendam que os pais expliquem aos filhos que o monitoramento existe e por quê, transformando a ferramenta em um instrumento de proteção e não de vigilância.</p><p>\"A tecnologia ajuda, mas não substitui a conversa\", reforça o educador digital Carlos Menezes. \"O adolescente que sabe que pode contar com os pais será sempre mais protegido.\"</p>",
    ],
    // --- LEGISLAÇÃO ---
    [
        'titulo' => 'Marco Civil da Internet: o que a lei diz sobre crimes digitais contra jovens',
        'subtitulo' => 'Entenda os direitos garantidos pela legislação brasileira e como acionar as autoridades em casos de cyberbullying.',
        'categoria' => 'legislacao',
        'imagem_capa' => 'https://images.pexels.com/photos/5668858/pexels-photo-5668858.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>Aprovado em 2014, o Marco Civil da Internet estabelece direitos e deveres para usuários e plataformas digitais no Brasil. Entre as garantias previstas está a proteção da privacidade e o direito à remoção de conteúdo ofensivo mediante ordem judicial.</p><p>No caso de menores de idade, o ECA reforça a proteção, tornando crimes como ameaça e divulgação de imagens íntimas sem consentimento passíveis de punição mais severa.</p><p>Para acionar as autoridades, a vítima ou seu responsável deve registrar boletim de ocorrência em uma delegacia comum ou em Delegacias Especializadas em Crimes Cibernéticos (DEIC).</p>",
    ],
    [
        'titulo' => 'Delegacias especializadas em crimes digitais crescem no Brasil para atender vítimas de cyberbullying',
        'subtitulo' => 'Unidades policiais voltadas para crimes cibernéticos ampliam atendimento e registram aumento de denúncias envolvendo adolescentes.',
        'categoria' => 'legislacao',
        'imagem_capa' => 'https://images.pexels.com/photos/6077326/pexels-photo-6077326.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>O número de Delegacias Especializadas em Crimes Cibernéticos no Brasil cresceu 40% nos últimos três anos. Dados do último levantamento indicam que casos de cyberbullying representam 28% das ocorrências registradas nessas unidades.</p><p>Além das delegacias físicas, o governo federal mantém o canal SaferNet Brasil e o Disque 100, que recebe relatos de violações contra crianças e adolescentes 24 horas por dia.</p>",
    ],
    // --- DEPOIMENTOS ---
    [
        'titulo' => '"Sofri cyberbullying por dois anos e aprendi a me defender": a história de Lucas, 17 anos',
        'subtitulo' => 'Estudante relata como um grupo de colegas usou perfis falsos para espalhar boatos e como encontrou força para reagir.',
        'categoria' => 'depoimentos',
        'imagem_capa' => 'https://images.pexels.com/photos/4101143/pexels-photo-4101143.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>Lucas tinha 15 anos quando um grupo de colegas criou um perfil falso usando seu nome para espalhar boatos na escola. Durante dois anos, ele tentou ignorar. A situação só mudou quando um professor percebeu a mudança no seu comportamento e iniciou uma conversa.</p><p>\"Foi a primeira vez que senti que alguém adulto estava do meu lado.\" Hoje Lucas participa de um grupo de apoio a vítimas de cyberbullying. \"Aprendi que ficar em silêncio não resolve. Falar faz diferença.\"</p>",
    ],
    [
        'titulo' => 'Mãe que perdeu filha para o cyberbullying cria projeto de conscientização nas escolas',
        'subtitulo' => 'Ana Beatriz transformou a dor da perda em ação, levando palestras e rodas de conversa para mais de 50 escolas públicas.',
        'categoria' => 'depoimentos',
        'imagem_capa' => 'https://images.pexels.com/photos/3755824/pexels-photo-3755824.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>Em 2022, Ana Beatriz perdeu sua filha de 14 anos após meses de assédio virtual sistemático por um grupo de colegas. O luto a paralisou por quase um ano. Depois, ela encontrou na ação o único caminho possível.</p><p>\"Eu não queria que nenhuma outra mãe passasse pelo que eu passei.\" Ela criou o projeto Voz Ativa, que já realizou oficinas em mais de 50 escolas públicas de quatro estados, alcançando cerca de 8.000 estudantes.</p>",
    ],
    // --- TECNOLOGIA ---
    [
        'titulo' => 'Instagram e TikTok ativam filtros automáticos contra mensagens de ódio direcionadas a menores',
        'subtitulo' => 'Plataformas anunciam novos recursos de proteção para usuários com menos de 18 anos, incluindo bloqueio automático de comentários ofensivos.',
        'categoria' => 'tecnologia',
        'imagem_capa' => 'https://images.pexels.com/photos/5473958/pexels-photo-5473958.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>Instagram e TikTok anunciaram a ativação automática de filtros avançados para contas de usuários menores de 18 anos. Os recursos bloqueiam comentários com linguagem ofensiva e conteúdo que incentive automutilação.</p><p>Especialistas avaliaram positivamente as mudanças, mas alertam que nenhum algoritmo substitui a educação digital e o diálogo familiar.</p>",
    ],
    [
        'titulo' => 'Como a inteligência artificial está sendo usada para detectar cyberbullying em tempo real',
        'subtitulo' => 'Pesquisadores brasileiros desenvolvem modelo de linguagem capaz de identificar padrões de assédio antes que o conteúdo cause dano.',
        'categoria' => 'tecnologia',
        'imagem_capa' => 'https://images.pexels.com/photos/3862132/pexels-photo-3862132.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>Uma equipe de pesquisadores da USP desenvolveu um modelo de inteligência artificial capaz de detectar padrões de cyberbullying com 94% de precisão. O sistema foi treinado com mais de dois milhões de interações em português coletadas em plataformas públicas e anonimizadas.</p><p>\"O grande avanço é detectar o assédio antes que ele escale\", explica a pesquisadora Mariana Souza. \"Muitos casos graves começam com sinais que passam despercebidos por moderadores humanos.\"</p>",
    ],
    // --- ESCOLAS ---
    [
        'titulo' => 'Professores relatam dificuldade em identificar vítimas de cyberbullying em sala de aula',
        'subtitulo' => 'Pesquisa ouviu 1.200 educadores de todo o Brasil e revelou que 67% nunca receberam formação específica sobre o tema.',
        'categoria' => 'escolas',
        'imagem_capa' => 'https://images.pexels.com/photos/5905886/pexels-photo-5905886.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>Uma pesquisa realizada com 1.200 professores da educação básica revelou que 67% nunca receberam formação específica sobre cyberbullying em sua carreira. Apenas 23% disseram sentir confiança para identificar e abordar situações de assédio virtual envolvendo alunos.</p><p>\"O professor é muitas vezes o primeiro adulto fora da família a perceber que algo está errado. Precisamos prepará-lo melhor para isso\", defende a pedagoga Rosa Carneiro.</p>",
    ],
    [
        'titulo' => 'Programa nacional quer capacitar 50 mil educadores para combater o cyberbullying até 2027',
        'subtitulo' => 'Iniciativa do MEC em parceria com ONGs prevê formação continuada e material didático sobre segurança digital para professores da rede pública.',
        'categoria' => 'escolas',
        'imagem_capa' => 'https://images.pexels.com/photos/8364026/pexels-photo-8364026.jpeg?w=1200&h=675&fit=crop&auto=compress',
        'conteudo' => "<p>O Ministério da Educação lançou o programa Escola Segura Digital, com o objetivo de capacitar 50 mil professores da rede pública até 2027. O programa oferece cursos de formação continuada à distância, material didático adaptado por faixa etária e suporte de especialistas em tempo real.</p><p>A primeira turma, com 3.000 professores de cinco estados piloto, já iniciou as atividades.</p>",
    ],
];

foreach ($noticias as $n) {
    $slug = slugify($n['titulo']);
    $stmt = $pdo->prepare('SELECT id FROM noticias WHERE slug = ?');
    $stmt->execute([$slug]);
    if ($stmt->fetch()) {
        continue;
    }
    $stmt = $pdo->prepare(
        'INSERT INTO noticias (titulo, subtitulo, slug, conteudo, imagem_capa, categoria_id, autor_id, status, publicado_em)
         VALUES (?, ?, ?, ?, ?, ?, ?, "publicado", NOW())'
    );
    $stmt->execute([
        $n['titulo'],
        $n['subtitulo'],
        $slug,
        $n['conteudo'],
        $n['imagem_capa'] ?? null,
        $categorias[$n['categoria']],
        $idsUsuarios['jornalista'],
    ]);
}

echo "Seed concluído.\n";
echo "Login admin: admin@cyberwatch.test / admin123\n";
echo "Login jornalista: jornalista@cyberwatch.test / jornalista123\n";
echo "Login leitor: leitor@cyberwatch.test / leitor123\n";
