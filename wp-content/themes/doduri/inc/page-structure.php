<?php
/**
 * 서브 페이지 구조(그룹 → 페이지) 정의 + 이름 헬퍼.
 *
 * 화면에 보이는 이름은 모두 관리자 화면에서 관리한다.
 *  - 페이지 이름(탭, 현재 위치, 섹션 라벨, 기본 메뉴): 페이지 > 해당 페이지의 "제목"
 *  - 상단 배너 부제: 페이지 > 해당 페이지의 "요약(발췌)"
 *  - 그룹 이름(병원소개/진료안내/커뮤니티): 외모 > 사용자 정의하기 > 메뉴 그룹 이름
 *
 * 아래 default 값은 관리자 화면 값이 비어 있거나 페이지가 없을 때만 쓰이는 대체 문구다.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 그룹 → 페이지 구조. 페이지는 슬러그(주소) 기준으로 찾는다.
 * pages: 슬러그 => array( 기본 이름, 기본 배너 부제 )
 *
 * @return array
 */
function doduri_page_groups() {
	return array(
		'about'     => array(
			'default_title' => '병원소개',
			'pages'         => array(
				'greeting' => array( '인사말', '도두리동물병원을 소개합니다' ),
				'doctor'   => array( '의료진소개', '도두리동물병원을 소개합니다' ),
				'facility' => array( '시설소개', '도두리동물병원을 소개합니다' ),
			),
		),
		'service'   => array(
			'default_title' => '진료안내',
			'pages'         => array(
				'service-subject' => array( '진료과목', '도두리동물병원의 진료 서비스를 안내합니다' ),
				'location'        => array( '진료시간 / 오시는 길', '도두리동물병원의 진료 서비스를 안내합니다' ),
			),
		),
		'community' => array(
			'default_title' => '커뮤니티',
			'pages'         => array(
				'notice' => array( '공지사항', '도두리동물병원의 새로운 소식을 전합니다' ),
				'story'  => array( '병원이야기', '도두리동물병원의 일상과 소식' ),
				'monthly' => array( '월간도두리', '매달 전하는 도두리동물병원 소식' ),
			),
		),
	);
}

/**
 * 페이지 편집 화면에 "요약" 칸 표시 (배너 부제 입력용).
 */
function doduri_page_excerpt_support() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'doduri_page_excerpt_support' );

/**
 * 슬러그가 속한 그룹 키. 없으면 빈 문자열.
 */
function doduri_group_of( $slug ) {
	foreach ( doduri_page_groups() as $key => $group ) {
		if ( isset( $group['pages'][ $slug ] ) ) {
			return $key;
		}
	}
	return '';
}

/**
 * 슬러그의 기본값 배열 array( 이름, 부제 ). 없으면 null.
 */
function _doduri_page_defaults( $slug ) {
	$group = doduri_group_of( $slug );
	if ( ! $group ) {
		return null;
	}
	$groups = doduri_page_groups();
	return $groups[ $group ]['pages'][ $slug ];
}

/**
 * 공개된 페이지 객체. 없으면 null.
 */
function _doduri_get_page( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return $page;
	}
	return null;
}

/**
 * 페이지 이름 — 관리자 화면에서 입력한 페이지 제목. 페이지가 없으면 기본값.
 */
function doduri_page_label( $slug ) {
	$page = _doduri_get_page( $slug );
	if ( $page ) {
		$title = trim( get_the_title( $page ) );
		if ( '' !== $title ) {
			return $title;
		}
	}
	$defaults = _doduri_page_defaults( $slug );
	return $defaults ? $defaults[0] : $slug;
}

/**
 * 배너 부제 — 관리자 화면에서 입력한 페이지 요약. 비어 있으면 기본값.
 */
