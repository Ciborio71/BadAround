<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<footer class="ba-site-footer">
	<div class="ba-container--wide">

		<div class="ba-footer-main">
			<div class="ba-footer-brand">
				<a class="ba-brand ba-brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="ba-brand__mark" aria-hidden="true">
				<svg viewBox="0 0 44 44" focusable="false">
					<circle cx="22" cy="22" r="17" fill="none" stroke="currentColor" stroke-width="2.4"/>
					<circle cx="22" cy="22" r="8.5" fill="none" stroke="currentColor" stroke-width="2.4" opacity=".72"/>
					<circle cx="22" cy="22" r="3.3" fill="currentColor"/>
					<path d="M22 1.8v5.1M22 37.1v5.1M1.8 22h5.1M37.1 22h5.1" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
				</svg>
			</span>
					<span class="ba-brand__wordmark">Bad<span>Around</span></span>
				</a>
				<p>BadAround è la piattaforma gratuita per condividere segnalazioni locali in Italia: furti, veicoli rubati, animali smarriti, oggetti ritrovati e situazioni di pericolo. Scopri cosa succede nel tuo quartiere e scambia informazioni utili con la community per prenderti cura del territorio.</p>
				<p class="ba-footer-note">BadAround non è un servizio di emergenza. In caso di pericolo immediato contatta il 112 o l'autorità competente.</p>
			</div>

			<div class="ba-footer-nav">
				<div>
					<h2>Esplora</h2>
                    <a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a>
					<a href="<?php echo esc_url( home_url( '/mappa/' ) ); ?>">Mappa</a>
					<a href="<?php echo esc_url( home_url( '/segnalazioni/' ) ); ?>">Segnalazioni</a>
					<a href="<?php echo esc_url( home_url( '/come-funziona/' ) ); ?>">Come funziona</a>
                    <?php $information_page = get_page_by_path( 'segnalazioni-privacy-e-moderazione' ); if ( $information_page && 'publish' === $information_page->post_status ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $information_page ) ); ?>">Segnalazioni, privacy e moderazione</a>
                    <?php endif; ?>
				</div>
				<div>
					<h2>Community</h2>
					<a href="<?php echo esc_url( home_url( '/sentinelle/' ) ); ?>">Sentinelle</a>
					<a href="<?php echo esc_url( home_url( '/segnala-un-evento/' ) ); ?>">Segnala un evento</a>
				</div>
			</div>
		<section class="ba-footer-spotty" aria-labelledby="ba-footer-spotty-title">
			<h2 id="ba-footer-spotty-title">Aiuta <em>Spotty</em>, <span>la tua sentinella di quartiere</span></h2>
			<p class="ba-footer-spotty__description">Segui la tua zona e condividi quello che noti con chi vive vicino a te.</p>
			<div class="ba-footer-spotty__visual"><img class="ba-footer-spotty__art" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/spotty-banner-sentinelle.webp' ); ?>" width="1536" height="1024" loading="lazy" decoding="async" alt="">
			<div class="ba-footer-spotty__copy"><a class="ba-footer-spotty__cta" href="<?php echo esc_url( home_url( '/sentinelle/' ) ); ?>">Diventa una sentinella</a></div></div>
		</section>
		</div>

		<div class="ba-footer-content-rules"><p><strong>Condividi responsabilmente.</strong> Carica solo materiali che hai il diritto di utilizzare e condividere, con le autorizzazioni necessarie. Non sono ammessi contenuti che rendano identificabili minori, violino la privacy o contengano accuse e dati personali non necessari alla segnalazione.</p><p><?php $content_rules_page = get_page_by_path( 'segnalazioni-privacy-e-moderazione' ); if ( $content_rules_page && 'publish' === $content_rules_page->post_status ) : ?> <a href="<?php echo esc_url( get_permalink( $content_rules_page ) ); ?>">Regole sui contenuti, privacy e moderazione</a><?php endif; ?></p></div>

		<div class="ba-footer-bottom">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> BadAround. Tutti i diritti riservati.</p>
			<p>Informazioni locali generate dalla community e soggette a moderazione.</p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
