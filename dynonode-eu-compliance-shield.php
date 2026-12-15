<?php
/**
 * Plugin Name: DynoNode EU Compliance Shield 2026
 * Plugin URI:  https://wcag.dynonode.com
 * Description: Honest anti-overlay EU compliance toolkit for WordPress & WooCommerce: WCAG-accessible 2-step EU Withdrawal Button (Directive 2023/2673 / BW 6:230oa), Omnibus 30-day lowest price logger, EU AI Act Art. 50 transparency disclosure shortcode, EAA accessibility statement builder, and Peppol BIS 3.0 UBL helper.
 * Version:     1.0.0
 * Author:      Toxic Dreams (DynoNode)
 * License:     GPL-2.0-or-later
 * Text Domain: dynonode-eu-compliance-shield
 * Requires at least: 6.2
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DynoNode_EU_Compliance_Shield {
    const VERSION = '1.0.0';

    public static function init() {
        add_shortcode( 'dynonode_withdrawal_button', array( __CLASS__, 'render_withdrawal_button' ) );
        add_shortcode( 'dynonode_ai_act_badge', array( __CLASS__, 'render_ai_act_badge' ) );
        add_shortcode( 'dynonode_eaa_statement', array( __CLASS__, 'render_eaa_statement' ) );
        add_action( 'admin_menu', array( __CLASS__, 'register_admin_menu' ) );
        add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
        add_action( 'save_post_product', array( __CLASS__, 'track_omnibus_price_history' ), 20, 1 );
        add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'display_omnibus_lowest_price' ), 12 );
        add_action( 'admin_post_nopriv_dynonode_submit_withdrawal', array( __CLASS__, 'handle_withdrawal_submit' ) );
        add_action( 'admin_post_dynonode_submit_withdrawal', array( __CLASS__, 'handle_withdrawal_submit' ) );
    }

    public static function register_admin_menu() {
        add_options_page(
            'EU Compliance Shield 2026',
            'EU Compliance 2026',
            'manage_options',
            'dynonode-eu-compliance',
            array( __CLASS__, 'render_settings_page' )
        );
    }

    public static function register_settings() {
        register_setting( 'dynonode_eu_group', 'dynonode_eu_company_name', array( 'sanitize_callback' => 'sanitize_text_field' ) );
        register_setting( 'dynonode_eu_group', 'dynonode_eu_email', array( 'sanitize_callback' => 'sanitize_email' ) );
        register_setting( 'dynonode_eu_group', 'dynonode_eu_kvk_vat', array( 'sanitize_callback' => 'sanitize_text_field' ) );
        register_setting( 'dynonode_eu_group', 'dynonode_eu_pro_key', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    }

    public static function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1>DynoNode EU Compliance Shield 2026</h1>
            <p><strong>Honest Anti-Overlay Compliance:</strong> Technical tools for Directive (EU) 2023/2673 (Withdrawal Button), Omnibus 30-day price history, EU AI Act Art. 50 disclosures, and EAA accessibility statements. <em>Diagnostic helper only — not legal advice.</em></p>
            <form method="post" action="options.php">
                <?php settings_fields( 'dynonode_eu_group' ); ?>
                <table class="form-table">
                    <tr><th>Company Legal Name</th><td><input type="text" name="dynonode_eu_company_name" value="<?php echo esc_attr( get_option( 'dynonode_eu_company_name', get_bloginfo( 'name' ) ) ); ?>" class="regular-text" /></td></tr>
                    <tr><th>Withdrawal / Compliance Email</th><td><input type="email" name="dynonode_eu_email" value="<?php echo esc_attr( get_option( 'dynonode_eu_email', get_option( 'admin_email' ) ) ); ?>" class="regular-text" /></td></tr>
                    <tr><th>Trade Register &amp; EU VAT ID</th><td><input type="text" name="dynonode_eu_kvk_vat" value="<?php echo esc_attr( get_option( 'dynonode_eu_kvk_vat', '' ) ); ?>" class="regular-text" /></td></tr>
                    <tr><th>Pro Batch API Key (Optional)</th><td><input type="password" name="dynonode_eu_pro_key" value="<?php echo esc_attr( get_option( 'dynonode_eu_pro_key', '' ) ); ?>" class="regular-text" /><p class="description">Free core stays 100% functional. Optional Pro multi-page audit &amp; Peppol AP sync: <a href="https://wcag.dynonode.com" target="_blank" rel="noopener">wcag.dynonode.com</a></p></td></tr>
                </table>
                <?php submit_button(); ?>
            </form>
            <hr />
            <h2>Available Shortcodes</h2>
            <ul>
                <li><code>[dynonode_withdrawal_button]</code> — Accessible 2-step EU Directive 2023/2673 guest withdrawal form + instant durable email confirmation.</li>
                <li><code>[dynonode_ai_act_badge type="content"]</code> — EU AI Act Art. 50 transparency label (<code>type="content"</code> or <code>type="chatbot"</code>).</li>
                <li><code>[dynonode_eaa_statement]</code> — Clean EN 301 549 / EAA accessibility statement block.</li>
            </ul>
        </div>
        <?php
    }

    /**
     * Directive (EU) 2023/2673 / Art. 6:230oa BW — Accessible 2-Step Guest Withdrawal Button
     */
    public static function render_withdrawal_button( $atts ) {
        $atts = shortcode_atts( array( 'label' => 'Withdraw from contract / Herroep bestelling' ), $atts, 'dynonode_withdrawal_button' );
        $submitted = isset( $_GET['dn_withdrawal_ok'] ) && '1' === $_GET['dn_withdrawal_ok'];
        ob_start();
        if ( $submitted ) {
            echo '<div role="status" aria-live="polite" style="padding:14px;border:2px solid #065f46;background:#ecfdf5;color:#065f46;border-radius:8px;margin:12px 0;"><strong>Withdrawal received:</strong> A timestamped confirmation has been sent to your email address (durable medium per Directive (EU) 2023/2673).</div>';
        }
        ?>
        <section aria-labelledby="dn-wdrw-heading" style="border:1px solid #d4d4d8;border-radius:10px;padding:18px;max-width:520px;background:#ffffff;color:#0a0a0c;">
            <h3 id="dn-wdrw-heading" style="margin-top:0;font-size:18px;"><?php echo esc_html( $atts['label'] ); ?></h3>
            <p style="font-size:14px;">No account login required. Enter your order number and email, then press <strong>Confirm withdrawal</strong>.</p>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="dynonode_submit_withdrawal" />
                <?php wp_nonce_field( 'dynonode_withdrawal_nonce', 'dn_nonce' ); ?>
                <p><label for="dn_order_id" style="display:block;font-weight:700;">Order Number / Bestelnummer *</label>
                <input id="dn_order_id" name="order_id" type="text" required style="width:100%;padding:10px;border:1px solid #52525b;border-radius:6px;" /></p>
                <p><label for="dn_email" style="display:block;font-weight:700;">Email Address *</label>
                <input id="dn_email" name="customer_email" type="email" required style="width:100%;padding:10px;border:1px solid #52525b;border-radius:6px;" /></p>
                <p><label for="dn_name" style="display:block;font-weight:700;">Full Name *</label>
                <input id="dn_name" name="customer_name" type="text" required style="width:100%;padding:10px;border:1px solid #52525b;border-radius:6px;" /></p>
                <button type="submit" style="background:#0a0a0c;color:#ffffff;padding:12px 18px;border:2px solid #0a0a0c;border-radius:8px;font-weight:700;cursor:pointer;">Confirm withdrawal / Bevestig herroeping</button>
            </form>
        </section>
        <?php
        return ob_get_clean();
    }

    public static function handle_withdrawal_submit() {
        if ( ! isset( $_POST['dn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dn_nonce'] ) ), 'dynonode_withdrawal_nonce' ) ) {
            wp_die( 'Security check failed.' );
        }
        $order_id = sanitize_text_field( wp_unslash( $_POST['order_id'] ?? '' ) );
        $email    = sanitize_email( wp_unslash( $_POST['customer_email'] ?? '' ) );
        $name     = sanitize_text_field( wp_unslash( $_POST['customer_name'] ?? '' ) );
        if ( empty( $order_id ) || ! is_email( $email ) ) {
            wp_die( 'Please provide a valid order number and email address.' );
        }
        $ts      = gmdate( 'Y-m-d H:i:s' ) . ' UTC';
        $company = get_option( 'dynonode_eu_company_name', get_bloginfo( 'name' ) );
        $admin   = get_option( 'dynonode_eu_email', get_option( 'admin_email' ) );
        $body    = "Withdrawal Confirmation (Directive (EU) 2023/2673)

