/**
 * Theme js
 */


/*
 * Responsive menu
 */
 
(function($) {
	
	// Add class to site-header on scroll
	$(function() {
		var header = $(".site-header");
		$(window).scroll(function() {
			var scroll = $(window).scrollTop();

			if (scroll >= 100) {
				header.addClass("scroll");
			} else {
				header.removeClass("scroll");
			}
		});
	});

	// Responsive menu toggle
	$('.menu-toggle').on('click', function(e){
		e.preventDefault();

		const isActive = $('.site-container').toggleClass('mobile-nav-active').hasClass('mobile-nav-active');
		$(this).attr('aria-expanded', isActive ? 'true' : 'false');
    });
	
	$(function () {
		$('.mobile-menu .menu-item-has-children > a').each(function () {
			const $link = $(this);
			const $submenu = $link.siblings('.sub-menu');

			if (!$submenu.length) {
				return;
			}

			$link.attr('aria-expanded', 'false');
		});

		$('.mobile-menu .menu-item-has-children > a').on('click', function (e) {
			const $link = $(this);
			const $submenu = $link.siblings('.sub-menu');

			if (!$submenu.length) {
				return;
			}

			e.preventDefault();
			e.stopPropagation();

			const isExpanded = $link.attr('aria-expanded') === 'true';

			$submenu.slideToggle('fast');
			$link.attr('aria-expanded', isExpanded ? 'false' : 'true');
			$link.parent().toggleClass('submenu-expanded', !isExpanded);
		});
	});
	
	

})(jQuery);	 


// Misc
(function($) {

	/*
	 * GSAP
	 ----------------------------------------------------------*/
	if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
		return;
	}
	 
	// gsap.config({
		// nullTargetWarn: false,
	// }); 	
	 	
	// ScrollTrigger - register, defaults
	gsap.registerPlugin(ScrollTrigger);
	
	ScrollTrigger.defaults({
		toggleActions: "play complete none reset",
		start: "top 90%",
	});
	
	// Suppress "target not found" warnings
	gsap.config({ 
		nullTargetWarn: false 
	});
	

	
	/* Element fades in
	--------------------------------------------------------------------------*/
	const fadeIn = gsap.utils.toArray('.fadeIn')
		
	fadeIn.forEach((text, i) => {

		gsap.set( text, { opacity: 1 } );
		gsap.from(text, {
			opacity: 0, 
			ease: "expo", 
			duration: 1, 
			stagger: {
				each: 0.25
			},
			overwrite: true, 
			scrollTrigger:{
				trigger: text,
			},
		})

	});
	
	/* Element fades in & rises up
	--------------------------------------------------------------------------*/
	const riseUp = gsap.utils.toArray('.riseUp')
		
	riseUp.forEach((text, i) => {

		gsap.set( text, { opacity: 1, y: 0 } );
		gsap.from(text, {
			opacity: 0, 
			y: 45, 
			ease: "expo", 
			duration: 1, 
			overwrite: true, 
			scrollTrigger:{
				trigger: text,
			},
		})

	});
	
	/* Add class of "animate", child elements fade in & rise up with a stagger (.25 stagger)
	 * Set for .wp-block-columns
	 * If adding to custom area, add class of "animateCols" to container and "col" to animated items
	--------------------------------------------------------------------------*/
	if(document.querySelector(".animate.wp-block-columns, .animateCols")) {
		
		let colStagger = document.querySelectorAll(".animate.wp-block-columns, .animateCols")

		colStagger.forEach( (element) => {

			let cols = element.querySelectorAll(".wp-block-column, .col");

			gsap.set( cols, { opacity: 0, y: 45 });

			let tl = gsap.timeline()
			.to(cols, {
				opacity: 1, 
				y: 0, 
				ease: "expo", 
				duration: 2, 
				stagger: {
					each: 0.25
				},
				overwrite: true
			}, 0)

			ScrollTrigger.create({
				trigger: element,
				animation:tl
			});

		});
	}	
	
	
	/* Add class of "animate", child elements fade in & rise up with a stagger (.25 stagger)
	 * Set for .wp-block-group
	--------------------------------------------------------------------------*/

	if(document.querySelector(".animate.wp-block-group")) {
		
		let groupStagger = document.querySelectorAll(".animate.wp-block-group")

		groupStagger.forEach( (element) => {

			let groupItems = element.querySelectorAll("p, h1, h2, h3, h4, .wp-block-button");

			gsap.set( groupItems, { opacity: 1, y: 0, autoAlpha: 1 });

			let gStl = gsap.timeline()
			.from(groupItems, {
				opacity: 0, 
				y: 45, 
				ease: "expo", 
				duration: 2, 
				stagger: {
					each: 0.25
				},
				overwrite: true
			}, 0)

			ScrollTrigger.create({
				trigger: element,
				animation:gStl
			});

		});
	}
	
	/* Add class of "hero", child elements fade in & rise up with a stagger (.25 stagger), NO SCROLLTRIGGER. 
	 * This is used for heros/first group/cover on the page, otherwise, the scrolltrigger creates an issue
	--------------------------------------------------------------------------*/
	if(document.querySelector(".wp-block-cover.hero .wp-block-cover__inner-container, .wp-block-group.hero")) {
		let heroStagger = document.querySelectorAll(".wp-block-cover.hero .wp-block-cover__inner-container, .wp-block-group.hero")

		heroStagger.forEach( (element) => {

			let heroItems = element.querySelectorAll("p, h1, h2, h3, h4, h5, h6, .wp-block-button");

			gsap.set( heroItems, { opacity: 1, y: 0, autoAlpha: 1 });

			let tl = gsap.timeline()
			.from(heroItems, {
				opacity: 0, 
				y: 45, 
				ease: "expo", 
				duration: 2, 
				stagger: {
					each: 0.25
				},
				overwrite: true
			}, 0)

		});
	}	
	
	/* Lists fade in & rise up with a stagger (.1 stagger)
	 * Add class of "animate"
	--------------------------------------------------------------------------*/
	if(document.querySelector("ol.animate, ul.animate")) {
		let listStagger = document.querySelectorAll("ol.animate, ul.animate")

		listStagger.forEach( (element) => {

			let listItems = element.querySelectorAll("li");

			gsap.set( listItems, { opacity: 1, y: 0 });

			let tl = gsap.timeline()
			.from(listItems, {
				opacity: 0, 
				y: 45, 
				ease: "expo", 
				duration: 2, 
				stagger: {
					each: 0.1
				},
				overwrite: true
			}, 0)

			ScrollTrigger.create({
				trigger: element,
				animation:tl
			});

		});
	}
		

	
	
	
	
})(jQuery);	
