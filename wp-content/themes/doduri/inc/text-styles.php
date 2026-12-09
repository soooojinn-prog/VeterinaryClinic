<?php
/**
 * 문구 글꼴·색상 설정 (공용) — 메인 이미지 문구 / 서브 페이지 상단 문구.
 *
 * 각 설정은 대상 요소의 CSS 변수로 출력되고(--hero-* / --sub-*),
 * CSS 는 변수가 없으면 원래 디자인을 쓴다. 기본값과 같은 설정은 출력하지 않는다.
 * 미리보기는 assets/js/customizer-preview.js 가 같은 변수를 바로 바꾼다.
 *
 * 항목 종류: scale(크기 %) / weight(굵기) / color(색) / shadow(그림자 %) / dim(배경 어둡기 %).
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 굵기 선택지 (Noto Sans KR 로 불러온 굵기만).
 */
function doduri_font_weight_choices() {
	return array(
		'300' => '얇게 (300)',
		'400' => '보통 (400)',
		'500' => '중간 (500)',
		'600' => '약간 굵게 (600)',
		'700' => '굵게 (700)',
		'800' => '아주 굵게 (800)',
	);
}

/**
 * 문구 스타일 묶음 — id => array( 설정 접두어, CSS 선택자(미리보기용), 항목들 ).
 * 항목: key => array( 종류, CSS 변수, 관리자 라벨, 기본값 ).
 */
function doduri_text_style_groups() {
	return array(
		'hero' => array(
			'prefix'   => 'doduri_hero_',
			'selector' => '#hero',
			'fields'   => array(
				'tag_scale'    => array( 'scale', '--hero-tag-scale', '작은 제목 — 크기', 100 ),
				'tag_weight'   => array( 'weight', '--hero-tag-weight', '작은 제목 — 굵기', '500' ),
				'tag_color'    => array( 'color', '--hero-tag-color', '작은 제목 — 글자 색 (기본: 흰색)', '' ),
				'tag_bg'       => array( 'color', '--hero-tag-bg', '작은 제목 — 상자 배경 색 (기본: 반투명 흰색)', '' ),
				'title_scale'  => array( 'scale', '--hero-title-scale', '큰 제목 — 크기 (둘째 줄 포함)', 100 ),
				'title_weight' => array( 'weight', '--hero-title-weight', '큰 제목 첫 줄 — 굵기', '800' ),
				'title_color'  => array( 'color', '--hero-title-color', '큰 제목 첫 줄 — 글자 색 (기본: 흰색)', '' ),
				'em_weight'    => array( 'weight', '--hero-em-weight', '큰 제목 둘째 줄(강조) — 굵기', '' ),
				'em_color'     => array( 'color', '--hero-em-color', '큰 제목 둘째 줄(강조) — 글자 색 (기본: 갈색)', '' ),
				'desc_scale'   => array( 'scale', '--hero-desc-scale', '설명 문장 — 크기', 100 ),
				'desc_weight'  => array( 'weight', '--hero-desc-weight', '설명 문장 — 굵기', '300' ),
				'desc_color'   => array( 'color', '--hero-desc-color', '설명 문장 — 글자 색 (기본: 흰색)', '' ),
				'shadow'       => array( 'shadow', '--hero-shadow', '글자 그림자 진하기', 100 ),
			),
		),
		'sub'  => array(
			'prefix'   => 'doduri_sub_',
			'selector' => '.sub-page-header',
			'fields'   => array(
				'title_scale'  => array( 'scale', '--sub-title-scale', '큰 제목(메뉴 이름) — 크기', 100 ),
				'title_weight' => array( 'weight', '--sub-title-weight', '큰 제목(메뉴 이름) — 굵기', '800' ),
				'title_color'  => array( 'color', '--sub-title-color', '큰 제목(메뉴 이름) — 글자 색 (기본: 흰색)', '' ),
				'desc_scale'   => array( 'scale', '--sub-desc-scale', '부제(페이지 요약) — 크기', 100 ),
				'desc_weight'  => array( 'weight', '--sub-desc-weight', '부제(페이지 요약) — 굵기', '300' ),
				'desc_color'   => array( 'color', '--sub-desc-color', '부제(페이지 요약) — 글자 색 (기본: 반투명 흰색)', '' ),
				'crumb_scale'  => array( 'scale', '--sub-crumb-scale', '위치 표시(홈 > …) — 크기', 100 ),
				'crumb_color'  => array( 'color', '--sub-crumb-color', '위치 표시(홈 > …) — 글자 색 (기본: 반투명 흰색)', '' ),
				'shadow'       => array( 'shadow', '--sub-shadow', '글자 그림자 진하기', 100 ),
				'dim'          => array( 'dim', '--sub-dim', '배경 어둡기', 0 ),
			),
		),
	);
}

