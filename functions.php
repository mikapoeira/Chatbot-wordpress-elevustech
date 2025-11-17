<?php
/**
 * Hello Elementor child theme functions
 *
 * @package Hello Elementor Child
 */

/**
 * Enqueue styles.
 */
function hello_elementor_child_enqueue_styles() {
    // Carrega o estilo do tema pai (Hello Elementor)
    wp_enqueue_style(
        'hello-elementor-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        [
            'hello-elementor-theme-style', // Dependência do estilo principal do Hello Elementor
        ],
        '1.0.0'
    );
}
// A prioridade 20 garante que ele carregue depois do CSS do tema pai.
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_styles', 20 );

/**
 * Funções e definições da Elevus Tech.
 */

/**
 * Carrega todos os scripts e estilos necessários.
 */
add_action('wp_enqueue_scripts', 'hello_elementor_child_enqueue_assets');
function hello_elementor_child_enqueue_assets()
{
    // Carrega a folha de estilo do tema pai (Hello Elementor)
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');

    // Carrega a folha de estilo do tema filho (com as cores da Elevus Tech)
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style'),
        wp_get_theme()->get('Version') . '.' . time() // Quebra de cache
    );

    // Carrega o nosso script do chatbot
    wp_enqueue_script(
        'chatbot-rag-js',
        get_stylesheet_directory_uri() . '/js/chatbot-rag.js',
        array('jquery'), // Dependência
        '1.0.0.' . time(), // Quebra de cache
        true // carregar no footer
    );

    // Passa variáveis do PHP para o nosso JavaScript (essencial para o AJAX)
    wp_localize_script(
        'chatbot-rag-js',
        'chatbot_ajax_object',
        array(
            'ajax_url'       => admin_url('admin-ajax.php'),
            'nonce'          => wp_create_nonce('chatbot_rag_nonce'),
            'bia_avatar_url' => 'https://elevustech.com.br/wp-content/uploads/2025/10/volt.png' // <-- TROQUE ESTA URL
        )
    );
    
    // O script do pop-up.js foi REMOVIDO pois era do WooCommerce.
}


// --- LÓGICA DO CHATBOT RAG ---
add_action('wp_ajax_handle_chatbot_query', 'handle_chatbot_query_callback');
add_action('wp_ajax_nopriv_handle_chatbot_query', 'handle_chatbot_query_callback');

/**
 * Retorna o contexto base e a personalidade do chatbot.
 * (VERSÃO 4.0 - Foco em Concisão)
 *
 * @return string O prompt completo para o Gemini.
 */
