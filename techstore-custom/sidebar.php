<?php
/**
 * Sidebar template (fallback for templates that call get_sidebar()).
 *
 * @package TechStore_Custom
 */

defined( 'ABSPATH' ) || exit;

$sidebar = is_singular( 'post' ) || is_page() ? 'sidebar-blog' : 'sidebar-shop';

if ( ! is_active_sidebar( $sidebar ) ) {
	return;
}
?>
<aside class="ts-sidebar" role="complementary">
	<?php dynamic_sidebar( $sidebar ); ?>
</aside>
