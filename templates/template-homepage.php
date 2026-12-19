<?php
/**
 * Template Name: Homepage
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */
// Banner ACF
$ttitre = get_field('titre');
$tsoustitre = get_field('soustitre');
$ttitre_bouton = get_field('titre_bouton');
$tlien = get_field('lien');
$tvideo = get_field('video');

// Actualités ACF
$atitre = get_field('atitre');
$atitre_bouton = get_field('atitre_bouton');
$alien = get_field('alien');
$news_taxonomie = get_field('news_taxonomie');

// Mission ACF
$mtag = get_field('mtag');
$mtitre = get_field('mtitre');
$mtexte = get_field('mtexte');
$mtitre_bouton = get_field('mtitre_bouton');
$mlien = get_field('mlien');
$mpictogramme = get_field('mpictogramme');
$mchiffre_mis_en_avant = get_field('chiffre_mis_en_avant');
$mtexte_chiffre_mis_en_avant = get_field('texte_chiffre_mis_en_avant');
$msource_chiffre_mis_en_avant = get_field('source_chiffre_mis_en_avant');

// Piliers ACF
$ptitre = get_field('ptitre');

// Membres ACF
$mmtitre = get_field('mmtitre');
$mmtitre_bouton = get_field('mmtitre_bouton');
$mmlien = get_field('mmlien');
if( isset($news_taxonomie) && !empty($news_taxonomie) ):
    // News CPT
    $today = date('Y-m-d H:i:s');
    $news_args = array(
        'post_type'      => 'news',
        'post_status'    => array('publish'),
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'desc',
        'tax_query' => array(
            array(
                'taxonomy'   => 'types_de_news',
                'field'     => 'term_id',
                'terms'          => $news_taxonomie
            )
        )
    );

    $news_qry = new WP_Query($news_args);
endif;

// membres CPT
$membres_args = array(
    'post_type'      => 'membres',
    'post_status'    => array('publish'),
    'posts_per_page' => 8,
);

