<?php
/**
 * Template name: Presse
*/
get_header();

// Banner ACF
$short_title = get_field('sous-titre');
$title = get_field('titre');

// Categorie news DATA
$categorie_news = (function_exists('etiquette_terms')) ? etiquette_terms(23) : '';

// news DATA
$news_cpt_posts = (function_exists('news_cpt_posts')) ? news_cpt_posts($paged = 1, '', 23) : '';

if( ( isset($short_title) && !empty($short_title) ) || ( isset($title) && !empty($title) ) || ( isset($introduction) && !empty($introduction) ) ) {
?>
<!-- banner section -->
<section class="edora-inbanner-sec edora-presse-banner" act_term="23">
    <div class="grid-container">
        <div class="edora-inbanner-wrapper" data-aos="fade-up">
            <div class="grid-x grid-margin-x">
                <div class="cell large-6">
                    <?php if( isset($title) && !empty($title) ) { ?>
                        <div class="edora-banner-title">
                            <h2>
                                <?= $title; ?>
                            </h2>
                        </div>
                    <?php }
                    if( isset($short_title) && !empty($short_title) ) { ?>
                        <div class="edora-banner-short-title ">
                            <h5 class="sub-title">
                                <?= $short_title; ?>
                            </h5>
                        </div>
                    <?php }  ?>
                </div>
                <div class="cell large-6">
                    <?php if(have_rows('contacts_presse')) { ?>
                        <div class="edora-contacts-presse">
                            <?php while(have_rows('contacts_presse')) { the_row();
                                $nom = get_sub_field('nom');
                                $email = get_sub_field('mail');
                                $phone = get_sub_field('phone');
                            ?>
                                <div class="edora-contact-presse">
                                    <div class="edora-presse-nom">
                                        <?php if(isset($nom) && !empty($nom)): ?>
                                            <p><?= $nom; ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="edora-presse-info">
                                        <?php if(isset($phone) && !empty($phone)): ?>
                                            <a href="tel:<?= str_replace(array(' ', '+', '(', ')', ' '), '', $phone); ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16.001" viewBox="0 0 16 16.001">
                                                    <path id="Path_89028" data-name="Path 89028" d="M15.086,10.4,11.949,9.008a1.542,1.542,0,0,0-1.824.442h0l-.947,1.185A12.427,12.427,0,0,1,5.365,6.823l1.184-.946a1.541,1.541,0,0,0,.444-1.826L5.6.914A1.539,1.539,0,0,0,3.807.049L1.155.738A1.545,1.545,0,0,0,.015,2.444,15.976,15.976,0,0,0,13.557,15.985a1.522,1.522,0,0,0,.212.015,1.544,1.544,0,0,0,1.493-1.154l.688-2.653A1.533,1.533,0,0,0,15.086,10.4Z" transform="translate(0 0.001)" fill="#fff"/>
                                                </svg>
                                                <?= $phone; ?>
                                            </a>
                                        <?php endif; 
                                        if(isset($email) && !empty($email)): ?>
                                            <a href="mailto:<?= $email; ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                                                    <path id="Path_89027" data-name="Path 89027" d="M15.707.293A1,1,0,0,0,14.664.059l-14,5A1,1,0,0,0,.553,6.894L5.139,9.186,11,5,6.813,10.862l2.292,4.586A1,1,0,0,0,10,16l.061,0a1,1,0,0,0,.882-.662l5-14A1,1,0,0,0,15.707.293Z" transform="translate(0 0)" fill="#ffffff"/>
                                                </svg>
                                                <?= $email; ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php } ?>      
                        </div>
                    <?php } ?>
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
    <section class="edora-news-section edora-presse-news" act_term="23">
        <div class="grid-container">
            <?php if( isset($news_cpt_posts) && !empty($news_cpt_posts) ) { 
                // Uncomment the following lines if you want to display the posts HTML directly
                $news_data = json_decode($news_cpt_posts, true); 
            ?>
                <div class="grid-x grid-margin-x edora-news-cpt edora-news-list">
                    <?= $news_data['posts_html']; ?>  
                </div>
                <?php if( isset($news_data['pagination']) && !empty($news_data['pagination']) ) {
                    echo $news_data['pagination']; 
                }
            } ?>
        </div>
    </section>
<?php }
get_footer();