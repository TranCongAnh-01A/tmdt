/**
 * Đăng nhập / Đăng ký (GIAO DIỆN MINH HỌA).
 * - Nút hiện/ẩn mật khẩu.
 * - Kiểm tra ô ngay trên trình duyệt, báo lỗi dưới từng ô, đưa con trỏ về ô lỗi đầu tiên.
 * Không gửi dữ liệu đi đâu: form hợp lệ thì để main.js (data-demo-form) hiện dòng "bản minh họa".
 * Bản thật phải kiểm tra lại mọi thứ (tuổi, mật khẩu...) ở máy chủ.
 */
(function () {
	'use strict';

	var forms = document.querySelectorAll('[data-auth-form]');
	if (!forms.length) { return; }

	/* Hiện/ẩn mật khẩu */
	document.querySelectorAll('[data-pass-toggle]').forEach(function (btn) {
		var input = document.getElementById(btn.getAttribute('aria-controls'));
		if (!input) { return; }
		btn.hidden = false;
		btn.addEventListener('click', function () {
			var show = input.type === 'password';
			input.type = show ? 'text' : 'password';
			btn.setAttribute('aria-pressed', show ? 'true' : 'false');
			btn.setAttribute('aria-label', btn.getAttribute(show ? 'data-label-hide' : 'data-label-show'));
		});
	});

	function age(value) {
		var p = value.split('-');
		if (p.length !== 3) { return -1; }
		var y = +p[0], m = +p[1], d = +p[2];
		var now = new Date();
		var a = now.getFullYear() - y;
		if (now.getMonth() + 1 < m || (now.getMonth() + 1 === m && now.getDate() < d)) { a--; }
		return a;
	}

	/* Trả về '' nếu ô hợp lệ, ngược lại là câu báo lỗi. */
	function problem(input) {
		var kind = input.getAttribute('data-check');
		var v = input.type === 'checkbox' ? '' : input.value.trim();

		if (kind === 'box') { return input.checked ? '' : input.getAttribute('data-msg-required'); }
		if (!v) { return input.getAttribute('data-msg-required'); }

		var ok = true;
		if (kind === 'nick') { ok = v.length >= 2 && v.length <= 20; }
		if (kind === 'id') {
			ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) || /^(0|\+84)\d{9}$/.test(v.replace(/[\s.-]/g, ''));
		}
		if (kind === 'newpass') { ok = v.length >= 8 && /[A-Za-z]/.test(v) && /\d/.test(v); }
		if (kind === 'age') { var a = age(v); ok = a >= 18 && a < 120; }

		return ok ? '' : input.getAttribute('data-msg-invalid');
	}

	function show(input, msg) {
		var err = document.getElementById(input.id + '-err');
		if (msg) { input.setAttribute('aria-invalid', 'true'); } else { input.removeAttribute('aria-invalid'); }
		if (!err) { return; }
		err.querySelector('span').textContent = msg;
		err.hidden = !msg;
	}

	forms.forEach(function (form) {
		var inputs = form.querySelectorAll('[data-check]');

		inputs.forEach(function (input) {
			/* Sửa lại ô đang lỗi thì xoá lỗi ngay khi đã đúng; ô chưa lỗi thì chỉ kiểm tra khi rời ô. */
			input.addEventListener(input.type === 'checkbox' ? 'change' : 'input', function () {
				if (input.getAttribute('aria-invalid') === 'true' && !problem(input)) { show(input, ''); }
			});
			if (input.type !== 'checkbox') {
				input.addEventListener('blur', function () {
					if (input.value.trim()) { show(input, problem(input)); }
				});
			}
		});

		/* Bắt submit ở pha capture trên document để chạy trước listener data-demo-form của main.js. */
		document.addEventListener('submit', function (e) {
			if (e.target !== form) { return; }
			var first = null;
			var note = form.querySelector('.tmdt-demo-note');
			inputs.forEach(function (input) {
				var msg = problem(input);
				show(input, msg);
				if (msg && !first) { first = input; }
			});
			if (first) {
				e.preventDefault();
				e.stopImmediatePropagation();
				if (note) { note.hidden = true; }
				first.focus();
			}
		}, true);
	});
})();
