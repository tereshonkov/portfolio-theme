<?php
/**
 * Server-side render for dmytro-portfolio/services-carousel.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block default content (unused, dynamic block).
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section_label = $attributes['sectionLabel'] ?? '';
$heading       = $attributes['heading'] ?? '';
$intro         = $attributes['intro'] ?? '';
$services      = $attributes['services'] ?? array();

// Иконки-плейсхолдеры (юникод-символы, как в оригинальном дизайне) по slug.
$icon_map = array(
	'square'   => '&#9633;',
	'diamond'  => '&#9671;',
	'triangle' => '&#9651;',
	'circle'   => '&#9678;',
);

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'dmytro-services-carousel' ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>

	<div class="dmytro-services-carousel__head">

		<div class="dmytro-services-carousel__heading-group">
			<div class="dmytro-services-carousel__label-row">
				<span class="dmytro-services-carousel__rule" aria-hidden="true"></span>
				<span class="dmytro-services-carousel__label"><?php echo esc_html( $section_label ); ?></span>
			</div>
			<h2 class="dmytro-services-carousel__heading"><?php echo wp_kses_post( nl2br( esc_html( $heading ) ) ); ?></h2>
		</div>

		<div class="dmytro-services-carousel__intro-group">
			<p class="dmytro-services-carousel__intro"><?php echo esc_html( $intro ); ?></p>
			<div class="dmytro-services-carousel__nav">
				<button type="button" class="dmytro-services-carousel__arrow dmytro-services-carousel__arrow--prev" aria-label="<?php esc_attr_e( 'Previous service', 'dmytri-portfolio' ); ?>">&larr;</button>
				<button type="button" class="dmytro-services-carousel__arrow dmytro-services-carousel__arrow--next" aria-label="<?php esc_attr_e( 'Next service', 'dmytri-portfolio' ); ?>">&rarr;</button>
			</div>
		</div>

	</div>

	<div class="dmytro-services-carousel__track" data-carousel-track>
		<?php foreach ( $services as $service ) : ?>
			<article class="dmytro-services-carousel__card dmytro-card">
				<div class="dmytro-services-carousel__card-top">
					<span class="dmytro-services-carousel__icon" aria-hidden="true"><?php echo $icon_map[ $service['icon'] ] ?? '&#9633;'; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span class="dmytro-services-carousel__index">/ <?php echo esc_html( $service['index'] ); ?></span>
				</div>
				<h3 class="dmytro-services-carousel__card-title"><?php echo esc_html( $service['title'] ); ?></h3>
				<p class="dmytro-services-carousel__card-desc"><?php echo esc_html( $service['description'] ); ?></p>
				<div class="dmytro-services-carousel__card-tags"><?php echo esc_html( $service['tags'] ); ?></div>
				<a href="#contact" class="dmytro-services-carousel__card-link">
					<?php esc_html_e( 'Learn more', 'dmytri-portfolio' ); ?> <span aria-hidden="true">&rarr;</span>
				</a>
			</article>
		<?php endforeach; ?>
	</div>

</section>