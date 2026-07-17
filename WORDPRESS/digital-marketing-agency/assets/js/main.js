/**
 * Digital Marketing Agency Theme - main.js
 * Vanilla JS only (no jQuery / slider-plugin dependency) to keep the
 * theme lightweight and fast-loading.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		initMobileMenu();
		initTestimonialSliders();
		initContactForm();
	} );

	/* ---------------- Mobile menu toggle ---------------- */
	function initMobileMenu() {
		var toggle = document.getElementById( 'menu-toggle' );
		var nav = document.getElementById( 'site-navigation' );
		if ( ! toggle || ! nav ) return;

		toggle.addEventListener( 'click', function () {
			var isOpen = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		} );

		// Close menu when a link is clicked (mobile UX)
		nav.querySelectorAll( 'a' ).forEach( function ( link ) {
			link.addEventListener( 'click', function () {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
			} );
		} );
	}

	/* ---------------- Responsive testimonials slider ---------------- */
	function initTestimonialSliders() {
		document.querySelectorAll( '[data-dma-slider]' ).forEach( function ( slider ) {
			var track = slider.querySelector( '.dma-slider-track' );
			var slides = slider.querySelectorAll( '.dma-slide' );
			var dotsWrap = slider.querySelector( '[data-dma-dots]' );
			var prevBtn = slider.querySelector( '.dma-slider-prev' );
			var nextBtn = slider.querySelector( '.dma-slider-next' );
			var index = 0;
			var autoplayTimer;

			if ( ! track || slides.length === 0 ) return;

			// Build dots
			slides.forEach( function ( _, i ) {
				var dot = document.createElement( 'span' );
				if ( i === 0 ) dot.classList.add( 'is-active' );
				dot.addEventListener( 'click', function () {
					goTo( i );
				} );
				dotsWrap.appendChild( dot );
			} );

			function update() {
				track.style.transform = 'translateX(-' + ( index * 100 ) + '%)';
				dotsWrap.querySelectorAll( 'span' ).forEach( function ( dot, i ) {
					dot.classList.toggle( 'is-active', i === index );
				} );
			}

			function goTo( i ) {
				index = ( i + slides.length ) % slides.length;
				update();
				resetAutoplay();
			}

			function resetAutoplay() {
				clearInterval( autoplayTimer );
				autoplayTimer = setInterval( function () {
					goTo( index + 1 );
				}, 6000 );
			}

			if ( prevBtn ) prevBtn.addEventListener( 'click', function () { goTo( index - 1 ); } );
			if ( nextBtn ) nextBtn.addEventListener( 'click', function () { goTo( index + 1 ); } );

			// Basic touch swipe support for mobile
			var startX = 0;
			track.addEventListener( 'touchstart', function ( e ) { startX = e.touches[0].clientX; }, { passive: true } );
			track.addEventListener( 'touchend', function ( e ) {
				var diff = e.changedTouches[0].clientX - startX;
				if ( diff > 50 ) goTo( index - 1 );
				if ( diff < -50 ) goTo( index + 1 );
			} );

			update();
			resetAutoplay();
		} );
	}

	/* ---------------- Contact form: AJAX submit + validation ---------------- */
	function initContactForm() {
		var form = document.getElementById( 'dma-contact-form' );
		if ( ! form ) return;

		var responseBox = form.querySelector( '.dma-form-response' );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			clearErrors( form );
			responseBox.textContent = '';
			responseBox.className = 'dma-form-response';

			if ( ! clientSideValidate( form ) ) return;

			var submitBtn = form.querySelector( 'button[type="submit"]' );
			submitBtn.disabled = true;
			submitBtn.textContent = 'Sending...';

			var formData = new FormData( form );
			formData.append( 'action', 'dma_contact_form' );

			fetch( dmaData.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData,
			} )
				.then( function ( res ) { return res.json(); } )
				.then( function ( data ) {
					if ( data.success ) {
						responseBox.textContent = data.data.message;
						responseBox.className = 'dma-form-response success';
						form.reset();
					} else {
						responseBox.textContent = data.data.message || 'Something went wrong.';
						responseBox.className = 'dma-form-response error';
						if ( data.data.errors ) {
							Object.keys( data.data.errors ).forEach( function ( field ) {
								var el = form.querySelector( '[data-error-for="' + field + '"]' );
								if ( el ) el.textContent = data.data.errors[ field ];
							} );
						}
					}
				} )
				.catch( function () {
					responseBox.textContent = 'Network error. Please try again.';
					responseBox.className = 'dma-form-response error';
				} )
				.finally( function () {
					submitBtn.disabled = false;
					submitBtn.textContent = 'Send Message';
				} );
		} );
	}

	function clearErrors( form ) {
		form.querySelectorAll( '.field-error' ).forEach( function ( el ) { el.textContent = ''; } );
	}

	function clientSideValidate( form ) {
		var valid = true;
		var name = form.querySelector( '[name="name"]' );
		var email = form.querySelector( '[name="email"]' );
		var message = form.querySelector( '[name="message"]' );

		if ( ! name.value.trim() || name.value.trim().length < 2 ) {
			setError( form, 'name', 'Please enter your full name.' );
			valid = false;
		}
		if ( ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( email.value.trim() ) ) {
			setError( form, 'email', 'Please enter a valid email address.' );
			valid = false;
		}
		if ( ! message.value.trim() || message.value.trim().length < 10 ) {
			setError( form, 'message', 'Please enter a message of at least 10 characters.' );
			valid = false;
		}
		return valid;
	}

	function setError( form, field, msg ) {
		var el = form.querySelector( '[data-error-for="' + field + '"]' );
		if ( el ) el.textContent = msg;
	}
} )();
