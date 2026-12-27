<?php
/**
 * Title: Stack of posts
 * Slug: suede/posts
 * Inserter: no
 */
?>
<!-- wp:group {"metadata":{"name":"Posts"},"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull">
	<!-- wp:query {"queryId":0,"query":{"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"constrained"}} -->
	<div class="wp-block-query">
		<!-- wp:post-template -->
			<!-- wp:group {"tagName":"article","layout":{"type":"default"}} -->
			<article class="wp-block-group">
				<!-- wp:group {"tagName":"header","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"className":"entry-header","layout":{"type":"constrained"}} -->
				<header class="wp-block-group entry-header">
					<!-- wp:post-title {"isLink":true,"fontSize":"large"} /-->
					<!-- wp:pattern {"slug":"suede/post-meta"} /-->
				</header>
				<!-- /wp:group -->
				<!-- wp:post-excerpt <?php echo serialize_block_attributes( [
					'moreText' => __( 'Read more', 'suede' ),
				] ); ?> /-->
			</article>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
		<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="margin-top:0">
			<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
				<!-- wp:query-pagination-previous /-->
				<!-- wp:query-pagination-next /-->
			<!-- /wp:query-pagination -->
		</div>
		<!-- /wp:group -->
		<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'No results found.', 'suede' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
