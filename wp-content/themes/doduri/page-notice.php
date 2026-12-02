<?php
/**
 * Template Name: 공지사항 (community-notice)
 * 슬러그 'notice' 페이지에 적용.
 *
 * 본문에 KBoard 공지사항 숏코드를 입력해 사용. — [kboard id="X"]
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

doduri_render_sub_header(
	'notice',
	doduri_option( 'sub_community_bg', DODURI_THEME_URI . '/assets/images/facility/facility4.png' )
);
?>

<main>
	<section class="section">
		<div class="container">
			<div class="section-header">
				<p class="section-tag"><?php echo esc_html( doduri_page_label( 'notice' ) ); ?></p>
			</div>
			<div class="board-wrap">
				<?php
				if ( have_posts() ) :
					while ( have_posts() ) :
						the_post();
						echo do_shortcode( get_the_content() );
					endwhile;
				else :
					echo '<p class="board-empty">' . esc_html__( '공지사항을 준비 중입니다.', 'doduri' ) . '</p>';
				endif;
				?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
