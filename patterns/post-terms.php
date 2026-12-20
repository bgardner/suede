<?php
/**
 * Title: Post terms
 * Slug: suede/post-terms
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"footer","className":"entry-footer","style":{"spacing":{"blockGap":"0"}},"fontSize":"x-small","layout":{"type":"constrained"}} -->
<footer class="wp-block-group entry-footer has-x-small-font-size">
	<!-- wp:post-terms <?php echo serialize_block_attributes( [
		'term'   => 'category',
		'prefix' => __( 'In:', 'suede' ) . ' ',
	] ); ?> /-->
	<!-- wp:post-terms <?php echo serialize_block_attributes( [
		'term'   => 'post_tag',
		'prefix' => __( 'Tags:', 'suede' ) . ' ',
	] ); ?> /-->
</footer>
<!-- /wp:group -->