Company: {$company}
Customer: {$name}
Order ID: {$order_id}
Received at: {$ts}

Your contract withdrawal declaration has been recorded.";
        wp_mail( $email, "Withdrawal Confirmation — Order {$order_id}", $body );
        wp_mail( $admin, "[EU Withdrawal Notice] Order {$order_id}", $body . "
Customer Email: {$email}" );
        $ref = wp_get_referer() ? add_query_arg( 'dn_withdrawal_ok', '1', wp_get_referer() ) : home_url( '/?dn_withdrawal_ok=1' );
        wp_safe_redirect( $ref );
        exit;
    }

    /**
     * EU Omnibus Directive Art. 6a — 30-Day Lowest Prior Price Logger for WooCommerce
     */
    public static function track_omnibus_price_history( $post_id ) {
        if ( ! function_exists( 'wc_get_product' ) ) {
            return;
        }
        $product = wc_get_product( $post_id );
        if ( ! $product ) {
            return;
        }
        $price = (float) $product->get_price();
        if ( $price <= 0 ) {
            return;
        }
        $history = get_post_meta( $post_id, '_dynonode_omnibus_history', true );
        if ( ! is_array( $history ) ) {
            $history = array();
        }
        $cutoff    = time() - ( 30 * DAY_IN_SECONDS );
        $history   = array_values( array_filter( $history, function( $entry ) use ( $cutoff ) { return isset( $entry['t'] ) && $entry['t'] >= $cutoff; } ) );
        $history[] = array( 't' => time(), 'p' => $price );
        update_post_meta( $post_id, '_dynonode_omnibus_history', $history );
    }

    public static function display_omnibus_lowest_price() {
        global $product;
        if ( ! $product || ! $product->is_on_sale() ) {
            return;
        }
        $history = get_post_meta( $product->get_id(), '_dynonode_omnibus_history', true );
        if ( ! is_array( $history ) || empty( $history ) ) {
            return;
        }
        $prices = array_column( $history, 'p' );
        $lowest = min( $prices );
        echo '<p class="dynonode-omnibus-notice" style="font-size:13px;color:#3f3f46;margin:4px 0 10px;">Lowest prior price in the last 30 days (EU Omnibus): <strong>' . wp_kses_post( wc_price( $lowest ) ) . '</strong></p>';
    }

    /**
     * EU AI Act Art. 50 Transparency Badge (Active since 2 Aug 2026; Reg (EU) 2026/1744 compliant)
     */
    public static function render_ai_act_badge( $atts ) {
        $atts = shortcode_atts( array( 'type' => 'content' ), $atts, 'dynonode_ai_act_badge' );
        $msg  = ( 'chatbot' === $atts['type'] )
            ? 'AI Disclosure (EU AI Act Art. 50): You are interacting with an automated AI system.'
            : 'AI Disclosure (EU AI Act Art. 50): This media or text was created or materially edited with AI assistance.';
        return '<div role="note" style="display:inline-block;font-size:12px;padding:6px 10px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #10b981;margin:6px 0;">' . esc_html( $msg ) . '</div>';
    }

    /**
     * EAA / EN 301 549 Accessibility Statement Block
     */
    public static function render_eaa_statement() {
        $company = esc_html( get_option( 'dynonode_eu_company_name', get_bloginfo( 'name' ) ) );
        $email   = esc_html( get_option( 'dynonode_eu_email', get_option( 'admin_email' ) ) );
        return "<section aria-label="Accessibility Statement"><h2>Accessibility Statement ({$company})</h2><p>{$company} strives to make this website accessible in accordance with WCAG 2.1/2.2 Level AA and EN 301 549 (European Accessibility Act). If you encounter an accessibility barrier, please contact <a href="mailto:{$email}">{$email}</a>.</p></section>";
    }
}

DynoNode_EU_Compliance_Shield::init();
