<?php
/**
 * 메인 페이지 — 커뮤니티 최신 글 3칸 (병원이야기 / 공지사항 / 월간도두리, 각 1건).
 *
 * - 병원이야기, 월간도두리: CPT 최신 글.
 * - 공지사항: KBoard '도두리 공지사항'(또는 '공지사항') 게시판 최신 글.
 *   KBoard 가 없으면 일반 WP 게시글(category 'notice') fallback.
 * 칸 이름은 각 페이지 제목(관리자 화면)을 따른다.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 본문 HTML 의 첫 번째 <img> src. 없으면 빈 문자열.
 */
$doduri_first_img = function ( $html ) {
	if ( $html && preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $m ) ) {
		return $m[1];
	}
	return '';
};

/**
 * 대표 이미지 정보 → array( url, portrait ). 대표 이미지가 없으면 본문 첫 이미지.
 */
$doduri_post_image = function ( $post_id ) use ( $doduri_first_img ) {
	$thumb_id = get_post_thumbnail_id( $post_id );
	if ( $thumb_id ) {
		$meta = wp_get_attachment_metadata( $thumb_id );
		return array(
			'url'      => wp_get_attachment_image_url( $thumb_id, 'medium_large' ),
			'portrait' => ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && $meta['height'] > $meta['width'],
		);
	}
	return array(
		'url'      => $doduri_first_img( get_post_field( 'post_content', $post_id ) ),
		'portrait' => false,
	);
};

/**
 * CPT 최신 글 1건 → array( title, url, date, image ) 또는 null.
 */
$doduri_latest_cpt = function ( $post_type ) use ( $doduri_post_image ) {
	$q = new WP_Query(
		array(
			'post_type'      => $post_type,
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'orderby'        => doduri_card_orderby(), // 목록 첫 번째 글과 동일
			'no_found_rows'  => true,
		)
	);
	$item = null;
	if ( $q->have_posts() ) {
		$q->the_post();
		$item = array(
			'title' => get_the_title(),
			'url'   => get_permalink(),
			'date'  => get_the_date( 'Y.m.d' ),
			'image' => $doduri_post_image( get_the_ID() ),
		);
	}
	wp_reset_postdata();
	return $item;
};

/**
 * 공지사항 최신 글 1건 → array( title, url, date ) 또는 null.
 */
$doduri_latest_notice = function () use ( $doduri_first_img, $doduri_post_image ) {
	if ( class_exists( 'KBContent' ) ) {
		global $wpdb;
		$boards_table  = $wpdb->prefix . 'kboard_board_setting';
		$content_table = $wpdb->prefix . 'kboard_board_content';

		$board_id = 0;
		foreach ( array( '도두리 공지사항', '공지사항' ) as $candidate ) {
			$board_id = (int) $wpdb->get_var(
				$wpdb->prepare( "SELECT uid FROM {$boards_table} WHERE board_name = %s LIMIT 1", $candidate )
			);
			if ( $board_id > 0 ) {
				break;
			}
		}

		if ( $board_id > 0 ) {
			$row = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT * FROM {$content_table} WHERE board_id = %d AND status = '' ORDER BY uid DESC LIMIT 1",
					$board_id
				)
			);
			if ( $row ) {
				$date = '';
				if ( ! empty( $row->date ) && strlen( $row->date ) >= 8 ) {
					$date = substr( $row->date, 0, 4 ) . '.' . substr( $row->date, 4, 2 ) . '.' . substr( $row->date, 6, 2 );
				}
				// 이미지: KBoard 썸네일 → 본문 첫 이미지
				$image_url = '';
				if ( ! empty( $row->thumbnail_file ) ) {
					$image_url = site_url( '/' . ltrim( $row->thumbnail_file, '/' ) );
				} elseif ( ! empty( $row->content ) ) {
					$image_url = $doduri_first_img( $row->content );
				}
				return array(
					'title' => $row->title,
					'url'   => add_query_arg(
						array(
							'mod' => 'document',
							'uid' => (int) $row->uid,
						),
						doduri_page_url( 'notice' )
					),
					'date'  => $date,
					'image' => array(
						'url'      => $image_url,
						'portrait' => false,
					),
				);
			}
		}
	}

	// Fallback — 일반 Post 중 카테고리 'notice'
	$q = new WP_Query(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 1,
			'category_name'  => 'notice',
			'no_found_rows'  => true,
		)
	);
	$item = null;
	if ( $q->have_posts() ) {
		$q->the_post();
		$item = array(
			'title' => get_the_title(),
			'url'   => get_permalink(),
			'date'  => get_the_date( 'Y.m.d' ),
			'image' => $doduri_post_image( get_the_ID() ),
		);
	}
	wp_reset_postdata();
	return $item;
};

$columns = array(
	array(
		'slug' => 'notice',
		'icon' => 'fas fa-bullhorn',
		'item' => $doduri_latest_notice(),
	),
	array(
		'slug' => 'story',
		'icon' => 'fas fa-paw',
		'item' => $doduri_latest_cpt( 'doduri_story' ),
	),
	array(
		'slug' => 'monthly',
		'icon' => 'far fa-calendar-alt',
		'item' => $doduri_latest_cpt( 'doduri_monthly' ),
	),
);
?>
<section class="home-latest section">
	<div class="container">
		<div class="section-header">
			<p class="section-tag"><?php echo esc_html( doduri_group_title( 'community' ) ); ?></p>
			<h2 class="section-title"><?php esc_html_e( '도두리 새소식', 'doduri' ); ?></h2>
		</div>

		<div class="home-latest-grid">
			<?php foreach ( $columns as $col ) : ?>
				<?php $label = doduri_page_label( $col['slug'] ); ?>
				<article class="home-latest-card">
					<header class="home-latest-head">
						<span class="home-latest-label"><i class="<?php echo esc_attr( $col['icon'] ); ?>" aria-hidden="true"></i> <?php echo esc_html( $label ); ?></span>
						<a href="<?php echo esc_url( doduri_page_url( $col['slug'] ) ); ?>" class="home-latest-more" aria-label="<?php echo esc_attr( sprintf( '%s 전체보기', $label ) ); ?>"><?php esc_html_e( '전체보기', 'doduri' ); ?> <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
					</header>
					<?php if ( $col['item'] ) : ?>
						<a href="<?php echo esc_url( $col['item']['url'] ); ?>" class="home-latest-post">
							<span class="home-latest-media">
								<?php if ( ! empty( $col['item']['image']['url'] ) ) : ?>
									<img src="<?php echo esc_url( $col['item']['image']['url'] ); ?>" alt="" loading="lazy" class="<?php echo $col['item']['image']['portrait'] ? 'is-portrait' : ''; ?>" />
								<?php else : ?>
									<span class="home-latest-placeholder"><i class="<?php echo esc_attr( $col['icon'] ); ?>" aria-hidden="true"></i></span>
								<?php endif; ?>
							</span>
							<span class="home-latest-title"><?php echo esc_html( $col['item']['title'] ); ?></span>
							<?php if ( ! empty( $col['item']['date'] ) ) : ?>
								<span class="home-latest-date"><?php echo esc_html( $col['item']['date'] ); ?></span>
							<?php endif; ?>
						</a>
					<?php else : ?>
						<p class="home-latest-empty"><?php esc_html_e( '등록된 글이 아직 없습니다.', 'doduri' ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