/**
 * 저장값 정리.
 */
function doduri_text_style_sanitize( $type, $val ) {
	switch ( $type ) {
		case 'scale':
			return max( 70, min( 150, absint( $val ) ) );
		case 'shadow':
			return min( 200, absint( $val ) );
		case 'dim':
			return min( 80, absint( $val ) );
		case 'weight':
			return array_key_exists( (string) $val, doduri_font_weight_choices() ) ? (string) $val : '';
		case 'color':
			$c = sanitize_hex_color( $val );
			return $c ? $c : '';
	}
	return '';
}

/**
 * 묶음의 style 속성 값 (기본값과 다른 항목만). 그림자가 100% 를 넘으면 보조 문구에도 그림자(--*-extra-shadow).
 */
function doduri_text_style_attr( $group_id ) {
	$groups = doduri_text_style_groups();
	$group  = $groups[ $group_id ];
	$css    = array();
	foreach ( $group['fields'] as $key => $field ) {
		list( $type, $var, , $default ) = $field;
		$val = doduri_text_style_sanitize( $type, get_theme_mod( $group['prefix'] . $key, $default ) );
		if ( '' === $val || (string) $val === (string) $default ) {
			continue;
		}
		if ( 'color' === $type || 'weight' === $type ) {
			$css[] = $var . ':' . $val;
			continue;
		}
		$css[] = $var . ':' . ( $val / 100 );
		if ( 'shadow' === $type ) {
			$extra = max( 0, $val - 100 ) / 100;
			$css[] = str_replace( '-shadow', '-extra-shadow', $var ) . ':' . ( $extra > 0 ? '0 1px 10px rgba(0,0,0,' . round( 0.6 * $extra, 2 ) . ')' : 'none' );
		}
	}
	return implode( ';', $css );
}

/**
 * 메인 이미지 #hero 의 style 속성 값.
 */
function doduri_hero_style_attr() {
	return doduri_text_style_attr( 'hero' );
}

/**
 * 묶음의 설정·컨트롤을 섹션에 추가.
 */
function doduri_add_text_style_controls( $wp_customize, $group_id, $section ) {
	$groups = doduri_text_style_groups();
	$group  = $groups[ $group_id ];

	foreach ( $group['fields'] as $key => $field ) {
		list( $type, , $label, $default ) = $field;
		$id = $group['prefix'] . $key;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'transport'         => 'postMessage',
				'sanitize_callback' => function ( $val ) use ( $type ) {
					return doduri_text_style_sanitize( $type, $val );
				},
			)
		);

		if ( 'color' === $type ) {
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$id,
					array(
						'label'   => $label,
						'section' => $section,
					)
				)
			);
			continue;
		}

		if ( 'weight' === $type ) {
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $label,
					'section' => $section,
					'type'    => 'select',
					'choices' => ( '' === $default ? array( '' => '큰 제목 첫 줄과 같게' ) : array() ) + doduri_font_weight_choices(),
				)
			);
			continue;
		}

		$ranges = array(
			'scale'  => array( 70, 150, '70% ~ 150%, 기본 100%' ),
			'shadow' => array( 0, 200, '가운데(100%) = 기본. 왼쪽은 그림자 없이, 오른쪽은 진하게 (밝은 사진에서 글씨를 또렷하게).' ),
			'dim'    => array( 0, 80, '사진이 밝아 글씨가 잘 안 보이면 오른쪽으로 올리세요. (맨 왼쪽 = 기본)' ),
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'       => $label,
				'description' => $ranges[ $type ][2],
				'section'     => $section,
				'type'        => 'range',
				'input_attrs' => array(
					'min'  => $ranges[ $type ][0],
					'max'  => $ranges[ $type ][1],
					'step' => 5,
				),
			)
		);
	}
}
