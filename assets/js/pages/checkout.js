/**
 * Popup thanh toán (template-parts/checkout.php). Bấm phần tử có data-checkout="<id>" để mở.
 * Player / Coach: chọn game, số giờ (Coach: hình thức) → thanh toán. Editor: trả phí kết nối → mở khóa chat 1 giờ.
 * Bản minh họa: chỉ chạy trên trình duyệt, không gửi dữ liệu, không trừ kim cương thật.
 */
(function () {
	'use strict';

	var data = window.tmdtCheckout;

	/* Khách (chưa đăng nhập) bấm Thuê / Đặt lịch / Kết nối / chat / Theo dõi: chuyển tới trang Đăng nhập, xong quay lại trang này.
	   Đăng ký trước các sự kiện khác (pha capture) để không mở popup hay chat. */
	if (data && data.guest) {
		document.addEventListener('click', function (e) {
			var trigger = e.target.closest('[data-checkout], [data-chat-open], [data-follow]');
			if (!trigger) { return; }
			e.preventDefault();
			e.stopImmediatePropagation();
			window.location.href = data.loginUrl;
		}, true);
		return;
	}
	var dialog = document.querySelector('[data-checkout-dialog]');
	if (!data || !dialog || typeof dialog.showModal !== 'function') { return; }

	var $ = function (sel, root) { return (root || dialog).querySelector(sel); };
	var $$ = function (sel, root) { return Array.prototype.slice.call((root || dialog).querySelectorAll(sel)); };
	var t = data.i18n;
	var fmt = function (n) { return Number(n).toLocaleString('vi-VN'); };
	/* Số kim cương: cùng markup với tmdt_diamonds() (icon kim cương + số). */
	var dia = function (n) { return '<span class="tmdt-gem">' + data.gem + '<span>' + fmt(n) + '</span></span>'; };
	var sprintf = function (s) {
		var args = Array.prototype.slice.call(arguments, 1), i = 0;
		return s.replace(/%(\d)\$s|%s/g, function (m, n) { return String(args[n ? n - 1 : i++]); });
	};

	var current = null; // { id, p, mode: 'hire' | 'editor' }
	var hoursInput = $('[data-co-hours-input]');

	/* Phiên kết nối Editor đã trả trong lần xem trang này: id => thời điểm hết hạn. */
	var sessions = {};

	var hours = function () {
		var h = parseInt(hoursInput.value, 10);
		if (isNaN(h) || h < 1) { h = 1; }
		if (h > 12) { h = 12; }
		return h;
	};

	var total = function () {
		return current.mode === 'editor' ? data.fee : current.p.price * hours();
	};

	var refresh = function () {
		var sum = total();
		$('[data-co-total]').innerHTML = dia(sum);
		$('[data-co-balance]').innerHTML = dia(data.balance);
		var short = sum > data.balance;
		$('[data-co-short]').hidden = !short;
		var pay = $('[data-co-pay]');
		pay.disabled = short;
		pay.innerHTML = (current.mode === 'editor' ? t.payEdit : t.pay) + ' · ' + dia(sum);
	};

	var radio = function (name, value, label, checked) {
		var id = 'tmdt-co-' + name + '-' + Math.random().toString(36).slice(2, 7);
		var wrap = document.createElement('label');
		wrap.className = 'tmdt-checkout__opt';
		wrap.setAttribute('for', id);
		var input = document.createElement('input');
		input.type = 'radio';
		input.name = name;
		input.id = id;
		input.value = value;
		input.checked = !!checked;
		var span = document.createElement('span');
		span.textContent = label;
		wrap.appendChild(input);
		wrap.appendChild(span);
		return wrap;
	};

	/* Lấy lựa chọn đang có trên trang hồ sơ (game, hình thức) để popup chọn sẵn. */
	var pagePick = function (trigger) {
		var box = trigger.closest('.tmdt-profile') || document;
		var game = box.querySelector('[data-gamepick][aria-checked="true"]');
		var mode = box.querySelector('input[name="hinh-thuc"]:checked');
		return { game: game ? game.getAttribute('data-gamepick') : '', mode: mode ? parseInt(mode.value, 10) - 1 : 0 };
	};

	var open = function (id, trigger) {
		var p = data.people[id];
		if (!p) { return false; }
		current = { id: id, p: p, mode: p.type === 'editor' ? 'editor' : 'hire' };
		var pick = trigger ? pagePick(trigger) : { game: '', mode: 0 };

		dialog.setAttribute('data-type', p.type);
		$('[data-co-photo]').src = p.photo || $('[data-co-photo]').src;
		$('[data-co-title]').textContent = sprintf(p.type === 'editor' ? t.titleEdit : (p.type === 'coach' ? t.titleCoach : t.titleHire), p.name);
		$('[data-co-svc]').textContent = t[p.type] + (p.type === 'coach' && p.rank ? ' · ' + p.rank : '');

		$$('[data-co-only]').forEach(function (el) {
			var only = el.getAttribute('data-co-only');
			el.hidden = !(only === current.mode || (only === 'coach' && p.type === 'coach'));
		});

		var games = $('[data-co-games]');
		games.innerHTML = '';
		var list = p.games.length ? p.games : [t.anyGame];
		list.forEach(function (g, i) {
			games.appendChild(radio('game', g, g, pick.game ? g === pick.game : i === 0));
		});
		if (!games.querySelector(':checked')) { games.querySelector('input').checked = true; }

		var modes = $('[data-co-modes]');
		modes.innerHTML = '';
		data.modes.forEach(function (m, i) { modes.appendChild(radio('mode', String(i + 1), m, i === pick.mode)); });

		var steps = $('[data-co-steps]');
		steps.innerHTML = '';
		data.steps.forEach(function (s) { var li = document.createElement('li'); li.textContent = s; steps.appendChild(li); });

		hoursInput.value = 1;
		$('[data-co-price]').innerHTML = dia(p.price) + ' ' + t.perHour;
		$('[data-co-fee]').innerHTML = dia(data.fee);

		$('[data-co-step="pay"]').hidden = false;
		$('[data-co-step="done"]').hidden = true;
		refresh();
		dialog.showModal();
		return true;
	};

	/* Mở hộp chat (trượt) với một người, dùng nút ẩn có sẵn để main.js xử lý như mọi nút chat khác. */
	var openChat = function (id) {
		dialog.close();
		var drawerBtn = $('[data-co-chatbtn]');
		var conv = document.querySelector('.tmdt-chat--page [data-conv="' + id + '"]');
		if (conv) { conv.click(); return; } // Trang Tin nhắn: chuyển sang cuộc trò chuyện đó.
		drawerBtn.setAttribute('data-chat-with', String(id));
		drawerBtn.click();
	};

	/* Editor đã trả phí: mở khóa khung chat của người đó (cả hộp trượt và trang Tin nhắn). */
	var unlock = function (id) {
		sessions[id] = Date.now() + 60 * 60 * 1000;
		$$('[data-chat-lock="' + id + '"]', document).forEach(function (lock) {
			var thread = lock.closest('[data-thread]');
			var form = thread && thread.querySelector('[data-chat-form]');
			if (form) { form.hidden = false; }
			var note = document.createElement('p');
			note.className = 'tmdt-thread__session';
			note.setAttribute('role', 'status');
			note.textContent = sprintf(t.left, 60);
			lock.replaceWith(note);
		});
	};

	/* Bấm Thuê / Đặt lịch / Kết nối ở bất kỳ đâu (chạy trước các sự kiện khác để không chuyển trang). */
	document.addEventListener('click', function (e) {
		var trigger = e.target.closest('[data-checkout]');
		if (!trigger || dialog.contains(trigger)) { return; }
		var id = trigger.getAttribute('data-checkout');
		if (data.people[id] && data.people[id].type === 'editor' && sessions[id] > Date.now()) {
			e.preventDefault();
			openChat(id); // Đang trong phiên kết nối: mở chat luôn, không bắt trả lại.
			return;
		}
		if (open(id, trigger)) { e.preventDefault(); e.stopPropagation(); }
	}, true);

	$$('[data-co-hours]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			hoursInput.value = Math.min(12, Math.max(1, hours() + parseInt(btn.getAttribute('data-co-hours'), 10)));
			refresh();
		});
	});
	hoursInput.addEventListener('input', refresh);
	hoursInput.addEventListener('change', function () { hoursInput.value = hours(); refresh(); });

	$('[data-co-close]').addEventListener('click', function () { dialog.close(); });
	dialog.addEventListener('click', function (e) { if (e.target === dialog) { dialog.close(); } }); // bấm ra ngoài

	$('[data-co-chat]').addEventListener('click', function () { openChat(current.id); });
	$('[data-co-openchat]').addEventListener('click', function () { openChat(current.id); });

	$('[data-checkout-form]').addEventListener('submit', function (e) {
		e.preventDefault();
		if (total() > data.balance) { return; }
		data.balance -= total();
		var done = $('[data-co-done]');
		if (current.mode === 'editor') {
			unlock(current.id);
			done.textContent = sprintf(t.doneEdit, current.p.name);
		} else {
			done.textContent = sprintf(t.doneHire, current.p.name, hours());
		}
		$('[data-co-step="pay"]').hidden = true;
		$('[data-co-step="done"]').hidden = false;
		$('[data-co-openchat]').focus();
	});
})();
