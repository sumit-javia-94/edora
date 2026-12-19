<?php 
$item = $args['item']; // This is the array you passed
$news = $item['news_cpt'];
if( isset($news) && !empty($news) ): 
    $args = array(
        'post_type' => 'news',
        'posts_per_page' => -1,
        'post_status'    => array('publish'), // show draft + publish
        'orderby' => 'date',
        'order' => 'desc',
        'tax_query' => array(
            array(
                'taxonomy' => 'etiquette',
                'field'    => 'term_id',
                'terms'    => $news
            )
        )
    );
    $news_qry = new WP_Query($args);
?>
    <div class="edora-news-cpt grid grid-x grid-margin-x">
        <?php if($news_qry->have_posts()): 
            while($news_qry->have_posts()): $news_qry->the_post();
                $nid = get_the_ID();
                echo (function_exists('news_item'))? news_item($nid) : '';
            endwhile; wp_reset_postdata(); endif; ?>
    </div>
<?php endif; ?>