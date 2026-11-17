/* JS riêng nhóm trang "messages": Tin nhắn (danh sách / khung chat trên điện thoại) và Bảng xếp hạng. */
(function () {
	'use strict';

	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

	/* Hộp trò chuyện trên điện thoại: .is-thread = đang xem một khung chat, không có = đang xem danh sách.
	   Việc chọn cuộc trò chuyện và mở/đóng hộp trượt vẫn do main.js lo; ở đây chỉ đổi màn hiển thị. */
	var chat = $('[data-chat]');
	if (chat) {
		var setThread = function (on) {
			chat.classList.toggle('is-thread', on);
			if (on) {
				var list = $('.tmdt-thread:not([hidden]) [data-msgs]', chat);
				if (list) { list.scrollTop = list.scrollHeight; }
			}
		};

		$$('[data-conv]', chat).forEach(function (btn) {
			btn.addEventListener('click', function () { setThread(true); });
		});
		$$('[data-chat-back]', chat).forEach(function (btn) {
			btn.addEventListener('click', function () {
				setThread(false);
				var active = $('[data-conv].is-active', chat);
				if (active) { active.focus(); }
			});
		});
		$$('[data-chat-open]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (!chat.classList.contains('tmdt-chat--drawer')) { return; }
				// Nút không ghi người (nút chat nổi): trên hồ sơ Provider mở khung chat của người đó, trang khác mở danh sách.
				var conv = $('[data-conv="' + chat.getAttribute('data-chat-active') + '"]', chat);
				if (btn.getAttribute('data-chat-with')) {
					setThread(true);
				} else if (conv) {
					conv.click();
					var input = $('.tmdt-thread:not([hidden]) input', chat);
					if (input) { input.focus(); }
				} else {
					setThread(false);
				}
			});
		});
	}

	/* Bảng xếp hạng: bảng (Đại gia / Partner / Coach / Editor) × kỳ (tuần này / tháng này / tháng trước). */
	var rank = $('[data-ranking]');
	if (rank) {
		var activeOf = function (kind, fallback) {
			var b = $('[data-rank-' + kind + '].is-active', rank);
			return b ? b.getAttribute('data-rank-' + kind) : fallback;
		};
		var state = { board: activeOf('board', 'spend'), period: activeOf('period', 'month') };

		var render = function () {
			rank.setAttribute('data-tone', state.board);
			$$('[data-rank-panel]', rank).forEach(function (p) {
				p.hidden = p.getAttribute('data-rank-panel') !== state.board + '-' + state.period;
			});
		};

		['board', 'period'].forEach(function (kind) {
			var attr = 'data-rank-' + kind;
			var tabs = $$('[' + attr + ']', rank);
			tabs.forEach(function (btn, i) {
				btn.addEventListener('click', function () {
					state[kind] = btn.getAttribute(attr);
					tabs.forEach(function (b) {
						var on = b === btn;
						b.classList.toggle('is-active', on);
						b.setAttribute('aria-selected', on ? 'true' : 'false');
					});
					if (btn.scrollIntoView && btn.parentNode.scrollWidth > btn.parentNode.clientWidth) {
						btn.scrollIntoView({ block: 'nearest', inline: 'nearest' });
					}
					render();
				});
				// Mũi tên trái/phải chuyển tab.
				btn.addEventListener('keydown', function (e) {
					var step = 'ArrowRight' === e.key ? 1 : ('ArrowLeft' === e.key ? -1 : 0);
					if (!step) { return; }
					e.preventDefault();
					var next = tabs[(i + step + tabs.length) % tabs.length];
					next.focus();
					next.click();
				});
			});
		});
	}
})();
