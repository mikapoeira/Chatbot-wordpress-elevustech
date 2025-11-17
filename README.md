# Sobre o Projeto: Chatbot_elevustech_organizado

Este projeto implementa um chatbot com Inteligência Artificial avançada, chamado "Volt", para o site WordPress da Elevus Tech. Construído como um tema filho (child theme) para o Hello Elementor, o chatbot utiliza uma abordagem de Geração Aumentada por Recuperação (RAG) para fornecer respostas contextuais e precisas.

Ele se conecta à API do Google Gemini e é capaz de "ler" o conteúdo de páginas específicas do site (como "Sobre Nós" e "Serviços") e pesquisar em tempo real nos artigos do blog para enriquecer suas respostas. O objetivo principal do Volt é assistir os usuários, traduzir termos técnicos em soluções práticas e direcionar potenciais clientes para um contato via WhatsApp, agindo como um consultor de vendas virtual.

A interface do chatbot é moderna, responsiva e integrada de forma flutuante ao site, com uma experiência de usuário aprimorada por meio de animações e entrega de mensagens sequenciais.

## 🚀 Funcionalidades Principais

*   **Integração com a API do Google Gemini:** Utiliza modelos de linguagem avançados para gerar respostas inteligentes e naturais.
*   **Geração Aumentada por Recuperação (RAG):**
    *   Lê dinamicamente o conteúdo de páginas pré-definidas do WordPress para entender o contexto da empresa.
    *   Busca em tempo real nos posts do blog para encontrar artigos relevantes com base na pergunta do usuário.
*   **Interface de Usuário Flutuante:** Apresenta um ícone lançador e uma janela de chat que não interferem na navegação.
*   **Gerenciamento de Histórico:** Mantém um histórico da conversa atual por sessão para fornecer respostas contextuais.
*   **Design Responsivo:** A interface se adapta para uma experiência de tela cheia em dispositivos móveis.
*   **Experiência de Conversa Aprimorada:** Simula digitação e envia respostas mais longas em blocos separados para uma interação mais humana.
*   **Foco em Conversão:** Possui regras de negócio para identificar interesse comercial e direcionar o usuário para um link de WhatsApp.
*   **Integração com WordPress:** Funciona como um tema filho (child theme), carregando estilos, scripts e lógica PHP de forma organizada e segura.

## 📂 Visão Geral dos Módulos/Arquivos

*   `functions.php`: O núcleo do backend do chatbot. Este arquivo:
    *   Registra e enfileira os arquivos CSS e JavaScript necessários.
    *   Cria os endpoints AJAX (`wp_ajax_`) para a comunicação entre o frontend e o backend.
    *   Implementa a lógica RAG, buscando conteúdo de páginas e posts do blog.
    *   Constrói o prompt final (com personalidade, regras e contexto) a ser enviado para a API do Gemini.
    *   Gerencia o histórico da conversa usando transients do WordPress.
    *   Contém a função que se comunica com a API do Google Gemini.
*   `js/chatbot-rag.js`: Controla todo o comportamento do frontend do chatbot. Este script:
    *   Gerencia a abertura e o fechamento da janela de chat.
    *   Captura o envio de mensagens do usuário.
    *   Envia a pergunta do usuário para o backend (PHP) usando a Fetch API.
    *   Recebe a resposta da IA e a exibe na interface, controlando o indicador de "digitando".
*   `style.css`: Define toda a aparência visual do chatbot. Inclui:
    *   Estilização do ícone lançador e da janela principal do chat.
    *   Cores da marca Elevus Tech através de variáveis CSS.
    *   Estilos para os balões de mensagem do usuário e do bot, incluindo avatares.
    *   Animações e o efeito de "vidro" (backdrop-filter).
    *   Regras de mídia (`@media`) para garantir a responsividade em telas menores.
*   `footer.php`: Arquivo de template do WordPress que injeta a estrutura HTML básica do chatbot no rodapé de todas as páginas do site, garantindo sua presença global.

## ⚙️ Como Usar

Este projeto é um tema filho do WordPress e deve ser instalado como tal.

**Dependências:**
*   Um site WordPress ativo.
*   O tema "Hello Elementor" instalado (como tema pai).
*   Uma chave de API válida para o Google Gemini.

**Passos para Configuração:**

1.  **Instalação:**
    *   Faça o upload da pasta `Chatbot_elevustech_organizado` para o diretório `/wp-content/themes/` da sua instalação WordPress.
    *   No painel do WordPress, vá para `Aparência > Temas`, localize o "Hello Elementor Child" e clique em "Ativar".

2.  **Configuração da API:**
    *   Abra o arquivo `wp-config.php` na raiz do seu site WordPress.
    *   Adicione a seguinte linha, substituindo `'SUA_CHAVE_API_AQUI'` pela sua chave real do Google Gemini:
        ```php
        define('GEMINI_API_KEY', 'SUA_CHAVE_API_AQUI');
        ```

3.  **Ajustes (Opcional):**
    *   No arquivo `functions.php`, você pode customizar as páginas que o chatbot irá "ler" na função `get_company_context()`, alterando os `slugs` no array `$pages_to_read`.
    *   Na mesma função, ajuste o link do WhatsApp (`$whatsapp_link`).
    *   Na função `hello_elementor_child_enqueue_assets`, altere a URL do avatar do bot (`bia_avatar_url`).

4.  **Execução:**
    *   Após ativar o tema e configurar a chave de API, o chatbot aparecerá automaticamente no canto inferior direito do site. A interação do usuário com a interface acionará toda a funcionalidade.