jQuery(function ($) {
	function initLogoCarousel(context) {
		$('.logo-carousel__slider', context).each(function () {
			var $slider = $(this);

			if ($slider.closest('.acf-block-preview').length) {
				return;
			}

			if ($slider.hasClass('swiper-initialized')) {
				return;
			}

			new Swiper(this, {
				loop: true,
				navigation: false,
				pagination: false,
				allowTouchMove: false,
				freeMode: true,
				slidesPerView: 3,
				slidesPerGroup: 1,
				spaceBetween: 20,
				speed: 5000,
				autoplay: {
					delay: 1,
					disableOnInteraction: false,
					pauseOnMouseEnter: false
				},
				breakpoints: {
					600: {
						slidesPerView: 5
					},
					1280: {
						slidesPerView: 8
					},
					1700: {
						slidesPerView: 9
					}
				}
			});
		});
	}

	$(document).ready(function () {
		initLogoCarousel(document);
	});

	if (window.acf) {
		window.acf.addAction('render_block_preview/type=logo-carousel', function (block) {
			return;
		});
	}
});
