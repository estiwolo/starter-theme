(function () {
	function activateTab(tabs, panels, tab) {
		tabs.forEach(function (item) {
			var selected = item === tab;
			item.setAttribute('aria-selected', selected ? 'true' : 'false');
			item.setAttribute('tabindex', selected ? '0' : '-1');
		});

		panels.forEach(function (panel) {
			panel.hidden = panel.id !== tab.getAttribute('aria-controls');
		});

		tab.focus();
	}

	function initTabs(block) {
		var tabs = Array.prototype.slice.call(block.querySelectorAll('[role="tab"]'));
		var panels = Array.prototype.slice.call(block.querySelectorAll('[role="tabpanel"]'));

		tabs.forEach(function (tab, index) {
			if (tab.dataset.tabsInit) {
				return;
			}

			tab.dataset.tabsInit = 'true';

			tab.addEventListener('click', function () {
				activateTab(tabs, panels, tab);
			});

			tab.addEventListener('keydown', function (event) {
				var nextIndex;

				if (event.key === 'ArrowRight') {
					nextIndex = index === tabs.length - 1 ? 0 : index + 1;
				} else if (event.key === 'ArrowLeft') {
					nextIndex = index === 0 ? tabs.length - 1 : index - 1;
				} else {
					return;
				}

				event.preventDefault();
				activateTab(tabs, panels, tabs[nextIndex]);
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.tabs-block').forEach(initTabs);
	});

	if (window.acf) {
		window.acf.addAction('render_block_preview/type=tabs', function (block) {
			initTabs(block[0]);
		});
	}
}());
