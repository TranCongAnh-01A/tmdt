/* JS riêng trang hồ sơ Provider: nút "Xem tất cả" ở mục Sản phẩm đã làm (Editor). */
(function () {
	'use strict';

	Array.prototype.forEach.call(document.querySelectorAll('[data-works-toggle]'), function (btn) {
		var box = document.getElementById(btn.getAttribute('aria-controls'));
		if (!box) { return; }
		var more = box.querySelectorAll('[data-works-more]');
		var label = btn.textContent.trim();

		btn.addEventListener('click', function () {
			var open = 'true' !== btn.getAttribute('aria-expanded');
			Array.prototype.forEach.call(more, function (el) { el.hidden = !open; });
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			btn.textContent = open ? btn.getAttribute('data-less') : label;
		});
	});
})();

/* Phóng to ảnh / video (Minh chứng rank của Coach, Sản phẩm đã làm của Editor).
   Ở lưới, video chỉ là hình xem trước; bấm vào mới mở khung giữa màn hình và phát. */
(function () {
	'use strict';

	var dialog = document.querySelector('[data-zoom-dialog]');
	if (!dialog || 'function' !== typeof dialog.showModal) { return; }
	var stage = dialog.querySelector('[data-zoom-stage]');
	var opener = null;

	// Co / giãn ảnh, video: rộng tối đa 88% màn hình (điện thoại 96%, tối đa 1500px), cao tối đa 80%, giữ tỉ lệ.
	function fit() {
		var el = stage.firstChild;
		if (!el) { return; }
		var w = el.naturalWidth || el.videoWidth;
		var h = el.naturalHeight || el.videoHeight;
		if (!w || !h) { return; }
		var maxW = Math.min(window.innerWidth * (window.innerWidth <= 600 ? 0.96 : 0.88), 1500);
		var maxH = window.innerHeight * 0.8;
		var k = Math.min(maxW / w, maxH / h);
		el.style.width = Math.floor(w * k) + 'px';
		el.style.height = Math.floor(h * k) + 'px';
	}
	window.addEventListener('resize', function () {
		if (dialog.open) { fit(); }
	});

	// Gỡ nội dung (dừng hẳn video) và trả focus về ô vừa bấm.
	function cleanup() {
		var v = stage.querySelector('video');
		if (v) { v.pause(); }
		stage.innerHTML = '';
		if (opener) { opener.focus(); opener = null; }
	}

	function close() {
		if (dialog.open) { dialog.close(); }
		cleanup();
	}

	dialog.addEventListener('cancel', function (e) { // Phím Esc.
		e.preventDefault();
		close();
	});
	dialog.addEventListener('close', function () {
		if (stage.firstChild) { cleanup(); }
	});

	// Bấm ra ngoài nội dung (nền mờ) thì đóng.
	dialog.addEventListener('click', function (e) {
		if (e.target === dialog || e.target === stage) { close(); }
	});
	dialog.querySelector('[data-zoom-close]').addEventListener('click', close);

	document.addEventListener('click', function (e) {
		var link = e.target.closest ? e.target.closest('[data-zoom]') : null;
		if (!link) { return; }
		e.preventDefault();
		opener = link;

		var el;
		if ('video' === link.getAttribute('data-zoom')) {
			el = document.createElement('video');
			el.src = link.getAttribute('href');
			el.controls = true;
			el.autoplay = true;
			el.playsInline = true;
		} else {
			el = document.createElement('img');
			el.src = link.getAttribute('href');
			var thumb = link.querySelector('img');
			el.alt = thumb ? thumb.alt : '';
		}
		el.className = 'tmdt-zoom__media';
		el.addEventListener('VIDEO' === el.tagName ? 'loadedmetadata' : 'load', fit);
		stage.innerHTML = '';
		stage.appendChild(el);
		dialog.showModal();
		fit(); // Ảnh đã có trong bộ nhớ đệm thì không chờ sự kiện load.
		if ('VIDEO' === el.tagName) {
			var p = el.play();
			if (p && p.catch) { p.catch(function () {}); }
		}
	});
})();
