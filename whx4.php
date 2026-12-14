<?php
/**
 * Plugin Name:       WHx4 plugin (OOP)
 * Description:       A WordPress plugin for managing People, Places, and Events (Who/What/Where/When).
 * Dependencies:	  Requires WHx4-Core for core functionality
 * Requires Plugins:  whx4-core, advanced-custom-fields-pro
 * Version:           2.261214.2
 * Author:            atc
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       whx4
 *
 * @package           whx4
 */

declare(strict_types=1);

// Prevent direct access
if ( !defined( 'ABSPATH' ) ) exit;

// Make sure we don't expose any info if called directly
if ( !function_exists( 'add_action' ) ) {
	echo 'Hi there!  I\'m just a plugin, not much I can do when called directly.';
	exit;
}

define( 'WHX4_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Require Composer autoloader
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

use atc\WXC\Plugin;
use atc\WXC\App;

// WXC Add-on Modules: "WH" Primary Modules
use atc\WHx4\Modules\People\PeopleModule as People;
use atc\WHx4\Modules\Places\PlacesModule as Places;
use atc\WHx4\Modules\Events\EventsModule as Events;

// WXC Add-on Modules: Secondary Modules
use atc\WHx4\Modules\Media\MediaModule as Media;
use atc\WHx4\Modules\Snippets\SnippetsModule as Snippets;
use atc\WHx4\Modules\Projects\ProjectsModule as Projects;
use atc\WHx4\Modules\Logbook\LogbookModule as Logbook;

// Once plugins are loaded, boot everything up
add_action('wxc_pre_boot', function() {
    // Wait until WXC is loaded, but BEFORE it boots
    if (!class_exists(Plugin::class)) {
        return;
    }

    // Register the modules with WXC
    add_filter('wxc_register_modules', function(array $modules): array {
        $modules['people'] = People::class;
        $modules['places'] = Places::class;
        $modules['events'] = Events::class;
        $modules['media'] = Media::class;
        $modules['snippets'] = Snippets::class;
        $modules['projects'] = Projects::class;
        $modules['logbook'] = Logbook::class;
        return $modules;
    });
    
    // Register Field Keys
    add_filter('wxc_registered_field_keys', function() {
        if (!function_exists('acf_get_local_fields')) {
            return [];
        }

        $fields = acf_get_local_fields();
        $keys = [];

        foreach ($fields as $field) {
            if (isset($field['key'])) {
                $keys[] = $field['key'];
            }
        }

        return $keys;
    });
    
    // Register Assets
    add_filter('wxc_assets', static function (array $assets): array {
        // CSS
        $relCss = 'assets/css/whx4.css';
        $srcCss = plugins_url($relCss, __FILE__);
        $pathCss = plugin_dir_path(__FILE__) . $relCss;
    
        $assets['styles'][] = [
            'handle'   => 'whx4',
            'src'      => $srcCss,
            'path'     => $pathCss,
            'deps'     => [],
            'ver'      => 'auto',
            'media'    => 'all',
            'where'    => 'front',
            'autoload' => true,
        ];
    
        // JS
        /*$relJs = 'assets/js/whx4.js';
        $srcJs = plugins_url($relJs, __FILE__);
        $pathJs = plugin_dir_path(__FILE__) . $relJs;
    
        $assets['scripts'][] = [
            'handle'    => 'whx4',
            'src'       => $srcJs,
            'path'      => $pathJs,
            'deps'      => [],        // e.g., ['jquery']
            'ver'       => 'auto',
            'in_footer' => true,
            'where'     => 'front',
            'autoload'  => true,
        ];*/
    
        return $assets;
    });
    
    // Register Admin Pages
    /*if (is_admin()) {
        (new TagCleanupPageController())->addHooks();
    }*/
    
    require 'includes/taxonomies.php';
    
}, 15); // Priority < 20 to run before WHx4 boot()

// Init

/**
 * Temporarily exposes EM's post type(s) to WXC until the WHx4 events module is fully up and running.
 *
 * @param array $postTypes Active post type slugs already contributed.
 * @return array
 */
function whx4_contribute_active_post_types(array $postTypes): array
{
	if (class_exists('\EM_Event')) {
		//wxc_log("EM is active", null, 'events');
		return array_merge($postTypes, [
			'event',
		]);
	}
	return $postTypes;
}
add_filter('wxc_active_post_types', 'whx4_contribute_active_post_types');
	
/**
 * Surface date meta on event items rendered via WXC GenericRenderer.
 *
 * @param string   $meta  Default meta HTML (empty string).
 * @param \WP_Post $post  The event post being rendered.
 * @param array    $atts  Renderer/shortcode atts passed through.
 * @return string
 */
function whx4_event_item_meta(string $meta, \WP_Post $post, array $atts): string
{
    $info = "";
    // NB: atts are available for building in conditional display per context etc. Example atts:
    /*
    Array ( [post_type] => event [limit] => 6 [orderby] => event_start_date [order] => ASC [meta_key] => [meta_value] => [ids] => [slugs] => [category] => -open-doors, -nursery [taxonomy] => [tax_terms] => [has_image] => [scope] => yesterday [group_by] => [series] => [context] => general [display_format] => grid [class] => [aspect_ratio] => square [image_size] => [link] => 1 [link_target] => _blank [show_images] => [show_subtitles] => 1 [show_content] => false [expandable] => [text_length] => excerpt [preview_length] => 55 [prefer_short_title] => [cols] => 3 [spacing] => spaced [header] => [overlay] => [fields] => [headers] => )
    */
    if (class_exists('\EM_Event')) {
        $event_start_datetime = get_post_meta( $post->ID, '_event_start_local', true );
		$event_end_datetime = get_post_meta( $post->ID, '_event_end_local', true );
		$event_all_day = get_post_meta( $post->ID, '_event_all_day', true );
		if ( $event_start_datetime ) {
			if ( $event_all_day ) {
				if ( $event_end_datetime ) {
					$item_date_str = date_i18n( "F j", strtotime($event_start_datetime) );
				} else {
					$item_date_str = date_i18n( "l, F j, Y", strtotime($event_start_datetime) );
				}

			} else {
				$item_date_str = date_i18n( "l, F j, Y \@ g:i a", strtotime($event_start_datetime) );
			}
		}
		// Multi-day event? Then show the end date
		if ( $event_end_datetime && $event_all_day ) {
			$item_date_str .= "  to ".date_i18n( "F j, Y", strtotime($event_end_datetime) );
		}
		$item_date_str = str_replace(array('am','pm'),array('a.m.','p.m.'),$item_date_str); // STC >> TODO: generalize formatting options
		$info = $item_date_str;
    }

    //$parts = array_filter([$composer, $date]);

    //return $parts ? esc_html(implode(' — ', $parts)) : $meta;
    return $info;
}
add_filter('wxc_item_meta_event', 'whx4_event_item_meta', 10, 3);

// =============================================================================
// Global Wrapper Functions
// Thin delegators providing theme/plugin access to WXC internals.
// =============================================================================

/**
 * Get the display name for a post of the given CPT.
 *
 * @param string            $cpt  Post type slug (e.g. 'person').
 * @param string|array|null $args Arguments passed to the CPT's display-name resolver.
 * @return string|null Display name, or null if the CPT is unsupported or its module is inactive.
 */
function whx4_get_display_name( string $cpt, string|array|null $args = null ): ?string {
    $activeSlugs = App::ctx()->getSettingsManager()->getActiveModuleSlugs();

    if ( 'person' === $cpt && in_array( 'people', $activeSlugs, true ) ) {
        return \atc\WHx4\Modules\People\PostTypes\Person::getPersonDisplayName( $args );
    }

    return null;
}

/**
 * Get post thumbnail with fallback handling
 * See https://developer.wordpress.org/reference/functions/the_post_thumbnail/ >> the_post_thumbnail( string|int[] $size = 'post-thumbnail', string|array $attr = '' )
 *
 * @since 1.0.0
 * @param int|WP_Post|null $post Post ID or object. Default current post.
 * @param string           $size Image size. Default 'thumbnail'.
 * @param array            $args Optional arguments.
 * @return string|false Image HTML or false on failure.
 */
/**
 * Get post thumbnail with fallback handling.
 *
 * Delegates to MediaDisplay::renderPostImage() when the Media module is active.
 *
 * @since 1.0.0
 * @param  array $args  See MediaDisplay::renderPostImage() for supported args.
 * @return string|int|null  Image HTML, attachment ID, or null if unavailable.
 */
function whx4_post_image( array $args = [] ): string|int|null
{
    $activeSlugs = App::ctx()->getSettingsManager()->getActiveModuleSlugs();
    if ( ! in_array( 'media', $activeSlugs, true ) ) {
        return null;
    }

    return apply_filters(
        'whx4_post_image',
        atc\WHx4\Modules\Media\Utils\MediaDisplay::renderPostImage( $args ),
        $args
    );
}

// TMP
function get_author_img_id( int $postId ): string|int|null
{
    $activeSlugs = App::ctx()->getSettingsManager()->getActiveModuleSlugs();
    if ( ! in_array( 'media', $activeSlugs, true ) ) {
        return null;
    }
    
    return atc\WHx4\Modules\Media\Utils\MediaDisplay::getAuthorImgId( $postId );
}

/**
 * Find image data associated with a post.
 *
 * Returns an array with keys:
 *   imgID    int|null  Resolved attachment ID, or null if not found.
 *   imgType  string    'post_image' or 'attachment_image'.
 *   imgClass string    Additional CSS classes for the image wrapper.
 *   info     string    Debug output.
 *
 * Returns null if the Media module is inactive.
 *
 * @param  \WP_Post|int     $post     Post object or ID.
 * @param  string           $format   'singular' or 'excerpt'. Default 'excerpt'.
 * @param  string[]|string  $sources  Sources to check. Default ['featured_image','gallery'].
 * @return array{imgID:int|null,imgType:string,imgClass:string,info:string}|null
 */
function whx4_find_post_image(
    \WP_Post|int $post,
    string $format = 'excerpt',
    array|string $sources = ['featured_image', 'gallery']
): ?array {
    //
    $activeSlugs = App::ctx()->getSettingsManager()->getActiveModuleSlugs();
    if (!in_array('media', $activeSlugs, true)) {
        wxc_log("media module not active => abort", null, ['media']);
        return null;
    }
    
    wxc_log("media module is active => MediaDisplay::findPostImage", null, ['media', 'images']);
    return atc\WHx4\Modules\Media\Utils\MediaDisplay::findPostImage($post, $format, $sources);
}
