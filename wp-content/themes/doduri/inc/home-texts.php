<?php
/**
 * 메인 화면 문구 — 외모 > 사용자 정의하기 > "메인 화면 문구".
 *
 * 비워 둔 칸은 기본 문구가 나온다. 진료시간 문구는 오시는 길 페이지에도 함께 쓰인다.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 문구 항목 — key => array( 관리자 라벨, 기본 문구, 입력 형태 ).
 */
function doduri_text_fields() {
	return array(
		'home_hero_tag'         => array( '메인 이미지 — 작은 제목', '도두리동물병원', 'text' ),
		'home_hero_title_line1' => array( '메인 이미지 — 큰 제목 첫 줄', '우리 동네 평생 건강 지킴이,', 'text' ),
		'home_hero_title_em'    => array( '메인 이미지 — 큰 제목 둘째 줄 (강조)', '도두리동물병원', 'text' ),
		'home_hero_desc'        => array( '메인 이미지 — 설명 문장', "임상 경험을 바탕으로 지역에서도 믿고 맡길 수 있는\n주치의 같은 병원을 지향합니다.", 'textarea' ),
		'home_clinics_title'    => array( '클리닉 영역 — 제목', '도두리의 3개 클리닉', 'text' ),
		'home_clinic1_name'     => array( '클리닉 1 — 이름', '건강검진 클리닉', 'text' ),
		'home_clinic1_desc'     => array( '클리닉 1 — 설명', '체계적인 건강검진으로 질병을 조기에 발견합니다.', 'text' ),
		'home_clinic2_name'     => array( '클리닉 2 — 이름', '내과 클리닉', 'text' ),
		'home_clinic2_desc'     => array( '클리닉 2 — 설명', '내과 질환의 정확한 진단과 맞춤 치료.', 'text' ),
		'home_clinic3_name'     => array( '클리닉 3 — 이름', '순환기·시니어 클리닉', 'text' ),
		'home_clinic3_desc'     => array( '클리닉 3 — 설명', '심장 질환과 고령 동물 전문 진료.', 'text' ),
		'hours_open'            => array( '진료시간 — 진료', '오전 10시 ~ 오후 7시', 'text' ),
		'hours_break'           => array( '진료시간 — 휴게', '오후 1시 ~ 오후 2시', 'text' ),
		'hours_closed_notice'   => array( '진료시간 — 휴진 안내', '※ 목요일, 일요일은 휴진입니다.', 'text' ),
	);
}

/**
 * 문구 값 — 사용자 정의하기 값 → (ACF 옵션) → 기본 문구.
 */
function doduri_text( $key ) {
	$val = trim( (string) get_theme_mod( 'doduri_text_' . $key, '' ) );
	if ( '' !== $val ) {
		return $val;
	}
	$fields = doduri_text_fields();
	return doduri_option( $key, isset( $fields[ $key ] ) ? $fields[ $key ][1] : '' );
}

/**
 * 외모 > 사용자 정의하기 > "메인 화면 문구" 섹션.
 */
function doduri_home_texts_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'doduri_home_texts',
		array(
			'title'       => '메인 화면 문구',
			'description' => '비워 두면 기본 문구(각 칸 아래 표시)가 나옵니다. 진료시간 문구는 오시는 길 페이지에도 함께 바뀝니다.',
			'priority'    => 33,
		)
	);

	foreach ( doduri_text_fields() as $key => $field ) {
		list( $label, $default, $type ) = $field;
		$id = 'doduri_text_' . $key;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => '',
				'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'       => $label,
				'description' => '기본: ' . str_replace( "\n", ' / ', $default ),
				'section'     => 'doduri_home_texts',
				'type'        => $type,
				'input_attrs' => array( 'placeholder' => str_replace( "\n", ' ', $default ) ),
			)
		);
	}
}
add_action( 'customize_register', 'doduri_home_texts_customizer' );
