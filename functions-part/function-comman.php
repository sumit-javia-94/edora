<?php

/****** Retrieved the month name ********/
function get_month_name($month_number)
{
	$month_number = ltrim($month_number, '0');
	$month = array(
		1 => 'Jan',
		2 => 'Fév',
		3 => 'Mar',
		4 => 'Avr',
		5 => 'Mai',
		6 => 'Jun',
		7 => 'Jul',
		8 => 'Aoû',
		9 => 'Sept',
		10 => 'Oct',
		11 => 'Nov',
		12 => 'Déc'
	);
	return $month[$month_number];
}

/**
 * Common flexible - Optimized for performance
*/
function single_flexible_group()
{
	
	// Generate cache key based on post ID and flexible content
	$post_id = get_the_ID();
	$cache_key = 'single_flexibles_' . $post_id;
	
	// Check if we have cached content
	$cached_content = wp_cache_get($cache_key, 'single_flexibles');
	if ($cached_content !== false) {
		echo $cached_content;
		return;
	}
	// Check if we have flexible content
	if (!have_rows('single_flexibles')) {
		return;
	}
	// Cache the flexible content to avoid multiple database queries
	$flexible_content = get_field('single_flexibles');
	
	// If no content, return early
	if (empty($flexible_content)) {
		return;
	}
	
	// Define template mapping for faster lookups
	$template_map = array(
		'titre_texte' => 'template-parts/flexibles/single-titre-texte',
		'image' => 'template-parts/flexibles/single-image-texte',
		'citation' => 'template-parts/flexibles/single-cta'
	);
	
	// Start output buffering to capture content for caching
	ob_start();

	// Process each flexible content block
	while (have_rows('single_flexibles')) {
		the_row();
		
		// Get layout once and cache it
		$layout = get_row_layout();
		
		// Use array lookup instead of multiple elseif statements
		if (isset($template_map[$layout])) {
			get_template_part($template_map[$layout]);
		}
	}

	// Get the buffered content
	$output = ob_get_clean();
	
	// Cache the output for 1 hour (3600 seconds)
	wp_cache_set($cache_key, $output, 'single_flexibles', 3600);
	
	// Output the content
	echo $output;
}

/**
 * Clear flexible content cache when post is updated
 */
add_action('save_post', 'clear_flexible_content_cache');
function clear_flexible_content_cache($post_id) {
	// Skip autosaves and revisions
	if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
		return;
	}
	
	// Clear the cache for this post
	$cache_key = 'single_flexibles_' . $post_id;
	wp_cache_delete($cache_key, 'single_flexibles');
}


// Convert hex to rgb color code
function hex_to_rgb($hex) {
    // Remove the '#' if present
    $hex = ltrim($hex, '#');

    // Convert 6-digit hex to RGB
    if (strlen($hex) === 6) {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        return "rgba($r, $g, $b, 0.1)";
    }

    return false; // Invalid format
}
/**
 * Add custom formats
*/
add_filter('tiny_mce_before_init', function($init_array) {
    $init_array['formats'] = json_encode([
        // add new format to formats
        'bigp' => [
            'selector' => 'p',
            'block'    => 'p',
            'classes'  => 'big-p',
        ],
    ], JSON_THROW_ON_ERROR);

    // remove from that array not needed formats
    $block_formats = [
		'Paragraph (Big-p)=bigp',    // use the new format in select
        'Paragraph=p',		
        'Heading 1=h1',
        'Heading 2=h2',
        'Heading 3=h3',
        'Heading 4=h4',
        'Heading 5=h5',
        'Heading 6=h6',
        'Preformatted=pre',
    ];
    $init_array['block_formats'] = implode(';', $block_formats);

    return $init_array;
});

/**
 * Common pagination  
 */
