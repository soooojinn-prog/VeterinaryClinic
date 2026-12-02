<?php
/**
 * 월간도두리 상세 페이지 — 화면은 template-parts/card-single.php 공용.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

set_query_var( 'doduri_card_args', array( 'page_slug' => 'monthly' ) );

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/card-single' );
endwhile;

get_footer();
