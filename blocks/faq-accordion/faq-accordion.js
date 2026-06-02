(function () {
	function initFaqAccordion(block) {
		block.querySelectorAll('.faq-accordion__question').forEach(function (button) {
			if (button.dataset.faqInit) {
				return;
			}

			button.dataset.faqInit = 'true';

			button.addEventListener('click', function () {
				var panel = document.getElementById(button.getAttribute('aria-controls'));
				var expanded = button.getAttribute('aria-expanded') === 'true';

				if (!panel) {
					return;
				}

				button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
				panel.hidden = expanded;
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.faq-accordion').forEach(initFaqAccordion);
	});

	if (window.acf) {
		window.acf.addAction('render_block_preview/type=faq-accordion', function (block) {
			initFaqAccordion(block[0]);
		});
	}
}());
