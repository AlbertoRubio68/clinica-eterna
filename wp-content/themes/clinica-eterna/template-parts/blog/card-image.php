<?php
/**
 * Imagen enlazada de una tarjeta de Blog.
 *
 * @package ClinicaEterna
 */

$post_id = (int) $args['post_id'];
$image_post_id = $post_id;
$asset         = get_post_meta( $post_id, '_ce_blog_card_asset', true );
$image         = '';

if ( ! $asset && ! has_post_thumbnail( $post_id ) ) {
	$original = clinica_eterna_get_default_language_post( get_post( $post_id ) );
	if ( $original instanceof WP_Post && $original->ID !== $post_id && 'publish' === $original->post_status ) {
		$image_post_id = $original->ID;
		$asset         = get_post_meta( $image_post_id, '_ce_blog_card_asset', true );
	}
}

if ( $asset && ! has_post_thumbnail( $image_post_id ) ) {
	$image = clinica_eterna_get_theme_image( 'assets/images/figma-v4/blog/' . sanitize_file_name( $asset ) . '.webp' );
}
?>
<a class="<?php echo esc_attr( $args['class'] ); ?>" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $post_id ) ); ?>">
	<?php echo $image ? $image : clinica_eterna_get_post_image( $image_post_id, 'clinica-eterna-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</a>

