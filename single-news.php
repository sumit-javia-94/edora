<?php
/**
 * The template for displaying single posts and pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */

get_header();
$nid = get_the_ID();
// ACF data
$news_page = get_field('news','options');
$text_slider = get_field('text_slider_news_suggerees','options');
$auteurs = get_field('auteurs');
$image_principale = get_field('image_principale');
$afficher_le_sommaire = get_field('afficher_le_sommaire');
$etiquette_term = get_the_terms($nid, 'etiquette');
$types_de_news_term = get_the_terms($nid, 'types_de_news');
$m = get_the_date('m', $nid);
$get_month_name = (function_exists('get_month_name'))? get_month_name($m) : '';
$date = get_the_date('d', $nid).' '.$get_month_name.' '.get_the_date('Y', $nid);

// Social sharing
$sb_url = urlencode(get_permalink());
$sb_title = str_replace( ' ', '%20', get_the_title());
$emailURL = 'mailto:?subject='.$sb_title.'&amp;body=Check%20out%20this%20post%20'.$sb_url;
$linkedInURL = 'https://www.linkedin.com/shareArticle?mini=true&url='.$sb_url.'&amp;title='.$sb_title;
$facebookURL = 'https://www.facebook.com/sharer/sharer.php?u='.$sb_url;
$twitterURL = 'https://x.com/intent/tweet?text=' . rawurlencode( $sb_title ) .
            '&url=' . rawurlencode( $sb_url ) .
            '&via=wpvkp';
$edoratagram_url = 'https://www.edoratagram.com/?url='.$sb_url;

$args = array(
    'post_type'      => 'news',
    'posts_per_page' => 7,
    'post_status' => array('publish'),
    'orderby'        => 'date',
    'order'          => 'DESC',
    'post__not_in'   => array($post->ID),
);

if ($types_de_news_term && !is_wp_error($types_de_news_term)) {
    $term_ids = wp_list_pluck($types_de_news_term, 'term_id');

    $args['tax_query'] = array(
        array(
            'taxonomy' => 'types_de_news', 
            'field'    => 'term_id',
            'terms'    => $types_de_news_term,
        ),
    );
}

$news_query = new WP_Query($args);

// If no posts found in same category → fallback to other categories
if (!$news_query->have_posts()) {
    // Remove tax_query for fallback
    unset($args['tax_query']);
    $news_query = new WP_Query($args);
}

