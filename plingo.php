<?php
/*
Plugin Name: PlinGO
Description: Add PlinGO product cards, observed price history and curated product collections to your articles.
Version: 1.0.9
Author: PlinGO
Author URI: https://plingo.ro/
Requires at least: 6.5
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
Text Domain: plingo
*/
if (!defined('ABSPATH')) { exit; }
final class Plingo_Publisher {
    private const BASE = 'https://plingo.ro';
    private const VERSION = '1.0.9';
    private const COLLECTIONS = ['produse-noi','reduceri','minim-30-zile','minim-90-zile','minim-365-zile','reduceri-24-ore','revenite-in-stoc','promotii-active'];
    public static function boot(): void {
        add_action('init', [self::class, 'init']);
        add_action('admin_menu', [self::class, 'menu']);
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [self::class, 'links']);
    }
    public static function init(): void {
        add_shortcode('plingo_product', [self::class, 'product']);
        add_shortcode('plingo_history', [self::class, 'history']);
        add_shortcode('plingo_collection', [self::class, 'collection']);
        wp_register_script('plingo-publisher-embed', plugins_url('assets/embed.js', __FILE__), [], self::VERSION, true);
        wp_register_style('plingo-publisher-embed', plugins_url('assets/embed.css', __FILE__), [], self::VERSION);
    }
    private static function embed(string $path, string $kind): string {
        wp_enqueue_script('plingo-publisher-embed');
        // Enqueue a local stylesheet when possible; native controls remain usable without it.
        wp_enqueue_style('plingo-publisher-embed');
        return '<div class="plingo-publisher-widget" data-plingo-widget="'.esc_attr($path).'" data-plingo-kind="'.esc_attr($kind).'" data-plingo-reload="'.esc_attr__('Reload PlinGO widget','plingo').'">'
            .'<p>'.esc_html__('Live product information from PlinGO. Loading the widget connects your browser to plingo.ro.', 'plingo').'</p>'
            .'<p><button type="button" class="plingo-publisher-load">'.esc_html__('Load PlinGO widget', 'plingo').'</button> '
            .'<a href="'.esc_url(self::BASE.'/').'" target="_blank" rel="noopener noreferrer">'.esc_html__('Visit PlinGO', 'plingo').'</a></p>'
            .'<p><a href="'.esc_url(self::BASE.'/confidentialitate/').'" target="_blank" rel="noopener noreferrer">'.esc_html__('PlinGO privacy policy', 'plingo').'</a></p></div>';
    }
    private static function id($atts): ?string {
        $a = shortcode_atts(['id'=>''], is_array($atts) ? $atts : []);
        $id = is_scalar($a['id']) ? (string) $a['id'] : '';
        return preg_match('/\A[1-9][0-9]{0,17}\z/D', $id) ? $id : null;
    }
    public static function product($atts=[]): string { $id=self::id($atts); return $id ? self::embed('/embed/card/'.$id.'/script/', 'card') : ''; }
    public static function history($atts=[]): string { $id=self::id($atts); return $id ? self::embed('/embed/product/'.$id.'/script/', 'history') : ''; }
    public static function collection($atts=[]): string {
        $a=shortcode_atts(['type'=>'reduceri'], is_array($atts) ? $atts : []);
        $type=is_string($a['type']) ? $a['type'] : '';
        return in_array($type,self::COLLECTIONS,true) ? self::embed('/embed/selectie/'.$type.'/script/', 'collection') : '';
    }
    private static function collectionLabels(): array {
        return [
            'produse-noi' => __('New products', 'plingo'),
            'reduceri' => __('Price drops', 'plingo'),
            'minim-30-zile' => __('30-day observed lows', 'plingo'),
            'minim-90-zile' => __('90-day observed lows', 'plingo'),
            'minim-365-zile' => __('365-day observed lows', 'plingo'),
            'reduceri-24-ore' => __('Price drops in the last 24 hours', 'plingo'),
            'revenite-in-stoc' => __('Back in stock', 'plingo'),
            'promotii-active' => __('Active promotions', 'plingo'),
        ];
    }
    public static function menu(): void {
        add_menu_page('PlinGO','PlinGO','edit_posts','plingo',[self::class,'page'],plugins_url('assets/menu-icon.png',__FILE__));
    }
    public static function links(array $links): array {
        if (!current_user_can('edit_posts')) { return $links; }
        array_unshift($links,'<a href="'.esc_url(admin_url('admin.php?page=plingo')).'">'.esc_html__('Configure','plingo').'</a>'); return $links;
    }
    public static function page(): void {
        if (!current_user_can('edit_posts')) { return; }
        // A POST with a nonce is used for the read-only shortcode generator.
        $submitted = isset($_POST['plingo_generate']);
        if ($submitted) {
            check_admin_referer('plingo_publisher_generate');
        }
        $type = $submitted && isset($_POST['widget']) && is_string($_POST['widget']) ? sanitize_key(wp_unslash($_POST['widget'])) : 'product';
        if (!in_array($type,['product','history','collection'],true)) { $type='product'; }
        $id = self::id(['id'=>$submitted && isset($_POST['product_id']) && is_string($_POST['product_id']) ? sanitize_text_field(wp_unslash($_POST['product_id'])) : '']);
        $collection = $submitted && isset($_POST['collection']) && is_string($_POST['collection']) ? sanitize_key(wp_unslash($_POST['collection'])) : 'reduceri';
        if (!in_array($collection,self::COLLECTIONS,true)) { $collection='reduceri'; }
        $code = $type==='collection' ? '[plingo_collection type="'.$collection.'"]' : ($id ? '[plingo_'.$type.' id="'.$id.'"]' : '');
        ?>
        <div class="wrap">
          <h1><img src="<?php echo esc_url(plugins_url('assets/icon.png',__FILE__)); ?>" width="32" height="32" alt=""> PlinGO</h1>
          <p><?php esc_html_e('Add product information, price history and collections to your articles.','plingo'); ?></p>
          <hr class="wp-header-end">
          <h2><?php esc_html_e('Shortcode generator','plingo'); ?></h2>
          <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=plingo')); ?>">
            <?php wp_nonce_field('plingo_publisher_generate'); ?>
            <input type="hidden" name="plingo_generate" value="1">
            <table class="form-table" role="presentation"><tbody>
              <tr><th scope="row"><label for="plingo-widget"><?php esc_html_e('Widget type','plingo'); ?></label></th><td><select id="plingo-widget" name="widget"><?php foreach(['product'=>__('Product card','plingo'),'history'=>__('Price history','plingo'),'collection'=>__('Product collection','plingo')] as $key=>$label): ?><option value="<?php echo esc_attr($key); ?>" <?php selected($type,$key); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></td></tr>
              <tr><th scope="row"><label for="plingo-product-id"><?php esc_html_e('Product ID','plingo'); ?></label></th><td><input id="plingo-product-id" name="product_id" class="regular-text" inputmode="numeric" pattern="[1-9][0-9]{0,17}" value="<?php echo esc_attr($id??''); ?>"><p class="description"><?php esc_html_e('Copy the numeric ID from the widget code on the PlinGO product page.','plingo'); ?></p></td></tr>
              <tr><th scope="row"><label for="plingo-collection"><?php esc_html_e('Collection','plingo'); ?></label></th><td><select id="plingo-collection" name="collection"><?php foreach(self::collectionLabels() as $item=>$label): ?><option value="<?php echo esc_attr($item); ?>" <?php selected($collection,$item); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></td></tr>
            </tbody></table>
            <?php submit_button(__('Generate shortcode','plingo'),'primary','submit',true); ?>
          </form>
          <?php if($code!==''): ?><h2><?php esc_html_e('Generated shortcode','plingo'); ?></h2><p><label for="plingo-generated"><?php esc_html_e('Copy the code into a Shortcode block in your article.','plingo'); ?></label></p><input id="plingo-generated" class="large-text code" readonly value="<?php echo esc_attr($code); ?>"><?php elseif($submitted): ?><div class="notice notice-warning inline"><p><?php esc_html_e('Enter a valid product ID.','plingo'); ?></p></div><?php endif; ?>
          <h2><?php esc_html_e('Installation and usage','plingo'); ?></h2>
          <ol><li><?php esc_html_e('Select a widget and generate a shortcode.','plingo'); ?></li><li><?php esc_html_e('Paste it into a Shortcode block in an article, then preview and publish.','plingo'); ?></li><li><?php esc_html_e('Visitors choose whether to load the live widget. A link remains available when the widget cannot load.','plingo'); ?></li></ol>
          <p><code>[plingo_product id="123"]</code> · <code>[plingo_history id="123"]</code> · <code>[plingo_collection type="reduceri"]</code></p>
          <h2><?php esc_html_e('External service and privacy','plingo'); ?></h2><p><?php esc_html_e('Live widgets use the PlinGO service in a sandboxed frame only after a visitor clicks Load. No credentials or API keys are required. The service receives normal web request information, such as IP address and the requested widget.','plingo'); ?></p>
          <p><a class="button" href="https://plingo.ro/" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Open PlinGO','plingo'); ?></a> <a href="https://plingo.ro/confidentialitate/" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Privacy policy','plingo'); ?></a> · <a href="https://plingo.ro/termeni-si-conditii/" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Terms of service','plingo'); ?></a></p>
        </div>
        <?php
    }
}
Plingo_Publisher::boot();
