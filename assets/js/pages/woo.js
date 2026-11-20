/*
 * Trang "Đã nhận đơn" của WooCommerce (nạp kim cương): thẻ kết quả tự hỏi máy chủ mỗi 5 giây xem kim cương đã được cộng chưa.
 * Hỏi qua admin-ajax (action tmdt_topup_status, có nonce, chỉ chủ đơn xem được). Dừng khi đã cộng, đơn thất bại hoặc lỗi liên tiếp.
 */
(function () {
	'use strict';

	var card = document.querySelector('[data-tmdt-topup-card]');
	if (!card || 'pending' !== card.getAttribute('data-state')) {
		return;
	}

	var title = card.querySelector('[data-topup-title]');
	var text = card.querySelector('[data-topup-text]');
	var wallet = card.querySelector('[data-topup-wallet]');
	var errors = 0;
	var tries = 0;
	var timer = null;

	var finish = function (state, titleText, bodyText) {
		clearInterval(timer);
		card.setAttribute('data-state', state);
		card.classList.remove('is-pending');
		card.classList.add('is-' + state);
		if (title) { title.textContent = titleText; }
		if (text) { text.textContent = bodyText || ''; }
		if (wallet && 'done' === state) { wallet.hidden = false; }
	};

	var check = function () {
		tries += 1;
		var body = new FormData();
		body.append('action', 'tmdt_topup_status');
		body.append('order', card.getAttribute('data-order'));
		body.append('nonce', card.getAttribute('data-nonce'));

		fetch(card.getAttribute('data-ajax'), { method: 'POST', body: body, credentials: 'same-origin' })
			.then(function (res) { return res.json(); })
			.then(function (json) {
				if (!json || !json.success) { throw new Error('bad'); }
				errors = 0;
				if (json.data.credited) {
					finish('done', 'Đã cộng ' + json.data.gems + ' kim cương vào ví.', 'Số dư hiện tại: ' + json.data.balance + ' kim cương.');
				} else if (json.data.failed) {
					finish('failed', 'Đơn nạp không thành công.', 'Đơn đã bị huỷ hoặc hoàn tiền. Liên hệ hỗ trợ nếu bạn đã chuyển khoản.');
				}
			})
			.catch(function () {
				errors += 1;
				if (errors >= 3) { clearInterval(timer); }
			});

		// Dừng sau khoảng 30 phút; muốn xem tiếp thì tải lại trang.
		if (tries >= 360) { clearInterval(timer); }
	};

	timer = setInterval(check, 5000);
})();
