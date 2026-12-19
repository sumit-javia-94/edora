<?php
/**
 * Template name: Devenir membre
 */

get_header();

// ACF data
$titre = get_field('titre');
$lien_formulaire = get_field('lien_formulaire');
$texte = get_field('texte');
$titre_1 = get_field('titre_1');
$texte_1 = get_field('texte_1');
$slider_photo = get_field('slider_photo');
$titre_2 = get_field('titre_2');
$texte_2 = get_field('texte_2');
if( (isset($titre) && !empty($titre)) || (isset($lien_formulaire) && !empty($lien_formulaire)) || (isset($texte) && !empty($texte)) ):
?>
<!-- banner section -->
<section class="edora-debanner-sec">
    <div class="grid-container">
        <div class="edora-debanner-wrapper" data-aos="fade-up">
            <div class="grid-x grid-margin-x">
                <div class="cell large-6">
                    <?php if( isset($titre) && !empty($titre) ) : ?>
                        <div class="edora-banner-title">
                            <h1>
                                <?= $titre; ?>
                            </h1>
                        </div>
                    <?php endif;
                    if( isset($lien_formulaire) && !empty($lien_formulaire) ) : ?>
                        <div class="edora-banner-btn show-for-large">
                            <a href="<?= $lien_formulaire['url']; ?>" target="<?= $lien_formulaire['target']; ?>" class="common-btn border-white">
                                <?= $lien_formulaire['title']; ?>
                                <img src="<?= theme_path; ?>/assets/images/white-arr.svg" alt="white-arr">
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="cell large-6">
                    <?php 
                    if( isset($texte) && !empty($texte) ) : ?>
                        <div class="edora-banner-texte ">
                            <?= $texte; ?>
                            <div class="edora-banner-btn hide-for-large">
                            <a href="<?= $lien_formulaire['url']; ?>" target="<?= $lien_formulaire['target']; ?>" class="common-btn border-white">
                                <?= $lien_formulaire['title']; ?>
                                <img src="<?= theme_path; ?>/assets/images/white-arr.svg" alt="white-arr">
                            </a>
                        </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
endif;
if( (isset($titre_1) && !empty($titre_1)) || (isset($texte_1) && !empty($texte_1)) ) : ?>
    <!-- Text content 1 section -->
    <section class="edora-text-one-sec">
        <div class="grid-container">
            <div class="edora-content">
                <div class="grid-x grid-margin-x">
                    <?php if( isset($titre_1) && !empty($titre_1) ) : ?>
                        <div class="cell large-6">
                            <div class="edora-content-title" data-aos="fade-right">
                                <h3>
                                    <?= $titre_1; ?>
                                </h3>
                            </div>
                        </div>
                    <?php endif;
                    if( isset($texte_1) && !empty($texte_1) ) : ?>
                        <div class="cell large-6">
                            <div class="edora-content-text common-dots" data-aos="fade-left">
                                <?= $texte_1; ?>
                            </div>
                        </div>
                    <?php endif;?>
                </div>
            </div>
        </div>
    </section>
<?php endif;
if( isset($slider_photo) && !empty($slider_photo) ) : ?>
    <!-- Slider photo section -->
    <section class="edora-slider-photo-sec">
        <div class="edora-photo-lists" id="photo-lists" data-aos="fade-up">
            <?php foreach( $slider_photo as $photo ) : ?>
                <div class="edora-photo-item">
                    <img src="<?= $photo['url']; ?>" alt="<?= $photo['alt']; ?>">
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif;
if( (isset($titre_2) && !empty($titre_2)) || (isset($texte_2) && !empty($texte_2)) ) : ?>
    <!-- Text content 2 section -->
    <section class="edora-text-two-sec">
        <div class="grid-container">
            <div class="edora-content">
                <div class="grid-x grid-margin-x">
                    <div class="cell large-6">
                        <?php if( isset($titre_2) && !empty($titre_2) ) : ?>
                            <div class="edora-content-title" data-aos="fade-right">
                                <h3>
                                    <?= $titre_2; ?>
                                </h3>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="cell large-6">
                        <div class="text-two-right" data-aos="fade-left">
                            <?php if( isset($texte_2) && !empty($texte_2) ) : ?>
                                <div class="edora-content-text common-dots">
                                    <?= $texte_2; ?>
                                </div>
                            <?php endif; ?>
                            <div class="scroll-btn">
                                <a href="javascript:void(0)" class="common-btn fill-btn scroll-to-top">
                                    <?= __('Formulaire d’affiliation', 'edora'); ?>
                                    <img src="<?= theme_path; ?>/assets/images/white-arr.svg" alt="white-arr">
                                </a>
                            </div> 
                        </div>
                    </div>
                                      
                </div>
            </div>
        </div>
    </section>
<?php endif;
get_footer();