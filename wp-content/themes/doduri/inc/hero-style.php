<?php
/**
 * 메인 문구 글꼴·색상 — 외모 > 사용자 정의하기 > "메인 문구 글꼴·색상".
 *
 * 각 설정은 #hero 의 CSS 변수(--hero-*)로 출력되고, style.css 가 변수가 없을 때 원래 디자인을 쓴다.
 * 미리보기는 assets/js/customizer-preview.js 가 같은 변수를 바로 바꾼다.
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
 * 설정 항목 — key => array( 종류, CSS 변수, 관리자 라벨, 기본값 ).
 * 종류: scale(%) / weight / color / shadow(%).
 */
function doduri_hero_style_fields() {
	return array(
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
	);
}

/**
 * 저장값 정리.
 */
function doduri_hero_style_sanitize( $type, $val ) {
	switch ( $type ) {
		case 'scale':
			return max( 70, min( 150, absint( $val ) ) );
		case 'shadow':
			return min( 200, absint( $val ) );
		case 'weight':
			return array_key_exists( (string) $val, doduri_font_weight_choices() ) ? (string) $val : '';
		case 'color':
			$c = sanitize_hex_color( $val );
			return $c ? $c : '';
	}
	return '';
}

/**
 * 그림자 % → 설명·작은 제목용 추가 그림자 (100% 이하는 없음 = 원래 디자인).
 */
function doduri_hero_extra_shadow( $shadow ) {
	$extra = max( 0, (int) $shadow - 100 ) / 100;
	return $extra > 0 ? '0 1px 10px rgba(0,0,0,' . round( 0.6 * $extra, 2 ) . ')' : 'none';
}

/**
 * #hero 에 붙일 style 속성 값 (기본값과 다른 항목만).
 */
function doduri_hero_style_attr() {
	$css = array();
	foreach ( doduri_hero_style_fields() as $key => $field ) {
		list( $type, $var, , $default ) = $field;
		$val = doduri_hero_style_sanitize( $type, get_theme_mod( 'doduri_hero_' . $key, $default ) );
		if ( '' === $val || (string) $val === (string) $default ) {
			continue;
		}
		if ( 'scale' === $type || 'shadow' === $type ) {
			$css[] = $var . ':' . ( $val / 100 );
			if ( 'shadow' === $type ) {
				$css[] = '--hero-extra-shadow:' . doduri_hero_extra_shadow( $val );
			}
		} else {
			$css[] = $var . ':' . $val;
		}
	}
	return implode( ';', $css );
}

/**
 * 사용자 정의하기 섹션.
 */
function doduri_hero_style_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'doduri_hero_style',
		array(
			'title'       => '메인 문구 글꼴·색상',
			'description' => '메인 이미지 위 문구의 크기·굵기·색상입니다. 크기는 지금 크기를 100% 로 해서 PC·모바일 모두 같은 비율로 바뀝니다. 색상은 "기본값" 을 누르면 원래 색으로 돌아갑니다.',
			'priority'    => 34,
		)
	);

	foreach ( doduri_hero_style_fields() as $key => $field ) {
		list( $type, , $label, $default ) = $field;
		$id = 'doduri_hero_' . $key;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'transport'         => 'postMessage',
				'sanitize_callback' => function ( $val ) use ( $type ) {
					return doduri_hero_style_sanitize( $type, $val );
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
						'section' => 'doduri_hero_style',
					)
				)
			);
		} elseif ( 'weight' === $type ) {
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $label,
					'section' => 'doduri_hero_style',
					'type'    => 'select',
					'choices' => ( '' === $default ? array( '' => '큰 제목 첫 줄과 같게' ) : array() ) + doduri_font_weight_choices(),
				)
			);
		} else {
			$is_shadow = 'shadow' === $type;
			$wp_customize->add_control(
				$id,
				array(
					'label'       => $label,
					'description' => $is_shadow
						? '가운데(100%) = 기본. 왼쪽은 그림자 없이, 오른쪽은 진하게 (밝은 사진에서 글씨를 또렷하게).'
						: '70% ~ 150%, 기본 100%',
					'section'     => 'doduri_hero_style',
					'type'        => 'range',
					'input_attrs' => array(
						'min'  => $is_shadow ? 0 : 70,
						'max'  => $is_shadow ? 200 : 150,
						'step' => 5,
					),
				)
			);
		}
	}
}
add_action( 'customize_register', 'doduri_hero_style_customizer' );