function doduri_page_subtitle( $slug ) {
	$page = _doduri_get_page( $slug );
	if ( $page ) {
		$excerpt = trim( $page->post_excerpt );
		if ( '' !== $excerpt ) {
			return $excerpt;
		}
	}
	$defaults = _doduri_page_defaults( $slug );
	return $defaults ? $defaults[1] : '';
}

/**
 * 페이지 주소.
 */
function doduri_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * 그룹 이름 — 외모 > 사용자 정의하기 값, 비어 있으면 기본값.
 */
function doduri_group_title( $group ) {
	$groups = doduri_page_groups();
	$val    = trim( (string) get_theme_mod( 'doduri_group_' . $group . '_title', '' ) );
	return '' !== $val ? $val : $groups[ $group ]['default_title'];
}

/**
 * 그룹 대표 주소(그룹의 첫 페이지).
 */
function doduri_group_url( $group ) {
	$groups = doduri_page_groups();
	$slugs  = array_keys( $groups[ $group ]['pages'] );
	return doduri_page_url( $slugs[0] );
}

/**
 * 서브 페이지 헤더(배너 + 위치 표시 + 탭) 출력.
 *
 * 배너 이미지는 doduri_sub_header_bg() (inc/images.php) — 페이지 대표 이미지 → 그룹 배너 → 기본.
 *
 * @param string $active_slug 현재 탭 페이지 슬러그.
 * @param array  $extra_crumb 마지막에 덧붙일 위치 표시 (예: 병원이야기 상세의 글 제목). 선택.
 */
function doduri_render_sub_header( $active_slug, $extra_crumb = array() ) {
	$group  = doduri_group_of( $active_slug );
	$groups = doduri_page_groups();

	$tabs = array();
	foreach ( array_keys( $groups[ $group ]['pages'] ) as $slug ) {
		$tabs[] = array(
			'key'   => $slug,
			'label' => doduri_page_label( $slug ),
			'url'   => doduri_page_url( $slug ),
		);
	}

	$crumbs = array(
		array(
			'label' => doduri_group_title( $group ),
			'url'   => doduri_group_url( $group ),
		),
	);
	if ( ! empty( $extra_crumb ) ) {
		$crumbs[] = array(
			'label' => doduri_page_label( $active_slug ),
			'url'   => doduri_page_url( $active_slug ),
		);
		$crumbs[] = $extra_crumb;
	} else {
		$crumbs[] = array( 'label' => doduri_page_label( $active_slug ) );
	}

	set_query_var(
		'doduri_sub_args',
		array(
			'bg'         => doduri_sub_header_bg( $active_slug ),
			'bg_focus'   => doduri_sub_header_bg_focus( $active_slug ),
			'group'      => $group,
			'title'      => doduri_group_title( $group ),
			'subtitle'   => doduri_page_subtitle( $active_slug ),
			'crumbs'     => $crumbs,
			'tabs'       => $tabs,
			'active_tab' => $active_slug,
		)
	);
	get_template_part( 'template-parts/sub-page-header' );
}

/**
 * 외모 > 사용자 정의하기 > "메뉴 그룹 이름" 섹션.
 */
function doduri_page_structure_customizer( $wp_customize ) {
	$wp_customize->add_section(
		'doduri_sub_headers',
		array(
			'title'       => '메뉴 그룹 이름',
			'description' => '상단 메뉴와 서브 페이지 배너에 나오는 그룹 이름입니다. 비워 두면 기본 이름이 나옵니다. 각 페이지(탭) 이름은 "페이지" 메뉴에서 제목을, 배너 부제는 "요약"을 수정하세요.',
			'priority'    => 31,
		)
	);

	foreach ( doduri_page_groups() as $key => $group ) {
		$wp_customize->add_setting(
			'doduri_group_' . $key . '_title',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'doduri_group_' . $key . '_title',
			array(
				'label'       => $group['default_title'] . ' 그룹',
				'description' => '기본값: ' . $group['default_title'],
				'section'     => 'doduri_sub_headers',
				'type'        => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'doduri_page_structure_customizer' );
