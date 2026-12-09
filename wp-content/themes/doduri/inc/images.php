<?php
/**
 * 메인 슬라이드 / 서브 페이지 배너 이미지 — 관리자 화면에서 지정.
 *
 * 외모 > 사용자 정의하기 > "이미지" 섹션:
 *   - 메인 슬라이드 1~5 : 지정한 칸만 순서대로 노출. 모두 비우면 테마 기본 4장(main1~4.jpg).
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
 * 테마 기본 이미지 URL (assets/images/main/main{n}.jpg).
 */
function doduri_default_image( $n ) {
	return DODURI_THEME_URI . '/assets/images/main/main' . (int) $n . '.jpg';
}

/**
 * 사진 초점 "x,y" (0~100) 정리 — 형식이 틀리면 빈 문자열.
 */
function doduri_sanitize_focus( $val ) {
	if ( preg_match( '/^\s*(\d{1,3})\s*,\s*(\d{1,3})\s*$/', (string) $val, $m ) ) {
		return min( 100, (int) $m[1] ) . ',' . min( 100, (int) $m[2] );
	}
	return '';
}

/**
 * 사진 초점 → CSS background-position ("x% y%").
 * 초점 값이 없으면 예전 5단계 세로 위치(<base>_pos)를 이어서 쓴다.
 */
function doduri_image_focus( $base ) {
	$focus = doduri_sanitize_focus( get_theme_mod( $base . '_focus', '' ) );
	if ( '' === $focus ) {
		$old   = (int) get_theme_mod( $base . '_pos', 50 );
		$focus = '50,' . ( in_array( $old, array( 0, 25, 50, 75, 100 ), true ) ? $old : 50 );
	}
	list( $x, $y ) = explode( ',', $focus );
	return $x . '% ' . $y . '%';
}

/**
 * 메인 문구 위치(9칸) / 정렬 / 배경 어둡기 선택지.
 */
function doduri_hero_text_positions() {
	return array( 'tl', 'tc', 'tr', 'ml', 'mc', 'mr', 'bl', 'bc', 'br' );
}

/**
 * 슬라이드 칸 n 의 문구 배치 설정.
 *
 * @return array{text_pos:string,align:string,dim:int}
 */
function doduri_hero_slot_layout( $slot ) {
	$base  = 'doduri_hero_slide_' . $slot;
	$pos   = (string) get_theme_mod( $base . '_text_pos', 'mc' );
	$align = (string) get_theme_mod( $base . '_text_align', 'center' );
	return array(
		'text_pos' => in_array( $pos, doduri_hero_text_positions(), true ) ? $pos : 'mc',
		'align'    => in_array( $align, array( 'left', 'center', 'right' ), true ) ? $align : 'center',
		'dim'      => min( 80, absint( get_theme_mod( $base . '_dim', 0 ) ) ),
	);
}

/**
 * 메인 히어로 슬라이드 배열 (항상 1개 이상).
 * 칸 n 의 위치·문구 설정은 칸 n 이미지(모두 비었으면 기본 n번째 사진)에 적용.
 *
 * @return array<array{slot:int,url:string,focus:string,text_pos:string,align:string,dim:int}>
 */
