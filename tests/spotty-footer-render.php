<?php
/** Render the actual shared footer with harmless WordPress stubs. */
define('ABSPATH', __DIR__);
function esc_url($s){return htmlspecialchars($s,ENT_QUOTES);}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES);}
function home_url($s='/'){return 'https://badaround.it'.$s;}
function get_stylesheet_directory_uri(){return '/wordpress/themes/badaround-child';}
function get_page_by_path($s){return null;}
function wp_date($s){return '2026';}
function wp_footer(){}
ob_start();echo '<!doctype html><html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
foreach(['base','shell'] as $name)echo '<link rel="stylesheet" href="/wordpress/themes/badaround-child/assets/css/'.$name.'.css">';
echo '<style>body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,Arial,sans-serif}</style></head><body>';require dirname(__DIR__).'/wordpress/themes/badaround-child/footer.php';
$html=ob_get_clean();file_put_contents(dirname(__DIR__).'/spotty-footer-fixture.html',$html);