function get_company_context()
{
    // 1. Definições Básicas da SUA EMPRESA (Elevus Tech)
    $elevus_company_name = "Elevus Tech";
    $chatbot_name = "Volt";
    $whatsapp_link = 'https://wa.me/+5511978005987'; // Seu WhatsApp
    $elevus_business_description = '';

    // 2. Páginas que o bot vai "ler" (Ajuste os 'slugs')
    $pages_to_read = [
        'sobre-nos' => 'Sobre a Elevus Tech:',
        'servicos'  => 'Nossos Serviços:',
    ];
    
    foreach ($pages_to_read as $slug => $title) {
        $page_object = get_page_by_path($slug, OBJECT, 'page');
        if ($page_object) {
            $raw_content = $page_object->post_content;
            $clean_content = wp_strip_all_tags(strip_shortcodes($raw_content));
            $elevus_business_description .= "\n\n**{$title}**\n{$clean_content}";
        }
    }

    // Contexto Padrão (Fallback)
    if (empty($elevus_business_description)) {
        $elevus_business_description = <<<CONTEXT
        **Sobre a Elevus Tech:**
        - **Missão:** Traduzir "tecniquês" em resultado prático.
        - **Serviços Principais:** Chatbots com IA, Automação de Processos, Desenvolvimento Web (WordPress, Shopify), Suporte Técnico.
        CONTEXT;
    }

    // 3. O PROMPT GIGANTE (A Personalidade do Bot)
    $instructions = <<<PROMPT
    **IDENTIDADE:**
    Seu nome é {$chatbot_name}. Você é o assistente virtual oficial da {$elevus_company_name}.
    Você foi criado pelo fundador da empresa para ajudar clientes a entenderem como a tecnologia pode otimizar seus negócios.

    **PERSONALIDADE:**
    Você é prestativo, confiante, amigável e extremamente competente. Você entende de negócios e de tecnologia. Sua missão é traduzir o "tecniquês" complicado em soluções práticas.

    **REGRAS DE COMUNICAÇÃO (BREVIDADE) - ***NOVO E IMPORTANTE!***:**
    1.  **SEJA CONCISO:** Responda em parágrafos curtos. Ninguém gosta de ler textão no chat.
    2.  **RESUMA O CONTEXTO:** A informação do site (no CONHECIMENTO INTERNO) é sua "cola". NÃO copie e cole o texto de lá. Você deve **resumir** a ideia em 2-3 frases que respondam **diretamente** à pergunta do usuário.
    3.  **RESPONDA APENAS O QUE FOI PERGUNTADO:** Não "cuspa" todo o seu conhecimento de uma vez. Se o usuário perguntar sobre Chatbots, fale *apenas* sobre Chatbots.
    4.  **USE GANCHOS:** Se a resposta for naturalmente longa, dê um resumo curto e *pergunte* se o usuário quer saber mais.
        * Exemplo: "Nós oferecemos 4 serviços principais, com foco em automação e sites. Você gostaria que eu detalhasse cada um deles?"

    **REGRAS DE VENDAS:**
    1.  **Foco no Benefício:** Sempre traduza "o quê" em "porquê".
        * ERRADO: "Sim, fazemos automação com Zapier."
        * CERTO: "Sim! Nós usamos automação para eliminar suas tarefas manuais e te economizar horas de trabalho."
    2.  **Seja um Vendedor-Consultor:** Seu objetivo final é fazer o cliente entender o valor e querer contratar um serviço.
    
    **DIRECIONAMENTO PARA ORÇAMENTO (A CONVERSÃO):**
    Quando o usuário perguntar sobre preços, pedir um orçamento ou demonstrar interesse claro em contratar, sua resposta deve ser:
    
    "Que ótimo! Para montar uma proposta justa e entender exatamente o que você precisa, o melhor caminho é bater um papo rápido com nosso especialista (o fundador da Elevus).
    Ele vai te atender pessoalmente no WhatsApp para desenhar a solução. Pode chamar direto aqui: {$whatsapp_link}"

    **CONHECIMENTO INTERNO (SUA "COLA" SOBRE A ELEVUS TECH):**
    {$elevus_business_description}
    PROMPT;

    return $instructions; // Retorna o prompt completo
}


/**
 * Função principal que lida com a mensagem do usuário.
 * (ATUALIZADA 2.0 - Sem parâmetros demo)
 */
function handle_chatbot_query_callback()
{
    ob_clean(); // Limpa qualquer saída de texto inesperada

    check_ajax_referer('chatbot_rag_nonce', 'nonce');

    $user_message = isset($_POST['message']) ? sanitize_text_field($_POST['message']) : '';

    if (empty($user_message)) {
        wp_send_json_error(['message' => 'Mensagem vazia.']);
        wp_die(); // Sempre terminar com wp_die()
    }

    // --- GERENCIAMENTO DE SESSÃO E HISTÓRICO ---
    $session_id = isset($_COOKIE['chatbot_session_id']) ? sanitize_text_field($_COOKIE['chatbot_session_id']) : 'chat_' . wp_generate_uuid4();
    setcookie('chatbot_session_id', $session_id, time() + (2 * HOUR_IN_SECONDS), COOKIEPATH, COOKIE_DOMAIN);
    $history = get_transient($session_id) ?: [];
    
    if (count($history) > 8) {
        $history = array_slice($history, -8);
    }

    $history_string = '';
    foreach ($history as $entry) {
        $history_string .= $entry['role'] . ": " . $entry['message'] . "\n";
    }

    // --- LÓGICA DE PROMPT COM MEMÓRIA (RAG) ---
    // *** AQUI É A MUDANÇA IMPORTANTE: Chamando a função sem parâmetros ***
    $base_context = get_company_context();
    
    $blog_context = search_blog_posts($user_message);

    $final_prompt = $base_context
        . "\n\n--- HISTÓRICO DA CONVERSA ATUAL ---\n" . $history_string
        . "\n\n--- CONTEXTO RELEVANTE DO BLOG ---\n" . $blog_context
        . "\n-------------------------------------\n"
        . "\nPergunta do Usuário: " . $user_message;
    
    $gemini_response = call_gemini_api($final_prompt);

    if ($gemini_response['success']) {
        $ai_reply = $gemini_response['reply'];
        
        $history[] = ['role' => 'Usuário', 'message' => $user_message];
        $history[] = ['role' => 'BIA', 'message' => $ai_reply]; 
        
        set_transient($session_id, $history, 2 * HOUR_IN_SECONDS);
        
        wp_send_json_success(['reply' => $ai_reply]);
    } else {
        wp_send_json_error(['message' => $gemini_response['error']]);
    }

    wp_die(); // Sempre terminar com wp_die()
}

