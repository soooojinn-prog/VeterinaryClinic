<?php
/**
 * Template Name: 병원이야기 (community-story)
 * 슬러그 'story' 페이지에 적용.
 *
 * CPT `doduri_story` 글의 카드 그리드 (12개/페이지, 페이지네이션).
 * 카드 = 대표 이미지 + 제목, 클릭 시 내부 상세 페이지(single-doduri_story.php)로 이동.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

set_query_var(
	'doduri_sub_args',
	array(
		'bg'         => doduri_option( 'sub_community_bg', DODURI_THEME_URI . '/assets/images/facility/facility4.png' ),
		'title'      => __( '커뮤니티', 'doduri' ),
		'subtitle'   => __( '도두리동물병원의 일상과 소식', 'doduri' ),
		'crumbs'     => array(
			array(
				'label' => __( '커뮤니티', 'doduri' ),
				'url'   => home_url( '/story/' ),
			),
			array( 'label' => __( '병원이야기', 'doduri' ) ),
		),
		'tabs'       => array(
			array( 'key' => 'story',  'label' => __( '병원이야기', 'doduri' ), 'url' => home_url( '/story/' ) ),
			array( 'key' => 'notice', 'label' => __( '공지사항', 'doduri' ),   'url' => home_url( '/notice/' ) ),
			array( 'key' => 'qna',    'label' => __( 'Q&A', 'doduri' ),         'url' => home_url( '/qna/' ) ),
		),
		'active_tab' => 'story',
	)
);
get_template_part( 'template-parts/sub-page-header' );

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$story_query = new WP_Query(
	array(
		'post_type'      => 'doduri_story',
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
				<p class="section-tag"><?php esc_html_e( '병원이야기', 'doduri' ); ?></p>
			</div>

			<?php if ( $story_query->have_posts() ) : ?>
				<div class="story-grid">
					<?php
					while ( $story_query->have_posts() ) :
						$story_query->the_post();
						$thumb = get_the_post_thumbnail( get_the_ID(), 'large', array( 'class' => 'story-card-img' ) );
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

				<?php if ( $story_query->max_num_pages > 1 ) : ?>
					<nav class="story-pagination" aria-label="<?php esc_attr_e( '병원이야기 페이지', 'doduri' ); ?>">
						<?php
						$big = 999999999;
						echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							array(
								'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
								'format'    => '?paged=%#%',
								'current'   => $paged,
								'total'     => $story_query->max_num_pages,
								'mid_size'  => 1,
								'prev_text' => '<i class="fas fa-chevron-left"></i>',
								'next_text' => '<i class="fas fa-chevron-right"></i>',
							)
						);
						?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<p class="board-empty"><?php esc_html_e( '병원이야기를 준비 중입니다.', 'doduri' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
