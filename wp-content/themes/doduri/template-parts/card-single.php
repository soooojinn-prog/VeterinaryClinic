<?php
/**
 * 카드형 게시판 상세 (병원이야기 / 월간도두리 공용).
 *
 * set_query_var( 'doduri_card_args', array( 'page_slug' => ... ) ) 후 메인 루프 안에서 호출.
 * 제목 → (선택)본문 → 대표 이미지(외부 블로그 URL 연결) → "블로그에서 전체 보기" 버튼
 * + 하단 글 내비게이션(좌: 다음 글 / 우: 이전 글 / 가운데: 목록으로). 같은 게시판 글끼리만 이동.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$card_args = get_query_var( 'doduri_card_args', array() );
$page_slug = $card_args['page_slug'];
$label     = doduri_page_label( $page_slug );

$external = get_post_meta( get_the_ID(), '_story_external_url', true );
$has_link = ! empty( $external );

doduri_render_sub_header(
	$page_slug,
	doduri_option( 'sub_community_bg', DODURI_THEME_URI . '/assets/images/facility/facility4.png' ),
	array( 'label' => get_the_title() )
);

$thumb     = get_the_post_thumbnail( get_the_ID(), 'large', array( 'class' => 'story-single-img' ) );
// 목록 순서 기준 — 왼쪽 "다음 글" = 목록에서 앞(위) 글, 오른쪽 "이전 글" = 목록에서 뒤(아래) 글.
$next_post = doduri_card_adjacent( get_the_ID(), 'prev' );
$prev_post = doduri_card_adjacent( get_the_ID(), 'next' );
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

			<nav class="story-nav" aria-label="<?php echo esc_attr( sprintf( '%s 글 내비게이션', $label ) ); ?>">
				<div class="story-nav-item story-nav-next">
					<?php if ( $next_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">
							<span class="story-nav-label"><i class="fas fa-chevron-left" aria-hidden="true"></i> <?php esc_html_e( '다음 글', 'doduri' ); ?></span>
							<span class="story-nav-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
						</a>
					<?php endif; ?>
				</div>
				<div class="story-nav-list">
					<a href="<?php echo esc_url( doduri_page_url( $page_slug ) ); ?>" class="btn story-nav-list-btn">
						<i class="fas fa-th-large" aria-hidden="true"></i>
						<?php echo esc_html( sprintf( '%s 목록으로', $label ) ); ?>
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
