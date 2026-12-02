<?php
/**
 * CPT — doduri_story (병원이야기) / doduri_monthly (월간도두리) 카드 게시글.
 *
 * 각 글은 제목 + 대표 이미지 + (선택)본문 + 외부 블로그 URL(meta `_story_external_url`) 보유.
 * page-story.php / page-monthly.php 에서 카드 그리드 출력(template-parts/card-list.php).
 * 카드 클릭 시 내부 상세 페이지(single-*.php → template-parts/card-single.php)로 이동.
 * 상세 페이지에서 대표 이미지/버튼 클릭 시 외부 블로그로 이동.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function doduri_register_cpt_story() {
	$labels = array(
		'name'               => __( '병원이야기', 'doduri' ),
		'singular_name'      => __( '병원이야기', 'doduri' ),
		'menu_name'          => __( '병원이야기', 'doduri' ),
		'add_new'            => __( '새 글 추가', 'doduri' ),
		'add_new_item'       => __( '새 병원이야기 글', 'doduri' ),
		'edit_item'          => __( '병원이야기 글 편집', 'doduri' ),
		'new_item'           => __( '새 병원이야기 글', 'doduri' ),
		'view_item'          => __( '병원이야기 글 보기', 'doduri' ),
		'search_items'       => __( '병원이야기 검색', 'doduri' ),
		'not_found'          => __( '글이 없습니다.', 'doduri' ),
		'not_found_in_trash' => __( '휴지통에 글이 없습니다.', 'doduri' ),
	);

	register_post_type(
		'doduri_story',
		array(
			'labels'              => $labels,
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-format-aside',
			'has_archive'         => false,
			'rewrite'             => array( 'slug' => 'story-view' ),
			'exclude_from_search' => true,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ), // page-attributes = 순서(menu_order)
			'show_in_rest'        => false,
		)
	);
}
add_action( 'init', 'doduri_register_cpt_story' );

function doduri_register_cpt_monthly() {
	$labels = array(
		'name'               => __( '월간도두리', 'doduri' ),
		'singular_name'      => __( '월간도두리', 'doduri' ),
		'menu_name'          => __( '월간도두리', 'doduri' ),
		'add_new'            => __( '새 글 추가', 'doduri' ),
		'add_new_item'       => __( '새 월간도두리 글', 'doduri' ),
		'edit_item'          => __( '월간도두리 글 편집', 'doduri' ),
		'new_item'           => __( '새 월간도두리 글', 'doduri' ),
		'view_item'          => __( '월간도두리 글 보기', 'doduri' ),
		'search_items'       => __( '월간도두리 검색', 'doduri' ),
		'not_found'          => __( '글이 없습니다.', 'doduri' ),
		'not_found_in_trash' => __( '휴지통에 글이 없습니다.', 'doduri' ),
	);

	register_post_type(
		'doduri_monthly',
		array(
			'labels'              => $labels,
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 6,
			'menu_icon'           => 'dashicons-calendar-alt',
			'has_archive'         => false,
			'rewrite'             => array( 'slug' => 'monthly-view' ),
			'exclude_from_search' => true,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ), // page-attributes = 순서(menu_order)
			'show_in_rest'        => false,
		)
	);
}
add_action( 'init', 'doduri_register_cpt_monthly' );

/**
 * 외부 URL 메타박스 — 대표 이미지 클릭 시 이동할 네이버 블로그(또는 외부) URL.
 */
function doduri_story_add_meta_box() {
	add_meta_box(
		'doduri_story_external_url',
		__( '외부 블로그 URL', 'doduri' ),
		'doduri_story_render_meta_box',
		array( 'doduri_story', 'doduri_monthly' ),
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'doduri_story_add_meta_box' );

function doduri_story_render_meta_box( $post ) {
	$value = get_post_meta( $post->ID, '_story_external_url', true );
	wp_nonce_field( 'doduri_story_meta', 'doduri_story_meta_nonce' );
	?>
	<p>
		<label for="doduri_story_external_url"><?php esc_html_e( '카드 클릭 시 이동할 URL', 'doduri' ); ?></label>
	</p>
	<input
		type="url"
		id="doduri_story_external_url"
		name="doduri_story_external_url"
		value="<?php echo esc_attr( $value ); ?>"
		placeholder="https://blog.naver.com/doduri_ah/..."
		style="width:100%;"
	/>
	<p class="description"><?php esc_html_e( '비워두면 카드는 클릭되지 않습니다.', 'doduri' ); ?></p>
	<?php
}

function doduri_story_save_meta( $post_id ) {
	if ( ! isset( $_POST['doduri_story_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['doduri_story_meta_nonce'] ) ), 'doduri_story_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['doduri_story_external_url'] ) ) {
		$url = esc_url_raw( wp_unslash( $_POST['doduri_story_external_url'] ) );
		if ( $url ) {
			update_post_meta( $post_id, '_story_external_url', $url );
		} else {
			delete_post_meta( $post_id, '_story_external_url' );
		}
	}
}
add_action( 'save_post_doduri_story', 'doduri_story_save_meta' );
add_action( 'save_post_doduri_monthly', 'doduri_story_save_meta' );

/**
 * 카드 게시판(병원이야기/월간도두리) 공통 정렬 — 순서(menu_order) 작은 순, 같으면 최신순.
 * 관리자에서 "순서" 값 또는 끌어다 놓기 정렬 플러그인으로 조정.
 * 순서를 건드리지 않은 글은 모두 0 이라 최신순과 동일.
 */
function doduri_card_orderby() {
	return array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	);
}

/**
 * 목록 순서 기준 앞/뒤 글.
 *
 * @param int    $post_id   현재 글 ID.
 * @param string $direction 'prev' = 목록에서 앞(위) 글, 'next' = 목록에서 뒤(아래) 글.
 * @return WP_Post|null
 */
function doduri_card_adjacent( $post_id, $direction ) {
	$ids = get_posts(
		array(
			'post_type'      => get_post_type( $post_id ),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => doduri_card_orderby(),
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	$i = array_search( (int) $post_id, array_map( 'intval', $ids ), true );
	if ( false === $i ) {
		return null;
	}
	$j = ( 'prev' === $direction ) ? $i - 1 : $i + 1;
	return isset( $ids[ $j ] ) ? get_post( $ids[ $j ] ) : null;
}
