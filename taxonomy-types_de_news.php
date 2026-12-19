<?php
get_header();

// Banner ACF
$term = get_queried_object();
$short_title = get_field('sous-titre','types_de_news_'.$term->term_id);
$title = $term->name;

// Categorie news DATA
$categorie_news = get_terms( array(
    'taxonomy' => 'etiquette',
    'hide_empty' => true,
) );

// news DATA
$news_cpt_posts = (function_exists('news_cpt_posts')) ? news_cpt_posts($paged = 1, '' , $term->term_id) : '';

if( ( isset($short_title) && !empty($short_title) ) || ( isset($news_cpt_posts) && !empty($news_cpt_posts) ) ) {
?>
<!-- banner section -->
<section class="edora-inbanner-sec" act_term="<?= $term->term_id; ?>">
    <div class="grid-container">
        <div class="edora-inbanner-wrapper">
            <div class="grid-x grid-margin-x">
                <div class="cell large-12">
                    <div class="edora-banner-title" data-aos="fade-up">
                        <h2>
                            <?php echo $title; ?>
                        </h2>
                    </div>
                    <?php
                    if( isset($short_title) && !empty($short_title) ) { ?>
                        <div class="edora-banner-short-title " data-aos="fade-up">
                            <h5 class="sub-title">
                                <?php echo $short_title; ?>
                            </h5>
                        </div>
                    <?php }  ?>
                </div>
            </div>
            <?php if( isset($categorie_news) && !empty($categorie_news) ) { ?>
                <div class="edora-terms-area" data-aos="fade-up">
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
                                    <a href="javascript:void(0);" data-id="<?php echo $categorie_news->term_id; ?>">
                                        <?php echo $categorie_news->name; ?>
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