function common_pagination_func($limit, $paged, $total_act, $total_page)
{
	$theme_path = get_template_directory_uri();
	// start pagination
	if ($limit < $total_act) {
		$totpage = $total_page;
		$currpage = $paged;
		$availpage = $totpage - $currpage;
		$pagi_html = '';
		$pagi_html .= '<div class="custom-pagination " data-aos="fade-up">';
		$pagi_html .= '<div class="pagination-wrapper" total_page="' . $total_page . '" >';
		$button_show = ($currpage - 1) != 0 ? '' : 'disable';
		$pagi_html .= '<div class="prev-arr arrw ' . $button_show . '">
			<div class="for-pagi_prev for-pagi_item" page-no="' . ($currpage - 1) . '">
				<a class="for-page_no" href="javascript:void(0)" page-no="' . ($currpage - 1) . '">
					<img src="' . get_template_directory_uri() . '/assets/images/arr-icon.svg" alt="right-arrow">
				</a>
			</div>
		</div>';
		if ($availpage > 5 && $totpage > 6) {
			//---start pagi
			$startpagin = array();
			$fploop = 1;
			for ($i = 1; $i <= $totpage; $i++) {
				if ($i == $currpage || $fploop >= 2) {
					if ($fploop <= 3) {
						$startpagin[] = $i;
					} else {
						break;
					}
					$fploop++;
				}
			}
			//--- end pagi
			$lploop = 1;
			$endpagin = array();
			$totepage = $totpage;
			for ($i = 1; $totepage >= $i; $totepage--) {
				if ($lploop <= 1) {
					$endpagin[] = $totepage;
				} else {
					break;
				}
				$lploop++;
			}
			$reverse_pagi = array_reverse($endpagin, true);

			//--display pagi
			foreach ($startpagin as $kvl) {
				$has_active = '';
				if ($kvl == $paged) {
					$has_active = "active ";
				}
				$pagi_html .= "<div class='" . $has_active . " for-pagi_item pagi-page-no' page-no='" . $kvl . "'><a class='for-pagi_no' href='javascript:void(0)' page-no='" . $kvl . "'>" . $kvl . "</a></div>";
			}
			if (!empty($endpagin)) {
				$pagi_html .= "<div><a class='for-page_no' href='javascript:void(0)'>...</a></div>";
			}
			foreach ($reverse_pagi as $rvl) {
				$pagi_html .= "<div class='for-pagi_item' page-no='" . $rvl . "'><a class='for-page_no' href='javascript:void(0)' page-no='" . $rvl . "'>" . $rvl . "</a></div>";
			}
		} else {
			$tot_page = $totpage - 5;
			if ($tot_page > 6) {
				$start = $tot_page;
			} else {
				$start = 1;
			}
			for ($i = $start; $i <= $totpage; $i++) {

				$has_actived = '';
				if (intval($i) === intval($paged)) {
					$has_actived = "active";
				}
				$pagi_html .= "<div class='" . $has_actived . " for-pagi_item' page-no='" . $i . "'><a class='for-page_no' href='javascript:void(0)' page-no='" . $i . "'>" . $i . "</a></div>";
			}
		}
		$pagi_html .= '</ul>';
		if ($currpage < $totpage) {
			$pagi_html .= '<div class="next-arr arrw">
				<div class="for-pagi_next for-pagi_item" page-no="' . ($currpage + 1) . '">
					<a class="for-page_no" href="javascript:void(0)" page-no="' . ($currpage + 1) . '">
                        <img src="' . get_template_directory_uri() . '/assets/images/arr-icon.svg" alt="right-arrow">
                    </a>
				</div>
			</div>';
		}
		$pagi_html .= '</div>';
		// end pagination
		echo $pagi_html;
	}
}


/**
 * Blue color arrow
*/
function blue_arr_svg(){
	echo '<img src="'.theme_path.'/assets/images/blue-arr.svg" alt="blue-arr">';
}

/**
 * White color arrow
*/
function white_arr_svg(){
	echo '<img src="'.theme_path.'/assets/images/white-arr.svg" alt="white-arr">';
}

/**
 * Member CPT item
*/
function member_item($postid){
	$image = get_field('image',$postid);
	$lien = get_field('lien',$postid);
	if($image): ?>
		<div class="cell small-6 medium-4 large-3" data-aos="fade-up">
			<a href="<?= ($lien) ? $lien : 'javascript:void(0)'; ?>" <?= ($lien) ? 'target="_blank"' : ''; ?>">
				<img src="<?= $image; ?>" alt="<?= basename($image); ?>">
			</a>
		</div>
	<?php endif;
}

