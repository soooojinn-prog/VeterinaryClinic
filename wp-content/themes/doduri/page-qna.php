<?php
/**
 * Template Name: Q&A (community-qna)
 * 슬러그 'qna' 페이지에 적용.
 *
 * 페이지 본문(에디터)에 KBoard Q&A 숏코드를 입력해 사용. — [kboard id="X"]
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

doduri_render_sub_header(
	'qna',
	doduri_option( 'sub_community_bg', DODURI_THEME_URI . '/assets/images/facility/facility4.png' )
);
?>

<main>
	<section class="section">
		<div class="container">
			<div class="section-header">
				<p class="section-tag"><?php echo esc_html( doduri_page_label( 'qna' ) ); ?></p>
			</div>
			<div class="board-wrap">
				<?php
				if ( have_posts() ) :
					while ( have_posts() ) :
						the_post();
						echo do_shortcode( get_the_content() );
					endwhile;
				else :
					echo '<p class="board-empty">' . esc_html__( 'Q&A 게시판을 준비 중입니다.', 'doduri' ) . '</p>';
				endif;
				?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
