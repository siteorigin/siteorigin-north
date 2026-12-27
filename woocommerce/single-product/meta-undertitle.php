<?php
/**
 * Single Product Meta
 *
 * @author 		WooThemes
 *
 * @version     1.6.4
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

global $post, $product;
?>
<div class="product-under-title-meta">

	<?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) { ?>
		<div class="sku_wrapper"><?php _e( 'SKU:', 'siteorigin-north' ); ?> <span class="sku" itemprop="sku"><?php echo ( $sku = $product->get_sku() ) ? $sku : __( 'N/A', 'siteorigin-north' ); ?></span></div>
	<?php } ?>

	<?php
	if ( function_exists( 'wc_get_product_category_list' ) ) {
		/**
		 * Filters the ordering mode for product categories in the single product meta.
		 *
		 * @param string     $orderby Ordering mode passed to wc_get_product_category_list().
		 * @param WC_Product $product Product object.
		 *
		 * @since 11.2.0
		 */
		$product_category_orderby = apply_filters( 'woocommerce_product_meta_category_orderby', 'breadcrumb', $product );

		$product_category_list = wc_get_product_category_list(
			$product->get_id(),
			', ',
			'<div class="cateogry">',
			'</div>',
			is_string( $product_category_orderby ) ? $product_category_orderby : ''
		);
		echo is_string( $product_category_list ) ? $product_category_list : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	?>

</div>
