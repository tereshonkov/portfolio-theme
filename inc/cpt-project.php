<?php

/**
 * Custom Post Type 'project' + taxonomy 'project_category' + meta-поля.
 *
 * @package Dmytro_Portfolio
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Регистрация CPT 'project'.
 */
function dmytro_register_project_cpt()
{
	$labels = array(
		'name'               => __('Projects', 'dmytri-portfolio'),
		'singular_name'      => __('Project', 'dmytri-portfolio'),
		'add_new'            => __('Add New', 'dmytri-portfolio'),
		'add_new_item'       => __('Add New Project', 'dmytri-portfolio'),
		'edit_item'          => __('Edit Project', 'dmytri-portfolio'),
		'new_item'           => __('New Project', 'dmytri-portfolio'),
		'view_item'          => __('View Project', 'dmytri-portfolio'),
		'search_items'       => __('Search Projects', 'dmytri-portfolio'),
		'not_found'          => __('No projects found', 'dmytri-portfolio'),
		'menu_name'          => __('Projects', 'dmytri-portfolio'),
	);

	$args = array(
		'labels'              => $labels,
		'public'              => true,
		'has_archive'         => true,
		'show_in_rest'        => true, // Обязательно для редактирования через блочный редактор.
		'menu_icon'           => 'dashicons-portfolio',
		'menu_position'       => 5,
		'supports'            => array('title', 'editor', 'excerpt', 'thumbnail'),
		'rewrite'             => array('slug' => 'projects'),
		'capability_type'     => 'post',
	);

	register_post_type('project', $args);
}
add_action('init', 'dmytro_register_project_cpt');

/**
 * Регистрация taxonomy 'project_category' (WordPress / Next.js / Backend).
 */
function dmytro_register_project_taxonomy()
{
	$labels = array(
		'name'          => __('Project Categories', 'dmytri-portfolio'),
		'singular_name' => __('Project Category', 'dmytri-portfolio'),
		'search_items'  => __('Search Categories', 'dmytri-portfolio'),
		'all_items'     => __('All Categories', 'dmytri-portfolio'),
		'edit_item'     => __('Edit Category', 'dmytri-portfolio'),
		'add_new_item'  => __('Add New Category', 'dmytri-portfolio'),
		'menu_name'     => __('Categories', 'dmytri-portfolio'),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array('slug' => 'project-category'),
	);

	register_taxonomy('project_category', array('project'), $args);
}
add_action('init', 'dmytro_register_project_taxonomy');

/**
 * Регистрация meta-полей: год проекта и ссылка на сайт.
 * Доступны через Block Bindings API / REST, редактируются через
 * кастомный UI прямо в блоке project-filter (InspectorControls в edit.js
 * самого блока, либо отдельная meta box — решим при необходимости).
 */
function dmytro_register_project_meta()
{
	register_post_meta(
		'project',
		'project_year',
		array(
			'type'         => 'string',
			'description'  => __('Year the project was completed', 'dmytri-portfolio'),
			'single'       => true,
			'show_in_rest' => true,
			'default'      => '',
		)
	);

	register_post_meta(
		'project',
		'project_url',
		array(
			'type'         => 'string',
			'description'  => __('Live URL of the project (optional)', 'dmytri-portfolio'),
			'single'       => true,
			'show_in_rest' => true,
			'default'      => '',
		)
	);

	register_post_meta(
		'project',
		'project_stack',
		array(
			'type'         => 'string',
			'description'  => __('Tech stack tags, e.g. "WordPress · Elementor · CRM"', 'dmytri-portfolio'),
			'single'       => true,
			'show_in_rest' => true,
			'default'      => '',
		)
	);
}
add_action('init', 'dmytro_register_project_meta');

/**
 * Создаём дефолтные термины категорий при первой активации темы,
 * чтобы не приходилось добавлять их руками через UI.
 */
function dmytro_seed_project_categories()
{
	$default_terms = array('WordPress', 'Next.js', 'Backend');

	foreach ($default_terms as $term_name) {
		if (! term_exists($term_name, 'project_category')) {
			wp_insert_term($term_name, 'project_category');
		}
	}
}
add_action('after_switch_theme', 'dmytro_seed_project_categories');

/**
 * Регистрация Meta Box для полей проекта (год, ссылка, стек).
 */
function dmytro_add_project_meta_box()
{
	add_meta_box(
		'dmytro_project_details',
		__('Project Details', 'dmytri-portfolio'),
		'dmytro_render_project_meta_box',
		'project',
		'side',
		'default'
	);
}
add_action('add_meta_boxes', 'dmytro_add_project_meta_box');

/**
 * Вывод полей внутри Meta Box.
 */
function dmytro_render_project_meta_box($post)
{
	wp_nonce_field('dmytro_save_project_meta', 'dmytro_project_meta_nonce');

	$year  = get_post_meta($post->ID, 'project_year', true);
	$url   = get_post_meta($post->ID, 'project_url', true);
	$stack = get_post_meta($post->ID, 'project_stack', true);
?>
	<p>
		<label for="dmytro_project_year"><strong><?php esc_html_e('Year', 'dmytri-portfolio'); ?></strong></label><br>
		<input type="text" id="dmytro_project_year" name="dmytro_project_year" value="<?php echo esc_attr($year); ?>" style="width:100%" placeholder="2026">
	</p>
	<p>
		<label for="dmytro_project_url"><strong><?php esc_html_e('Live URL', 'dmytri-portfolio'); ?></strong></label><br>
		<input type="url" id="dmytro_project_url" name="dmytro_project_url" value="<?php echo esc_attr($url); ?>" style="width:100%" placeholder="https://example.com">
	</p>
	<p>
		<label for="dmytro_project_stack"><strong><?php esc_html_e('Tech Stack', 'dmytri-portfolio'); ?></strong></label><br>
		<input type="text" id="dmytro_project_stack" name="dmytro_project_stack" value="<?php echo esc_attr($stack); ?>" style="width:100%" placeholder="WordPress · Elementor · CRM">
	</p>
<?php
}

/**
 * Сохранение значений Meta Box при сохранении записи.
 */
function dmytro_save_project_meta($post_id)
{
	// Проверка nonce — защита от подделки запроса (CSRF).
	if (! isset($_POST['dmytro_project_meta_nonce']) || ! wp_verify_nonce($_POST['dmytro_project_meta_nonce'], 'dmytro_save_project_meta')) {
		return;
	}

	// Пропускаем автосохранение.
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}

	// Проверка прав пользователя.
	if (! current_user_can('edit_post', $post_id)) {
		return;
	}

	if (isset($_POST['dmytro_project_year'])) {
		update_post_meta($post_id, 'project_year', sanitize_text_field($_POST['dmytro_project_year']));
	}

	if (isset($_POST['dmytro_project_url'])) {
		update_post_meta($post_id, 'project_url', sanitize_url($_POST['dmytro_project_url']));
	}

	if (isset($_POST['dmytro_project_stack'])) {
		update_post_meta($post_id, 'project_stack', sanitize_text_field($_POST['dmytro_project_stack']));
	}
}
add_action('save_post_project', 'dmytro_save_project_meta');
