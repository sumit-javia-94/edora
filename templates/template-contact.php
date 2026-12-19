<?php
/**
 * Template Name: Contact
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */

$ttitre = get_field('titre');
$soustitre = get_field('sous-titre');
$telephone = get_field('telephone','options');
$adresse = get_field('adresse','options');
$mail = get_field('mail','options');
$form = get_field('form_shortcode');

get_header(); 

if ( (isset($ttitre) && !empty($ttitre)) ||(isset($soustitre) && !empty($soustitre)) ||(isset($telephone) && !empty($telephone)) ||(isset($mail) && !empty($mail)) ||(isset($adresse) && !empty($adresse)) || have_rows('liste_de_rs','options')
) { ?>
	<!--  Banner Section  -->
	<section class="edora-contact-banner-sec">
		<div class="grid-container">
			<div class="edora-contact-banner" data-aos="fade-up">
							<div class="grid-x grid-margin-x">
				<div class="cell large-10">
					<div class="edora-banner-content">
						<?php if(isset($ttitre) && !empty($ttitre)){ ?>
							<div class="banner-title">
								<h1>
									<?php echo $ttitre; ?>
								</h1>
							</div>
						<?php } 

						if(isset($soustitre) && !empty($soustitre)){ ?>
							<div class="banner-subtitle">
								<p>
									<?php echo $soustitre; ?>
								</p>
							</div>
						<?php } ?>

						<div class="banner-contact-wrapper">
							<div class="banner-contact-info">
								<?php if(isset($telephone) && !empty($telephone)){ ?>
									<div class="banner-telephone">
										<a href="tel:<?= str_replace([' ', '(', ')'], '', $telephone); ?>">
												<?php echo $telephone; ?>
										</a>
									</div>
								<?php } 

								if(isset($mail) && !empty($mail)){ ?>
									<div class="banner-mail">
										<a href="mailto:<?= $mail; ?>">
											<?php echo $mail; ?>
										</a>
									</div>
								<?php } ?>
							</div>
							
							<?php if(isset($adresse) && !empty($adresse)){ ?>
								<div class="banner-adresse">
									<p>
										<?php echo $adresse; ?>
									</p>
								</div>
							<?php } ?>
						</div>
					</div>
				</div>
				<div class="cell large-2">
					<?php if(have_rows('liste_de_rs','options')){ ?> 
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
	</section>
<?php }

if ( (isset($form) && !empty($form)) || have_rows('liste_de_contact') ) { ?>

	<!--  Qform + Contact Info -->
	<section class="edora-info-sec">
		<div class="grid-container">
			<div class="grid-x grid-margin-x">
				<div class="cell large-8 form">
					<?php if( isset($form) && !empty($form) ){ ?>
						<div class="edora-contact-form" data-aos="fade-up">
							<div class="contact-form-title">
								<h5>
									<?php _e('Formulaire de contact', 'edora'); ?>
								</h5>
							</div>
							<?php echo do_shortcode($form); ?>
						</div>
					<?php } ?>
				</div>
				<div class="cell large-4 items">
					<?php if(have_rows('liste_de_contact')){ ?> 
						<div class="edora-contact-list">
							<?php while(have_rows('liste_de_contact')){ the_row();
								$secteur = get_sub_field('secteur');
								$photo = get_sub_field('photo');	
								$nom = get_sub_field('nom');	
								$telephone = get_sub_field('telephone');	
								$mail = get_sub_field('mail');	
								if( isset($secteur) && !empty($secteur) &&  isset($photo) && !empty($photo) &&  isset($nom) && !empty($nom) &&  isset($telephone) && !empty($telephone) &&  isset($mail) && !empty($mail) ){
							?>
								<div class="edora-list-item">
									<div class="list-secteur" data-aos="fade-up">
										<p>
											<?php echo $secteur; ?>
										</p>
									</div>
									<div class="contact-card" data-aos="fade-up">
										<div class="card-image">
											<img src="<?php echo $photo['url']; ?>" alt="card-photo">
										</div>
										<div class="card-info">
											<div class="contact-nom">
												<p>
													<?php echo $nom; ?>
												</p>
											</div>
											<div class="contact-telephone contact-link">
												<img src="<?=  theme_path; ?>/assets/images/telephone.svg" alt="telephone-svg">
												<a href="tel:<?= str_replace([' ', '(', ')'], '', $telephone); ?>">
														<?php echo $telephone; ?>
												</a>
											</div>
												
											<div class="contact-mail contact-link">
												<img src="<?=  theme_path; ?>/assets/images/mail.svg" alt="mail-svg">
												<a href="mailto:<?= $mail; ?>">
													<?php echo $mail; ?>
												</a>
											</div>
										</div>
									</div>
								</div>
							<?php } } ?>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</section>
<?php }
get_footer();