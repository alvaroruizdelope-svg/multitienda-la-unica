<?php get_header(); ?>
<main id="contenido" class="wrap inner-page" tabindex="-1">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</article>
	<?php endwhile; ?>
	<?php if ( is_page( array( 'contacto', 'contact' ) ) && ! post_password_required( get_queried_object_id() ) ) : ?>
		<?php get_template_part( 'template-parts/whatsapp-contact' ); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
