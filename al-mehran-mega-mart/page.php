<?php
/**
 * AL-MEHRAN MEGA MART
 * Standard WordPress Page Template
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main amm-page">

	<div class="amm-container">

		<?php
		while ( have_posts() ) :
			the_post();
			?>

			<article
				id="post-<?php the_ID(); ?>"
				<?php post_class( 'amm-page-content' ); ?>
			>

				<?php if ( ! is_cart() && ! is_checkout() && ! is_account_page() ) : ?>

					<header class="amm-page-header">
						<h1 class="amm-page-title">
							<?php the_title(); ?>
						</h1>
					</header>

				<?php endif; ?>


				<div class="amm-page-body">

					<?php
					the_content();
					?>

				</div>

			</article>

		<?php endwhile; ?>

	</div>

</main>

<?php
get_footer();