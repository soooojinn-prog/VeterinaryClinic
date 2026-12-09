/**
 * 사용자 정의하기 미리보기 — 사진 위치 / 메인 문구 위치·정렬 / 배경 어둡기를 새로고침 없이 반영.
 * 메인 슬라이드 설정을 바꾸면 해당 슬라이드로 넘겨서 보여준다.
 */
(function (api, $) {
	'use strict';

	var cfg = window.doduriPreview || { slots: 5, groups: [] };

	function toPosition(val) {
		var p = String(val || '50,50').split(',');
		return (parseInt(p[0], 10) || 0) + '% ' + (parseInt(p[1], 10) || 0) + '%';
	}

	function slide(i) {
		return $('.hero-slide[data-slot="' + i + '"]');
	}

	function showSlide(i) {
		var s = slide(i);
		if (!s.length || s.hasClass('active')) {
			return;
		}
		$('.hero-dots .dot[data-index="' + s.data('index') + '"]').trigger('click');
	}

	function swapClass($el, prefix, value) {
		$el.removeClass(function (_, cls) {
			return (cls.match(new RegExp('\\b' + prefix + '\\S+', 'g')) || []).join(' ');
		}).addClass(prefix + value);
	}

	function bindSlot(i) {
		var base = 'doduri_hero_slide_' + i;

		api(base + '_focus', function (v) {
			v.bind(function (val) {
				slide(i).find('.hero-bg').css('background-position', toPosition(val));
				showSlide(i);
			});
		});
		api(base + '_text_pos', function (v) {
			v.bind(function (val) {
				swapClass(slide(i), 'hero-pos-', val);
				showSlide(i);
			});
		});
		api(base + '_text_align', function (v) {
			v.bind(function (val) {
				swapClass(slide(i), 'hero-align-', val);
				showSlide(i);
			});
		});
		api(base + '_dim', function (v) {
			v.bind(function (val) {
				slide(i).find('.hero-overlay').css('background-color', 'rgba(0,0,0,' + (parseInt(val, 10) || 0) / 100 + ')');
				showSlide(i);
			});
		});
	}

	for (var i = 1; i <= cfg.slots; i++) {
		bindSlot(i);
	}

	// 문구 글꼴·색상 (메인 #hero / 서브 .sub-page-header) → 대상 요소의 CSS 변수
	$.each(cfg.textStyles || {}, function (_, group) {
		$.each(group.fields, function (key, field) {
			var type = field[0];
			var cssVar = field[1];
			var def = String(field[2]);
			var extraVar = cssVar.replace('-shadow', '-extra-shadow');

			api(group.prefix + key, function (v) {
				v.bind(function (val) {
					val = String(val);
					$(group.selector).each(function () {
						var el = this;
						if (val === '' || val === def) {
							el.style.removeProperty(cssVar);
							if (type === 'shadow') {
								el.style.removeProperty(extraVar);
							}
							return;
						}
						if (type === 'color' || type === 'weight') {
							el.style.setProperty(cssVar, val);
							return;
						}
						var n = parseInt(val, 10) || 0;
						el.style.setProperty(cssVar, String(n / 100));
						if (type === 'shadow') {
							var extra = Math.max(0, n - 100) / 100;
							el.style.setProperty(extraVar, extra > 0 ? '0 1px 10px rgba(0,0,0,' + Math.round(60 * extra) / 100 + ')' : 'none');
						}
					});
				});
			});
		});
	});

	$.each(cfg.groups, function (_, group) {
		api('doduri_group_' + group + '_bg_focus', function (v) {
			v.bind(function (val) {
				$('.sub-page-header-bg[data-group="' + group + '"]').css('background-position', toPosition(val));
			});
		});
	});
})(wp.customize, jQuery);
