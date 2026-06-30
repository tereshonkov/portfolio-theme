<?php

/**
 * Dmytro Portfolio — theme functions.
 *
 * @package Dmytro_Portfolio
 */

if (! defined('ABSPATH')) {
	exit; // Прямой доступ к файлу запрещён.
}

define('DMYTRO_THEME_VERSION', '0.2.0');
define('DMYTRO_THEME_DIR', get_template_directory());
define('DMYTRO_THEME_URI', get_template_directory_uri());

require_once DMYTRO_THEME_DIR . '/inc/cpt-project.php';

/**
 * Базовая настройка темы.
 */
function dmytro_theme_setup()
{
	// Поддержка title-tag (управление <title> через wp_head).
	add_theme_support('title-tag');

	// Поддержка featured image (для CPT 'project' и страниц).
	add_theme_support('post-thumbnails');

	// Подключаем переводы темы.
	load_theme_textdomain('dmytro-portfolio', DMYTRO_THEME_DIR . '/languages');
}
add_action('after_setup_theme', 'dmytro_theme_setup');

/**
 * Подключение стилей и скриптов темы.
 */
function dmytro_enqueue_assets()
{
	// Базовый CSS темы — hover/focus эффекты и всё, что не покрывает theme.json.
	wp_enqueue_style(
		'dmytro-theme-style',
		DMYTRO_THEME_URI . '/assets/css/theme.css',
		array(),
		DMYTRO_THEME_VERSION
	);
}
add_action('wp_enqueue_scripts', 'dmytro_enqueue_assets');

/*
 * Дальнейшие подключения (CPT, meta-поля, блоки) будем добавлять
 * по мере прохождения шагов — каждый своим require_once в inc/.
 */

/**
 * Регистрация кастомных блоков темы.
 */
function dmytro_register_blocks()
{
	register_block_type(DMYTRO_THEME_DIR . '/build/services-carousel');
	register_block_type(DMYTRO_THEME_DIR . '/build/project-filter');
}
add_action('init', 'dmytro_register_blocks');
