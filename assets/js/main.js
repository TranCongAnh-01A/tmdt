/**
 * JS giao diện GGStudio v2 (không phụ thuộc jQuery).
 * Các tương tác chỉ chạy trên trình duyệt: chưa gửi dữ liệu lên máy chủ.
 */
(function () {
	'use strict';

	var $ = function (sel, root) { return (root || document).querySelector(sel); };
	var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

	/* Menu avatar */
	$$('[data-dropdown]').forEach(function (box) {
		var btn = $('[data-dropdown-toggle]', box);
		var panel = btn && document.getElementById(btn.getAttribute('aria-controls'));
		if (!panel) { return; }

		var set = function (open) {
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			panel.hidden = !open;
		};

		btn.addEventListener('click', function (e) {
			e.stopPropagation();
			set(panel.hidden);
		});
		document.addEventListener('click', function (e) {
			if (!box.contains(e.target)) { set(false); }
		});
		document.addEventListener('keydown', function (e) {
			if ('Escape' === e.key && !panel.hidden) { set(false); btn.focus(); }
		});
	});

	/* Nhóm thu gọn (cột game, menu tài khoản) */
	$$('[data-collapse-toggle]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var open = 'true' !== btn.getAttribute('aria-expanded');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			btn.closest('[data-collapse]').classList.toggle('is-collapsed', !open);
		});
	});

	/* Hàng cuộn ngang "Đang online" */
	$$('[data-scroll-next]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var box = btn.closest('[data-scroller]');
			var end = box.scrollLeft + box.clientWidth >= box.scrollWidth - 4;
			box.scrollBy({ left: end ? -box.scrollWidth : box.clientWidth * 0.8, behavior: 'smooth' });
		});
	});

	/* Khối "Nổi bật" trang chủ: lọc Tất cả / Coach / Partner, hiện tối đa 4 thẻ. */
	$$('[data-feature]').forEach(function (box) {
		var buttons = $$('[data-feature-filter]', box);
		var cards = $$('[data-groups]', box);
		var show = function (key) {
			var n = 0;
			cards.forEach(function (card) {
				var ok = n < 4 && (' ' + card.getAttribute('data-groups') + ' ').indexOf(' ' + key + ' ') > -1;
				card.hidden = !ok;
				if (ok) { n++; }
			});
			buttons.forEach(function (b) {
				var on = b.getAttribute('data-feature-filter') === key;
				b.classList.toggle('is-active', on);
				b.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
		};
		buttons.forEach(function (b) {
			b.addEventListener('click', function () { show(b.getAttribute('data-feature-filter')); });
		});
		show('all');
		box.classList.add('is-ready');
	});

	/* Thẻ bên phải banner: xoay vòng Partner / Coach / Editor, dừng khi rê chuột hoặc khi người dùng chọn giảm chuyển động. */
	$$('[data-rotator]').forEach(function (box) {
		var items = $$('[data-rotator-item]', box);
		if (items.length < 2) { return; }
		box.classList.add('is-ready');
		var i = 0;
		var paused = false;
		var show = function (n) {
			i = n % items.length;
			items.forEach(function (el, k) { el.classList.toggle('is-active', k === i); });
		};
		box.addEventListener('mouseenter', function () { paused = true; });
		box.addEventListener('mouseleave', function () { paused = false; });
		box.addEventListener('focusin', function () { paused = true; });
		box.addEventListener('focusout', function () { paused = false; });
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
		window.setInterval(function () { if (!paused && !document.hidden) { show(i + 1); } }, 4500);
	});

	/* Hộp trò chuyện */
	var chat = $('[data-chat]');
	if (chat) {
		var drawer = chat.classList.contains('tmdt-chat--drawer');
		var backdrop = $('.tmdt-chat-backdrop');
		var lastFocus = null;

		var showThread = function (id) {
				var found = false;
				$$('[data-thread]', chat).forEach(function (t) {
					var on = t.getAttribute('data-thread') === id;
					t.hidden = !on;
					if (on) { found = true; }
				});
				$$('[data-conv]', chat).forEach(function (b) {
					var on = b.getAttribute('data-conv') === id;
					b.classList.toggle('is-active', on);
					b.setAttribute('aria-selected', on ? 'true' : 'false');
				});
				return found;
			};

			var openChat = function (open) {
			if (!drawer) { return; }
			chat.hidden = !open;
			if (backdrop) { backdrop.hidden = !open; }
			if (open) {
				lastFocus = document.activeElement;
				var input = $('.tmdt-thread:not([hidden]) input', chat);
				if (input) { input.focus(); }
			} else if (lastFocus) {
				lastFocus.focus();
			}
		};

		$$('[data-chat-open]').forEach(function (btn) {
			btn.addEventListener('click', function (e) {
				e.preventDefault();
				var who = btn.getAttribute('data-chat-with');
					if (drawer && who) { showThread(who); }
					if (drawer) { openChat(true); } else { var i = $('.tmdt-thread:not([hidden]) input', chat); if (i) { i.focus(); } }
			});
		});
		$$('[data-chat-close]').forEach(function (btn) {
			btn.addEventListener('click', function () { openChat(false); });
		});
		document.addEventListener('keydown', function (e) {
			if ('Escape' === e.key && drawer && !chat.hidden) { openChat(false); }
		});

		$$('[data-conv]', chat).forEach(function (btn) {
			btn.addEventListener('click', function () {
				var id = btn.getAttribute('data-conv');
				$$('[data-conv]', chat).forEach(function (b) {
					var on = b === btn;
					b.classList.toggle('is-active', on);
					b.setAttribute('aria-selected', on ? 'true' : 'false');
				});
				$$('[data-thread]', chat).forEach(function (t) {
					t.hidden = t.getAttribute('data-thread') !== id;
				});
			});
		});

		$$('[data-chat-form]', chat).forEach(function (form) {
			var list = $('[data-msgs]', form.parentNode);
			list.scrollTop = list.scrollHeight;
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				var input = $('input', form);
				var text = input.value.trim();
				if (!text) { return; }
				var li = document.createElement('li');
				li.className = 'tmdt-msg tmdt-msg--me';
				var p = document.createElement('p');
				p.textContent = text;
				var time = document.createElement('time');
				var now = new Date();
				time.textContent = ('0' + now.getHours()).slice(-2) + ':' + ('0' + now.getMinutes()).slice(-2);
				li.appendChild(p);
				li.appendChild(time);
				list.appendChild(li);
				list.scrollTop = list.scrollHeight;
				input.value = '';
			});
		});
	}

	/* Theo dõi trên hồ sơ */
	$$('[data-follow]').forEach(function (btn) {
		var label = $('[data-follow-label]', btn);
		var off = label.textContent;
		btn.addEventListener('click', function () {
			var on = 'true' !== btn.getAttribute('aria-pressed');
			btn.setAttribute('aria-pressed', on ? 'true' : 'false');
			label.textContent = on ? label.getAttribute('data-on') : off;
		});
	});

	$$('[data-unfollow]').forEach(function (btn) {
		var off = btn.textContent.trim();
		btn.addEventListener('click', function () {
			var row = btn.closest('.tmdt-row');
			var gone = row.classList.toggle('is-gone');
			row.style.opacity = gone ? '0.5' : '';
			btn.textContent = gone ? btn.getAttribute('data-on') : off;
		});
	});

	/* Thư viện ảnh trên hồ sơ */
	$$('[data-gallery]').forEach(function (box) {
		$$('[data-gallery-thumb]', box).forEach(function (thumb) {
			thumb.addEventListener('click', function () {
				var i = thumb.getAttribute('data-gallery-thumb');
				$$('[data-gallery-thumb]', box).forEach(function (t) { t.classList.toggle('is-active', t === thumb); });
				$$('[data-gallery-item]', box).forEach(function (img) { img.hidden = img.getAttribute('data-gallery-item') !== i; });
			});
		});
	});

	/* Chọn game trên hồ sơ */
	$$('[data-gamepick]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var wrap = btn.parentNode;
			$$('[data-gamepick]', wrap).forEach(function (b) {
				var on = b === btn;
				b.classList.toggle('is-active', on);
				b.setAttribute('aria-checked', on ? 'true' : 'false');
			});
			var name = $('[data-gamepick-name]');
			if (name) { name.textContent = btn.getAttribute('data-gamepick'); }
		});
	});

	/* Chọn hình thức (Coach) trên hồ sơ */
	$$('[data-modepick]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			$$('[data-modepick]', btn.parentNode).forEach(function (b) {
				var on = b === btn;
				b.classList.toggle('is-active', on);
				b.setAttribute('aria-checked', on ? 'true' : 'false');
			});
		});
	});

	/* Tab: [data-tab] bật [data-tab-panel] cùng tên trong cùng khối (nếu có). */
	$$('[data-tab]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var group = btn.parentNode;
			$$('[data-tab]', group).forEach(function (b) {
				var on = b === btn;
				b.classList.toggle('is-active', on);
				b.setAttribute('aria-selected', on ? 'true' : 'false');
			});

			var key = btn.getAttribute('data-tab');
			var scope = btn.closest('[data-tabs]') || btn.closest('.tmdt-account__main');
			if (!scope) { return; }

			var panels = $$('[data-tab-panel]', scope);
			if (panels.length) {
				panels.forEach(function (p) { p.hidden = p.getAttribute('data-tab-panel') !== key; });
			}

			if (scope.hasAttribute('data-filter-table')) {
				$$('tbody tr', scope).forEach(function (tr) {
					tr.hidden = 'all' !== key && tr.getAttribute('data-type') !== key;
				});
			}
		});
	});

	/* Bảng xếp hạng: bảng × khoảng thời gian */
	var rank = $('[data-rank]');
	if (rank) {
		var state = { board: 'spend', period: 'today' };
		var render = function () {
			$$('[data-board-panel]', rank).forEach(function (p) {
				p.hidden = p.getAttribute('data-board-panel') !== state.board + '-' + state.period;
			});
		};
		['board', 'period'].forEach(function (kind) {
			$$('[data-' + kind + ']', rank).forEach(function (btn) {
				btn.addEventListener('click', function () {
					state[kind] = btn.getAttribute('data-' + kind);
					$$('[data-' + kind + ']', rank).forEach(function (b) {
						var on = b === btn;
						b.classList.toggle('is-active', on);
						b.setAttribute('aria-selected', on ? 'true' : 'false');
					});
					render();
				});
			});
		});
	}

	/* Chọn nhãn game (tối đa N) */
	$$('[data-pick-max]').forEach(function (box) {
		// data-pick-max="0": chọn không giới hạn, ô đếm hiện "N <data-pick-unit>" thay vì "N/max".
		var max = parseInt(box.getAttribute('data-pick-max'), 10) || 0;
		var count = $('[data-pick-count]', box);
		$$('[data-pick]', box).forEach(function (chip) {
			chip.addEventListener('click', function () {
				var on = 'true' !== chip.getAttribute('aria-pressed');
				var picked = $$('[data-pick][aria-pressed="true"]', box).length;
				if (on && max && picked >= max) { return; }
				chip.setAttribute('aria-pressed', on ? 'true' : 'false');
				var n = $$('[data-pick][aria-pressed="true"]', box).length;
				if (count) { count.textContent = max ? n + '/' + max : n + ' ' + (count.getAttribute('data-pick-unit') || ''); }
			});
		});
	});

	/* Ô đồng ý điều khoản bật nút gửi */
	$$('[data-agree]').forEach(function (box) {
		var form = box.closest('form');
		var target = form && $('[data-agree-target]', form);
		if (!target) { return; }
		box.addEventListener('change', function () { target.disabled = !box.checked; });
	});

	/* Nạp kim cương: cập nhật số kim cương nhận được */
	$$('[data-topup]').forEach(function (form) {
		var out = $('[data-topup-gems] span', form);
		$$('input[name="goi"]', form).forEach(function (r) {
			r.addEventListener('change', function () {
				if (out) { out.textContent = Number(r.getAttribute('data-gems')).toLocaleString('vi-VN'); }
			});
		});
	});

	/* Form minh họa: không gửi đi, chỉ hiện dòng thông báo */
	$$('[data-demo-form]').forEach(function (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var note = $('.tmdt-demo-note', form);
			if (note) { note.hidden = false; }
		});
	});
	$$('[data-demo-action]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var note = $('.tmdt-demo-note', btn.closest('.tmdt-panel'));
			if (note) { note.hidden = false; }
		});
	});
})();
