<?php
/**
 * 메인 슬라이드 / 서브 페이지 배너 이미지 — 관리자 화면에서 지정.
 *
 * 외모 > 사용자 정의하기 > "이미지" 섹션:
 *   - 메인 슬라이드 1~5 : 지정한 칸만 순서대로 노출. 모두 비우면 테마 기본 4장(main1~4.png).
 *   - 시설소개 사진 1~5 : 시설소개 페이지 갤러리. 모두 비우면 기본 4장.
 *   - 그룹 배너 이미지   : 병원소개 / 진료안내 / 커뮤니티.
 * 서브 배너 우선순위: 페이지 대표 이미지 → 그룹 배너 이미지 → 테마 기본 이미지.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DODURI_IMAGE_SLOTS', 5 );

/**
 * 테마 기본 이미지 URL (assets/images/main/main{n}.png).
 */
function doduri_default_image( $n ) {
	return DODURI_THEME_URI . '/assets/images/main/main' . (int) $n . '.png';
}

/**
 * 메인 히어로 슬라이드 이미지 URL 배열 (항상 1개 이상).
 *
 * @return array<string>
 */
function doduri_hero_slide_urls() {
	$urls = array();
	for ( $i = 1; $i <= DODURI_IMAGE_SLOTS; $i++ ) {
		$url = _doduri_theme_mod_image_url( 'doduri_hero_slide_' . $i );
		if ( $url ) {
			$urls[] = $url;
		}
	}
	if ( ! empty( $urls ) ) {
		return $urls;
	}
	for ( $i = 1; $i <= 4; $i++ ) {
		$urls[] = doduri_default_image( $i );
	}
	return $urls;
}

/**
 * 시설소개 사진 배열 — array( url, alt, portrait ). 지정한 칸만 순서대로, 모두 비우면 기본 4장.
 *
 * @return array<array{url:string,alt:string,portrait:bool}>
 */
function doduri_facility_images() {
	$images = array();
	for ( $i = 1; $i <= DODURI_IMAGE_SLOTS; $i++ ) {
		$id  = absint( get_theme_mod( 'doduri_facility_photo_' . $i, 0 ) );
		$url = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
		if ( ! $url ) {
			continue;
		}
		$meta     = wp_get_attachment_metadata( $id );
		$images[] = array(
			'url'      => $url,
			'alt'      => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
			'portrait' => ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && $meta['height'] > $meta['width'],
		);
	}
	if ( ! empty( $images ) ) {
		return $images;
	}
	for ( $i = 1; $i <= 4; $i++ ) {
		$size     = @getimagesize( DODURI_THEME_DIR . '/assets/images/main/main' . $i . '.png' );
		$images[] = array(
			'url'      => doduri_default_image( $i ),
			'alt'      => sprintf( '병원 시설 %d', $i ),
			'portrait' => $size && $size[1] > $size[0],
		);
	}
	return $images;
}

/**
 * 그룹별 테마 기본 배너 이미지 번호.
 */
function _doduri_group_default_image_no( $group ) {
	$map = array(
		'about'     => 1,
		'service'   => 2,
		'community' => 3,
	);
	return isset( $map[ $group ] ) ? $map[ $group ] : 1;
}

/**
 * 서브 페이지 배너 이미지 URL — 페이지 대표 이미지 → 그룹 배너 이미지 → 테마 기본.
 */
function doduri_sub_header_bg( $slug ) {
	$page = _doduri_get_page( $slug );
	if ( $page && has_post_thumbnail( $page ) ) {
		$url = get_the_post_thumbnail_url( $page, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	$group = doduri_group_of( $slug );
	$url   = _doduri_theme_mod_image_url( 'doduri_group_' . $group . '_bg' );
	if ( $url ) {
		return $url;
	}
	return doduri_default_image( _doduri_group_default_image_no( $group ) );
}

/**
 * 외모 > 사용자 정의하기 > "이미지" 섹션.
 */
function doduri_images_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'doduri_images',
		array(
			'title'       => '이미지',
			'description' => '메인 슬라이드와 서브 페이지 상단 배너 이미지입니다. 비워 두면 테마 기본 이미지가 나옵니다. 특정 페이지만 다른 배너를 쓰려면 "페이지" 메뉴에서 그 페이지의 "대표 이미지"를 지정하세요.',
			'priority'    => 32,
		)
	);

	$add_image = function ( $id, $label, $description ) use ( $wp_customize ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$id,
				array(
					'label'       => $label,
					'description' => $description,
					'section'     => 'doduri_images',
					'mime_type'   => 'image',
				)
			)
		);
	};

	for ( $i = 1; $i <= DODURI_IMAGE_SLOTS; $i++ ) {
		$add_image(
			'doduri_hero_slide_' . $i,
			'메인 슬라이드 ' . $i,
			1 === $i ? '지정한 칸만 순서대로 노출됩니다. 모두 비우면 기본 이미지 4장이 나옵니다.' : ''
		);
	}

	for ( $i = 1; $i <= DODURI_IMAGE_SLOTS; $i++ ) {
		$add_image(
			'doduri_facility_photo_' . $i,
			'시설소개 사진 ' . $i,
			1 === $i ? '시설소개 페이지 사진입니다. 지정한 칸만 순서대로 노출되고, 모두 비우면 기본 이미지 4장이 나옵니다. 사진 설명은 미디어의 "대체 텍스트"를 씁니다.' : ''
		);
	}

	foreach ( doduri_page_groups() as $key => $group ) {
		$add_image(
			'doduri_group_' . $key . '_bg',
			doduri_group_title( $key ) . ' 상단 배너',
			'이 그룹 페이지들의 기본 배너입니다. (페이지 대표 이미지가 있으면 그것이 우선)'
		);
	}
}
add_action( 'customize_register', 'doduri_images_customizer' );
