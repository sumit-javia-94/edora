<?php
/**
 * Template Name: Membres
 *
 * @package WordPress
 * @subpackage Edora
 * @since Edora 1.0
 */
get_header();
$m_title = get_field('m-title');
?>
<section class="edora-members-sec">
    <div class="grid-container">
        <div class="grid-x grid-margin-x">
            <div class="cell large-6">
                <div class="edora-members-title-drop-sec">
                    <?php if ( isset( $m_title ) && !empty( $m_title ) ) : 
                    // Get CPT count
                    $members_count = wp_count_posts('membres')->publish;
                    // Build the replacement HTML
                    $replacement = '<span>' . intval( $members_count ) . '</span>';
                    // Replace {members} in title
                    $m_title = str_replace('{members}', $replacement, $m_title);
                    ?>
                        <div class="edora-members-title-sec" data-aos="fade-up">
                            <?php echo '<h1>' . wp_kses_post( $m_title ) . '</h1>'; ?>
                        </div>
                    <?php endif; ?>
                    <!-- Edora Members Taxonomy Dropdown -->
                    <?php
                    $terms = get_terms([
                        'taxonomy'   => 'member_categorie',
                        'hide_empty' => true,
                    ]);
                    if ( ! empty($terms) && ! is_wp_error($terms) ) : ?>
                        <div class="edora-members-drop-sec" data-aos="fade-up">
                            <a href="javascript:void(0);" class="dropdown-label">
                                <?php echo __('Toutes les fillières','edora'); ?>
                            </a>
                            <ul class="edora-dropdown-ul hide">
                                <?php foreach ( $terms as $term ) : ?>
                                    <li class="edora-dropdown-item"
                                        data-term="<?php echo esc_attr($term->slug); ?>">
                                        <?php echo esc_html($term->name); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="cell large-6">
                <!-- right side empty for now -->
            </div>
        </div>
        <!-- Start members listing -->
        <?php
        $membres = new WP_Query([
            'post_type'      => 'membres',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        if ( $membres->have_posts() ) : ?>
            <div class="edora-member-sec grid grid-x grid-margin-x edora-members-list">
                <?php
                while ( $membres->have_posts() ) : $membres->the_post();                    
                    $postid = get_the_ID();
                    member_item($postid);
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>' . __('Aucun membre trouvé.', 'edora') . '</p>';
                ?>
            </div>
        <?php 
        endif;
        ?>        
    </div> <!-- Close container -->
</section> <!-- Close section -->
<?php get_footer(); ?>
