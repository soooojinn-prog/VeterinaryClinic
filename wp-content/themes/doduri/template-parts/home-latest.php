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
 * CPT 최신 글 1건 → array( title, url, date ) 또는 null.
 */
$doduri_latest_cpt = function ( $post_type ) {
	$q = new WP_Query(
		array(
			'post_type'      => $post_type,
			'posts_per_page' => 1,
			'post_status'    => 'publish',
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
		);
	}
	wp_reset_postdata();
	return $item;
};

/**
 * 공지사항 최신 글 1건 → array( title, url, date ) 또는 null.
 */
$doduri_latest_notice = function () {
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
		);
	}
	wp_reset_postdata();
	return $item;
};

$columns = array(
	array(
		'slug' => 'story',
		'icon' => 'fas fa-paw',
		'item' => $doduri_latest_cpt( 'doduri_story' ),
	),
	array(
		'slug' => 'notice',
		'icon' => 'fas fa-bullhorn',
		'item' => $doduri_latest_notice(),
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
