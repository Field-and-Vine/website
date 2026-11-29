/**
 * The larger view of a Project's or Listing's photos. Tapping or clicking a
 * gallery photo opens the complete photo, uncropped, as large as the screen
 * allows, with Previous and Next. The arrow keys move between photos, Escape
 * closes it, and closing returns focus to the photo that opened it. Nothing
 * in it moves or animates.
 *
 * Each photo becomes a button only once this script runs, so without it the
 * photos show as they are.
 */
( function () {
	'use strict';

	var photos = Array.prototype.slice.call( document.querySelectorAll( '.fv-entry-photos .fv-photo img' ) );
	if ( ! photos.length || typeof HTMLDialogElement !== 'function' ) {
		return;
	}

	var viewer = document.createElement( 'dialog' );
	viewer.className = 'fv-viewer';
	viewer.setAttribute( 'aria-label', 'Photos' );
	viewer.innerHTML =
		'<div class="fv-viewer-bar">' +
			'<p class="fv-viewer-count" aria-live="polite"></p>' +
			'<button type="button" class="fv-viewer-button fv-viewer-close">Close</button>' +
		'</div>' +
		'<figure class="fv-viewer-photo"><img alt="" decoding="async"><figcaption class="fv-viewer-caption"></figcaption></figure>' +
		'<div class="fv-viewer-nav">' +
			'<button type="button" class="fv-viewer-button fv-viewer-prev"><span aria-hidden="true">←</span>Previous<span class="fv-visually-hidden"> photo</span></button>' +
			'<button type="button" class="fv-viewer-button fv-viewer-next">Next<span class="fv-visually-hidden"> photo</span><span aria-hidden="true">→</span></button>' +
		'</div>';
	document.body.appendChild( viewer );

	var image = viewer.querySelector( '.fv-viewer-photo img' );
	var caption = viewer.querySelector( '.fv-viewer-caption' );
	var count = viewer.querySelector( '.fv-viewer-count' );
	var frame = viewer.querySelector( '.fv-viewer-photo' );
	var current = 0;
	var opener = null;

	// The width the photo shows at, so the browser picks a file large enough for it.
	function shownWidth( photo ) {
		var width = parseInt( photo.getAttribute( 'width' ), 10 );
		var height = parseInt( photo.getAttribute( 'height' ), 10 );
		var box = frame.getBoundingClientRect();
		var boxWidth = box.width || window.innerWidth;
		var boxHeight = box.height || window.innerHeight;
		if ( ! width || ! height ) {
			return Math.round( boxWidth );
		}
		return Math.round( Math.min( boxWidth, boxHeight * width / height ) );
	}

	function show( index ) {
		current = ( index + photos.length ) % photos.length;
		var photo = photos[ current ];
		var figure = photo.closest( 'figure' );
		var text = figure ? figure.querySelector( 'figcaption' ) : null;

		image.removeAttribute( 'src' );
		image.removeAttribute( 'srcset' );
		image.alt = photo.alt || '';
		if ( photo.getAttribute( 'width' ) && photo.getAttribute( 'height' ) ) {
			image.setAttribute( 'width', photo.getAttribute( 'width' ) );
			image.setAttribute( 'height', photo.getAttribute( 'height' ) );
		}
		if ( photo.getAttribute( 'srcset' ) ) {
			image.setAttribute( 'sizes', shownWidth( photo ) + 'px' );
			image.setAttribute( 'srcset', photo.getAttribute( 'srcset' ) );
		}
		image.src = photo.getAttribute( 'src' );
		image.classList.toggle( 'is-plan', !! ( figure && figure.classList.contains( 'fv-plan' ) ) );

		caption.textContent = text ? text.textContent.trim() : '';
		caption.hidden = '' === caption.textContent;
		count.textContent = 'Photo ' + ( current + 1 ) + ' of ' + photos.length;
		viewer.classList.toggle( 'has-one', photos.length < 2 );
	}

	function open( index, button ) {
		opener = button;
		viewer.showModal();
		show( index );
	}

	photos.forEach( function ( photo, index ) {
		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'fv-photo-open';
		photo.parentNode.insertBefore( button, photo );
		button.appendChild( photo );

		var hint = document.createElement( 'span' );
		hint.className = 'fv-visually-hidden';
		hint.textContent = photo.alt ? ', view larger' : 'View photo ' + ( index + 1 ) + ' larger';
		button.appendChild( hint );

		button.addEventListener( 'click', function () {
			open( index, button );
		} );
	} );

	viewer.querySelector( '.fv-viewer-close' ).addEventListener( 'click', function () {
		viewer.close();
	} );
	viewer.querySelector( '.fv-viewer-prev' ).addEventListener( 'click', function () {
		show( current - 1 );
	} );
	viewer.querySelector( '.fv-viewer-next' ).addEventListener( 'click', function () {
		show( current + 1 );
	} );

	viewer.addEventListener( 'keydown', function ( event ) {
		if ( 'ArrowLeft' === event.key ) {
			event.preventDefault();
			show( current - 1 );
		} else if ( 'ArrowRight' === event.key ) {
			event.preventDefault();
			show( current + 1 );
		}
	} );

	// A sideways swipe on the photo moves to the previous or next one.
	var startX = null;
	var startY = null;
	frame.addEventListener( 'pointerdown', function ( event ) {
		if ( 'mouse' !== event.pointerType ) {
			startX = event.clientX;
			startY = event.clientY;
		}
	} );
	frame.addEventListener( 'pointerup', function ( event ) {
		if ( null === startX ) {
			return;
		}
		var dx = event.clientX - startX;
		var dy = event.clientY - startY;
		startX = null;
		if ( Math.abs( dx ) > 50 && Math.abs( dx ) > Math.abs( dy ) ) {
			show( dx < 0 ? current + 1 : current - 1 );
		}
	} );
	frame.addEventListener( 'pointercancel', function () {
		startX = null;
	} );

	viewer.addEventListener( 'close', function () {
		image.removeAttribute( 'src' );
		image.removeAttribute( 'srcset' );
		if ( opener ) {
			opener.focus();
		}
	} );
}() );
