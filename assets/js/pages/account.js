/*
 * JS riêng khu tài khoản (trang 10–17). Chạy sau main.js. Phần lớn là giao diện minh họa; form Trở thành Provider gửi thật (inc/provider-apply.php).
 */
(function () {
	'use strict';

	var $ = function (sel, root) { return (root || document).querySelector(sel); };
	var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
	var num = function (n) { return Number(n).toLocaleString('vi-VN'); };
	var vnd = function (n) { return num(n) + 'đ'; };

	/* Mobile: cuộn hàng menu tới mục đang mở */
	var current = $('.tmdt-accnav .is-current');
	var nav = $('.tmdt-accnav');
	if (current && nav && nav.scrollWidth > nav.clientWidth) {
		nav.scrollLeft = current.offsetLeft - 16;
	}

	/* Lọc theo dịch vụ: [data-acc-filter] ẩn/hiện [data-service] trong cùng [data-acc-filter-scope] */
	$$('[data-acc-filter-scope]').forEach(function (scope) {
		var buttons = $$('[data-acc-filter]', scope);
		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var key = btn.getAttribute('data-acc-filter');
				buttons.forEach(function (b) {
					var on = b === btn;
					b.classList.toggle('is-active', on);
					b.setAttribute('aria-pressed', on ? 'true' : 'false');
				});
				$$('[data-service]', scope).forEach(function (el) {
					el.hidden = 'all' !== key && el.getAttribute('data-service') !== key;
				});
				$$('[data-acc-filter-empty]', scope).forEach(function (p) {
					var list = p.previousElementSibling;
					p.hidden = !list || $$('[data-service]:not([hidden])', list).length > 0;
				});
			});
		});
	});

	/* Danh sách theo dõi: hủy / theo dõi lại trên thẻ */
	$$('[data-acc-unfollow]').forEach(function (btn) {
		// Chỉ đổi chữ trong nhãn để giữ icon trái tim.
		var label = btn.querySelector('[data-acc-unfollow-label]') || btn;
		var off = label.textContent.trim();
		btn.addEventListener('click', function () {
			var gone = 'true' !== btn.getAttribute('aria-pressed');
			btn.setAttribute('aria-pressed', gone ? 'true' : 'false');
			btn.closest('.tmdt-follow__item').classList.toggle('is-gone', gone);
			label.textContent = gone ? btn.getAttribute('data-on') : off;
		});
	});

	/* Công tắc Nhận khách */
	$$('[data-acc-switch]').forEach(function (input) {
		var label = input.parentNode.querySelector('[data-on]');
		input.addEventListener('change', function () {
			if (label) { label.textContent = label.getAttribute(input.checked ? 'data-on' : 'data-off'); }
		});
	});

	/* Xem trước ảnh chọn từ máy (ảnh bìa, ảnh đại diện, KYC) */
	$$('[data-acc-preview-input]').forEach(function (input) {
		input.addEventListener('change', function () {
			var box = input.closest('[data-acc-preview]');
			var img = box && $('[data-acc-preview-img]', box);
			if (!img || !input.files || !input.files[0]) { return; }
			img.src = URL.createObjectURL(input.files[0]);
			img.hidden = false;
			box.classList.add('has-image');
		});
	});

	/* Nhiều ảnh minh chứng: thêm ô ảnh nhỏ trước nút + */
	$$('[data-acc-files]').forEach(function (box) {
		var input = $('input[type="file"]', box);
		var add = input.closest('label');
		input.addEventListener('change', function () {
			// Mỗi lần chọn thay cả danh sách file của ô: xóa ảnh nhỏ cũ để khớp với file sẽ gửi.
			$$('.tmdt-uploads__thumb', box).forEach(function (old) { old.remove(); });
			Array.prototype.slice.call(input.files || []).forEach(function (file) {
				if (!/^image\//.test(file.type)) {
					// Video: không xem trước được bằng <img>, hiện tên file.
					var tile = document.createElement('span');
					tile.className = 'tmdt-uploads__thumb tmdt-uploads__thumb--file';
					tile.textContent = file.name;
					box.insertBefore(tile, add);
					return;
				}
				var img = document.createElement('img');
				img.className = 'tmdt-uploads__thumb';
				img.alt = '';
				img.src = URL.createObjectURL(file);
				box.insertBefore(img, add);
			});
		});
	});

	/* Gửi mã OTP (minh họa) */
	$$('.tmdt-phone [data-demo-action]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			btn.disabled = true;
			btn.textContent = 'Đã gửi mã (minh họa)';
		});
	});

	/* Trở thành Provider: hiện phần riêng theo dịch vụ, cộng phí, bật nút gửi */
	$$('[data-acc-apply]').forEach(function (form) {
		var boxes = $$('input[name="dich-vu[]"]', form);
		var agree = $('[data-acc-apply-agree]', form);
		var submit = $('[data-acc-apply-submit]', form);
		var total = $('[data-acc-apply-total]', form);
		var list = $('[data-acc-apply-list]', form);
		var topupLink = $('[data-acc-apply-topup]', form);
		var shortNote = $('[data-acc-apply-short]', form);
		var balance = Number(form.getAttribute('data-balance')) || 0;

		var update = function () {
			var sum = 0;
			var names = [];
			boxes.forEach(function (b) {
				var extra = $('[data-acc-extra="' + b.value + '"]', form);
				if (extra) { extra.hidden = !b.checked; }
				if (b.checked) {
					sum += Number(b.getAttribute('data-fee')) || 0;
					names.push(b.closest('label').querySelector('strong').textContent);
				}
			});
			if (total) { total.textContent = num(sum) + ' kim cương'; }
			if (list) { list.textContent = names.length ? names.join(' + ') : '—'; }
			// Thiếu kim cương: ẩn nút gửi, hiện nút Nạp thêm kim cương (máy chủ vẫn kiểm tra lại khi gửi).
			var lacking = sum > balance;
			if (shortNote) { shortNote.hidden = !lacking; }
			if (topupLink) { topupLink.hidden = !lacking; }
			if (submit) {
				submit.hidden = lacking;
				submit.disabled = !names.length || !(agree && agree.checked);
			}
		};

		boxes.forEach(function (b) { b.addEventListener('change', update); });
		if (agree) { agree.addEventListener('change', update); }
		update();

		// Gửi thật: thêm phong cách Editor đã chọn vào form; khóa nút để không gửi hai lần.
		form.addEventListener('submit', function () {
			$$('input[data-style-pick]', form).forEach(function (el) { el.remove(); });
			$$('[data-pick][aria-pressed="true"]', form).forEach(function (chip) {
				var hidden = document.createElement('input');
				hidden.type = 'hidden';
				hidden.name = 'editor-styles[]';
				hidden.value = chip.textContent.trim();
				hidden.setAttribute('data-style-pick', '');
				form.appendChild(hidden);
			});
			if (submit) { setTimeout(function () { submit.disabled = true; }, 0); }
		});
	});

	/* Hồ sơ Provider: giới hạn số ô tích, nút lên/xuống đổi thứ tự sản phẩm, khóa nút khi đang gửi */
	$$('[data-acc-pprofile]').forEach(function (form) {
		$$('[data-pp-max]', form).forEach(function (group) {
			var max = parseInt(group.getAttribute('data-pp-max'), 10) || 0;
			var boxes = $$('input[type="checkbox"]', group);
			var sync = function () {
				var n = boxes.filter(function (b) { return b.checked; }).length;
				boxes.forEach(function (b) { b.disabled = max > 0 && n >= max && !b.checked; });
			};
			boxes.forEach(function (b) { b.addEventListener('change', sync); });
			sync();
		});

		var list = $('[data-pp-works]', form);
		if (list) {
			$$('[data-pp-move-box]', list).forEach(function (box) { box.hidden = false; });
			list.addEventListener('click', function (e) {
				var btn = e.target.closest('[data-pp-move]');
				var item = btn && btn.closest('[data-pp-work]');
				if (!item) { return; }
				var dir = parseInt(btn.getAttribute('data-pp-move'), 10);
				var sib = dir < 0 ? item.previousElementSibling : item.nextElementSibling;
				if (!sib) { return; }
				if (dir < 0) { list.insertBefore(item, sib); } else { list.insertBefore(sib, item); }
			});
		}

		form.addEventListener('submit', function () {
			var submit = $('[data-acc-pprofile-submit]', form);
			if (submit) { setTimeout(function () { submit.disabled = true; }, 0); }
		});
	});

	/* Nạp kim cương: tìm ID, cập nhật chi tiết đơn hàng */
	$$('[data-topup]').forEach(function (form) {
		var find = $('[data-acc-topup-find]', form);
		var idInput = $('[data-acc-topup-id]', form);
		var who = $('[data-acc-topup-who]', form);
		var miss = $('[data-acc-topup-miss]', form);
		var myId = idInput ? idInput.value.trim() : '';
		var whoHtml = who ? who.innerHTML : '';

		if (find && idInput) {
			// Tìm thật: hỏi máy chủ (admin-ajax, có nonce) xem ID thuộc tài khoản nào, chỉ nhận lại tên hiển thị.
			var search = function () {
				var id = idInput.value.trim();
				if (id === myId || '' === id) {
					if (who) { who.innerHTML = whoHtml; who.hidden = false; }
					if (miss) { miss.hidden = true; }
					return;
				}
				var body = new FormData();
				body.append('action', 'tmdt_topup_find');
				body.append('nonce', form.getAttribute('data-find-nonce') || '');
				body.append('id', id);
				fetch(form.getAttribute('data-ajax') || '', { method: 'POST', body: body, credentials: 'same-origin' })
					.then(function (res) { return res.json(); })
					.then(function (json) {
						var ok = !!(json && json.success && json.data && json.data.found);
						if (ok && who) {
							who.innerHTML = whoHtml;
							var av = who.querySelector('.tmdt-avatar');
							var nm = who.querySelector('strong');
							var sm = who.querySelector('small');
							if (av) { av.textContent = json.data.initials; }
							if (nm) { nm.textContent = json.data.name; }
							if (sm) { sm.textContent = 'ID ' + id + ' · nạp hộ tài khoản này'; }
						}
						if (who) { who.hidden = !ok; }
						if (miss) { miss.hidden = ok; }
					})
					.catch(function () {
						if (who) { who.hidden = true; }
						if (miss) { miss.hidden = false; }
					});
			};
			find.addEventListener('click', search);
			idInput.addEventListener('keydown', function (e) {
				if ('Enter' === e.key) { e.preventDefault(); search(); }
			});
		}

		var gems = $('[data-topup-gems]', form);
		var gemsHtml = gems ? gems.innerHTML : '';
		var set = function (key, text) {
			var el = $('[data-acc-sum="' + key + '"]', form);
			if (el) { el.textContent = text; }
		};

		$$('input[name="goi"]', form).forEach(function (r) {
			r.addEventListener('change', function () {
				set('pack', '1 × ' + vnd(r.value));
				set('unit', vnd(r.getAttribute('data-unit')) + '/kim cương');
				set('total', vnd(r.value));
				// main.js ghi đè cả icon kim cương: dựng lại từ mẫu ban đầu.
				if (gems && gemsHtml) {
					gems.innerHTML = gemsHtml;
					var n = gems.querySelector('.tmdt-gem > span');
					if (n) { n.textContent = num(r.getAttribute('data-gems')); }
				}
			});
		});
		$$('input[name="phuong-thuc"]', form).forEach(function (r) {
			r.addEventListener('change', function () { set('method', r.getAttribute('data-label')); });
		});
	});
})();
