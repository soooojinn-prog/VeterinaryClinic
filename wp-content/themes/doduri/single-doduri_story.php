<?php
/**
 * 병원이야기 상세 페이지 — single-doduri_story.php
 *
 * CPT `doduri_story` 단일 글 뷰.
 * 제목 + 대표 이미지(외부 블로그 URL 연결) + (선택)본문 + "블로그에서 전체 보기" 버튼
 * + 하단 글 내비게이션(좌: 다음 글 / 우: 이전 글).
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$external = get_post_meta( get_the_ID(), '_story_external_url', true );
	$has_link = ! empty( $external );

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
				array(
					'label' => __( '병원이야기', 'doduri' ),
					'url'   => home_url( '/story/' ),
				),
				array( 'label' => get_the_title() ),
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

	$thumb     = get_the_post_thumbnail( get_the_ID(), 'large', array( 'class' => 'story-single-img' ) );
	$next_post = get_next_post();     // 다음 글 (더 최신).
	$prev_post = get_previous_post(); // 이전 글 (더 예전).
	?>

	<main>
		<section class="section">
			<div class="container container-narrow">
				<article class="story-single">
					<header class="story-single-header">
						<h1 class="story-single-title"><?php the_title(); ?></h1>
						<p class="story-single-date"><?php echo esc_html( get_the_date() ); ?></p>
					</header>

					<?php
					$content = get_the_content();
					if ( ! empty( trim( $content ) ) ) :
						?>
						<div class="story-single-content">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>

					<?php if ( $thumb ) : ?>
						<p class="story-single-guide"><?php esc_html_e( '자세한 내용은 블로그 글을 참조해주세요. 아래 이미지 클릭 시 블로그 포스팅으로 이동합니다.', 'doduri' ); ?></p>
						<div class="story-single-media">
							<?php if ( $has_link ) : ?>
								<a href="<?php echo esc_url( $external ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( '블로그에서 전체 보기', 'doduri' ); ?>">
									<?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php else : ?>
								<?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $has_link ) : ?>
						<div class="story-single-cta">
							<a href="<?php echo esc_url( $external ); ?>" class="btn btn-primary story-blog-btn" target="_blank" rel="noopener">
								<i class="fas fa-external-link-alt" aria-hidden="true"></i>
								<?php esc_html_e( '블로그에서 전체 보기', 'doduri' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</article>

				<nav class="story-nav" aria-label="<?php esc_attr_e( '병원이야기 글 내비게이션', 'doduri' ); ?>">
					<div class="story-nav-item story-nav-next">
						<?php if ( $next_post ) : ?>
							<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">
								<span class="story-nav-label"><i class="fas fa-chevron-left" aria-hidden="true"></i> <?php esc_html_e( '다음 글', 'doduri' ); ?></span>
								<span class="story-nav-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
							</a>
						<?php endif; ?>
					</div>
					<div class="story-nav-list">
						<a href="<?php echo esc_url( home_url( '/story/' ) ); ?>" class="btn story-nav-list-btn">
							<i class="fas fa-th-large" aria-hidden="true"></i>
							<?php esc_html_e( '병원이야기 목록으로', 'doduri' ); ?>
						</a>
					</div>
					<div class="story-nav-item story-nav-prev">
						<?php if ( $prev_post ) : ?>
							<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>">
								<span class="story-nav-label"><?php esc_html_e( '이전 글', 'doduri' ); ?> <i class="fas fa-chevron-right" aria-hidden="true"></i></span>
								<span class="story-nav-title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
							</a>
						<?php endif; ?>
					</div>
				</nav>
			</div>
		</section>
	</main>

	<?php
endwhile;

get_footer();
