<?php
/**
 * Single Product Meta
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/meta.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     11.2.0
 */

use Automattic\WooCommerce\Enums\ProductType;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

global $product;
?>

<div class="product_meta">
	<?php
	do_action( 'woocommerce_product_meta_start' );

	if (
		class_exists( 'SiteOrigin_Premium' ) &&
		class_exists( 'SiteOrigin_Premium_Plugin_WooCommerce_Templates' )
	) {
		if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( ProductType::VARIABLE ) ) ) {
			?>
			<span class="sku_wrapper"><?php esc_html_e( 'SKU:', 'siteorigin-north' ); ?> <span class="sku"><?php echo ( $sku = $product->get_sku() ) ? $sku : esc_html__( 'N/A', 'siteorigin-north' ); ?></span></span>
			<?php
		}
		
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
			'<span class="posted_in">' . _n( 'Category:', 'Categories:', count( $product->get_category_ids() ), 'siteorigin-north' ) . ' ',
			'</span>',
			is_string( $product_category_orderby ) ? $product_category_orderby : ''
		);
		echo is_string( $product_category_list ) ? $product_category_list : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		
		echo wc_get_product_tag_list( $product->get_id(), ', ', '<span class="tagged_as">' . _n( 'Tag:', 'Tags:', count( $product->get_tag_ids() ), 'siteorigin-north' ) . ' ', '</span>' );
	} elseif ( function_exists( 'wc_get_product_tag_list' ) ) { ?>
		<?php echo wc_get_product_tag_list( $product->get_id(), '', '<div class="tags-list">', '</div>' ); ?>
		<?php
	}
	
	do_action( 'woocommerce_product_meta_end' );
	?>
</div>
