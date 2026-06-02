(function () {
	function formatNumber(value, decimals) {
		return Number(value).toLocaleString(undefined, {
			minimumFractionDigits: decimals,
			maximumFractionDigits: decimals
		});
	}

	function animateNumber(element) {
		var target = Number(element.dataset.number);
		var decimals = (String(element.dataset.number).split('.')[1] || '').length;
		var start = performance.now();
		var duration = 1200;

		function tick(now) {
			var progress = Math.min((now - start) / duration, 1);
			var eased = 1 - Math.pow(1 - progress, 3);

			element.textContent = formatNumber(target * eased, decimals);

			if (progress < 1) {
				requestAnimationFrame(tick);
			}
		}

		requestAnimationFrame(tick);
	}

	function setFinalNumbers(block) {
		block.querySelectorAll('.number-counter__number').forEach(function (number) {
			number.textContent = formatNumber(number.dataset.number, (String(number.dataset.number).split('.')[1] || '').length);
		});
	}

	function initCounters(context) {
		var blocks = (context || document).querySelectorAll('.number-counter--animate');
		var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		if (reduceMotion || !('IntersectionObserver' in window)) {
			blocks.forEach(setFinalNumbers);
			return;
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}

				entry.target.querySelectorAll('.number-counter__number').forEach(animateNumber);
				observer.unobserve(entry.target);
			});
		}, { threshold: 0.35 });

		blocks.forEach(function (block) {
			if (block.dataset.counterInit) {
				return;
			}

			block.dataset.counterInit = 'true';
			observer.observe(block);
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		initCounters(document);
	});

	if (window.acf) {
		window.acf.addAction('render_block_preview/type=number-counter', function (block) {
			setFinalNumbers(block[0]);
		});
	}
}());
