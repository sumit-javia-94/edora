<?php 
$item = $args['item']; // This is the array you passed
$membres = $item['membres'];
$membre_page = get_field('membre','options');
if( isset($membres) && !empty($membres) ): 
    $args = array(
        'post_type' => 'membres',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'desc',
        'tax_query' => array(
            array(
                'taxonomy' => 'member_categorie',
                'field'    => 'term_id',
                'terms'    => $membres
            )
        )
    );
    $mem_qry = new WP_Query($args);
    $color_picker_a = get_field('color_picker_a');
    $color_picker_b = get_field('color_picker_b');
?>
    <div class="edora-member-sec grid grid-x grid-margin-x">
        <?php if($mem_qry->have_posts()): 
            while($mem_qry->have_posts()): $mem_qry->the_post();
                $mid = get_the_ID();
                echo (function_exists('member_item'))? member_item($mid) : '';
            endwhile; wp_reset_postdata(); endif; 
            if( isset($membre_page) && !empty($membre_page) ):    
        ?>
             <div class="cell small-6 medium-4 large-3 member-btn-box">
                <a href="<?= $membre_page; ?>" class="whole-btn"></a>
                <h5><?php echo wp_kses_post( __( 'Voir tous <br> nos membres', 'edora' ) ); ?></h5>
                <a href="<?= $membre_page; ?>" class="m-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 20.002 20.001">
                        <?php if( isset($color_picker_a) && !empty($color_picker_a) && isset($color_picker_b) && !empty($color_picker_b) ): ?>
                            <defs>
                                <linearGradient id="yellowGradient" x1="0%" y1="50%" x2="100%" y2="50%">
                                    <stop offset="0%" stop-color="<?= $color_picker_b; ?>"/>
                                    <stop offset="100%" stop-color="<?= $color_picker_a; ?>"/>  
                                </linearGradient>
                            </defs>
                        <?php 
                            $fill = 'url(#yellowGradient)';
                        else:
                            $fill = '#fecf24';
                        endif; ?>
                        <g id="Group_138250" data-name="Group 138250" transform="translate(-3744 -637.999)">
                            <path id="Subtraction_5" data-name="Subtraction 5" d="M18332,16096a10,10,0,1,1,10-10A10.011,10.011,0,0,1,18332,16096Zm-1.182-14.491-1.414,1.413,3.076,3.079-3.076,3.075,1.414,1.418,3.783-3.788a.994.994,0,0,0,0-1.413Z" transform="translate(-14578 -15438)" fill="<?= $fill; ?>"/>
                        </g>
                    </svg>
                </a>
             </div>
        <?php endif; ?>
    </div>
<?php endif; ?>