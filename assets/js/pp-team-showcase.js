(function () {
	'use strict';

	function parseConfig(root) {
		try {
			return JSON.parse(root.getAttribute('data-config') || '{}');
		} catch (error) {
			return {};
		}
	}

	function renderModal(root, member) {
		var modal = root.querySelector('.pp-team-modal');
		var body = root.querySelector('.pp-team-modal__body');

		if (!modal || !body) {
			return;
		}

		var socials = Array.isArray(member.socials) ? member.socials : [];
		body.innerHTML = [
			member.image ? '<img class="pp-team-modal__image" src="' + escapeAttr(member.image) + '" alt="' + escapeAttr(member.name || '') + '">' : '',
			'<div class="pp-team-modal__content">',
			member.department ? '<span class="pp-team-department">' + escapeHtml(member.department) + '</span>' : '',
			member.name ? '<h3>' + escapeHtml(member.name) + '</h3>' : '',
			member.designation ? '<p class="pp-team-designation">' + escapeHtml(member.designation) + '</p>' : '',
			member.experience ? '<p class="pp-team-experience"><strong>Experience:</strong> ' + escapeHtml(member.experience) + '</p>' : '',
			member.short_bio ? '<p>' + escapeHtml(member.short_bio) + '</p>' : '',
			socials.length ? '<div class="pp-team-socials">' + socials.map(function (social) {
				if (typeof social === 'string') {
					social = {
						platform: 'website',
						label: 'Website',
						icon: 'fas fa-globe',
						custom_icon: '',
						url: social
					};
				}

				var icon = social.custom_icon
					? '<img src="' + escapeAttr(social.custom_icon) + '" alt="" aria-hidden="true" loading="lazy">'
					: '<i class="' + escapeAttr(social.icon || 'fas fa-globe') + '" aria-hidden="true"></i>';

				return '<a class="pp-team-social-link pp-team-social-link--' + escapeAttr(social.platform || 'website') + '" href="' + escapeAttr(social.url || '') + '" target="_blank" rel="noopener noreferrer" aria-label="' + escapeAttr(social.label || 'Website') + '">' + icon + '</a>';
			}).join('') + '</div>' : '',
			'</div>'
		].join('');

		modal.hidden = false;
		modal.setAttribute('aria-hidden', 'false');
	}

	function closeModal(root) {
		var modal = root.querySelector('.pp-team-modal');
		if (modal) {
			modal.hidden = true;
			modal.setAttribute('aria-hidden', 'true');
		}
	}

	function escapeHtml(value) {
		return String(value || '').replace(/[&<>"']/g, function (char) {
			return {
				'&': '&amp;',
				'<': '&lt;',
				'>': '&gt;',
				'"': '&quot;',
				"'": '&#039;'
			}[char];
		});
	}

	function escapeAttr(value) {
		return escapeHtml(value).replace(/`/g, '&#096;');
	}

	function initShowcase(root) {
		var config = parseConfig(root);
		var grid = root.querySelector('.pp-team-grid');
		var filters = root.querySelectorAll('.pp-team-filter');
		var filterSelect = root.querySelector('.pp-team-filter-select select');
		var searchInput = root.querySelector('.pp-team-search input');
		var themeToggle = root.querySelector('[data-theme-toggle]');
		var loadMore = root.querySelector('.pp-team-load-more');
		var loadMoreWrap = root.querySelector('.pp-team-load-more-wrap');
		var numberedPagination = root.querySelector('[data-pagination]');
		var sliderPrev = root.querySelector('[data-slider-prev]');
		var sliderNext = root.querySelector('[data-slider-next]');
		var sliderPagination = root.querySelector('[data-slider-pagination]');
		var sliderProgress = root.querySelector('[data-slider-progress]');
		var empty = root.querySelector('.pp-team-empty');
		var skeleton = root.querySelector('.pp-team-skeleton');
		var state = {
			department: 'all',
			search: '',
			currentPage: 1,
			page: config.initialNextPage || 2
		};
		var searchTimer = null;
		var sliderTimer = null;
		var smoothSliderFrame = null;
		var smoothSliderPaused = false;
		var smoothSliderLastTime = 0;

		function setTheme(theme) {
			var isDark = theme === 'dark';
			root.classList.toggle('pp-team-theme-dark', isDark);
			root.classList.toggle('pp-team-theme-light', !isDark);

			if (themeToggle) {
				themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
				Array.prototype.slice.call(themeToggle.querySelectorAll('[data-theme-option]')).forEach(function (option) {
					option.classList.toggle('is-active', option.getAttribute('data-theme-option') === theme);
				});
			}
		}

		setTheme(config.defaultTheme === 'dark' ? 'dark' : 'light');

		if (themeToggle) {
			themeToggle.addEventListener('click', function () {
				setTheme(root.classList.contains('pp-team-theme-dark') ? 'light' : 'dark');
			});
		}

		function setLoading(isLoading) {
			if (skeleton) {
				skeleton.hidden = !isLoading;
			}
			root.classList.toggle('is-loading', isLoading);
		}

		function fetchMembers(append, requestedPage) {
			if (!config.ajaxEnabled) {
				return;
			}

			var formData = new FormData();
			var page = requestedPage || state.page;
			formData.append('action', 'pp_team_showcase_filter');
			formData.append('nonce', window.PPTeamShowcase ? window.PPTeamShowcase.nonce : '');
			formData.append('source', config.source || 'repeater');
			formData.append('members', JSON.stringify(config.members || []));
			formData.append('post_type', config.postType || 'pp_team_member');
			formData.append('taxonomy', config.taxonomy || 'pp_team_department');
			formData.append('department_terms', config.departmentTerms || '');
			formData.append('designation_field', config.designationField || 'pp_designation');
			formData.append('experience_field', config.experienceField || 'pp_experience');
			formData.append('short_bio_field', config.shortBioField || 'pp_short_bio');
			formData.append('social_links_field', config.socialLinksField || 'pp_social_links');
			formData.append('button_text_field', config.buttonTextField || 'pp_button_text');
			formData.append('button_url_field', config.buttonUrlField || 'pp_button_url');
			formData.append('order_by', config.orderBy || 'date');
			formData.append('order', config.order || 'DESC');
			formData.append('department', state.department);
			formData.append('search', state.search);
			formData.append('page', String(page));
			formData.append('per_page', String(config.perPage || 8));
			formData.append('popup', config.popup ? 'true' : 'false');
			formData.append('image_position', config.imagePosition || 'top');
			formData.append('template', config.template || 'classic');
			formData.append('loop_template_id', String(config.loopTemplateId || 0));

			setLoading(true);

			fetch(window.PPTeamShowcase.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData
			})
				.then(function (response) { return response.json(); })
				.then(function (payload) {
					if (!payload || !payload.success) {
						return;
					}

					if (append) {
						grid.insertAdjacentHTML('beforeend', payload.data.html);
					} else {
						grid.innerHTML = payload.data.html;
					}

					if (empty) {
						empty.hidden = !payload.data.isEmpty;
					}
					if (loadMore) {
						loadMore.hidden = false;
					}
					if (loadMoreWrap) {
						loadMoreWrap.hidden = config.paginationType !== 'load_more' || !payload.data.hasMore;
					}
					renderNumberedPagination(payload.data.currentPage || page, payload.data.totalPages || 1);
					state.currentPage = payload.data.currentPage || page;
					state.page = payload.data.nextPage;
					refreshSlider();
					refreshSmoothSlider();
				})
				.finally(function () {
					setLoading(false);
				});
		}

		function renderNumberedPagination(currentPage, totalPages) {
			if (!numberedPagination) {
				return;
			}

			numberedPagination.innerHTML = '';
			numberedPagination.hidden = config.paginationType !== 'numbers' || totalPages < 2;

			if (numberedPagination.hidden) {
				return;
			}

			for (var page = 1; page <= totalPages; page += 1) {
				var button = document.createElement('button');
				button.type = 'button';
				button.className = 'pp-team-page-link' + (page === currentPage ? ' is-active' : '');
				button.setAttribute('data-page', String(page));
				button.setAttribute('aria-current', page === currentPage ? 'page' : 'false');
				button.textContent = String(page);
				numberedPagination.appendChild(button);
			}
		}

		if (config.ajaxEnabled) {
			filters.forEach(function (button) {
				button.addEventListener('click', function () {
					filters.forEach(function (item) { item.classList.remove('is-active'); });
					button.classList.add('is-active');
					state.department = button.getAttribute('data-department') || 'all';
					state.currentPage = 1;
					state.page = 1;
					fetchMembers(false, 1);
				});
			});

			if (filterSelect) {
				filterSelect.addEventListener('change', function () {
					state.department = filterSelect.value || 'all';
					state.currentPage = 1;
					state.page = 1;
					fetchMembers(false, 1);
				});
			}

			if (searchInput) {
				searchInput.addEventListener('input', function () {
					window.clearTimeout(searchTimer);
					searchTimer = window.setTimeout(function () {
						state.search = searchInput.value || '';
						state.currentPage = 1;
						state.page = 1;
						fetchMembers(false, 1);
					}, 250);
				});
			}

			if (loadMore) {
				loadMore.addEventListener('click', function () {
					fetchMembers(true);
				});
			}

			if (numberedPagination) {
				numberedPagination.addEventListener('click', function (event) {
					var button = event.target.closest('[data-page]');
					if (!button) {
						return;
					}

					state.currentPage = Number(button.getAttribute('data-page')) || 1;
					state.page = state.currentPage;
					fetchMembers(false, state.currentPage);
				});
			}
		}

		function isSlider() {
			return config.template === 'slider';
		}

		function isSmoothSlider() {
			return config.template === 'smooth_slider';
		}

		function getSliderCards() {
			if (!grid) {
				return [];
			}

			return Array.prototype.slice.call(grid.querySelectorAll('.pp-team-card'));
		}

		function getSliderGap() {
			if (!grid) {
				return 24;
			}

			var gap = window.getComputedStyle(grid).columnGap || window.getComputedStyle(grid).gap || '24px';
			return parseFloat(gap) || 24;
		}

		function getSliderStep() {
			if (!grid) {
				return 0;
			}

			var firstCard = grid.querySelector('.pp-team-card');
			return firstCard ? firstCard.getBoundingClientRect().width + getSliderGap() : grid.clientWidth * 0.85;
		}

		function moveSlider(direction) {
			if (!grid) {
				return;
			}

			grid.scrollBy({
				left: direction * getSliderStep(),
				behavior: 'smooth'
			});
		}

		function updateSliderProgress() {
			if (!grid || !sliderProgress) {
				return;
			}

			var maxScroll = grid.scrollWidth - grid.clientWidth;
			var progress = maxScroll > 0 ? (grid.scrollLeft / maxScroll) * 100 : 100;
			sliderProgress.style.width = Math.max(0, Math.min(100, progress)) + '%';
		}

		function updateSliderPagination() {
			if (!grid || !sliderPagination) {
				return;
			}

			var dots = Array.prototype.slice.call(sliderPagination.querySelectorAll('button'));
			var step = getSliderStep();
			var activeIndex = step > 0 ? Math.round(grid.scrollLeft / step) : 0;

			dots.forEach(function (dot, index) {
				var isActive = index === activeIndex;
				dot.classList.toggle('is-active', isActive);
				dot.setAttribute('aria-current', isActive ? 'true' : 'false');
			});
		}

		function buildSliderPagination() {
			if (!sliderPagination) {
				return;
			}

			var cards = getSliderCards();
			sliderPagination.innerHTML = '';

			cards.forEach(function (card, index) {
				var dot = document.createElement('button');
				dot.type = 'button';
				dot.className = 'pp-team-slider-dot';
				dot.setAttribute('aria-label', 'Go to slide ' + (index + 1));
				dot.addEventListener('click', function () {
					if (!grid) {
						return;
					}

					grid.scrollTo({
						left: index * getSliderStep(),
						behavior: 'smooth'
					});
				});
				sliderPagination.appendChild(dot);
				if (card) {
					card.setAttribute('data-slider-index', String(index));
				}
			});
		}

		function updateSliderState() {
			updateSliderProgress();
			updateSliderPagination();
		}

		function stopSliderAutoplay() {
			if (sliderTimer) {
				window.clearInterval(sliderTimer);
				sliderTimer = null;
			}
		}

		function startSliderAutoplay() {
			if (!isSlider() || !config.sliderAutoplay || !grid) {
				return;
			}

			stopSliderAutoplay();
			sliderTimer = window.setInterval(function () {
				var maxScroll = grid.scrollWidth - grid.clientWidth;
				if (maxScroll <= 0) {
					return;
				}

				if (grid.scrollLeft >= maxScroll - 4) {
					grid.scrollTo({ left: 0, behavior: 'smooth' });
				} else {
					moveSlider(1);
				}
			}, Number(config.sliderAutoplayDelay) || 3000);
		}

		function refreshSlider() {
			if (!isSlider()) {
				return;
			}

			buildSliderPagination();
			updateSliderState();
			startSliderAutoplay();
		}

		function stopSmoothSlider() {
			if (smoothSliderFrame) {
				window.cancelAnimationFrame(smoothSliderFrame);
				smoothSliderFrame = null;
			}
		}

		function removeSmoothSliderClones() {
			if (!grid) {
				return;
			}

			Array.prototype.slice.call(grid.querySelectorAll('.is-smooth-slider-clone')).forEach(function (clone) {
				clone.parentNode.removeChild(clone);
			});
		}

		function buildSmoothSliderLoop() {
			if (!grid || !isSmoothSlider()) {
				return;
			}

			removeSmoothSliderClones();
			getSliderCards().forEach(function (card) {
				var clone = card.cloneNode(true);
				clone.classList.add('is-smooth-slider-clone');
				clone.setAttribute('aria-hidden', 'true');
				clone.removeAttribute('data-member');
				grid.appendChild(clone);
			});
		}

		function runSmoothSlider(timestamp) {
			if (!grid || !isSmoothSlider()) {
				return;
			}

			if (!smoothSliderLastTime) {
				smoothSliderLastTime = timestamp;
			}

			var delta = timestamp - smoothSliderLastTime;
			var speed = Number(config.smoothSliderSpeed) || 35;
			var originalWidth = grid.scrollWidth / 2;

			if (!smoothSliderPaused && originalWidth > grid.clientWidth) {
				grid.scrollLeft += (speed * delta) / 1000;

				if (grid.scrollLeft >= originalWidth) {
					grid.scrollLeft = 0;
				}
			}

			smoothSliderLastTime = timestamp;
			smoothSliderFrame = window.requestAnimationFrame(runSmoothSlider);
		}

		function refreshSmoothSlider() {
			if (!isSmoothSlider()) {
				return;
			}

			stopSmoothSlider();
			buildSmoothSliderLoop();
			grid.scrollLeft = 0;
			smoothSliderLastTime = 0;
			smoothSliderFrame = window.requestAnimationFrame(runSmoothSlider);
		}

		if (sliderPrev) {
			sliderPrev.addEventListener('click', function () {
				moveSlider(-1);
			});
		}

		if (sliderNext) {
			sliderNext.addEventListener('click', function () {
				moveSlider(1);
			});
		}

		if (grid && isSlider()) {
			grid.addEventListener('scroll', function () {
				window.requestAnimationFrame(updateSliderState);
			});
			window.addEventListener('resize', refreshSlider);
			refreshSlider();
		}

		if (config.sliderPauseOnHover && config.sliderAutoplay) {
			root.addEventListener('mouseenter', stopSliderAutoplay);
			root.addEventListener('mouseleave', startSliderAutoplay);
		}

		if (grid && isSmoothSlider()) {
			window.addEventListener('resize', refreshSmoothSlider);
			refreshSmoothSlider();
		}

		if (config.smoothSliderPauseOnHover && isSmoothSlider()) {
			root.addEventListener('mouseenter', function () {
				smoothSliderPaused = true;
			});
			root.addEventListener('mouseleave', function () {
				smoothSliderPaused = false;
			});
		}

		root.addEventListener('click', function (event) {
			var openButton = event.target.closest('[data-open-profile]');
			var closeButton = event.target.closest('[data-close-modal]');

			if (openButton) {
				if (event.target.closest('a')) {
					return;
				}

				var card = openButton.closest('.pp-team-card');
				if (card) {
					try {
						renderModal(root, JSON.parse(card.getAttribute('data-member') || '{}'));
					} catch (error) {}
				}
			}

			if (closeButton) {
				closeModal(root);
			}
		});
	}

	function boot() {
		document.querySelectorAll('.pp-team-showcase').forEach(initShowcase);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
}());