/**
 * News CPT item
*/
function news_item($nid){
	$image_principale = get_field('image_principale',$nid);
	$image_principale = ($image_principale) ? $image_principale['url'] : theme_path.'/assets/images/news-placeholder.jpg';
	$etiquette_term = ($t = get_the_terms($nid, 'etiquette')) ? end($t) : false;
	$types_de_news_term = ($t = get_the_terms($nid, 'types_de_news')) ? end($t) : false;
	$m = get_the_date('m', $nid);
	$get_month_name = (function_exists('get_month_name'))? get_month_name($m) : '';
	$etiquette_on_card = get_field('etiquette_on_card',$nid);
	$term_name = (isset($etiquette_on_card) && !empty($etiquette_on_card) )? $etiquette_on_card : '';
	$color = ( isset($term_name) && !empty($term_name) ) ? get_field('color','term_'.$term_name->term_id): '';
	$term_bg = (isset($color) && !empty($color) )? 'background-color:rgba('.$color['red'].','.$color['green'].','.$color['blue'].',.09);' : '';
	$term_color = (isset($color) && !empty($color) )? 'color:rgba('.$color['red'].','.$color['green'].','.$color['blue'].');' : '';
?>
	<div class="cell medium-6 large-4 edora-news-item" data-aos="fade-up">
		<a href="<?= get_permalink( $nid ); ?>">
			<div class="edora-news-content">
				<div class="edora-top-content">
					<div class="edora-left">
						<?php if(  isset($types_de_news_term) && !empty($types_de_news_term) ){ ?>
							<div class="edora-types-de-news-term ">
								<span>
									<?= $types_de_news_term->name; ?>
								</span>
							</div>
						<?php } 
						if( isset($term_name) && !empty($term_name) ){ ?>
							<div class="edora-etiquette-term">
								<p class="sub-head" <?= 'style="'.$term_bg.' '.$term_color.'"'; ?>>
									<?= $term_name->name; ?>
								</p>
							</div>
						<?php } ?>
					</div>
					<div class="edora-right">
						<?php if(  isset($types_de_news_term) && !empty($types_de_news_term) ){ ?>
							<div class="edora-types-de-news-term hide">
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
					<h5>
						<?= the_title(); ?>
					</h5>
				</div>
			</div>
			<?php if($image_principale){ ?>
				<div class="edora-news-img">
					<img src="<?= $image_principale; ?>" alt="<?= basename($image_principale); ?>">
				</div>
			<?php } ?>
		</a>
	</div>
<?php }

// AJAX filter Membres
add_action('wp_ajax_edora_filter_membres', 'edora_filter_membres_ajax');
add_action('wp_ajax_nopriv_edora_filter_membres', 'edora_filter_membres_ajax');
function edora_filter_membres_ajax() {
    $term = sanitize_text_field($_POST['term']);
    $args = [
        'post_type'      => 'membres',
        'posts_per_page' => -1,
    ];
    if ( $term !== "" ) {
        $args['tax_query'] = [
            [
                'taxonomy' => 'member_categorie',
                'field'    => 'slug',
                'terms'    => $term
            ]
        ];
    }
    $query = new WP_Query($args);
    if ( $query->have_posts() ) :
        while ( $query->have_posts() ) : $query->the_post();
            $postid = get_the_ID();
			member_item($postid);
        endwhile;
        wp_reset_postdata();
    else :
        echo '<p>' . __('Aucun membre trouvé.', 'edora') . '</p>';
    endif;
    wp_die();
}

/**
 * SJ Insight CPT posts and ajax function
 **/
add_action('wp_ajax_news_cpt_posts','news_cpt_posts');
add_action('wp_ajax_nopriv_news_cpt_posts','news_cpt_posts');

function news_cpt_posts($paged = 1, $term_id='', $type_term_id=''){
	$paged = isset($_POST['paged']) ? intval($_POST['paged']) : ( isset($paged) && !empty($paged) ? intval($paged) : 1 );
	$term_id = (isset($_POST['termid']) && !empty($_POST['termid']) && is_numeric($_POST['termid'])!=0) ? array($_POST['termid']) : $term_id;
	$type_term_id = (isset($_POST['typ_terms_id']) && !empty($_POST['typ_terms_id']) && is_numeric($_POST['typ_terms_id'])!=0) ? $_POST['typ_terms_id'] : $type_term_id;

	$limit = 12;
	$args = array(
		'post_type' => 'news',
		'posts_per_page' => $limit,
		'paged' => $paged,
		'post_status' => array('publish'),
		'orderby'	=> 'date',
		'order'		=> 'desc'
	);

	$args['tax_query'] = array();
	$relation = 'AND';
	// If both are set → use AND relation
	if( !empty($type_term_id) && !empty($term_id) ) {
		// Add relation
		$args['tax_query']['relation'] = $relation;
	}


	// If etiquette filter is applied
	if ( !empty($term_id) ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'etiquette',
			'field'    => 'term_id',
			'terms'    => (array) $term_id,
		);
	}

	// If types_de_news filter is applied
	if ( !empty($type_term_id) ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'types_de_news',
			'field'    => 'term_id',
			'terms'    => (array) $type_term_id,
		);
	}
	$posts_html = $pagination = '';
    $news = new WP_Query($args);
	$total_act = $news->found_posts;
	$total_pages = ceil( $total_act / $limit );
	if ($news->have_posts()) :
		ob_start();
		$pi=1;
		static $used_cta_keys = array();
		while ($news->have_posts()) :
			$news->the_post();
			if ($pi === 6 || $pi === 10 || $pi === 14) :
				$cta_boxes = get_field('random_box', 'option');
				$data = null;
				if (!empty($cta_boxes) && is_array($cta_boxes)) :
					$available_keys = array_diff(array_keys($cta_boxes), $used_cta_keys);
					if (!empty($available_keys)) :
						$random_key = $available_keys[array_rand($available_keys)];
						$data = $cta_boxes[$random_key];
						$used_cta_keys[] = $random_key;
					endif;
				endif;
				if (isset($data) && !empty($data)) :
					echo ($data['box_type'] === 'txt_member') ? txt_member($data) : (($data['box_type'] === 'txt_newsletter') ? txt_newsletter($data) : txt_social($data));

					$pi++;
				endif;
			endif;
			echo (function_exists('news_item'))? news_item($news->ID) : '';
		$pi++; endwhile;
		wp_reset_postdata();
		$posts_html = ob_get_clean();
	endif;

	if (function_exists('common_pagination_func') && $total_act > $limit) : 
		ob_start();
		common_pagination_func($limit, $paged, $total_act, $total_pages);
		$pagination = ob_get_clean();

	endif;
	$response = array(
		'posts_html' => $posts_html,
		'pagination' => $pagination,
		'total_posts' => $total_act
	);

	if(isset($_POST['is_ajax']) && $_POST['is_ajax']){
		wp_send_json($response);
		wp_die();
	} else {
		return wp_json_encode( $response );	
	}
}

