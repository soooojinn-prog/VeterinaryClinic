<?php
/**
 * Template Name: 월간도두리 (community-monthly)
 * 슬러그 'monthly' 페이지에 적용.
 *
 * CPT `doduri_monthly` 글의 카드 그리드 — 화면은 template-parts/card-list.php 공용.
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
		'post_type' => 'doduri_monthly',
		'page_slug' => 'monthly',
	)
);
get_template_part( 'template-parts/card-list' );

get_footer();
