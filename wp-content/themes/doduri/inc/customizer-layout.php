<?php
/**
 * 사용자 정의하기 메뉴 구성 — 테마 설정을 화면 단위로 묶는다.
 *
 *   메인 화면     : 메인 문구(내용 / 글꼴·색상), 메인 슬라이드 1~5, 클리닉 소개 영역
 *   서브 페이지   : 메뉴 이름, 상단 배너 사진, 상단 문구 글꼴·색상, 시설소개 사진
 *   병원 정보     : 진료시간, 진료비 안내 이미지
 *
 * 각 설정·컨트롤은 기능별 파일(images.php, home-texts.php, page-structure.php, customizer.php)에서
 * 만들고, 여기서는 어느 메뉴에 보일지만 정한다. (다른 파일보다 늦게 실행: priority 1000)
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 사용자 정의하기 패널·섹션 배치.
 */
function doduri_customizer_layout( $wp_customize ) {
	$panels = array(
		'doduri_panel_home' => array( '메인 화면', '홈 화면에 보이는 문구, 슬라이드 사진, 클리닉 소개를 바꿉니다.', 30 ),
		'doduri_panel_sub'  => array( '서브 페이지 (병원소개 · 진료안내 · 커뮤니티)', '서브 페이지 상단 배너의 메뉴 이름, 사진, 문구 모양과 시설소개 사진을 바꿉니다.', 31 ),
		'doduri_panel_info' => array( '병원 정보', '진료시간과 진료비 안내 이미지를 바꿉니다.', 32 ),
	);
	foreach ( $panels as $id => $p ) {
		$wp_customize->add_panel(
			$id,
			array(
				'title'       => $p[0],
				'description' => $p[1],
				'priority'    => $p[2],
			)
		);
	}

	$slide_desc = '사진을 넣은 칸만 순서대로 나옵니다. 5칸을 모두 비우면 기본 사진 4장이 나옵니다. 사진 위치·문구 위치·정렬·어둡기는 이 슬라이드에만 적용됩니다.';

	// 섹션 id => array( 패널, 제목, 순서, 설명 )
	$sections = array(
		'doduri_home_texts'      => array( 'doduri_panel_home', '메인 문구 — 내용', 10, '메인 이미지 위 문구입니다. 비워 두면 기본 문구(각 칸 아래 표시)가 나옵니다.' ),
		'doduri_hero_style'      => array( 'doduri_panel_home', '메인 문구 — 글꼴·색상', 20, '메인 이미지 위 문구의 크기·굵기·색상입니다. 모든 슬라이드에 공통으로 적용됩니다. 색상은 "기본값" 을 누르면 원래 색으로 돌아갑니다.' ),
		'doduri_home_clinics'    => array( 'doduri_panel_home', '클리닉 소개 영역', 40, '메인 화면 "도두리의 3개 클리닉" 영역의 제목과 클리닉 이름·설명입니다. 비워 두면 기본 문구가 나옵니다.' ),
		'doduri_sub_headers'     => array( 'doduri_panel_sub', '메뉴 이름', 10, '상단 메뉴와 서브 페이지 배너에 나오는 그룹 이름입니다. 비워 두면 기본 이름이 나옵니다. 각 페이지(탭) 이름은 "페이지" 메뉴에서 제목을, 배너 부제는 "요약"을 수정하세요.' ),
		'doduri_sub_banner'      => array( 'doduri_panel_sub', '상단 배너 사진', 20, '메뉴별 상단 배너 사진과 사진 위치입니다. 특정 페이지만 다른 사진을 쓰려면 "페이지" 메뉴에서 그 페이지의 "대표 이미지"를 지정하세요.' ),
		'doduri_sub_style'       => array( 'doduri_panel_sub', '상단 문구 — 글꼴·색상', 30, '상단 배너의 메뉴 이름·부제·위치 표시 모양입니다. 병원소개·진료안내·커뮤니티 모든 페이지에 공통으로 적용됩니다. 미리보기에서 상단 메뉴를 눌러 서브 페이지로 이동해 확인하세요.' ),
		'doduri_facility_photos' => array( 'doduri_panel_sub', '시설소개 사진', 40, '시설소개 페이지 사진입니다. 사진을 넣은 칸만 순서대로 나오고, 모두 비우면 기본 사진 4장이 나옵니다. 사진 설명은 미디어의 "대체 텍스트"를 씁니다.' ),
		'doduri_hours'           => array( 'doduri_panel_info', '진료시간', 10, '메인 화면과 오시는 길 페이지에 함께 나옵니다. 비워 두면 기본 문구가 나옵니다.' ),
		'doduri_clinic'          => array( 'doduri_panel_info', '진료비 안내 이미지', 20, '' ),
	);
	for ( $i = 1; $i <= DODURI_IMAGE_SLOTS; $i++ ) {
		$sections[ 'doduri_home_slide_' . $i ] = array( 'doduri_panel_home', '메인 슬라이드 ' . $i, 30 + $i, $slide_desc );
	}

	foreach ( $sections as $id => $s ) {
		$section = $wp_customize->get_section( $id );
		if ( ! $section ) {
			$wp_customize->add_section( $id, array() );
			$section = $wp_customize->get_section( $id );
		}
		$section->panel    = $s[0];
		$section->title    = $s[1];
		$section->priority = $s[2];
		if ( '' !== $s[3] ) {
			$section->description = $s[3];
		}
	}

	// 글꼴·색상 컨트롤 (inc/text-styles.php)
	doduri_add_text_style_controls( $wp_customize, 'hero', 'doduri_hero_style' );
	doduri_add_text_style_controls( $wp_customize, 'sub', 'doduri_sub_style' );

	// 기존 컨트롤을 새 섹션으로 이동
	$move = function ( $ids, $section ) use ( $wp_customize ) {
		foreach ( $ids as $id ) {
			$control = $wp_customize->get_control( $id );
			if ( $control ) {
				$control->section = $section;
			}
		}
	};

	for ( $i = 1; $i <= DODURI_IMAGE_SLOTS; $i++ ) {
		$base = 'doduri_hero_slide_' . $i;
		$move( array( $base, $base . '_focus', $base . '_text_pos', $base . '_text_align', $base . '_dim' ), 'doduri_home_slide_' . $i );
		$move( array( 'doduri_facility_photo_' . $i ), 'doduri_facility_photos' );
	}

	$clinic_ids = array( 'doduri_text_home_clinics_title' );
	for ( $i = 1; $i <= 3; $i++ ) {
		$clinic_ids[] = 'doduri_text_home_clinic' . $i . '_name';
		$clinic_ids[] = 'doduri_text_home_clinic' . $i . '_desc';
	}
	$move( $clinic_ids, 'doduri_home_clinics' );

	$move( array( 'doduri_text_hours_open', 'doduri_text_hours_break', 'doduri_text_hours_closed_notice' ), 'doduri_hours' );

	foreach ( array_keys( doduri_page_groups() ) as $group ) {
		$move( array( 'doduri_group_' . $group . '_bg', 'doduri_group_' . $group . '_bg_focus' ), 'doduri_sub_banner' );
	}

	// 모든 컨트롤을 옮긴 예전 "이미지" 섹션은 제거
	$wp_customize->remove_section( 'doduri_images' );
}
add_action( 'customize_register', 'doduri_customizer_layout', 1000 );