/**
 * Remove the edit, view, permlink on admin side of member cpt
*/

add_action('init', function() {
    global $wp_post_types;
    if ( isset( $wp_post_types['membres'] ) ) {
        $wp_post_types['membres']->publicly_queryable = false;
        $wp_post_types['membres']->rewrite = false;
    }
});

/**
 * txt_member Cta
*/
function txt_member($data){
	$texte_membre = $data['texte_membre'];
	$bouton_membre = $data['bouton_membre'];
	if( ( isset($texte_membre) && !empty($texte_membre) ) || ( isset($bouton_membre) && !empty($bouton_membre) )): ?>
		<div class="cell medium-6 large-4 <?= $data['box_type'].'_cta'; ?> cta-box" data-aos="fade-up">
		    <a href="<?= ($bouton_membre) ? $bouton_membre : 'javascript:void(0)'; ?>" class="whole-btn"></a>		
			<?php if( isset($texte_membre) && !empty($texte_membre) || (isset($bouton_membre) && !empty($bouton_membre)) ): ?>
				<div class="edora-ctabox-title">
					<h5><?= $texte_membre; ?></h5>
				</div>
			<?php endif;
			if(isset($bouton_membre) && !empty($bouton_membre)):
				$btn_title = get_the_title(url_to_postid( $bouton_membre ));
			?>
                <div class="edora-ctabox-btn">
                    <a href="<?= $bouton_membre; ?>" class="common-btn border-white">
                        <?php echo $btn_title; if(function_exists('white_arr_svg')){ white_arr_svg(); } ?>
                    </a>
                </div>
            <?php endif; ?>
		</div>
	<?php endif;
}