?>
<!-- CPT : News content data  -->
<section class="edora-single-sec">
	<div class="grid-container">
		<div class="grid-x grid-margin-x">
			<div class="cell large-2">
				<?php if( isset($news_page) && !empty($news_page) ){ ?>
					<div class="edora-back_button" data-aos="fade-up">
						<a href="<?= $news_page; ?>">
							<?php _e('Retour','edora'); ?>
						</a>
					</div>
				<?php } ?>	
			</div>
			<div class="cell large-8">
				<div class="edora-news_content">
					<div class="edora-author-wrap">			
						<div class="edora-title-area">
							<div class="edora-edora_title" data-aos="fade-up">
							    <h1>
							        <?php the_title(); ?>
							    </h1>
							</div>
						</div>
			
						<div class="edora-edora_author" data-aos="fade-up">
                            <?php if( isset($auteurs) && !empty($auteurs) ): 
                                $author_id = $auteurs[0];    
                                $author_image = get_field( 'photo', $author_id ); 
                                $author_nom = get_field( 'nom', $author_id ); 
                                $author_fonction = get_field( 'fonction', $author_id ); 
                            ?>
                                <div class="edora-auth-info">
                                    <div class="author-img">
                                        <?php if ( $author_image ) {
                                            // If ACF image exists
                                            echo '<img src="' . esc_url( $author_image['url'] ) . '" alt="' . esc_attr( $author_image['alt'] ) . '" />';
                                        } 
                                        ?>
                                    </div>
                                    <?php if(( isset($author_nom) && !empty($author_nom) ) || ( isset($author_fonction) && !empty($author_fonction) )): ?>
                                        <div class="author-name-fon">
                                            <?php if(isset($author_nom) && !empty($author_nom)): ?>
                                                <p class="big-p">
                                                    <strong>
                                                        <?= $author_nom;  ?>
                                                    </strong>
                                                </p>
                                            <?php
                                            endif;
                                            if( isset($author_fonction) && !empty($author_fonction) ){ ?>
                                                <p class="author-fonction big-p">
                                                    <span class="hide-for-small-only">
                                                        –
                                                    </span>
                                                    <?= $author_fonction;  ?>
                                                </p>
                                            <?php } ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
							<div class="edora-date">
								<p>
									<?= $date; ?>
								</p>
							</div>
						</div>
					</div>
					<?php 
                    if( isset($etiquette_term) && !empty($etiquette_term) ){ ?>
                        <div class="edora-etiquette-lists" data-aos="fade-up">
                            <?php foreach( $etiquette_term as $etiquette ){ 
                                $color = get_field('color','term_'.$etiquette->term_id); 
                                $term_bg = (isset($color) && !empty($color) )? 'background-color:rgba('.$color['red'].','.$color['green'].','.$color['blue'].',.09);' : '';
                                $term_color = (isset($color) && !empty($color) )? 'color:rgba('.$color['red'].','.$color['green'].','.$color['blue'].');' : '';
                            ?>
                                <div class="edora-etiquette-item">
                                    <p class="sub-head" <?= 'style="'.$term_bg.' '.$term_color.'"'; ?>>
                                        <?= $etiquette->name; ?>
                                    </p>
                                </div>
                            <?php } ?>
                        </div>
                    <?php }
                    if( isset($image_principale) && !empty($image_principale) ){ ?>
					    <div class="edora-edora_img" data-aos="fade-up">
					        <img src="<?= esc_url($image_principale['url']); ?>" alt="<?= esc_attr($image_principale['alt']); ?>">
					    </div>
					<?php }
					if(function_exists('single_flexible_group')){ ?>
                        <div class="edora-flexible-group">
                            <?php if( isset($afficher_le_sommaire) && $afficher_le_sommaire && have_rows('single_flexibles')){ ?>
                                <div class="edora-flexible-nav" data-aos="fade-up">
                                    <?php while(have_rows('single_flexibles')){ the_row();
                                        if(get_row_layout() == 'titre_texte'){
                                            $ntitre = get_sub_field('titre');
                                            if(isset($ntitre) && !empty($ntitre)){ ?>
                                                <div class="edora-flexible-nav-item">
                                                    <a href="javascript:void(0);" data-class="title<?= get_row_index(); ?>" class="flex-nav-link">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="12.004" height="12.001" viewBox="0 0 12.004 12.001">
                                                            <path id="Subtraction_8" data-name="Subtraction 8" d="M18327.5,16087a5.5,5.5,0,1,1,5.5-5.5A5.506,5.506,0,0,1,18327.5,16087Zm-.65-7.971-.777.777,1.691,1.693-1.691,1.691.777.78,2.08-2.084a.542.542,0,0,0,0-.777Z" transform="translate(-18321.5 -16075.499)" fill="#1f345f" stroke="rgba(0,0,0,0)" stroke-width="1"/>
                                                        </svg>
                                                        <?= $ntitre; ?>
                                                    </a>
                                                </div>
                                            <?php }
                                        }
                                    } ?>
                                </div>
                            <?php }
                            single_flexible_group(); ?>
                        </div>
                    <?php } ?>	
				</div>
			</div>
			<div class="cell large-2">
				<div class="edora-social_share">
				    <div class="edora-fb" data-aos="fade-up">
				        <a href="<?= $facebookURL; ?>" target="_blank">
				            <img src="<?= theme_path.'/assets/images/Facebook.svg'; ?>" alt="facebook">
				        </a>
				    </div>
				    <div class="edora-fb" data-aos="fade-up">
				        <a href="<?= $linkedInURL; ?>" target="_blank">
				            <img src="<?= theme_path.'/assets/images/Linkedin.svg'; ?>" alt="linkedin">
				        </a>                        
				    </div>
				    <div class="edora-fb" data-aos="fade-up">
				        <a href="<?= $twitterURL; ?>" target="_blank">
				            <img src="<?= theme_path.'/assets/images/Twitter.svg'; ?>" alt="twitter">
				        </a>
				    </div>
				    <p data-aos="fade-up">
				        <?php _e('Partager','edora'); ?>
				    </p>
				</div>
			</div>
		</div>
	</div>
</section>
<?php if( $news_query->have_posts() ){ ?>
    <!-- CPT : News realated data  -->
	<section class="edora-news-section">
	    <div class="grid-container">
	        <div class="grid-x grid-margin-x slider-heading-area">
                <div class="cell large-6">    
                    <?php if( isset($text_slider) && !empty($text_slider) ){ ?>
                        <div class="news-title" data-aos="fade-up">
                            <h3>
                                <?php echo $text_slider; ?>
                            </h3>
                        </div>
                    <?php } ?>
                </div>
                <div class="cell large-6 show-for-large">
                    <div class="news-btn comman-slider-btn" data-aos="fade-up">
                    </div>
                </div>
	        </div>
            <div class="grid-x edora-news-cpt edora-news-slider">
                <?php while ($news_query->have_posts()) : $news_query->the_post(); 
                    $post_id = get_the_ID();  
                    echo (function_exists('news_item'))? news_item($post_id) : '';
                endwhile; wp_reset_postdata(); ?>
            </div>
	    </div>
	</section>
<?php
}
get_footer();
