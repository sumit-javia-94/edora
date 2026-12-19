<?php
/**
 * Template name: Actualités
*/
get_header();

// Banner ACF
$short_title = get_field('sous-titre');
$title = get_field('titre');

// Categorie news DATA
$categorie_news = (function_exists('etiquette_terms')) ? etiquette_terms(5) : '';


// news DATA
$news_cpt_posts = (function_exists('news_cpt_posts')) ? news_cpt_posts($paged = 1, '', 5) : '';

if( ( isset($short_title) && !empty($short_title) ) || ( isset($title) && !empty($title) ) || ( isset($introduction) && !empty($introduction) ) ) {
?>
<!-- banner section -->
<section class="edora-inbanner-sec" act_term="5">
    <div class="grid-container">
        <div class="edora-inbanner-wrapper" data-aos="fade-up">
            <div class="grid-x grid-margin-x">
                <div class="cell large-12">
                    <?php if( isset($title) && !empty($title) ) { ?>
                        <div class="edora-banner-title">
                            <h2>
                                <?php echo $title; ?>
                            </h2>
                        </div>
                    <?php }
                    if( isset($short_title) && !empty($short_title) ) { ?>
                        <div class="edora-banner-short-title ">
                            <h5 class="sub-title">
                                <?php echo $short_title; ?>
                            </h5>
                        </div>
                    <?php }  ?>
                </div>
            </div>
            <?php if( isset($categorie_news) && !empty($categorie_news) ) { ?>
                <div class="edora-terms-area">
                    <div class="edora-terms-filter">
                        <div class="edora-term-default hide-for-large">
                            <a href="javascript:void(0);" data-id="0">
                                <?= __('Tout', 'edora'); ?>
                            </a>
                        </div>
                        <ul class="show-for-large">
                            <li>
                                <a href="javascript:void(0);" data-id="0" class="active">
                                    <?= __('Tout', 'edora'); ?>
                                </a>
                            </li>
                            <?php foreach( $categorie_news as $categorie_news ) { ?>
                                <li>
                                    <a href="javascript:void(0);" data-id="<?= $categorie_news; ?>">
                                        <?= get_term($categorie_news, 'etiquette')->name; ?>
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php } 
if( isset($news_cpt_posts) && !empty($news_cpt_posts) ) { ?>
    <!-- categorie news section -->
    <section class="edora-news-section">
        <div class="grid-container">
            <?php if( isset($news_cpt_posts) && !empty($news_cpt_posts) ) { 
                // Uncomment the following lines if you want to display the posts HTML directly
                $news_data = json_decode($news_cpt_posts, true); 
            ?>
                <div class="grid-x grid-margin-x edora-news-cpt edora-news-list">
                    <?php echo $news_data['posts_html']; ?>  
                </div>
                <?php if( isset($news_data['pagination']) && !empty($news_data['pagination']) ) {
                    echo $news_data['pagination']; 
                }
            } ?>
        </div>
    </section>
<?php }
get_footer();