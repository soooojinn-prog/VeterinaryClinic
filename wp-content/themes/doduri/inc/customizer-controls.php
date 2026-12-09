<?php
/**
 * 사용자 정의하기 전용 컨트롤 + 스크립트.
 *
 * - Doduri_Focus_Control : 사진 미리보기 위 ● 를 끌어 사진 위치(초점 "x,y") 지정.
 * - Doduri_Grid_Control  : 3×3 칸 중 하나를 골라 메인 문구 위치 지정.
 * - 미리보기(오른쪽 화면)는 assets/js/customizer-preview.js 가 새로고침 없이 바로 반영.
 *
 * @package Doduri
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 컨트롤 클래스 — WP_Customize_Control 이 있을 때(사용자 정의하기 화면)만 정의.
 */
function doduri_define_customizer_controls() {
	if ( class_exists( 'Doduri_Focus_Control' ) ) {
		return;
	}

	/**
	 * 사진 위치(초점) 컨트롤.
	 */
	class Doduri_Focus_Control extends WP_Customize_Control {
		/** @var string */
		public $type = 'doduri_focus';
		/** @var string 같은 칸의 이미지 설정 ID (사진을 바꾸면 미리보기 사진도 바뀜). */
		public $image_setting = '';
		/** @var string 이미지를 지정하지 않았을 때 보여줄 기본 사진. */
		public $default_image = '';

		public function to_json() {
			parent::to_json();
			$this->json['imageSetting'] = $this->image_setting;
			$this->json['defaultImage'] = $this->default_image;
		}

		public function render_content() {
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php if ( $this->description ) : ?>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php endif; ?>
			<div class="doduri-focus-box is-empty">
				<img alt="" draggable="false" />
				<span class="doduri-focus-dot" aria-hidden="true"></span>
				<span class="doduri-focus-empty">사진을 먼저 선택하세요</span>
			</div>
			<div class="doduri-focus-meta">
				<span class="doduri-focus-val"></span>
				<button type="button" class="button-link doduri-focus-reset">가운데로 초기화</button>
			</div>
			<?php
		}
	}

	/**
	 * 3×3 위치 선택 컨트롤.
	 */
	class Doduri_Grid_Control extends WP_Customize_Control {
		/** @var string */
		public $type = 'doduri_grid';

		public function render_content() {
			$cells = array(
				'tl' => '왼쪽 위',
				'tc' => '가운데 위',
				'tr' => '오른쪽 위',
				'ml' => '왼쪽 가운데',
				'mc' => '정가운데',
				'mr' => '오른쪽 가운데',
				'bl' => '왼쪽 아래',
				'bc' => '가운데 아래',
				'br' => '오른쪽 아래',
			);
			$name  = '_customize-grid-' . $this->id;
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php if ( $this->description ) : ?>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php endif; ?>
			<div class="doduri-grid" role="radiogroup" aria-label="<?php echo esc_attr( $this->label ); ?>">
				<?php foreach ( $cells as $value => $title ) : ?>
					<label class="doduri-grid-cell" title="<?php echo esc_attr( $title ); ?>">
						<input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php $this->link(); ?> <?php checked( $this->value(), $value ); ?> />
						<span class="screen-reader-text"><?php echo esc_html( $title ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
			<?php
		}
	}
}
add_action( 'customize_register', 'doduri_define_customizer_controls', 0 );

/**
 * 사용자 정의하기(왼쪽 패널) 스크립트·스타일.
 */
function doduri_customizer_controls_assets() {
	$js  = '/assets/js/customizer-controls.js';
	$css = '/assets/css/customizer-controls.css';
	wp_enqueue_style( 'doduri-customizer-controls', DODURI_THEME_URI . $css, array(), filemtime( DODURI_THEME_DIR . $css ) );
	wp_enqueue_script( 'doduri-customizer-controls', DODURI_THEME_URI . $js, array( 'customize-controls', 'jquery' ), filemtime( DODURI_THEME_DIR . $js ), true );
}
add_action( 'customize_controls_enqueue_scripts', 'doduri_customizer_controls_assets' );

/**
 * 미리보기(오른쪽 화면) 스크립트 — 위치·문구 설정을 새로고침 없이 반영.
 */
function doduri_customizer_preview_assets() {
	$js = '/assets/js/customizer-preview.js';
	wp_enqueue_script( 'doduri-customizer-preview', DODURI_THEME_URI . $js, array( 'customize-preview', 'jquery' ), filemtime( DODURI_THEME_DIR . $js ), true );
	wp_localize_script(
		'doduri-customizer-preview',
		'doduriPreview',
		array(
			'slots'     => DODURI_IMAGE_SLOTS,
			'groups'    => array_keys( doduri_page_groups() ),
			// 문구 글꼴·색상: [ { prefix, selector, fields: key => [ 종류, CSS 변수, 기본값 ] } ]
			'textStyles' => array_values(
				array_map(
					function ( $g ) {
						return array(
							'prefix'   => $g['prefix'],
							'selector' => $g['selector'],
							'fields'   => array_map(
								function ( $f ) {
									return array( $f[0], $f[1], $f[3] );
								},
								$g['fields']
							),
						);
					},
					doduri_text_style_groups()
				)
			),
		)
	);
}
add_action( 'customize_preview_init', 'doduri_customizer_preview_assets' );
