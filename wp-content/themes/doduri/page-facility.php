<?php
/**
 * Template Name: 시설소개 (about-facility)
 * 슬러그 'facility' 페이지에 적용.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

doduri_render_sub_header(
	'facility'
);

// 시설 사진 — 외모 > 사용자 정의하기 > 이미지 (비우면 기본 main1~4.png). inc/images.php
$images = doduri_facility_images();
$total = count( $images );
?>

<main>
	<section class="section facility-section">
		<div class="container">
			<div class="section-header">
				<p class="section-tag"><?php echo esc_html( doduri_page_label( 'facility' ) ); ?></p>
			</div>

			<div class="facility-slider">

				<div class="facility-slider-main">
					<button class="slider-btn slider-prev" aria-label="<?php esc_attr_e( '이전 이미지', 'doduri' ); ?>">
						<i class="fas fa-chevron-left"></i>
					</button>

					<div class="slider-track">
						<?php foreach ( $images as $idx => $img ) :
							$active = ( $idx === 0 ) ? ' active' : ''; ?>
							<div class="slider-slide<?php echo esc_attr( $active ); ?>">
								<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>"<?php echo $img['portrait'] ? ' class="is-portrait"' : ''; ?> />
							</div>
						<?php endforeach; ?>
					</div>

					<button class="slider-btn slider-next" aria-label="<?php esc_attr_e( '다음 이미지', 'doduri' ); ?>">
						<i class="fas fa-chevron-right"></i>
					</button>

					<div class="slider-counter">
						<span class="slider-current">1</span> / <span class="slider-total"><?php echo esc_html( $total ); ?></span>
					</div>
				</div>

				<div class="facility-thumbs">
					<?php foreach ( $images as $idx => $img ) :
						$active = ( $idx === 0 ) ? ' active' : ''; ?>
						<div class="facility-thumb<?php echo esc_attr( $active ); ?>" data-index="<?php echo esc_attr( $idx ); ?>">
							<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php printf( esc_attr__( '시설 썸네일 %d', 'doduri' ), $idx + 1 ); ?>" />
						</div>
					<?php endforeach; ?>
				</div>

			</div>
		</div>
	</section>
</main>

<!-- 라이트박스 -->
<div id="facilityLightbox" class="facility-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( '시설 이미지 확대', 'doduri' ); ?>">
	<button class="lightbox-close" aria-label="<?php esc_attr_e( '닫기', 'doduri' ); ?>"><i class="fas fa-times"></i></button>
	<button class="lightbox-prev"  aria-label="<?php esc_attr_e( '이전', 'doduri' ); ?>"><i class="fas fa-chevron-left"></i></button>
	<div class="lightbox-img-wrap">
		<img id="lightboxImg" src="" alt="" />
	</div>
	<button class="lightbox-next"  aria-label="<?php esc_attr_e( '다음', 'doduri' ); ?>"><i class="fas fa-chevron-right"></i></button>
	<div class="lightbox-counter">
		<span id="lightboxCurrent">1</span> / <span id="lightboxTotal"><?php echo esc_html( $total ); ?></span>
	</div>
</div>

<?php get_footer(); ?>
