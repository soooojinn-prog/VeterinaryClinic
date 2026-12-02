<?php
/**
 * 카드형 게시판 목록 (병원이야기 / 월간도두리 공용).
 *
 * set_query_var( 'doduri_card_args', array( 'post_type' => ..., 'page_slug' => ... ) ) 후 호출.
 * 카드 = 대표 이미지 + 제목, 12개/페이지, 번호 페이지네이션.
 * 카드 클릭 시 내부 상세 페이지(template-parts/card-single.php)로 이동.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$card_args = get_query_var( 'doduri_card_args', array() );
$post_type = $card_args['post_type'];
$page_slug = $card_args['page_slug'];
$label     = doduri_page_label( $page_slug );

doduri_render_sub_header(
	$page_slug,
	doduri_option( 'sub_community_bg', DODURI_THEME_URI . '/assets/images/facility/facility4.png' )
);

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$card_query = new WP_Query(
	array(
		'post_type'      => $post_type,
		'posts_per_page' => 12,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
		'paged'          => $paged,
	)
);
?>

<main>
	<section class="section">
		<div class="container">
			<div class="section-header">
				<p class="section-tag"><?php echo esc_html( $label ); ?></p>
			</div>

			<?php if ( $card_query->have_posts() ) : ?>
				<div class="story-grid">
					<?php
					while ( $card_query->have_posts() ) :
						$card_query->the_post();
						// 세로로 긴 이미지(높이 > 너비)는 상단 기준으로 잘리도록 클래스 추가.
						$thumb_meta  = wp_get_attachment_metadata( get_post_thumbnail_id() );
						$is_portrait = ! empty( $thumb_meta['width'] ) && ! empty( $thumb_meta['height'] ) && $thumb_meta['height'] > $thumb_meta['width'];
						$thumb_class = 'story-card-img' . ( $is_portrait ? ' is-portrait' : '' );
						$thumb       = get_the_post_thumbnail( get_the_ID(), 'large', array( 'class' => $thumb_class ) );
						?>
						<article class="story-card has-link">
							<a href="<?php the_permalink(); ?>" class="story-card-link" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
								<div class="story-card-media">
									<?php
									if ( $thumb ) {
										echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									} else {
										?>
										<div class="story-card-placeholder"><i class="fas fa-image"></i></div>
										<?php
									}
									?>
								</div>
								<h3 class="story-card-title"><?php the_title(); ?></h3>
							</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<?php if ( $card_query->max_num_pages > 1 ) : ?>
					<nav class="story-pagination" aria-label="<?php echo esc_attr( sprintf( '%s 페이지', $label ) ); ?>">
						<?php
						$big = 999999999;
						echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							array(
								'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
								'format'    => '?paged=%#%',
								'current'   => $paged,
								'total'     => $card_query->max_num_pages,
								'mid_size'  => 1,
								'prev_text' => '<i class="fas fa-chevron-left"></i>',
								'next_text' => '<i class="fas fa-chevron-right"></i>',
							)
						);
						?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<p class="board-empty"><?php echo esc_html( sprintf( '%s 글을 준비 중입니다.', $label ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
