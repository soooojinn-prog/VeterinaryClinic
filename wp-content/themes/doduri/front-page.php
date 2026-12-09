<?php
/**
 * 프론트 페이지 (홈) — 정적 index.html 의 hero 영역을 PHP 로 이식.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// 히어로 영역 — ACF 옵션이 있으면 그것을, 없으면 정적 프로토타입의 기본값 사용
$hero_slides      = doduri_hero_slides();      // 사용자 정의하기 > 이미지 (비우면 기본 main1~4.jpg)
$hero_tag         = doduri_text( 'home_hero_tag' );
$hero_title_line1 = doduri_text( 'home_hero_title_line1' );
$hero_title_em    = doduri_text( 'home_hero_title_em' );
$hero_desc        = doduri_text( 'home_hero_desc' );
?>

<!-- ===== HERO ===== -->
<?php $hero_style = doduri_hero_style_attr(); // 사용자 정의하기 > 메인 문구 글꼴·색상 ?>
<section id="hero"<?php echo $hero_style ? ' style="' . esc_attr( $hero_style ) . '"' : ''; ?>>
	<div class="hero-slides">
		<?php foreach ( $hero_slides as $idx => $slide ) : ?>
			<div class="hero-slide hero-pos-<?php echo esc_attr( $slide['text_pos'] ); ?> hero-align-<?php echo esc_attr( $slide['align'] ); ?><?php echo 0 === $idx ? ' active' : ''; ?>" data-index="<?php echo (int) $idx; ?>" data-slot="<?php echo (int) $slide['slot']; ?>">
				<div class="hero-bg" style="background-image: url('<?php echo esc_url( $slide['url'] ); ?>'); background-position: <?php echo esc_attr( $slide['focus'] ); ?>"></div>
				<div class="hero-overlay"<?php echo $slide['dim'] ? ' style="background-color: rgba(0,0,0,' . esc_attr( $slide['dim'] / 100 ) . ')"' : ''; ?>></div>
				<div class="hero-content">
					<p class="hero-tag"><?php echo esc_html( $hero_tag ); ?></p>
					<h1>
						<?php echo esc_html( $hero_title_line1 ); ?><br>
						<em><?php echo esc_html( $hero_title_em ); ?></em>
					</h1>
					<p class="hero-desc"><?php echo nl2br( esc_html( $hero_desc ) ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( count( $hero_slides ) > 1 ) : ?>
		<button class="hero-prev" aria-label="<?php esc_attr_e( '이전 슬라이드', 'doduri' ); ?>"><i class="fas fa-chevron-left"></i></button>
		<button class="hero-next" aria-label="<?php esc_attr_e( '다음 슬라이드', 'doduri' ); ?>"><i class="fas fa-chevron-right"></i></button>
		<div class="hero-dots">
			<?php foreach ( $hero_slides as $idx => $slide ) : ?>
				<button type="button" class="dot<?php echo 0 === $idx ? ' active' : ''; ?>" data-index="<?php echo (int) $idx; ?>" aria-label="<?php printf( esc_attr__( '슬라이드 %d', 'doduri' ), (int) ( $idx + 1 ) ); ?>"></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="hero-scroll-hint">
		<span><?php esc_html_e( '스크롤', 'doduri' ); ?></span>
		<i class="fas fa-chevron-down"></i>
	</div>
</section>

<!-- ===== MAIN CONTENT ===== -->
<main>

	<!-- 진료과목 3개 클리닉 미니카드 -->
	<section class="home-clinics section">
		<div class="container">
			<div class="section-header">
				<p class="section-tag"><?php echo esc_html( doduri_group_title( 'service' ) ); ?></p>
				<h2 class="section-title"><?php echo esc_html( doduri_text( 'home_clinics_title' ) ); ?></h2>
			</div>
			<ul class="home-clinic-grid">
				<li>
					<i class="fas fa-stethoscope"></i>
					<h3><?php echo esc_html( doduri_text( 'home_clinic1_name' ) ); ?></h3>
					<p><?php echo esc_html( doduri_text( 'home_clinic1_desc' ) ); ?></p>
				</li>
				<li>
					<i class="fas fa-heartbeat"></i>
					<h3><?php echo esc_html( doduri_text( 'home_clinic2_name' ) ); ?></h3>
					<p><?php echo esc_html( doduri_text( 'home_clinic2_desc' ) ); ?></p>
				</li>
				<li>
					<i class="fas fa-user-md"></i>
					<h3><?php echo esc_html( doduri_text( 'home_clinic3_name' ) ); ?></h3>
					<p><?php echo esc_html( doduri_text( 'home_clinic3_desc' ) ); ?></p>
				</li>
			</ul>
			<div class="home-clinic-more">
				<a href="<?php echo esc_url( doduri_page_url( 'service-subject' ) ); ?>" class="btn btn-outline btn-sm"><?php echo esc_html( sprintf( '%s 자세히 보기', doduri_page_label( 'service-subject' ) ) ); ?></a>
			</div>
		</div>
	</section>

	<!-- 커뮤니티 최신 글 (병원이야기 / 공지사항 / 월간도두리) -->
	<?php get_template_part( 'template-parts/home-latest' ); ?>

	<!-- 진료시간 / 오시는길 요약 -->
	<?php
	$info_for_home  = doduri_site_info();
	$hours_open_h   = doduri_text( 'hours_open' );
	$hours_break_h  = doduri_text( 'hours_break' );
	$hours_closed_h = doduri_text( 'hours_closed_notice' );
	$kakao_url_h    = ! empty( $info_for_home['kakao'] ) ? $info_for_home['kakao'] : 'http://pf.kakao.com/_lwlTX';
	$naver_url_h    = doduri_option( 'naver_map_url', 'https://naver.me/5nhPYsQU' );
	$kakao_map_url_h = doduri_option( 'kakao_map_url', 'https://map.kakao.com/link/search/도두리동물병원' );
	?>
	<section class="home-summary section">
		<div class="container">
			<div class="section-header">
				<p class="section-tag"><?php echo esc_html( doduri_page_label( 'location' ) ); ?></p>
			</div>
			<div class="home-summary-grid">

				<div class="home-summary-card home-summary-location">
					<div class="home-summary-loc-info">
						<h3><i class="fas fa-map-marker-alt"></i> <?php esc_html_e( '오시는 길', 'doduri' ); ?></h3>
						<p class="home-summary-addr"><?php echo esc_html( $info_for_home['address'] ); ?></p>
						<p class="home-summary-tel"><a href="<?php echo esc_url( $info_for_home['phone_link'] ); ?>"><?php echo esc_html( $info_for_home['phone'] ); ?></a></p>
						<div class="home-summary-btns">
							<a href="<?php echo esc_url( $naver_url_h ); ?>" target="_blank" rel="noopener" class="map-btn naver"><?php esc_html_e( '네이버 지도', 'doduri' ); ?></a>
							<a href="<?php echo esc_url( $kakao_map_url_h ); ?>" target="_blank" rel="noopener" class="map-btn kakao"><?php esc_html_e( '카카오 지도', 'doduri' ); ?></a>
							<a href="<?php echo esc_url( $kakao_url_h ); ?>" target="_blank" rel="noopener" class="map-btn kakao-ch"><?php esc_html_e( '카톡 채널', 'doduri' ); ?></a>
						</div>
					</div>
					<div class="home-summary-map" id="home-naver-map" aria-label="<?php esc_attr_e( '병원 위치 지도', 'doduri' ); ?>"></div>
				</div>

				<div class="home-summary-card">
					<h3><i class="far fa-clock"></i> <?php esc_html_e( '진료시간', 'doduri' ); ?></h3>
					<dl>
						<dt><?php esc_html_e( '진료', 'doduri' ); ?></dt><dd><?php echo esc_html( $hours_open_h ); ?></dd>
						<dt><?php esc_html_e( '휴게', 'doduri' ); ?></dt><dd><?php echo esc_html( $hours_break_h ); ?></dd>
					</dl>
					<p class="home-summary-notice"><?php echo esc_html( $hours_closed_h ); ?></p>
				</div>

			</div>
		</div>
	</section>

	<script>
	(function () {
		function initHomeMap() {
			var el = document.getElementById('home-naver-map');
			if (!el || typeof naver === 'undefined' || !naver.maps || !naver.maps.Service) {
				return;
			}
			var query = <?php echo wp_json_encode( doduri_option( 'location_geocode_query', '인천 계양구 용종로 2' ) ); ?>;
			naver.maps.Service.geocode({ query: query }, function (status, response) {
				var lat = 37.5372, lng = 126.7222;
				if (status === naver.maps.Service.Status.OK && response.v2.addresses.length > 0) {
					lat = parseFloat(response.v2.addresses[0].y);
					lng = parseFloat(response.v2.addresses[0].x);
				}
				var position = new naver.maps.LatLng(lat, lng);
				// 작은 미리보기 지도 — 휠 확대는 끄고(페이지 스크롤 방해 방지) +/- 버튼으로 확대·축소
				var map = new naver.maps.Map(el, {
					center: position,
					zoom: 15,
					scrollWheel: false,
					zoomControl: true,
					zoomControlOptions: {
						style: naver.maps.ZoomControlStyle.SMALL,
						position: naver.maps.Position.TOP_RIGHT
					}
				});
				new naver.maps.Marker({ position: position, map: map });
			});
		}
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', initHomeMap);
		} else {
			initHomeMap();
		}
	})();
	</script>

</main>

<?php get_footer(); ?>
