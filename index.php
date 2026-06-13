<?php
get_header();
?>

<main>
	<section style="padding: 160px 32px 80px; text-align: center;">
		<h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article>
					<h2><?php the_title(); ?></h2>
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
		<?php endif; ?>
	</section>
</main>

<?php
get_footer();
