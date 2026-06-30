<?php
/**
 * Server-side render for dmytro-portfolio/project-filter.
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
$posts_to_show = $attributes['postsToShow'] ?? 12;

// Получаем все категории проектов для кнопок фильтра.
$categories = get_terms(
	array(
		'taxonomy'   => 'project_category',
		'hide_empty' => true,
	)
);

// Запрос проектов.
$projects_query = new WP_Query(
	array(
		'post_type'      => 'project',
		'posts_per_page' => $posts_to_show,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'dmytro-project-filter' ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput ?>>

	<div class="dmytro-project-filter__head">

		<div class="dmytro-project-filter__heading-group">
			<div class="dmytro-project-filter__label-row">
				<span class="dmytro-project-filter__rule" aria-hidden="true"></span>
				<span class="dmytro-project-filter__label"><?php echo esc_html( $section_label ); ?></span>
			</div>
			<h2 class="dmytro-project-filter__heading"><?php echo esc_html( $heading ); ?></h2>
		</div>

		<p class="dmytro-project-filter__intro"><?php echo esc_html( $intro ); ?></p>

	</div>

	<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
		<div class="dmytro-project-filter__filters" data-filter-buttons>
			<button type="button" class="dmytro-project-filter__filter-btn is-active" data-filter="all">
				<?php esc_html_e( 'All', 'dmytri-portfolio' ); ?>
			</button>
			<?php foreach ( $categories as $category ) : ?>
				<button type="button" class="dmytro-project-filter__filter-btn" data-filter="<?php echo esc_attr( $category->slug ); ?>">
					<?php echo esc_html( $category->name ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="dmytro-project-filter__grid" data-filter-grid>
		<?php if ( $projects_query->have_posts() ) : ?>
			<?php while ( $projects_query->have_posts() ) : $projects_query->the_post(); ?>
				<?php
				$project_categories = get_the_terms( get_the_ID(), 'project_category' );
				$category_slugs     = array();
				if ( $project_categories && ! is_wp_error( $project_categories ) ) {
					foreach ( $project_categories as $cat ) {
						$category_slugs[] = $cat->slug;
					}
				}
				$year  = get_post_meta( get_the_ID(), 'project_year', true );
				$stack = get_post_meta( get_the_ID(), 'project_stack', true );
				$url   = get_post_meta( get_the_ID(), 'project_url', true );
				?>
				<article class="dmytro-project-filter__card dmytro-card" data-categories="<?php echo esc_attr( implode( ' ', $category_slugs ) ); ?>">

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="dmytro-project-filter__card-image">
							<?php the_post_thumbnail( 'large' ); ?>
						</div>
					<?php endif; ?>

					<div class="dmytro-project-filter__card-body">
						<div class="dmytro-project-filter__card-top">
							<h3 class="dmytro-project-filter__card-title"><?php the_title(); ?></h3>
							<?php if ( $year ) : ?>
								<span class="dmytro-project-filter__card-year"><?php echo esc_html( $year ); ?></span>
							<?php endif; ?>
						</div>

						<?php if ( has_excerpt() ) : ?>
							<p class="dmytro-project-filter__card-desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>

						<?php if ( $stack ) : ?>
							<div class="dmytro-project-filter__card-tags"><?php echo esc_html( $stack ); ?></div>
						<?php endif; ?>

						<?php if ( $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>" class="dmytro-project-filter__card-link" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'Visit site', 'dmytri-portfolio' ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						<?php endif; ?>
					</div>

				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p class="dmytro-project-filter__empty"><?php esc_html_e( 'Projects coming soon.', 'dmytri-portfolio' ); ?></p>
		<?php endif; ?>
	</div>

</section>