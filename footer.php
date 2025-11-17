<?php
/**
 * The template for displaying the footer.
 *
 * Contains the body & html closing tags.
 *
 * @package HelloElementor
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) {
	if ( hello_elementor_display_header_footer() ) {
		if ( did_action( 'elementor/loaded' ) && hello_header_footer_experiment_active() ) {
			get_template_part( 'template-parts/dynamic-footer' );
		} else {
			get_template_part( 'template-parts/footer' );
		}
	}
}
?>
<div id="chat-launcher">
    <img src="https://elevustech.com.br/wp-content/uploads/2025/10/volt.png" alt="Abrir Chat">
</div>

<div id="meu-chat" class="chat-hidden">

    <div id="chat-header">
        <span>Fale Volt</span>
        <button id="chat-close-btn">&times;</button>
    </div>

    <div id="chat-body">
        <div class="chat-message bot">
            <div class="avatar">
                <img src="https://elevustech.com.br/wp-content/uploads/2025/10/volt.png" alt="IA">
            </div>
            <div class="message-content">
                <span>Olá! Eu sou Volt, o assistente virtual da Elevus Tech. Posso ajudar a encontrar artigos no blog ou responder dúvidas sobre nós. O que você busca?</span>
            </div>
        </div>
    </div>

    <div id="chat-footer">
        <form id="chat-form">
            <input type="text" id="chat-input" placeholder="Digite sua mensagem..." autocomplete="off">
            <button type="submit">
                </button>
        </form>
    </div>

</div>

<?php 
/**
 * Hook do WordPress.
 * DEIXE ISSO AQUI, SEMPRE POR ÚLTIMO.
 */
wp_footer(); 
?>

</body>
</html>