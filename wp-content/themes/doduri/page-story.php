<?php
/**
 * Template Name: 병원이야기 (community-story)
 * 슬러그 'story' 페이지에 적용.
 *
 * CPT `doduri_story` 글의 카드 그리드 — 화면은 template-parts/card-list.php 공용.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

set_query_var(
	'doduri_card_args',
	array(
		'post_type' => 'doduri_story',
		'page_slug' => 'story',
	)
);
get_template_part( 'template-parts/card-list' );

get_footer();
