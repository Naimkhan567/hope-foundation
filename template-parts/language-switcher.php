<?php
/**
 * Language switcher — Polylang, Multilify, or fallback toggle.
 *
 * @package StudentHope
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Polylang.
if ( function_exists( 'pll_the_languages' ) ) {

    $shf_langs = pll_the_languages( array( 'raw' => 1 ) );
    if ( ! empty( $shf_langs ) ) :
        ?>
        <div style="display:inline-flex;border:1.5px solid #7a6a8f;border-radius:999px;background:#fff;overflow:hidden;font-weight:700;font-size:14px;box-shadow:var(--shadow-card);">
            <?php foreach ( $shf_langs as $slug => $lang ) :
                $is_current = ! empty( $lang['current_lang'] );
                $style = $is_current
                    ? 'background:#2a1f3d;color:#ffb703;'
                    : 'background:#fff;color:#2a1f3d;';
            ?>
                <a href="<?php echo esc_url( $lang['url'] ); ?>"
                   style="display:flex;align-items:center;padding:0 16px;min-height:44px;text-decoration:none;<?php echo esc_attr( $style ); ?>"
                   <?php echo $is_current ? 'aria-current="true"' : ''; ?>>
                    <?php echo esc_html( $lang['name'] ); ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php
        return;
    endif;
}

// Multilify fallback.
if ( function_exists( 'multilify_switcher' ) ) {
    echo '<div class="shf-lang-switcher">';
    multilify_switcher();
    echo '</div>';
    return;
}

// Ultimate fallback: EN / বাংলা toggle (client-side only, no translation).
$shf_current_lang = shf_current_lang();
?>
<div class="shf-lang-switcher" style="display:inline-flex;border:1.5px solid #7a6a8f;border-radius:999px;background:#fff;overflow:hidden;font-weight:700;font-size:14px;box-shadow:var(--shadow-card);">
    <a href="?lang=en"
       style="display:flex;align-items:center;padding:0 16px;min-height:44px;text-decoration:none;<?php echo $shf_current_lang === 'en' ? 'background:#2a1f3d;color:#ffb703;' : 'background:#fff;color:#2a1f3d;'; ?>">
        EN
    </a>
    <a href="?lang=bn"
       style="display:flex;align-items:center;padding:0 16px;min-height:44px;text-decoration:none;<?php echo $shf_current_lang === 'bn' ? 'background:#2a1f3d;color:#ffb703;' : 'background:#fff;color:#2a1f3d;'; ?>">
        বাংলা
    </a>
</div>