/**
 * Trình soạn thảo khối: dựng các khối GGStudio (blocks/<tên>/) bằng JS thuần, không cần công cụ build.
 *
 * - Thuộc tính, tên, nhóm của khối lấy từ blocks/<tên>/block.json (WordPress tự gửi sang).
 * - Ô chỉnh ở cột phải lấy từ blocks/<tên>/fields.php (window.tmdtBlockFields, xem inc/blocks.php).
 * - Vùng soạn thảo hiện bản xem trước thật do PHP vẽ (ServerSideRender gọi blocks/<tên>/render.php).
 * - Khối động: không lưu HTML vào nội dung Trang, chỉ lưu thuộc tính (save trả về null).
 *
 * Kiểu ô chỉnh (khóa "type"): text, textarea, number, select (options), toggle, media (ảnh trong Thư viện),
 * items (danh sách mục lặp lại, mỗi mục có các ô con trong "fields"; thêm/xoá/đổi thứ tự được).
 * Ô có khóa "panel" được gom vào khung riêng ở cột phải.
 */
(function (wp) {
	'use strict';

	if (!wp || !wp.blocks || !wp.element || !window.tmdtBlockFields) {
		return;
	}

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;
	var ServerSideRender = wp.serverSideRender;

	var assign = function (target) {
		for (var i = 1; i < arguments.length; i++) {
			var src = arguments[i];
			if (src) {
				Object.keys(src).forEach(function (k) { target[k] = src[k]; });
			}
		}
		return target;
	};

	/* Ảnh trong Thư viện: nút chọn / đổi / bỏ ảnh. Giá trị lưu là ID ảnh. */
	var MediaField = function (props) {
		var field = props.field;
		var id = parseInt(props.value, 10) || 0;
		var media = wp.data && id ? wp.data.select('core').getMedia(id) : null;
		var url = media && media.source_url ? media.source_url : '';

		return el(c.BaseControl, { label: field.label, help: field.help, __nextHasNoMarginBottom: true },
			el('div', { style: { display: 'flex', gap: '8px', alignItems: 'center', flexWrap: 'wrap' } },
				url ? el('img', { src: url, alt: '', style: { width: '64px', height: '64px', objectFit: 'cover', borderRadius: '4px' } }) : null,
				el(be.MediaUploadCheck, null,
					el(be.MediaUpload, {
						allowedTypes: ['image'],
						value: id,
						onSelect: function (m) { props.onChange(m && m.id ? m.id : 0); },
						render: function (o) {
							return el(c.Button, { variant: 'secondary', onClick: o.open }, id ? __('Đổi ảnh', 'woodmart-child') : __('Chọn ảnh', 'woodmart-child'));
						}
					})
				),
				id ? el(c.Button, { variant: 'tertiary', isDestructive: true, onClick: function () { props.onChange(0); } }, __('Bỏ ảnh', 'woodmart-child')) : null
			)
		);
	};

	/* Danh sách mục lặp lại (các bước, các ý, phương thức thanh toán...). */
	var ItemsField = function (props) {
		var field = props.field;
		var items = Array.isArray(props.value) ? props.value : [];
		var label = field.itemLabel || __('Mục', 'woodmart-child');

		var change = function (next) { props.onChange(next); };
		var update = function (i, key, v) {
			change(items.map(function (it, j) {
				if (j !== i) { return it; }
				var copy = assign({}, it);
				copy[key] = v;
				return copy;
			}));
		};
		var move = function (i, step) {
			var j = i + step;
			if (j < 0 || j >= items.length) { return; }
			var next = items.slice();
			var tmp = next[i];
			next[i] = next[j];
			next[j] = tmp;
			change(next);
		};
		var remove = function (i) {
			change(items.filter(function (it, j) { return j !== i; }));
		};
		var add = function () {
			var blank = {};
			(field.fields || []).forEach(function (f) {
				blank[f.key] = undefined !== f['default'] ? f['default'] : '';
			});
			change(items.concat([blank]));
		};
		var canAdd = !field.max || items.length < field.max;

		return el('div', { className: 'tmdt-items' },
			field.help ? el('p', { style: { marginTop: 0, color: '#757575', fontSize: '12px' } }, field.help) : null,
			items.map(function (item, i) {
				return el(c.Card, { key: i, size: 'small', style: { marginBottom: '12px' } },
					el(c.CardHeader, { size: 'small' },
						el('strong', null, label + ' ' + (i + 1)),
						el('span', null,
							el(c.Button, { icon: 'arrow-up-alt2', label: __('Lên trên', 'woodmart-child'), size: 'small', disabled: 0 === i, onClick: function () { move(i, -1); } }),
							el(c.Button, { icon: 'arrow-down-alt2', label: __('Xuống dưới', 'woodmart-child'), size: 'small', disabled: i === items.length - 1, onClick: function () { move(i, 1); } }),
							el(c.Button, { icon: 'trash', label: __('Xoá mục', 'woodmart-child'), size: 'small', isDestructive: true, onClick: function () { remove(i); } })
						)
					),
					el(c.CardBody, { size: 'small' },
						(field.fields || []).map(function (sub) {
							return el('div', { key: sub.key, style: { marginBottom: '12px' } },
								control(sub, item[sub.key], function (v) { update(i, sub.key, v); })
							);
						})
					)
				);
			}),
			canAdd ? el(c.Button, { variant: 'secondary', icon: 'plus-alt2', onClick: add }, field.addLabel || __('Thêm mục', 'woodmart-child')) : null
		);
	};

	/* Một ô chỉnh theo kiểu. */
	function control(field, value, onChange) {
		var base = {
			label: field.label,
			help: field.help,
			__nextHasNoMarginBottom: true
		};

		switch (field.type) {
			case 'textarea':
				return el(c.TextareaControl, assign(base, { value: value || '', rows: field.rows || 3, onChange: onChange }));
			case 'select':
				return el(c.SelectControl, assign(base, { value: value || '', options: field.options || [], onChange: onChange, __next40pxDefaultSize: true }));
			case 'toggle':
				return el(c.ToggleControl, assign(base, { checked: !!value, onChange: onChange }));
			case 'number':
				return el(c.TextControl, assign(base, {
					type: 'number',
					min: field.min,
					max: field.max,
					value: undefined === value || null === value ? '' : String(value),
					onChange: function (v) { onChange('' === v ? 0 : parseInt(v, 10) || 0); },
					__next40pxDefaultSize: true
				}));
			case 'media':
				return el(MediaField, { field: field, value: value, onChange: onChange });
			case 'items':
				return el(ItemsField, { field: field, value: value, onChange: onChange });
			default:
				return el(c.TextControl, assign(base, { value: value || '', onChange: onChange, __next40pxDefaultSize: true }));
		}
	}

	/* Cột phải: khung "Nội dung" cho ô thường; mỗi ô có "panel" hoặc kiểu items một khung riêng. */
	function panels(fields, attributes, setAttributes) {
		var groups = [];
		var byTitle = {};
		fields.forEach(function (f) {
			var title = f.panel || ('items' === f.type ? f.label : __('Nội dung', 'woodmart-child'));
			if (!byTitle[title]) {
				byTitle[title] = { title: title, fields: [], open: !f.panel && 'items' !== f.type };
				groups.push(byTitle[title]);
			}
			byTitle[title].fields.push(f);
		});
		if (groups.length) {
			groups[0].open = true;
		}

		return groups.map(function (g) {
			return el(c.PanelBody, { key: g.title, title: g.title, initialOpen: g.open },
				g.fields.map(function (f) {
					var onChange = function (v) {
						var patch = {};
						patch[f.key] = v;
						setAttributes(patch);
					};
					var field = 'items' === f.type ? assign({}, f, { label: '' }) : f;
					return el('div', { key: f.key, style: { marginBottom: '16px' } }, control(field, attributes[f.key], onChange));
				})
			);
		});
	}

	/*
	 * Sửa chữ trực tiếp trên bản xem trước: render.php đánh dấu chữ bằng data-tmdt-edit="tên" (hàm tmdt_block_edit()).
	 * Bấm vào chữ → gõ; rời ra hoặc Enter → lưu vào thuộc tính; Esc → bỏ. "tên.2.ô" là ô của mục thứ 3 trong danh sách.
	 */
	function patchFor(attributes, path, value) {
		var parts = path.split('.');
		var patch = {};
		if (1 === parts.length) {
			patch[parts[0]] = value;
			return patch;
		}
		var list = Array.isArray(attributes[parts[0]]) ? attributes[parts[0]].slice() : [];
		var i = parseInt(parts[1], 10);
		if (!list[i]) { return null; }
		list[i] = assign({}, list[i]);
		list[i][parts[2]] = value;
		patch[parts[0]] = list;
		return patch;
	}

	function inlineHandlers(props) {
		var target = function (e) {
			var t = e.target;
			return t && t.closest ? t.closest('[data-tmdt-edit]') : null;
		};
		var finish = function (t, save) {
			if (!t.isContentEditable) { return; }
			var before = t.getAttribute('data-tmdt-before') || '';
			var text = t.textContent.replace(/\s+/g, ' ').trim();
			var html = t.tmdtBeforeHtml;
			t.removeAttribute('contenteditable');
			t.removeAttribute('data-tmdt-before');
			delete t.tmdtBeforeHtml;
			// Esc hoặc chữ không đổi: trả lại HTML cũ do máy chủ vẽ (giữ icon nằm trong chữ, vd nút có mũi tên).
			if (!save || text === before) {
				if ('string' === typeof html) { t.innerHTML = html; }
				return;
			}
			var patch = patchFor(props.attributes, t.getAttribute('data-tmdt-edit'), text);
			if (patch) { props.setAttributes(patch); }
		};

		return {
			onClick: function (e) {
				// Bản xem trước không mở link.
				if (e.target.closest && e.target.closest('a')) { e.preventDefault(); }
				var t = target(e);
				if (!t || t.isContentEditable) { return; }
				t.setAttribute('data-tmdt-before', t.textContent.replace(/\s+/g, ' ').trim());
				t.tmdtBeforeHtml = t.innerHTML;
				t.contentEditable = 'plaintext-only';
				if ('plaintext-only' !== t.contentEditable) { t.contentEditable = 'true'; }
				t.focus();
				var doc = t.ownerDocument;
				var range = doc.caretRangeFromPoint ? doc.caretRangeFromPoint(e.clientX, e.clientY) : null;
				if (range) {
					var sel = doc.getSelection();
					sel.removeAllRanges();
					sel.addRange(range);
				}
			},
			onBlur: function (e) {
				var t = target(e);
				if (t) { finish(t, true); }
			},
			onKeyDown: function (e) {
				var t = target(e);
				if (!t || !t.isContentEditable) { return; }
				// Phím gõ trong chữ không chạy phím tắt của trình soạn thảo (xoá khối, chuyển khối...).
				e.stopPropagation();
				if ('Enter' === e.key) {
					e.preventDefault();
					t.blur();
				} else if ('Escape' === e.key) {
					e.preventDefault();
					finish(t, false);
				}
			}
		};
	}

	function makeEdit(name, fields) {
		return function (props) {
			var blockProps = be.useBlockProps({ className: 'tmdt-editor-block' });
			return el(Fragment, null,
				fields.length ? el(be.InspectorControls, null, panels(fields, props.attributes, props.setAttributes)) : null,
				el('div', blockProps,
					// .tmdt-app: lớp gốc của giao diện GGStudio, để main.css áp dụng như ngoài web.
					el('div', assign({ className: 'tmdt-app tmdt-editor-preview' }, inlineHandlers(props)),
						el(ServerSideRender, {
							block: name,
							attributes: props.attributes,
							httpMethod: 'POST',
							skipBlockSupportAttributes: true
						})
					)
				)
			);
		};
	}

	// Tên, nhóm, thuộc tính đã có từ block.json (WordPress gửi sang trước), ở đây chỉ thêm phần soạn thảo.
	Object.keys(window.tmdtBlockFields).forEach(function (name) {
		wp.blocks.registerBlockType(name, {
			edit: makeEdit(name, window.tmdtBlockFields[name] || []),
			save: function () { return null; }
		});
	});
})(window.wp);
