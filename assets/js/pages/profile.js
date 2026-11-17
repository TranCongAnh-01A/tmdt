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
