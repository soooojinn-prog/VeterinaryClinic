<?php
/**
 * 1회성 데이터 이전 + 옛 주소 이동.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Q&A 페이지 → 월간도두리 페이지 전환 (1회만 실행).
 *  - 슬러그 qna 페이지가 있고 monthly 페이지가 없으면: 주소 monthly, 제목 월간도두리, 템플릿 기본값으로 변경.
 *    (기존 본문의 KBoard 숏코드는 화면에 쓰이지 않으므로 본문은 건드리지 않음)
 *  - 둘 다 없으면 monthly 페이지를 새로 만든다.
 *  - 새 게시글 주소(monthly-view/...)가 동작하도록 고유주소 규칙 갱신.
 */
function doduri_migrate_qna_to_monthly() {
	if ( get_option( 'doduri_migrated_monthly' ) ) {
		return;
	}
	// 배포 중 파일이 일부만 올라간 상태면 다음 요청에서 다시 시도.
	if ( ! post_type_exists( 'doduri_monthly' ) || ! file_exists( DODURI_THEME_DIR . '/page-monthly.php' ) ) {
		return;
	}

	$monthly = get_page_by_path( 'monthly' );
	if ( ! $monthly ) {
		$qna = get_page_by_path( 'qna' );
		if ( $qna ) {
			wp_update_post(
				array(
					'ID'         => $qna->ID,
					'post_name'  => 'monthly',
					'post_title' => '월간도두리',
				)
			);
			if ( 'page-qna.php' === get_post_meta( $qna->ID, '_wp_page_template', true ) ) {
				update_post_meta( $qna->ID, '_wp_page_template', 'default' );
			}
		} else {
			wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_name'   => 'monthly',
					'post_title'  => '월간도두리',
				)
			);
		}
	}

	flush_rewrite_rules( false );
	update_option( 'doduri_migrated_monthly', 1 );
}
add_action( 'init', 'doduri_migrate_qna_to_monthly', 99 );

/**
 * 옛 Q&A 주소(/qna/) → 월간도두리(/monthly/) 로 영구 이동.
 */
function doduri_redirect_old_qna() {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	if ( 'qna' === $path ) {
		wp_safe_redirect( doduri_page_url( 'monthly' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'doduri_redirect_old_qna', 1 );

/**
 * 서버에 남은 저화질 기본 이미지(main1~4.png) 삭제 — 배포(mirror)는 파일을 지우지 않으므로 1회 정리.
 * 모두 지워지면 옵션을 남겨 다시 실행하지 않는다.
 */
function doduri_cleanup_old_main_png() {
	if ( get_option( 'doduri_cleanup_main_png' ) ) {
		return;
	}
	$left = 0;
	for ( $i = 1; $i <= 4; $i++ ) {
		$file = DODURI_THEME_DIR . '/assets/images/main/main' . $i . '.png';
		if ( file_exists( $file ) && ! @unlink( $file ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
			$left++;
		}
	}
	if ( 0 === $left ) {
		update_option( 'doduri_cleanup_main_png', 1 );
	}
}
add_action( 'init', 'doduri_cleanup_old_main_png' );