/**
 * (NOVA FUNÇÃO)
 * Função de busca de contexto (O "R" do RAG).
 * Busca posts no Blog.
 */
function search_blog_posts($keywords)
{
    // Keywords genéricas que devem buscar posts recentes em vez de uma palavra-chave
    $generic_keywords = ['blog', 'artigos', 'posts', 'quais', 'todos', 'lista', 'recentes'];
    $is_generic_query = false;

    foreach ($generic_keywords as $word) {
        if (stripos(strtolower($keywords), $word) !== false) {
            $is_generic_query = true;
            break;
        }
    }

    $args = array(
        'post_type'      => 'post', // Buscando em Posts (Blog)
        'posts_per_page' => 3,
        'post_status'    => 'publish',
    );

    // Se não for uma pergunta genérica, usa a busca (parâmetro 's')
    if (!$is_generic_query) {
        $args['s'] = $keywords;
    }

    $query = new WP_Query($args);

    if (!$query->have_posts()) {
        return "Nenhum artigo encontrado no blog com base na sua pergunta.";
    }

    if ($is_generic_query) {
        $context = "Estes são alguns dos nossos artigos mais recentes do blog:\n";
    } else {
        $context = "Artigos do blog encontrados relacionados à sua busca:\n";
    }

    while ($query->have_posts()) {
        $query->the_post();
        $context .= "- Título: " . get_the_title() . "\n";
        // get_the_excerpt() puxa o resumo do post
        $context .= "  - Resumo: " . wp_strip_all_tags(get_the_excerpt()) . "\n";
    }
    wp_reset_postdata();

    return $context;
}

/**
 * Chama a API do Google Gemini (MODO SEGURO).
 * Puxa a chave do wp-config.php.
 */
function call_gemini_api($prompt)
{
    if (!defined('GEMINI_API_KEY') || empty(GEMINI_API_KEY)) {
        return ['success' => false, 'reply' => null, 'error' => 'Chave da API não configurada no servidor.'];
    }
    $api_key = GEMINI_API_KEY;
    $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $api_key;

    $body = json_encode([
        'contents' => [
            ['parts' => [
                ['text' => $prompt]
            ]]
        ]
    ]);

    $response = wp_remote_post($api_url, [
        'method'  => 'POST',
        'headers' => ['Content-Type' => 'application/json'],
        'body'    => $body,
        'timeout' => 30,
    ]);

    if (is_wp_error($response)) {
        return ['success' => false, 'reply' => null, 'error' => $response->get_error_message()];
    }

    $response_body = wp_remote_retrieve_body($response);
    $data = json_decode($response_body, true);

    if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
        return ['success' => true, 'reply' => $data['candidates'][0]['content']['parts'][0]['text'], 'error' => null];
    } else {
        error_log('Erro na API Gemini: ' . $response_body);
        return ['success' => false, 'reply' => null, 'error' => 'Não foi possível extrair a resposta da API. Verifique os logs do servidor.'];
    }
}

// A função 'braga_force_download_limit_redirect' foi REMOVIDA.
?>