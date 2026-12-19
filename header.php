<?php
/**
 * Header file for the Edora WordPress default theme.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */
	global $post, $template;
	$home_url = get_site_url();
	$logo_lottie = ( basename($template)==='template-filiere.php' && get_field('logo') )? get_field('logo') : get_field('logo', 'options');
	$devenir_membre = get_field('devenir_membre','options');
	
	// Menu
	$header_menu = 'primary';
	$header_menu_exists = wp_get_nav_menu_items($header_menu);
	$bodyclass = (basename($template)==='template-filiere.php')? 'brown-theme' : 'dark-theme';

	// Menu
	$footer_menu = 'footer';
	$footer_menu_exists = wp_get_nav_menu_items($footer_menu);
	// Madeby logo & lien
	$madeby_lien = get_field('madeby_lien','options');
	$rmadeby_logo = get_field('rmadeby_logo','options');
	$intranet = get_field('intranet','option');
?>
<!DOCTYPE html>

<html class="no-js" <?php language_attributes(); ?>>

	<head>

		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">

		<link rel="profile" href="https://gmpg.org/xfn/11">

		<?php wp_head(); ?>

	</head>

	<body <?php body_class($bodyclass); ?>>

		<?php
		wp_body_open();
		?>
		<div class="edora-page-loader">
			<div class="edora-loadbar"></div>
		</div>
		<div class="edora-wrapper">
			<header id="site-header" class="custom-header">
				<div class="grid-container">
					<div class="grid-x grid-marign-x">
						<div class="cell large-2 medium-4 small-5">
							<?php if( isset($logo_lottie) && !empty($logo_lottie) ){ ?>
								<div class="left-custom-logo">
									<a href="<?php echo esc_url(home_url()); ?>">
										<lottie-player
											class=""
											src="<?= $logo_lottie; ?>" 
											speed="1" 
											loop autoplay
										>
										</lottie-player>
									</a>
								</div>
							<?php } ?>
						</div>
						<div class="cell large-10 medium-8 small-6 header-menu">
							<?php
								if (has_nav_menu($header_menu)) {
									wp_nav_menu(array(
									'theme_location'  => $header_menu,
									'menu_class'      => 'edora-header-menu show-for-large',
									'container'       => false,
									'container_class' => '',
									));
								}
								if( isset($devenir_membre) && !empty($devenir_membre) ){ ?>
									<div class="edora-devenir-btn header-btn hide-for-small-only <?= (get_the_permalink() === $devenir_membre['url']) ? 'active' : ''; ?>">
										<a href="<?= esc_url($devenir_membre['url']); ?>" target="<?= esc_attr($devenir_membre['target']); ?>">
											<?= $devenir_membre['title']; ?>
										</a>
									</div>
								<?php } 
								if( isset($intranet) && !empty($intranet) ): ?>
							<div class="edora-account">
								<a href="<?= $intranet['url']; ?>" target="<?= $intranet['target']; ?>">
									<svg xmlns="http://www.w3.org/2000/svg" width="19.119" height="21.906" viewBox="0 0 19.119 21.906">
										<g id="profile" transform="translate(-1)">
											<circle id="Ellipse_13597" data-name="Ellipse 13597" cx="4.181" cy="4.181" r="4.181" transform="translate(6.378 0.5)" fill="none" stroke="#1e345f" stroke-linecap="round" stroke-linejoin="round" stroke-width="1"/>
											<path id="Path_190319" data-name="Path 190319" d="M10.559,9A9.059,9.059,0,0,0,1.5,18.059H19.619A9.059,9.059,0,0,0,10.559,9Z" transform="translate(0 3.347)" fill="none" stroke="#1e345f" stroke-linecap="round" stroke-linejoin="round" stroke-width="1"/>
										</g>
									</svg>
								</a>
							</div>
							<?php endif; ?>
							<div class="hamburger-icon hide-for-large">
								<span class="menu-btn">
									<span class="menu-btn-line menu-btn-line--1"></span>
									<span class="menu-btn-line menu-btn-line--2"></span>
									<span class="menu-btn-line menu-btn-line--3"></span>
								</span>
							</div>
						</div>
					</div>
				</div>
			</header><!-- #site-header -->
		<!-- Respnsive menu -->
			<div class="edora-res-menu">
				<div class="res-menu-wrapper">
					<?php if (has_nav_menu($header_menu)) {
						wp_nav_menu(array(
						'theme_location'  => $header_menu,
						'menu_class'      => 'edora-header-menu',
						'container'       => false,
						'container_class' => '',
						));
					} ?>
				</div>
				<div class="res-menu-bottom">
					<?php
						if (has_nav_menu($footer_menu)) {
							wp_nav_menu(array(
							'theme_location'  => $footer_menu,
							'menu_class'      => '',
							'container'       => false,
							'container_class' => 'edora-footer-menu',
							));
						}
						if( (isset($madeby_lien) && !empty($madeby_lien)) && (isset($rmadeby_logo) && !empty($rmadeby_logo)) ){ ?>
							<div class="madeby-logo">
								<a href="<?php echo $madeby_lien['url']; ?>" target="_blank">
									<img src="<?php echo $rmadeby_logo['url']; ?>" alt="<?php echo $rmadeby_logo['title']; ?>">
								</a>
							</div>
					<?php } ?>
				</div>
			</div>
			<!-- Respnsive menu -->
			<main class="middle-sections">
			<?php
