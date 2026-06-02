jQuery(function ($) {
	function initTestimonials(context) {
		$('.testimonials__slider', context).each(function () {
			var $slider = $(this);

			if ($slider.closest('.acf-block-preview').length) {
				return;
			}

			if ($slider.hasClass('swiper-initialized')) {
				return;
			}

			var $block = $slider.closest('.testimonials');

			new Swiper(this, {
				loop: true,
				slidesPerView: 1,
				speed: 600,
				autoplay: {
					delay: 18000,
					disableOnInteraction: false
				},
				navigation: {
					prevEl: $block.find('.testimonials__arrow--prev')[0],
					nextEl: $block.find('.testimonials__arrow--next')[0]
				},
				pagination: {
					el: $block.find('.testimonials__pagination')[0],
					clickable: true
				}
			});
		});
	}

	$(document).ready(function () {
		initTestimonials(document);
	});

	if (window.acf) {
		window.acf.addAction('render_block_preview/type=testimonials', function (block) {
			return;
		});
	}
});
