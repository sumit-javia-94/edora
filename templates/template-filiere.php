<?php
/**
 * Template Name: Filière
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */
get_header();

// Banner ACF
$couleur_des_textes = get_field('couleur_des_textes');
$couleur_de_fond_aff = get_field('couleur_de_fond_afficher_le_cta_');
$color_picker_a = get_field('color_picker_a');
$color_picker_b = get_field('color_picker_b');
$titre = get_field('titre');
$chiffrecle = get_field('chiffre-cle');
$chiffrecle_text = get_field('chiffre-cle_text');
$source = get_field('source');
$pictogramme = get_field('pictogramme');
?>
<style>
    <?php if( isset($couleur_des_textes) && !empty($couleur_des_textes) ){ ?>
        .edora-filiere-title h1,.brown-theme li a:not(.main-menu li a),.edora-titretxt-title h3,.edora-titretxt-text.aos-init.aos-animate > *,.edora-imgtext-title h3,.edora-imgtext-text ul li,.edora-imgtext-text ol li, .edora-titretxt-text ul li, .edora-titretxt-text ol li{
            color:<?= $couleur_des_textes; ?>;
        }
        .edora-imgtext-text *,.edora-types-de-news-term span,.edora-news-title *{
            color:<?= $couleur_des_textes; ?>!important;
        }
        footer#site-footer{
            background-color: <?= $couleur_des_textes; ?>!important;
        }
        .member-btn-box h5{
            color:<?= $couleur_des_textes; ?>;
        }
    <?php } 
    if( isset($color_picker_a) && !empty($color_picker_a) &&  isset($color_picker_b) && !empty($color_picker_b) ){ ?>
        .edora-filiere-title h1 span{
            background: linear-gradient(260deg, <?= $color_picker_a; ?>, <?= $color_picker_b; ?>);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .edora-filiere-chiffrecle p span, .edoraa-flexible-sec .edora-tabbing > ul li.ui-state-active a{
            background: linear-gradient(260deg, <?= $color_picker_a; ?>, <?= $color_picker_b; ?>);
        }
        .edoraa-flexible-sec .edora-tabbing .edora-flexible-content .edora-flexible-tab .edora-cta-wrapper{
            background: linear-gradient(260deg,<?= $color_picker_a; ?> -29%, <?= $color_picker_b; ?> 100%) 0% 0% no-repeat padding-box;
        }
        #site-footer .edora-footer .edora-footer-top .edora-newsletter-wrapper .edora-newsletter_form .quform-element-submit .quform-button-submit-default .quform-submit{
            background: url("<?= theme_path; ?>/assets/images/white-arr.svg") center right 15px no-repeat, linear-gradient(260deg, <?= $color_picker_a; ?>, <?= $color_picker_b; ?>);
        }
        .brown-theme #site-footer .edora-footer .edora-footer-top .common-link a{
            color: <?= $color_picker_b; ?>;
            border-bottom: 1px solid <?= $color_picker_b; ?>;
        }
        .brown-theme #site-footer .edora-cta-block .common-btn.border-sky{
            border: 1px solid <?= $color_picker_b; ?>;
        }
        .edoraa-flexible-sec .edora-tabbing .edora-flexible-content .edora-flexible-tab .edora-imgtext-sec .edora-imgtext-text ul li::before,.edora-titretxt-text ul li::before, .edora-titretxt-text ol li::before{
            background: rgba(0,0,0,0) linear-gradient(271deg, <?= $color_picker_a; ?> 0%, <?= $color_picker_b; ?> 100%) 0% 0% no-repeat padding-box!important;
        }
        #site-footer .edora-cta-block .common-btn.border-sky svg path{
            fill: <?= $color_picker_b; ?>;
        }
    <?php } 
    if( isset($couleur_de_fond_aff) && !empty($couleur_de_fond_aff) ){ ?>
        #site-footer .edora-cta-block{
            background-color: <?= $couleur_de_fond_aff; ?>!important;
        }
    <?php } ?>
</style>
    <section class="edora-filiere-banner">
        <div class="grid-container">
            <div class="grid-x grid-margin-x">
                <div class="cell large-6">
                    <div class="edora-filiere-content">
                        <?php get_template_part( 'template-parts/breadcumb' ); 
                        if( isset($titre) && !empty($titre) ){ ?>
                            <div class="edora-filiere-title" data-aos="fade-up">
                                <h1>
                                    <?= $titre; ?>
                                </h1>
                            </div>
                        <?php } 
                        if( ( isset($chiffrecle) && !empty($chiffrecle) ) && ( isset($chiffrecle_text) && !empty($chiffrecle_text) ) ){ ?>
                            <div class="edora-filiere-chiffrecle" data-aos="fade-up">
                                <p>
                                    <span>
                                        <?= $chiffrecle; ?>
                                    </span>
                                    <?= $chiffrecle_text; ?>
                                </p>
                            </div>
                        <?php } 
                        if( isset($source) && !empty($source) ){ ?>
                            <div class="edora-filiere-source" data-aos="fade-up">
                                <p>
                                    <?= $source; ?>
                                </p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="cell large-6">
                    <?php if( isset($pictogramme) && !empty($pictogramme) ){ ?>
                        <div class="edora-filiere-pictogramme" data-aos="fade-up">
                            <img src="<?= $pictogramme; ?>" alt="<?= basename($pictogramme); ?>">
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
<?php
if(have_rows('flexibles_lists')): ?>
    <section class="edoraa-flexible-sec">
        <div class="edora-tabbing">
            <ul>
                <?php $ni=1; while(have_rows('flexibles_lists')): the_row();
                    $f_title = get_sub_field('title');
                    $f_flexibles = get_sub_field('flexibles');
                    if( isset($f_title) && !empty($f_title) &&  isset($f_flexibles) && !empty($f_flexibles) ){ ?>
                        <li>
                            <a href="#tab<?= $ni; ?>">
                                <?= $f_title; ?>
                            </a>
                        </li>
                    <?php }
                $ni++; endwhile; ?> 
            </ul>
            <div class="edora-flexible-content">
                <div class="grid-container">
                    <?php $ti=1; while(have_rows('flexibles_lists')): the_row();
                        if ( $flexibles = get_sub_field('flexibles') ): ?>
                        <div class="edora-flexible-tab" id="tab<?= $ti; ?>">
                            <?php foreach ($flexibles as $item):
                                get_template_part(
                                    'template-parts/flexibles/' . $item['acf_fc_layout'],
                                    null,
                                    ['item' => $item]
                                );
                            endforeach; ?>
                        </div>
                        <?php endif;
                    $ti++; endwhile; ?> 
                </div>
            </div>
        </div>            
    </section>
<?php endif;
get_footer();
