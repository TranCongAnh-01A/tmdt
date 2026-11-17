/**
 * Trang chữ: mục lục gập trên mobile, tô mục đang đọc.
 * File nạp trên mọi trang GGStudio nên thoát sớm khi không có mục lục.
 */
( function () {
	'use strict';

	var toc = document.querySelector( '[data-toc]' );
	if ( ! toc ) {
		return;
	}

	var mobile = window.matchMedia( '(max-width: 900px)' );
	var links = Array.prototype.slice.call( toc.querySelectorAll( '.tmdt-toc__link' ) );

	// Mobile: mục lục gập sẵn, bấm một mục thì gập lại.
	if ( mobile.matches ) {
		toc.removeAttribute( 'open' );
	}
	links.forEach( function ( link ) {
		link.addEventListener( 'click', function () {
			if ( mobile.matches ) {
				toc.removeAttribute( 'open' );
			}
		} );
	} );

	// Tô mục đang đọc.
	var byId = {};
	var headings = [];
	links.forEach( function ( link ) {
		var id = decodeURIComponent( link.getAttribute( 'href' ).slice( 1 ) );
		var heading = document.getElementById( id );
		if ( heading ) {
			byId[ id ] = link;
			headings.push( heading );
		}
	} );

	function setActive( id ) {
		links.forEach( function ( link ) {
			link.classList.toggle( 'is-active', link === byId[ id ] );
		} );
	}

	if ( ! headings.length ) {
		return;
	}

	// Mục đang đọc = tiêu đề cuối cùng đã đi qua vạch 1/3 màn hình; cuộn hết trang thì là mục cuối.
	var ticking = false;
	function update() {
		ticking = false;
		var line = window.innerHeight / 3;
		var current = headings[ 0 ];
		var atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
		headings.forEach( function ( h ) {
			if ( h.getBoundingClientRect().top <= line ) {
				current = h;
			}
		} );
		setActive( atBottom ? headings[ headings.length - 1 ].id : current.id );
	}
	// Bấm mục lục thì tô ngay mục đó, không chờ cuộn xong.
	links.forEach( function ( link ) {
		link.addEventListener( 'click', function () {
			setActive( decodeURIComponent( link.getAttribute( 'href' ).slice( 1 ) ) );
		} );
	} );
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( update );
		}
	}, { passive: true } );
	update();
} )();
