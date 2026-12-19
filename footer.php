<?php
/**
 * The template for displaying the footer
 *
 * Contains the opening of the #site-footer div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */

// ACF 
$home_url = get_site_url();
$white_logo = get_field('white_logo', 'options');
$telephone = get_field('telephone', 'options');
$adresse = get_field('adresse', 'options');
$mail = get_field('mail', 'options');
$titre_newsletter = get_field('titre_newsletter', 'options');
$formulaire = get_field('formulaire', 'options');
$copyright = get_field('copyright', 'options');
$madeby_lien = get_field('madeby_lien','options');
$madeby_logo = get_field('madeby_logo','options');
// Menu
$footer_menu = 'footer';
$footer_menu_exists = wp_get_nav_menu_items($footer_menu);

?>
</main>
				<footer id="site-footer" class="custom-footer">
					<div class="grid-container">
						<?php get_template_part('template-parts/comman-cta'); ?>
						<!-- Footer block -->
						<div class="edora-footer">
							<div class="grid-x grid-margin-x edora-footer-top">
								<div class="cell large-5">
									<?php if(isset($white_logo) && !empty($white_logo)){ ?>
										<div class="edora-footer-logo">
											<a href="<?= get_site_url(); ?>">
												<img src="<?= $white_logo; ?>" alt="<?= basename($white_logo); ?>">
											</a>
										</div>
									<?php } ?>
								</div>
								<div class="cell large-7">
									<div class="grid-x grid-margin-x">
										<div class="cell medium-4">
											<?php if( isset($adresse) && !empty($adresse) ){ ?>
												<div class="edora-adresse">
													<p>
														<?= $adresse; ?>
													</p>
												</div>
											<?php } 
											if( isset($telephone) && !empty($telephone) ){ ?>
												<div class="edora-telephone common-link">
													<a href="tel:<?= str_replace([' ', '(', ')'], '', $telephone); ?>">
														<?= $telephone; ?>
													</a>
												</div>
											<?php }
											if( isset($mail) && !empty($mail) ){ ?>
												<div class="edora-mail common-link">
													<a href="mailto:<?= $mail; ?>">
														<?= $mail; ?>
													</a>
												</div>
											<?php } ?>
										</div>
										<div class="cell medium-8">
											<div class="edora-newsletter-wrapper">
												<?php if( isset($titre_newsletter) && !empty($titre_newsletter) ){ ?>
													<div class="edora-newsletter_title">
														<h4>
															<?= $titre_newsletter; ?>
														</h4>
													</div>
												<?php } 
												if( isset($formulaire) && !empty($formulaire) ){ ?>
													<div class="edora-newsletter_form">
														<?= do_shortcode($formulaire); ?>
													</div>
												<?php } 
												if(have_rows('liste_de_rs','options')){ ?> 
													<div class="edora-social-list">
														<?php while(have_rows('liste_de_rs','options')){ the_row();
															$slogo = get_sub_field('pictogramme');
															$slien = get_sub_field('lien');	
															if( isset($slogo) && !empty($slogo) &&  isset($slien) && !empty($slien) ){
														?>
															<div class="edora-social-item">
																<a href="<?= $slien; ?>" target="_blank">
																	<img src="<?= $slogo; ?>" alt="<?= basename($slogo); ?>">
																</a>
															</div>
														<?php } 
														} ?>
													</div>
												<?php } ?>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="edora-bottom-wrapper">
								<div class="middle-wrap show-for-small-only">
									<?php
										if (has_nav_menu($footer_menu)) {
											wp_nav_menu(array(
											'theme_location'  => $footer_menu,
											'menu_class'      => '',
											'container'       => false,
											'container_class' => 'edora-footer-menu',
											));
										}
									?>
								</div>
							    <div class="grid-x grid-margin-x edora-footer-bottom">
									<div class="cell small-9 medium-5">
										<?php if( isset($copyright) && !empty($copyright) ){ ?>
											<div class="edora-copyright">
												<p>
													<?= $copyright; ?>
												</p>
											</div>
										<?php } ?>
									</div>
									<div class="cell small-3 medium-7">
										<div class="grid-x grid-margin-x">
											<div class="cell medium-8 large-6 custom-footer-menu hide-for-small-only">
												<?php
													if (has_nav_menu($footer_menu)) {
														wp_nav_menu(array(
														'theme_location'  => $footer_menu,
														'menu_class'      => '',
														'container'       => false,
														'container_class' => 'edora-footer-menu',
														));
													}
												?>
											</div>
											<div class="cell medium-4 large-6 text-right">
												<?php if( (isset($madeby_lien) && !empty($madeby_lien)) && (isset($madeby_logo) && !empty($madeby_logo)) ){ ?>
													<a href="<?php echo $madeby_lien['url']; ?>" target="_blank">
														<img src="<?php echo $madeby_logo['url']; ?>" alt="<?php echo $madeby_logo['title']; ?>">
													</a>
												<?php } ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</footer><!-- #site-footer -->
			<?php wp_footer(); ?>
		</div>
	</body>
</html>
