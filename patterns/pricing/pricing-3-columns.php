<?php
/**
 * Title: Pricing table with 3 columns
 * Slug: suede/pricing-3-columns
 * Categories: services
 */
?>
<!-- wp:group {"metadata":{"name":"Pricing"},"align":"full","style":{"spacing":{"margin":{"top":"0"},"blockGap":"var:preset|spacing|60","padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"fontSize":"xxx-large"} -->
		<h2 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php esc_html_e( 'Three tiers.', 'suede' ); ?><br><?php esc_html_e( 'Zero compromises.', 'suede' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-balanced","style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|muted"}}}},"textColor":"muted"} -->
			<p class="has-text-align-center is-style-balanced has-muted-color has-text-color has-link-color"><?php esc_html_e( 'Choose the investment that’s right for you.', 'suede' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":""} -->
		<div class="wp-block-column">
			<!-- wp:pattern {"slug":"suede/pricing-card-basic"} /-->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":""} -->
		<div class="wp-block-column">
			<!-- wp:pattern {"slug":"suede/pricing-card-lifetime"} /-->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"width":""} -->
		<div class="wp-block-column">
			<!-- wp:pattern {"slug":"suede/pricing-card-premier"} /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500","textAlign":"center","lineHeight":"1.25"}},"fontSize":"x-large"} -->
		<p class="has-text-align-center has-x-large-font-size" style="font-style:normal;font-weight:500;line-height:1.25"><?php esc_html_e( 'Buy with confidence.', 'suede' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"x-small"} -->
		<p class="has-text-align-center has-x-small-font-size"><?php esc_html_e( '7-day money-back guarantee. If it’s not right, we’ll refund you.', 'suede' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
