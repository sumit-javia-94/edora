<?php
/**
 * The default template for displaying content
 *
 * Used for both singular and index.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */

 global $post;
 // ACF data
 $titre = get_field('titre', $post->ID);
 $contenu = get_field('contenu', $post->ID);
 if( (isset($surtitre) && !empty($surtitre)) || (isset($titre) && !empty($titre)) || (isset($contenu) && !empty($contenu)) ) {
?>
	<!-- Banner Section -->
	<section class="edora-default_sec">
		<div class="grid-container">
			<div class="grid-x grid-margin-x">
				<div class="cell large-2">				
				</div>
				<div class="cell large-8">
					<div class="edora-heading" >
						<?php if(isset($surtitre) && !empty($surtitre)) { ?>
							<div class="edora-de-surtitle" data-aos="fade-up">
								<p class="sub-title">
									<?php echo $surtitre; ?>
								</p>
							</div>
						<?php } ?>
						<?php if(isset($titre) && !empty($titre)) { ?>
							<div class="edora-de-title" data-aos="fade-up">
								<h1><?php echo $titre; ?></h1>
							</div>
						<?php } ?>
					</div>		
				</div>
			</div>
		</div>
	</section>
<?php } 
if(isset($contenu) && !empty($contenu)) { ?>
	<!-- Content Section -->
	<section class="edora-content_sec">
		<div class="grid-container">
			<div class="grid-x grid-margin-x">
				<div class="cell large-2">				
				</div>
				<div class="cell large-8">
					<div class="edora-content" data-aos="fade-up">
						<?php echo $contenu; ?>
					</div>		
				</div>
			</div>
		</div>
	</section>
<?php } 
