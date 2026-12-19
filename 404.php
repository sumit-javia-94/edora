<?php
/**
 * The template for displaying the 404 template in the Edora theme.
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */

get_header();
?>
<section class="edora-not-found">
	<div class="grid-container">
		<div class="grid-x">
			<div class="cell text-center">
				<h1 class="text-center" data-aos="fade-up">
					<?php _e( '404 : Page non trouvée', 'edora' ); ?>
				</h1>
				<h2 class="text-center" data-aos="fade-up">
					<?php _e( 'Continuez à chercher...', 'edora' ); ?>
				</h2>
				<p class="text-center" data-aos="fade-up">
					<?php _e( "Vérifiez l'URL ou retournez à la", 'edora' ); ?>
				</p>
				<a class="common-btn" href="<?php echo get_site_url(); ?>" data-aos="fade-up">
					<?php _e( "PAGE D'ACCUEIL", 'edora' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
