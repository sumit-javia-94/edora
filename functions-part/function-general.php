<?php 
// Disable gutenberg editor
add_filter("use_block_editor_for_post_type", "disable_gutenberg_editor");
function disable_gutenberg_editor()
{
	return false;
}

/**
 * Add Theme acf option page
 */
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(
		array(
			'page_title' => 'Theme General Settings',
			'menu_title' => 'Theme Settings',
			'menu_slug' => 'theme-general-settings',
			'capability' => 'edit_posts',
			'redirect' => false,
			'position' => 10
		)
	);
}

/* SVG Mimes */
function addFileTypesToUploads($file_types) {
    // New allowed mime types.
    $new_filetypes = array(
        'svg'  => 'image/svg+xml',
        'svgz' => 'image/svg+xml',
        'json' => 'text/plain',
        'doc'  => 'application/msword',
    );

    // Merge the existing and new mime types
    $file_types = array_merge($file_types, $new_filetypes);

    // Optional: Remove a mime type
    unset($file_types['exe']);

    return $file_types;
}
add_filter('upload_mimes', 'addFileTypesToUploads');

/* JSON file allowed code */
add_filter(
	'upload_mimes',
	function( $types ) {
		return array_merge( $types, [ 'json' => 'text/plain' ] );
	}
);

// Added notranslate class for disable translate functionality of browser
function add_custom_admin_body_class( $classes ) {
    $classes .= ' notranslate'; // Add your custom class here
    return $classes;
}
add_filter( 'admin_body_class', 'add_custom_admin_body_class' );

/**
 * url to svg
*/
function display_svg_from_url($svg_url) {
    // Make the HTTP request to fetch the SVG
    $response = wp_remote_get($svg_url);

    // Check for errors
    if (is_wp_error($response)) {
        return 'Unable to retrieve SVG content: ' . $response->get_error_message();
    }

    // Get the body content of the response
    $svg_content = wp_remote_retrieve_body($response);

    // Output the SVG content if it was retrieved successfully
    if (!empty($svg_content)) {
        return $svg_content;
    }
}

// Filter function for prevent wp resize for big size image
add_filter( 'big_image_size_threshold', '__return_false' );

function is_tablet() {
    return preg_match('/(ipad|tablet|playbook|silk)/i', $_SERVER['HTTP_USER_AGENT']);
}

function disable_acf_filtering_for_wysiwyg($value, $post_id, $field) {
    // Only target specific fields by name or key
    if ($field['type'] === 'wysiwyg') {
        return $value; // Skip filtering
    }
    return wp_kses_post($value); // Default behavior
}
add_filter('acf/format_value/type=wysiwyg', 'disable_acf_filtering_for_wysiwyg', 10, 3);

add_action('init', 'general_function');

function general_function(){
    define('theme_path', get_template_directory_uri());
}

add_action('wp_head', 'custom_meta_tag');
function custom_meta_tag() {
  $html='';
  global $post;
    if( isset($post) && !empty($post) ){
        if( is_single() && get_post_type(get_the_ID())=='news' ){
            $image = get_field('image_principale',$post->ID);
            if ($image) {
                $html.='<meta property="og:image" content="'.$image['url'].'" />';
            }
        }
        echo $html;
    }
}