function doduri_hero_slides() {
	$slots = array();
	for ( $i = 1; $i <= DODURI_IMAGE_SLOTS; $i++ ) {
		$url = _doduri_theme_mod_image_url( 'doduri_hero_slide_' . $i );
		if ( $url ) {
			$slots[ $i ] = $url;
		}
	}
	if ( empty( $slots ) ) {
		for ( $i = 1; $i <= 4; $i++ ) {
			$slots[ $i ] = doduri_default_image( $i );
		}
	}

	$slides = array();
	foreach ( $slots as $i => $url ) {
		$slides[] = array_merge(
			array(
				'slot'  => $i,
				'url'   => $url,
				'focus' => doduri_image_focus( 'doduri_hero_slide_' . $i ),
			),
			doduri_hero_slot_layout( $i )
		);
	}
	return $slides;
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
		$size     = @getimagesize( DODURI_THEME_DIR . '/assets/images/main/main' . $i . '.jpg' );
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
 * 서브 페이지 배너 사진 위치("x% y%") — 그룹 단위 설정 (페이지 대표 이미지에도 적용).
 */
function doduri_sub_header_bg_focus( $slug ) {
	return doduri_image_focus( 'doduri_group_' . doduri_group_of( $slug ) . '_bg' );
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

	/*
	 * 사진 위치(초점) — 미리보기 사진 위 ● 를 끌거나 클릭. 값 "x,y" (%).
	 * 처음 값은 예전 5단계 세로 위치를 이어받는다.
	 */
	$add_focus = function ( $base, $label, $default_image ) use ( $wp_customize ) {
		$start = str_replace( array( '% ', '%' ), array( ',', '' ), doduri_image_focus( $base ) );
		$wp_customize->add_setting(
			$base . '_focus',
			array(
				'default'           => $start,
				'transport'         => 'postMessage',
				'sanitize_callback' => 'doduri_sanitize_focus',
			)
		);
		$wp_customize->add_control(
			new Doduri_Focus_Control(
				$wp_customize,
				$base . '_focus',
				array(
					'label'         => $label,
					'description'   => '사진에서 보여주고 싶은 곳을 클릭하거나 ● 를 끌어 옮기세요. 화면 크기에 맞춰 잘릴 때 ● 쪽이 남도록 잘립니다.',
					'section'       => 'doduri_images',
					'image_setting' => $base,
					'default_image' => $default_image,
				)
			)
		);
	};

	/* 메인 문구 — 위치(9칸) / 글자 정렬 / 배경 어둡기 */
	$add_hero_text = function ( $i ) use ( $wp_customize ) {
		$base = 'doduri_hero_slide_' . $i;
		$wp_customize->add_setting(
			$base . '_text_pos',
			array(
				'default'           => 'mc',
				'transport'         => 'postMessage',
				'sanitize_callback' => function ( $v ) {
					return in_array( $v, doduri_hero_text_positions(), true ) ? $v : 'mc';
				},
			)
		);
		$wp_customize->add_control(
			new Doduri_Grid_Control(
				$wp_customize,
				$base . '_text_pos',
				array(
					'label'       => '메인 슬라이드 ' . $i . ' — 문구 위치',
					'description' => 'PC 화면 기준입니다. 모바일은 자동으로 가운데에 배치됩니다.',
					'section'     => 'doduri_images',
				)
			)
		);

		$wp_customize->add_setting(
			$base . '_text_align',
			array(
				'default'           => 'center',
				'transport'         => 'postMessage',
				'sanitize_callback' => function ( $v ) {
					return in_array( $v, array( 'left', 'center', 'right' ), true ) ? $v : 'center';
				},
			)
		);
		$wp_customize->add_control(
			$base . '_text_align',
			array(
				'label'   => '메인 슬라이드 ' . $i . ' — 글자 정렬',
				'section' => 'doduri_images',
				'type'    => 'radio',
				'choices' => array(
					'left'   => '왼쪽',
					'center' => '가운데',
					'right'  => '오른쪽',
				),
			)
		);

		$wp_customize->add_setting(
			$base . '_dim',
			array(
				'default'           => 0,
				'transport'         => 'postMessage',
				'sanitize_callback' => function ( $v ) {
					return min( 80, absint( $v ) );
				},
			)
		);
		$wp_customize->add_control(
			$base . '_dim',
			array(
				'label'       => '메인 슬라이드 ' . $i . ' — 배경 어둡기',
				'description' => '사진이 밝아 글씨가 잘 안 보이면 오른쪽으로 올리세요. (맨 왼쪽 = 기본)',
				'section'     => 'doduri_images',
				'type'        => 'range',
				'input_attrs' => array(
					'min'  => 0,
					'max'  => 80,
					'step' => 5,
				),
			)
		);
	};

	for ( $i = 1; $i <= DODURI_IMAGE_SLOTS; $i++ ) {
		$add_image(
			'doduri_hero_slide_' . $i,
			'메인 슬라이드 ' . $i,
			1 === $i ? '지정한 칸만 순서대로 노출됩니다. 모두 비우면 기본 이미지 4장이 나옵니다.' : ''
		);
		$add_focus( 'doduri_hero_slide_' . $i, '메인 슬라이드 ' . $i . ' — 사진 위치', $i <= 4 ? doduri_default_image( $i ) : '' );
		$add_hero_text( $i );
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
		$add_focus(
			'doduri_group_' . $key . '_bg',
			doduri_group_title( $key ) . ' 상단 배너 — 사진 위치',
			doduri_default_image( _doduri_group_default_image_no( $key ) )
		);
	}
}
add_action( 'customize_register', 'doduri_images_customizer' );
