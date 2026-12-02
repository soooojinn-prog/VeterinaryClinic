<?php
/**
 * 메뉴 출력 헬퍼.
 *
 * 관리자 > 외모 > 메뉴 에서 'primary' / 'mobile' 위치에 메뉴를 지정하면 그 메뉴를 쓰고,
 * 지정하지 않았으면 inc/page-structure.php 의 구조로 기본 메뉴를 만든다.
 * 기본 메뉴의 이름도 관리자 화면 값(그룹 이름 = 사용자 정의하기, 페이지 이름 = 페이지 제목)을 따른다.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * PC 데스크톱 주메뉴 출력.
 */
function doduri_render_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-list',
				'fallback_cb'    => false,
				'depth'          => 2,
			)
		);
		return;
	}
	?>
	<ul class="nav-list">
		<?php foreach ( doduri_page_groups() as $group_key => $group ) : ?>
			<li class="nav-item has-dropdown" data-page="<?php echo esc_attr( $group_key ); ?>">
				<a href="<?php echo esc_url( doduri_group_url( $group_key ) ); ?>"><?php echo esc_html( doduri_group_title( $group_key ) ); ?></a>
				<ul class="dropdown">
					<?php foreach ( array_keys( $group['pages'] ) as $slug ) : ?>
						<li><a href="<?php echo esc_url( doduri_page_url( $slug ) ); ?>"><?php echo esc_html( doduri_page_label( $slug ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * 모바일 메뉴 출력.
 */
function doduri_render_mobile_menu() {
	if ( has_nav_menu( 'mobile' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'mobile',
				'container'      => false,
				'menu_class'     => '',
				'items_wrap'     => '<ul>%3$s</ul>',
				'fallback_cb'    => false,
				'depth'          => 2,
			)
		);
		return;
	}
	?>
	<ul>
		<?php foreach ( doduri_page_groups() as $group_key => $group ) : ?>
			<li>
				<a href="<?php echo esc_url( doduri_group_url( $group_key ) ); ?>" class="mobile-link mobile-parent"><?php echo esc_html( doduri_group_title( $group_key ) ); ?></a>
				<ul class="mobile-sub">
					<?php foreach ( array_keys( $group['pages'] ) as $slug ) : ?>
						<li><a href="<?php echo esc_url( doduri_page_url( $slug ) ); ?>" class="mobile-link"><?php echo esc_html( doduri_page_label( $slug ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}