$membres_qry = new WP_Query($membres_args);
get_header();
if(( isset($ttitre) && !empty($ttitre) ) || ( isset($tlien) && !empty($tlien) )){ ?>
    <!-- Banner block -->   
    <section class="edora-banner-sec">
        <div class="grid-container banner-wrapper">
            <div class="edora-content">
                <?php if(isset($ttitre) && !empty($ttitre)){ ?>
                    <div class="edora-banner-title" data-aos="fade-up">
                        <h1>
                            <?= $ttitre; ?>
                        </h1>
                    </div>
                <?php } 
                if(isset($tsoustitre) && !empty($tsoustitre)){ ?>
                    <div class="edora-banner-soustitre" data-aos="fade-up">
                        <p>
                            <?= $tsoustitre; ?>
                        </p>
                    </div>
                <?php }
                if( isset($tlien) && !empty($tlien) && isset($ttitre_bouton) && !empty($ttitre_bouton) ){ ?>
                    <div class="edora-banner-btn" data-aos="fade-up">
                        <a href="<?= $tlien; ?>" class="common-btn">
                            <?= $ttitre_bouton; ?>
                            <?php if(function_exists('blue_arr_svg')){ blue_arr_svg(); } ?>
                        </a>
                    </div>
                <?php } ?>
            </div>
            <?php if(isset($tvideo) && !empty($tvideo)){ ?>
                <div class="edora-video-warpper">
                    <div class="edora-video">
                        <video playsinline autoplay muted loop>
                            <source src="<?php echo $tvideo['url'];?>" type="<?php echo $tvideo['mime_type'];?>">
                        </video>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
<?php }
if( isset($news_taxonomie) && !empty($news_taxonomie) && $news_qry->have_posts() ){ ?>
    <!-- News block -->
     <section class="edora-news-sec">
        <div class="grid-container">
            <div class="grid-x grid-margin-x">
                <div class="cell large-8">
                    <?php if( isset($atitre) && !empty($atitre) ){ ?>
                        <div class="edora-news-title" data-aos="fade-up">
                            <h3>
                                <?= $atitre; ?>
                            </h3>
                        </div>
                    <?php } ?>
                </div>
                <div class="cell large-4">
                    <?php if( isset($alien) && !empty($alien) ){ ?>
                        <div class="edora-news-btn text-right show-for-large" data-aos="fade-up">
                            <a class="text-btn" href="<?= $alien; ?>">
                                <?= $atitre_bouton; ?>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <div class="grid-x grid-margin-x edora-news-lists">
                <?php $i=1; 
                $total_news = $news_qry->found_posts;
                while($news_qry->have_posts()){ $news_qry->the_post();
                    $nid = get_the_ID();
                    $image_principale = get_field('image_principale',$nid);
                    $column = ($i==1)? 7 : 5;
                    $col_open_flag = ($i==1 || ($i==2))? true : false;
                    $col_close_flag = ($i==1 || ($i==$total_news))? true : false;
                    echo ($col_open_flag)? "<div class='cell large-".$column."'>" : "";
                    $title_head_tag = ($i==1) ? 'h4' : 'h5';
                    $etiquette_term = ($t = get_the_terms($nid, 'etiquette')) ? end($t) : false;
                    $types_de_news_term = ($t = get_the_terms($nid, 'types_de_news')) ? end($t) : false;
                    $m = get_the_date('m', $nid);
                    $get_month_name = (function_exists('get_month_name'))? get_month_name($m) : '';
                    $color = ( isset($etiquette_term) && !empty($etiquette_term) ) ? get_field('color','term_'.$etiquette_term->term_id): '';
                    $term_bg = ($i!=1 &&  isset($color) && !empty($color) )? 'background-color:rgba('.$color['red'].','.$color['green'].','.$color['blue'].',.09);' : '';
                    $term_color = ($i!=1 &&  isset($color) && !empty($color) )? 'color:rgba('.$color['red'].','.$color['green'].','.$color['blue'].');' : '';
                    $ntitle = ($i!=1)? wp_trim_words(get_the_title(),9,'...') : get_the_title();  
                ?>
                    <div class="edora-news-item <?= ($i==1)? 'first-col' : ''; ?>" data-aos="fade-up">
                        <a href="<?= get_permalink( $nid ); ?>"></a>
                        <?php if($i==1 && $image_principale){ ?>
                            <div class="edora-news-img">
                                <img src="<?= $image_principale['url']; ?>" alt="<?= $image_principale['title']; ?>">
                            </div>
                        <?php } ?>
                        <div class="edora-news-content">
                            <div class="edora-top-content">
                                <div class="edora-left">
                                    <?php if(  isset($types_de_news_term) && !empty($types_de_news_term) ){ ?>
                                        <div class="edora-types-de-news-term <?= ($i==1)? 'hide' : 'show'; ?>">
                                            <span>
                                                <?= $types_de_news_term->name; ?>
                                            </span>
                                        </div>
                                    <?php } 
                                    if( isset($etiquette_term) && !empty($etiquette_term) ){ ?>
                                        <div class="edora-etiquette-term">
                                            <p class="sub-head" <?= 'style="'.$term_bg.' '.$term_color.'"'; ?>>
                                                <?= $etiquette_term->name; ?>
                                            </p>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="edora-right">
                                    <?php if(  isset($types_de_news_term) && !empty($types_de_news_term) ){ ?>
                                        <div class="edora-types-de-news-term <?= ($i!=1)? 'hide' : 'show'; ?>">
                                            <span>
                                                <?= $types_de_news_term->name; ?> 
                                            </span>
                                            –
                                        </div>
                                    <?php } ?>
                                    <div class="edora-date">
                                        <span><?= get_the_date('d', $nid).' '.$get_month_name.' '.get_the_date('Y', $nid); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="edora-news-title">
                                <<?= $title_head_tag; ?>>
                                    <?= $ntitle; ?>
                                </<?= $title_head_tag; ?>>                                
                            </div>
                            <?php if($i!=1){ ?>
                                <a href="<?= get_permalink( $nid ); ?>" class="text-btn">
                                    <?= __('Lire l’article','edora'); ?>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                <?php echo ($col_close_flag)? "</div>" : "";
                $i++; wp_reset_postdata(); } ?>
            </div>
            <?php if( isset($alien) && !empty($alien) ){ ?>
                <div class="edora-news-btn hide-for-large" data-aos="fade-up">
                    <a class="text-btn" href="<?= $alien; ?>">
                        <?= $atitre_bouton; ?>
                    </a>
                </div>
            <?php } ?>
        </div>
     </section>
    <?php
} ?>
<!-- Mission section -->
<section class="edora-mission-sec">
    <div class="grid-container">
        <?php if( isset($mtag) && !empty($mtag) ){ ?>
            <div class="edora-mission-tag common-tag" data-aos="fade-up">
                <p class="sub-head">
                    <?= $mtag; ?>    
                </p>
            </div>
        <?php } ?>
        <div class="grid-x grid-margin-x">
            <div class="cell large-8">
                <div class="edora-mission-data">
                    <?php if( isset($mtitre) && !empty($mtitre) ){ ?>
                        <div class="edora-mission-title" data-aos="fade-up">
                            <h3>
                                <?= $mtitre; ?>
                            </h3>
                        </div>
                    <?php }
                    if( isset($mtexte) && !empty($mtexte) ){ ?>
                        <div class="edora-mission-texte" data-aos="fade-up">
                            <?= $mtexte; ?>
                        </div>
                    <?php } 
                    if( isset($mlien) && !empty($mlien) &&  isset($mtitre_bouton) && !empty($mtitre_bouton)  ){ ?>
                        <div class="edora-mission-lien" data-aos="fade-up">
                            <a href="<?= $mlien; ?>" class="text-btn">
                                <?= $mtitre_bouton; ?>
                            </a>
                        </div>
                    <?php } ?>
                    <?php if(have_rows('liste_de_chiffres_cles')){ ?>
                    <div class="edora-chiffres-list">
                        <?php while(have_rows('liste_de_chiffres_cles')){ the_row();
                            $chiffr_cle = get_sub_field('chiffre-cle');
                            $chtexte = get_sub_field('texte');
                            if( isset($chiffr_cle) && !empty($chiffr_cle) &&  isset($chtexte) && !empty($chtexte) ){
                        ?>
                            <div class="edora-chiffres-item" data-aos="fade-up">
                                <div class="edora-chiffres-title">
                                    <h3>
                                        <?= $chiffr_cle; ?>
                                    </h3>
                                </div>
                                <div class="edora-chiffres-text">
                                    <p>
                                        <?= $chtexte; ?>
                                    </p>
                                </div>
                            </div>
                        <?php } } ?>
                    </div>
                     <?php } ?>
                </div>
            </div>
            <div class="cell large-4">
                <?php if( isset($mpictogramme) && !empty($mpictogramme) || ( isset($mchiffre_mis_en_avant) && !empty($mchiffre_mis_en_avant) ) ){ ?>
                    <div class="edora-chiffre-area text-center" data-aos="fade-up">
                        <?php if( isset($mpictogramme) && !empty($mpictogramme) ){ ?>
                            <div class="edora-chiffre-picto">
                                <img src="<?= $mpictogramme; ?>" alt="<?= basename($mpictogramme); ?>">
                            </div>
                        <?php }
                        if( isset($mchiffre_mis_en_avant) && !empty($mchiffre_mis_en_avant) ){ ?>
                            <div class="edora-chiffre-avant">
                                <p>
                                    <?= $mchiffre_mis_en_avant; ?>
                                </p>
                            </div>
                        <?php }
                        if( isset($mtexte_chiffre_mis_en_avant) && !empty($mtexte_chiffre_mis_en_avant) ){ ?>
                            <div class="edora-chiffre-texte">
                                <p>
                                    <?= $mtexte_chiffre_mis_en_avant; ?>
                                </p>
                            </div>
                        <?php }
                        if( isset($msource_chiffre_mis_en_avant) && !empty($msource_chiffre_mis_en_avant) ){ ?>
                            <div class="edora-chiffre-source">
                                <p>
                                    <?= $msource_chiffre_mis_en_avant; ?>
                                </p>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
<?php
if( have_rows('grille_de_fillieres') &&  isset($ptitre) && !empty($ptitre) ){ ?>
<!-- Piliers section -->
<section class="edora-piliers-sec">
    <div class="grid-container">
        <?php if(isset($ptitre) && !empty($ptitre)){ ?>
            <div class="edora-piliers-title text-center" data-aos="fade-up">
                <h2>
                    <?= $ptitre; ?>
                </h2>
            </div>
        <?php } ?>
        <div class="grid-x grid-margin-x edora-fillieres-lists">
            <?php while(have_rows('grille_de_fillieres')){ the_row();
                $fpicto = get_sub_field('pictogramme');
                $fdegrade_1 = get_sub_field('degrade_1');
                $fdegrade_2 = get_sub_field('degrade_2');
                $ftitre = get_sub_field('titre');
                $ftexte = get_sub_field('texte');
                $ftitre_bouton = get_sub_field('titre_bouton');
                $flien = get_sub_field('lien');
                $has_hover_class = ( isset($fdegrade_1) && !empty($fdegrade_1) &&  isset($fdegrade_2) && !empty($fdegrade_2) )? 'has-hover' : '';
            ?>            
                <div class="cell large-3 medium-4 small-12 edora-fillieres-item <?= $has_hover_class; ?>" data-aos="fade-up" data-gradient_one="<?= $fdegrade_1; ?>" data-gradient_sec="<?= $fdegrade_2; ?>">  
                    <a href="<?= (isset($flien) && !empty($flien))? $flien : ''; ?>" class="card_link"></a>
                    <div class="edora-fillieres-grid">
                        <?php if( isset($fpicto) && !empty($fpicto) ){ ?>
                            <div class="edora-fillieres-picto">
                                <img src="<?= $fpicto['url']; ?>" alt="<?= $fpicto['title']; ?>">
                            </div>
                        <?php }
                        if( isset($ftitre) && !empty($ftitre) ){ ?>
                            <div class="edora-fillieres-title">
                                <h5>
                                    <?= $ftitre; ?>
                                </h5>
                            </div>
                        <?php } 
                        if( isset($ftexte) && !empty($ftexte) ){ ?>
                            <div class="edora-fillieres-text hide">
                                <?= $ftexte; ?>
                            </div>
                        <?php } ?> 
                    </div>
                    <?php
                    if( isset($flien) && !empty($flien) && isset($ftitre_bouton) && !empty($ftitre_bouton) ){ ?>
                        <div class="edora-fillieres-btn hide-for-small-only">
                            <a href="<?= $flien; ?>" class="text-btn">
                                <?= $ftitre_bouton; ?>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php }
if($membres_qry->have_posts()){ ?>
<section class="edora-membres-sec">
    <div class="grid-container">
        <div class="edora-membres-content grid-x grid-margin-x">
            <div class="cell large-6">
                <?php if( isset($mmtitre) && !empty($mmtitre) ){ ?>
                    <div class="edora-membres-title" data-aos="fade-up">
                        <h3>
                            <?= $mmtitre; ?>
                        </h3>
                    </div>
                <?php } ?>
            </div>
            <div class="cell large-6 text-right">
                <?php if( isset($mmlien) && !empty($mmlien) && isset($mmtitre_bouton) && !empty($mmtitre_bouton) ){ ?>
                    <div class="edora-membres-btn show-for-large" data-aos="fade-up">
                        <a href="<?= $mmlien; ?>" class="common-btn border-sky">
                            <?= $mmtitre_bouton; ?>
                            <?php if(function_exists('blue_arr_svg')){ blue_arr_svg(); } ?>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="edora-membres-lists" data-aos="fade-up">
            <?php while($membres_qry->have_posts()){ $membres_qry->the_post();
                $mid= get_the_id();
                $mimage = get_field('image');
                if( isset($mimage) && !empty($mimage) ){ ?>
                    <div class="edora-membres-item">
                        <img src="<?= $mimage; ?>" alt="<?= basename($mimage); ?>">
                    </div>
                <?php } 
            wp_reset_postdata(); } ?>
        </div>
        <?php if( isset($mmlien) && !empty($mmlien) && isset($mmtitre_bouton) && !empty($mmtitre_bouton) ){ ?>
            <div class="edora-membres-btn hide-for-large" data-aos="fade-up">
                <a href="<?= $mmlien; ?>" class="common-btn border-sky">
                    <?= $mmtitre_bouton; ?>
                    <?php if(function_exists('blue_arr_svg')){ blue_arr_svg(); } ?>
                </a>
            </div>
        <?php } ?>
    </div>
</section>
<?php }
get_footer();