/**
 * txt_newsletter Cta
*/
function txt_newsletter($data){
	$texte_newsletter = $data['texte_newsletter'];
	$qform = $data['qform'];
	if( ( isset($texte_newsletter) && !empty($texte_newsletter) ) || ( isset($qform) && !empty($qform) )): ?>
		<div class="cell medium-6 large-4 <?= $data['box_type'].'_cta'; ?> cta-box" data-aos="fade-up">
			<?php if( isset($texte_newsletter) && !empty($texte_newsletter) ): ?>
				<div class="edora-ctabox-title">
					<h5><?= $texte_newsletter; ?></h5>
				</div>
			<?php endif;
			if(isset($qform) && !empty($qform)): ?>
                <div class="edora-ctabox-btn">
                    <?= do_shortcode( $qform ); ?>
                </div>
            <?php endif; ?>
		</div>
	<?php endif;
}

/**
 * txt_social Cta
*/
function txt_social($data){
	$texte_reseaux_sociaux = $data['texte_reseaux_sociaux'];
	$texte_reseaux_sociaux = $data['texte_reseaux_sociaux'];
	if( ( isset($texte_reseaux_sociaux) && !empty($texte_reseaux_sociaux) ) || ( have_rows('liste_de_rs','options') )): ?>
		<div class="cell medium-6 large-4 <?= $data['box_type'].'_cta'; ?> cta-box" data-aos="fade-up">
			<?php if( isset($texte_reseaux_sociaux) && !empty($texte_reseaux_sociaux) ): ?>
				<div class="edora-ctabox-title">
					<h5><?= $texte_reseaux_sociaux; ?></h5>
				</div>
			<?php endif;
			if(have_rows('liste_de_rs','options')){ ?> 
				<div class="edora-ctabox-social-list">
					<?php while(have_rows('liste_de_rs','options')){ the_row();
						$slogo = get_sub_field('pictogramme');
						$slien = get_sub_field('lien');	
						if( isset($slogo) && !empty($slogo) &&  isset($slien) && !empty($slien) ){
					?>
						<div class="edora-social-item">
							<a href="<?= $slien; ?>" target="_blank">
								<img src="<?= $slogo; ?>" alt="<?= basename($slogo); ?>">
							</a>
						</div>
					<?php } 
					} ?>
				</div>
			<?php } ?>
		</div>
	<?php endif;
}

/**
 * 
 **/ 

 function etiquette_terms($type_term_id){
	$etiquette_term_ids = [];

	$args = [
		'post_type'      => 'news',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'tax_query'      => [
			[
				'taxonomy' => 'types_de_news',
				'field'    => 'term_id',
				'terms'    => $type_term_id,
			],
		],
	];

	$post_ids = get_posts($args);

	if (!empty($post_ids)) {
		foreach ($post_ids as $post_id) {
			$terms = wp_get_post_terms($post_id, 'etiquette', ['fields' => 'ids']);
			if (!is_wp_error($terms)) {
				$etiquette_term_ids = array_merge($etiquette_term_ids, $terms);
			}
		}
	}

	// Remove duplicates
	$etiquette_term_ids = array_values(array_unique($etiquette_term_ids));
	return $etiquette_term_ids;
 }