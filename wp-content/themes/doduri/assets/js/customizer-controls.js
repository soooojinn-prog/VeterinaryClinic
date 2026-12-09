/**
 * 사용자 정의하기 — 사진 위치(초점) 컨트롤.
 * 미리보기 사진을 클릭하거나 ● 를 끌면 설정값 "x,y"(%) 가 바뀐다.
 */
(function (api, $) {
	'use strict';

	function clamp(n) {
		n = Math.round(Number(n));
		if (isNaN(n)) {
			return 50;
		}
		return Math.max(0, Math.min(100, n));
	}

	function parse(val) {
		var p = String(val || '50,50').split(',');
		return { x: clamp(p[0]), y: clamp(p[1]) };
	}

	// 색상 선택기 팔레트 — 흰색 / 검정 / 사이트 대표 갈색 계열
	if ($.wp && $.wp.wpColorPicker) {
		$.wp.wpColorPicker.prototype.options.palettes = ['#ffffff', '#000000', '#13100e', '#7a5d38', '#9e7b4f', '#c5a67a', '#f5efe6'];
	}

	// 우리 슬라이더(range) 옆에 현재 값 % 표시
	// (컨트롤은 섹션을 열 때 그려지므로 embedded 이후에 붙임)
	api.control.bind('add', function (control) {
		if (control.params.type !== 'range' || control.id.indexOf('doduri_') !== 0) {
			return;
		}
		control.deferred.embedded.done(function () {
			var input = control.container.find('input[type="range"]');
			if (!input.length || input.next('.doduri-range-val').length) {
				return;
			}
			var out = $('<span class="doduri-range-val"></span>').insertAfter(input);
			var show = function () {
				out.text(input.val() + '%');
			};
			input.on('input change', show);
			show();
		});
	});

	api.controlConstructor.doduri_focus = api.Control.extend({
		ready: function () {
			var control = this;
			var box = control.container.find('.doduri-focus-box');
			var img = box.find('img');
			var dot = box.find('.doduri-focus-dot');
			var label = control.container.find('.doduri-focus-val');
			var dragging = false;
			var ns = '.doduriFocus' + control.id.replace(/[^a-z0-9]/gi, '');

			function draw(val) {
				var p = parse(val);
				dot.css({ left: p.x + '%', top: p.y + '%' });
				label.text('가로 ' + p.x + '% · 세로 ' + p.y + '%');
			}

			function pointFrom(e) {
				var rect = img[0].getBoundingClientRect();
				var t = e.originalEvent && e.originalEvent.touches ? e.originalEvent.touches[0] : e;
				return clamp(((t.clientX - rect.left) / rect.width) * 100) + ',' +
					clamp(((t.clientY - rect.top) / rect.height) * 100);
			}

			draw(control.setting.get());
			control.setting.bind(draw);

			box.on('mousedown touchstart', function (e) {
				if (box.hasClass('is-empty')) {
					return;
				}
				dragging = true;
				control.setting.set(pointFrom(e));
				e.preventDefault();
			});
			$(document)
				.on('mousemove' + ns + ' touchmove' + ns, function (e) {
					if (dragging) {
						control.setting.set(pointFrom(e));
					}
				})
				.on('mouseup' + ns + ' touchend' + ns, function () {
					dragging = false;
				});

			control.container.find('.doduri-focus-reset').on('click', function () {
				control.setting.set('50,50');
			});

			// 같은 칸의 사진이 바뀌면 미리보기 사진도 교체
			function showImage(id) {
				var fallback = control.params.defaultImage;
				if (id && wp.media && wp.media.attachment) {
					var att = wp.media.attachment(id);
					att.fetch().done(function () {
						var sizes = att.get('sizes') || {};
						var src = (sizes.medium_large || sizes.large || sizes.full || {}).url || att.get('url');
						img.attr('src', src);
						box.removeClass('is-empty');
					});
				} else if (fallback) {
					img.attr('src', fallback);
					box.removeClass('is-empty');
				} else {
					img.removeAttr('src');
					box.addClass('is-empty');
				}
			}

			if (control.params.imageSetting) {
				api(control.params.imageSetting, function (setting) {
					showImage(setting.get());
					setting.bind(showImage);
				});
			} else {
				showImage(0);
			}
		}
	});
})(wp.customize, jQuery);
