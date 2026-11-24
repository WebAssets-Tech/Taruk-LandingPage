(function ($) {
	"use strict";

	$(window).on('load', function () {

		/* ========================================================== */
		/*   Navigation Background Color                              */
		/* ========================================================== */
		$(window).on('scroll', function () {
			if ($(this).scrollTop() > 450) {
				$('.navbar-fixed-top').addClass('opaque');
			} else {
				$('.navbar-fixed-top').removeClass('opaque');
			}
		});

		/* ========================================================== */
		/*   Hide Responsive Navigation On-Click                      */
		/* ========================================================== */
		$(".navbar-nav li a").on('click', function () {
			$(".navbar-collapse").collapse('hide');
		});

		/* ========================================================== */
		/*   Navigation Color                                         */
		/* ========================================================== */
		if ($.fn.onePageNav && $('#navbarCollapse').length) {
			$('#navbarCollapse').onePageNav({
				filter: ':not(.external)'
			});
		}

		/* ========================================================== */
		/*   SmoothScroll                                             */
		/* ========================================================== */
		$(".navbar-nav li a, a.scrool").on('click', function (e) {
			var full_url = this.href;
			var parts = full_url.split("#");
			var trgt = parts[1];
			if (trgt && $("#" + trgt).length) {
				var target_offset = $("#" + trgt).offset();
				var target_top = target_offset.top;
				$('html,body').animate({ scrollTop: target_top - 70 }, 1000);
				return false;
			}
		});

		/* ========================================================== */
		/*   Register                                                 */
		/* ========================================================== */
		$('#register-form').each(function () {
			var form = $(this);
			form.submit(function (e) {
				if (!e.isDefaultPrevented()) {
					jQuery.post(this.action, {
						'names': $('input[name="register_names"]').val(),
						'email': $('input[name="register_email"]').val(),
						'message': $('textarea[name="register_message"]').val(),
					}, function () {
						form.fadeOut('fast', function () {
							$(this).siblings('p.register_success_box').show();
						});
					});
					e.preventDefault();
				}
			});
		});

		/* ========================================================== */
		/*   Contact                                                  */
		/* ========================================================== */
		$('#contact-form').each(function () {
			var form = $(this);
			form.submit(function (e) {
				if (!e.isDefaultPrevented()) {
					jQuery.post(this.action, {
						'names': $('input[name="contact_names"]').val(),
						'email': $('input[name="contact_email"]').val(),
						'phone': $('input[name="contact_phone"]').val(),
						'message': $('textarea[name="contact_message"]').val(),
					}, function () {
						form.fadeOut('fast', function () {
							$(this).siblings('p').show();
						});
					});
					e.preventDefault();
				}
			});
		});

	});

	/* ========================================================== */
	/*   Popup-Gallery                                            */
	/* ========================================================== */
	if ($.fn.magnificPopup) {
		$('.popup-gallery').find('a.popup1').magnificPopup({
			type: 'image',
			gallery: { enabled: true }
		});

		$('.popup-gallery').find('a.popup2').magnificPopup({
			type: 'image',
			gallery: { enabled: true }
		});

		$('.popup-gallery').find('a.popup3').magnificPopup({
			type: 'image',
			gallery: { enabled: true }
		});

		$('.popup-gallery').find('a.popup4').magnificPopup({
			type: 'iframe',
			gallery: { enabled: false }
		});
	}

	/* ========================================================== */
	/*   Google Reviews Swiper Slider                             */
	/* ========================================================== */
	function initGoogleReviewsSlider() {
		if (typeof Swiper !== 'undefined' && $('.trk-google-reviews-slider').length) {
			var grCount = $('.trk-google-reviews-slider .swiper-slide').length;
			new Swiper('.trk-google-reviews-slider', {
				slidesPerView: 1,
				spaceBetween: 24,
				loop: grCount > 3,
				autoplay: {
					delay: 4500,
					disableOnInteraction: false,
					pauseOnMouseEnter: true,
				},
				navigation: {
					nextEl: '.gr_arrow_next',
					prevEl: '.gr_arrow_prev',
				},
				pagination: {
					el: '.gr_pagination',
					clickable: true,
				},
				breakpoints: {
					640: {
						slidesPerView: 1,
					},
					768: {
						slidesPerView: 2,
					},
					1024: {
						slidesPerView: 3,
					},
				},
			});
		}
	}

	/* ========================================================== */
	/*   Persona Circuit Filter Tabs (Native Plugin-Free)         */
	/* ========================================================== */
	function initPersonaTabs() {
		$('.kht-persona-tab').on('click', function () {
			var filter = String($(this).data('filter') || $(this).attr('data-filter') || 'all').toLowerCase();
			$('.kht-persona-tab').removeClass('active');
			$(this).addClass('active');

			if (filter === 'all') {
				$('.kht-master-card').removeClass('is-hidden').fadeIn(250);
			} else {
				$('.kht-master-card').each(function () {
					var personas = String($(this).attr('data-persona') || $(this).data('persona') || '').toLowerCase();
					var personaList = personas.split(/\s+/);
					if (personaList.indexOf(filter) !== -1 || personas.indexOf(filter) !== -1) {
						$(this).removeClass('is-hidden').fadeIn(250);
					} else {
						$(this).addClass('is-hidden').fadeOut(150);
					}
				});
			}
		});
	}

	/* ========================================================== */
	/*   Stays & Fleet Proof Tabs (Native Plugin-Free)            */
	/* ========================================================== */
	function initQualityProofTabs() {
		$('.kht-proof-tab-btn').on('click', function () {
			var target = $(this).data('proof-target');
			$('.kht-proof-tab-btn').removeClass('active');
			$(this).addClass('active');

			$('.kht-proof-pane').removeClass('active');
			$('#proof-' + target).addClass('active');
		});
	}

	/* ========================================================== */
	/*   Modal Close Triggers Fallback                            */
	/* ========================================================== */
	function initModalCloseHandlers() {
		$(document).on('click', '.kht-modal-close, .kht-modal-close-btn', function (e) {
			e.preventDefault();
			var $modal = $(this).closest('.modal');
			if ($modal.length && typeof $modal.modal === 'function') {
				$modal.modal('hide');
			}
		});
	}

	/* ========================================================== */
	/*   Kashmir Photo Gallery Carousel (Swiper) & Lightbox       */
	/* ========================================================== */
	function initGallerySlider() {
		if (typeof Swiper === 'undefined' || !$('.kht-gallery-slider').length) return;

		var slideCount = $('.kht-gallery-slider .swiper-slide').length;
		var gallerySwiper = new Swiper('.kht-gallery-slider', {
			slidesPerView: 1.2,
			spaceBetween: 16,
			speed: 400,
			rewind: true,
			grabCursor: true,
			autoplay: {
				delay: 600,
				disableOnInteraction: false,
				pauseOnMouseEnter: true,
			},
			navigation: {
				nextEl: '.kht-gallery-next',
				prevEl: '.kht-gallery-prev',
			},
			pagination: {
				el: '.kht-gallery-pagination',
				clickable: true,
			},
			breakpoints: {
				480: {
					slidesPerView: 2,
					spaceBetween: 18,
				},
				768: {
					slidesPerView: 3,
					spaceBetween: 20,
				},
				1200: {
					slidesPerView: 4,
					spaceBetween: 24,
				},
			},
		});

		// Interactive category filter tabs for Swiper
		$('.kht-gallery-tab').on('click', function () {
			var filter = $(this).data('filter');
			$('.kht-gallery-tab').removeClass('active');
			$(this).addClass('active');

			var $slides = $('.kht-gallery-slider .swiper-slide');
			if (filter === 'all') {
				$slides.show();
			} else {
				$slides.each(function () {
					var catStr = String($(this).data('category') || '').trim();
					var cats = catStr.split(/\s+/);
					if (cats.indexOf(filter) !== -1 || catStr === filter) {
						$(this).show();
					} else {
						$(this).hide();
					}
				});
			}
			gallerySwiper.update();
			gallerySwiper.slideTo(0);
		});

		// Magnific Popup Lightbox Zoom
		if ($.fn.magnificPopup && $('.popup-gallery-link').length) {
			$('.kht-gallery-slider').magnificPopup({
				delegate: 'a.popup-gallery-link',
				type: 'image',
				mainClass: 'mfp-fade',
				removalDelay: 250,
				closeOnContentClick: false,
				closeBtnInside: false,
				gallery: {
					enabled: true,
					navigateByImgClick: true,
					preload: [0, 1]
				},
				image: {
					titleSrc: function (item) {
						var title = item.el.attr('title') || '';
						return '<div class="mfp-title-wrap"><span class="mfp-custom-title">' + title + '</span></div>';
					}
				}
			});
		}
	}

	/* ========================================================== */
	/*   DOM Ready Initializations                                */
	/* ========================================================== */
	$(function () {
		initGoogleReviewsSlider();
		initPersonaTabs();
		initQualityProofTabs();
		initGallerySlider();
		initModalCloseHandlers();
	});

})(jQuery);
