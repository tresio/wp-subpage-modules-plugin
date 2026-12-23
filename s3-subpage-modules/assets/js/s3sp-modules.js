/*
 * S3E Subpage Modules: front-end behavior.
 * Plain JavaScript, no dependencies. Every module still reads correctly if this
 * file does not run (tabs show their first panel, FAQ answers stay hidden, sliders
 * scroll by touch or trackpad).
 */
(function () {
	'use strict';

	var mqMobile = window.matchMedia('(max-width: 689px)');
	var mqReduce = window.matchMedia('(prefers-reduced-motion: reduce)');

	function qsa(sel, root) {
		return Array.prototype.slice.call((root || document).querySelectorAll(sel));
	}

	function smooth() {
		return mqReduce.matches ? 'auto' : 'smooth';
	}

	/* -------------------------------------------------------------- */
	/* Tabs (Tabbed Services, Services Menu with Pricing)              */
	/* -------------------------------------------------------------- */

	var tabRegistry = []; // { root, select(slug), has(slug) }

	function initTabs(root) {
		if (root.getAttribute('data-s3sp-init')) {
			return;
		}
		root.setAttribute('data-s3sp-init', '1');

		var nav = root.querySelector('.s3sp-tabs__nav');
		var tabs = nav ? qsa('.s3sp-tabs__tab', nav) : [];
		var panels = qsa('.s3sp-tabs__panel', root);
		if (!tabs.length || !panels.length) {
			return;
		}

		function slugOf(el) {
			return el.getAttribute('data-s3sp-tab');
		}

		function panelFor(slug) {
			return root.querySelector('#tab-' + (window.CSS && CSS.escape ? CSS.escape(slug) : slug));
		}

		function select(slug) {
			var found = false;
			tabs.forEach(function (t) {
				var on = slugOf(t) === slug;
				t.classList.toggle('is-active', on);
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.setAttribute('tabindex', on ? '0' : '-1');
				found = found || on;
			});
			if (!found) {
				return false;
			}
			panels.forEach(function (p) {
				var on = p === panelFor(slug);
				p.classList.toggle('is-active', on);
				var acc = p.querySelector('.s3sp-tabs__acc');
				if (acc) {
					acc.setAttribute('aria-expanded', on ? 'true' : 'false');
				}
			});
			return true;
		}

		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () {
				select(slugOf(t));
				if (window.history && history.replaceState) {
					history.replaceState(null, '', '#' + slugOf(t));
				}
			});
			t.addEventListener('keydown', function (e) {
				var dir = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
				if (e.key === 'Home') { dir = -tabs.length; }
				if (e.key === 'End') { dir = tabs.length; }
				if (!dir) {
					return;
				}
				e.preventDefault();
				var next = tabs[Math.max(0, Math.min(tabs.length - 1, i + dir))];
				next.focus();
				select(slugOf(next));
			});
		});

		/* Mobile accordion headers */
		qsa('.s3sp-tabs__acc', root).forEach(function (acc) {
			acc.addEventListener('click', function () {
				var panel = acc.closest('.s3sp-tabs__panel');
				var open = panel.classList.contains('is-active');
				if (open) {
					panel.classList.remove('is-active');
					acc.setAttribute('aria-expanded', 'false');
				} else {
					select(slugOf(acc));
					var top = acc.getBoundingClientRect().top;
					if (top < 0) {
						acc.scrollIntoView({ behavior: smooth(), block: 'start' });
					}
				}
			});
		});

		/* The desktop tab bar always needs one open panel. */
		function ensureOne() {
			if (!panels.some(function (p) { return p.classList.contains('is-active'); })) {
				select(slugOf(tabs[0]));
			}
		}
		if (mqMobile.addEventListener) {
			mqMobile.addEventListener('change', ensureOne);
		} else if (mqMobile.addListener) {
			mqMobile.addListener(ensureOne);
		}
		ensureOne();

		tabRegistry.push({
			root: root,
			has: function (slug) { return tabs.some(function (t) { return slugOf(t) === slug; }); },
			select: select
		});
	}

	function openTabFromHash(scroll) {
		var hash = decodeURIComponent((window.location.hash || '').replace(/^#/, ''));
		if (!hash) {
			return false;
		}
		for (var i = 0; i < tabRegistry.length; i++) {
			if (tabRegistry[i].has(hash)) {
				tabRegistry[i].select(hash);
				if (scroll) {
					var section = tabRegistry[i].root.closest('.s3sp') || tabRegistry[i].root;
					section.scrollIntoView({ behavior: smooth(), block: 'start' });
				}
				return true;
			}
		}
		return false;
	}

	/* -------------------------------------------------------------- */
	/* FAQ accordion                                                   */
	/* -------------------------------------------------------------- */

	function initFaq(list) {
		if (list.getAttribute('data-s3sp-init')) {
			return;
		}
		list.setAttribute('data-s3sp-init', '1');
		var one = list.getAttribute('data-one') === '1';

		function setOpen(item, open) {
			var btn = item.querySelector('.s3sp-faq__q button');
			var ans = item.querySelector('.s3sp-faq__a');
			item.classList.toggle('is-open', open);
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) {
				ans.removeAttribute('hidden');
			} else {
				ans.setAttribute('hidden', '');
			}
		}

		qsa('.s3sp-faq__item', list).forEach(function (item) {
			var btn = item.querySelector('.s3sp-faq__q button');
			btn.addEventListener('click', function () {
				var willOpen = !item.classList.contains('is-open');
				if (willOpen && one) {
					qsa('.s3sp-faq__item.is-open', list).forEach(function (other) {
						if (other !== item) {
							setOpen(other, false);
						}
					});
				}
				setOpen(item, willOpen);
			});
		});
	}

	/* -------------------------------------------------------------- */
	/* Slider (Quote, Before & After, Video)                                  */
	/* -------------------------------------------------------------- */

	function initSlider(el) {
		if (el.getAttribute('data-s3sp-init')) {
			return;
		}
		var vp = el.querySelector('.s3sp-slider__viewport');
		var track = el.querySelector('.s3sp-slider__track');
		var slides = qsa('.s3sp-slider__slide', track);
		if (!vp || !slides.length) {
			return;
		}
		el.setAttribute('data-s3sp-init', '1');

		var opt = {
			autoplay: el.getAttribute('data-autoplay') === '1' && !mqReduce.matches,
			speed: parseInt(el.getAttribute('data-speed'), 10) || 6000,
			loop: el.getAttribute('data-loop') === '1',
			dots: el.getAttribute('data-dots') === '1',
			arrows: el.getAttribute('data-arrows') === '1'
		};
		var current = 0;
		var pos = 0; /* unwrapped slide index; outside 0..n-1 while sitting on a clone */
		var all = slides.slice(); /* originals plus clones when looping endlessly */
		var offset = 0;
		var clones = [];
		var infinite = false;
		var touching = false;
		var settleT = null;
		var timer = null;
		var paused = false;
		var ticking = false;
		var prevBtn = null;
		var nextBtn = null;
		var dotsWrap = null;
		var dots = [];

		el.setAttribute('role', 'region');
		el.setAttribute('aria-roledescription', 'carousel');
		vp.setAttribute('tabindex', '0');
		slides.forEach(function (s, i) {
			s.setAttribute('role', 'group');
			s.setAttribute('aria-roledescription', 'slide');
			s.setAttribute('aria-label', (i + 1) + ' of ' + slides.length);
		});

		function targetFor(i) {
			var s = all[i + offset] || all[0];
			var left = s.getBoundingClientRect().left - vp.getBoundingClientRect().left + vp.scrollLeft;
			var align = window.getComputedStyle(s).scrollSnapAlign || 'start';
			if (align.indexOf('center') !== -1) {
				left -= (vp.clientWidth - s.offsetWidth) / 2;
			}
			return Math.max(0, left);
		}

		function perView() {
			var gap = parseFloat(window.getComputedStyle(track).columnGap) || 0;
			var w = slides[0].offsetWidth || 1;
			return Math.max(1, Math.floor((vp.clientWidth + gap) / (w + gap) + 0.02));
		}

		function pageCount() {
			if (infinite) {
				return slides.length;
			}
			return Math.max(1, slides.length - perView() + 1);
		}

		function mod(i) {
			var n = slides.length;
			return ((i % n) + n) % n;
		}

		/* Move without animation or snapping (used to hop between identical copies of the slides). */
		function jump(left) {
			vp.classList.add('is-jumping');
			vp.scrollLeft = left;
			void vp.offsetWidth;
			window.requestAnimationFrame(function () {
				vp.classList.remove('is-jumping');
			});
		}

		function markClone(c) {
			c.setAttribute('aria-hidden', 'true');
			c.setAttribute('data-s3sp-clone', '1');
			if (el.getAttribute('data-clone-click') === '1') {
				/* The copies are visible at the edges and can be clicked, but stay out of the tab order. */
				qsa('a, button', c).forEach(function (n) { n.setAttribute('tabindex', '-1'); });
			} else {
				c.setAttribute('inert', '');
			}
			c.removeAttribute('role');
			c.removeAttribute('aria-label');
			c.classList.remove('is-current');
			qsa('[id]', c).forEach(function (n) { n.removeAttribute('id'); });
		}

		/* Endless loop: one extra copy of the slides on each side, only while there is something to scroll. */
		function applyMode() {
			var want = opt.loop && slides.length > 1 && slides.length > perView();
			if (want === infinite) {
				return false;
			}
			infinite = want;
			if (want) {
				var before = [];
				var after = [];
				slides.forEach(function (sl) {
					var a = sl.cloneNode(true);
					var b = sl.cloneNode(true);
					markClone(a);
					markClone(b);
					before.push(a);
					after.push(b);
				});
				before.forEach(function (c) { track.insertBefore(c, slides[0]); });
				after.forEach(function (c) { track.appendChild(c); });
				clones = before.concat(after);
				all = before.concat(slides, after);
				offset = slides.length;
			} else {
				clones.forEach(function (c) { if (c.parentNode) { c.parentNode.removeChild(c); } });
				clones = [];
				all = slides.slice();
				offset = 0;
				pos = mod(pos);
			}
			return true;
		}

		function settle() {
			if (!infinite || touching) {
				return;
			}
			var n = slides.length;
			if (pos < 0 || pos >= n) {
				pos = mod(pos);
				jump(targetFor(pos));
				setCurrent(pos);
			}
		}

		function go(i) {
			if (infinite) {
				var n = slides.length;
				i = Math.max(-n, Math.min(2 * n - 1, i));
				pos = i;
				vp.scrollTo({ left: targetFor(i), behavior: smooth() });
				setCurrent(mod(i));
				return;
			}
			pos = i;
			var max = slides.length - 1;
			if (i > max) {
				i = opt.loop ? 0 : max;
			}
			if (i < 0) {
				i = opt.loop ? max : 0;
			}
			vp.scrollTo({ left: targetFor(i), behavior: smooth() });
			pos = i;
			setCurrent(i);
		}

		function setCurrent(i) {
			current = i;
			var at = infinite ? pos + offset : i;
			all.forEach(function (s, n) {
				s.classList.toggle('is-current', n === at);
			});
			dots.forEach(function (d, n) {
				d.classList.toggle('is-active', n === Math.min(i, dots.length - 1));
				d.setAttribute('aria-current', n === Math.min(i, dots.length - 1) ? 'true' : 'false');
			});
			updateArrows();
		}

		function updateArrows() {
			if (!prevBtn || opt.loop) {
				return;
			}
			var maxScroll = vp.scrollWidth - vp.clientWidth - 2;
			prevBtn.disabled = vp.scrollLeft <= 2;
			nextBtn.disabled = vp.scrollLeft >= maxScroll;
		}

		function buildNav() {
			var old = el.querySelector('.s3sp-slider__nav');
			if (old) {
				old.parentNode.removeChild(old);
			}
			prevBtn = nextBtn = dotsWrap = null;
			dots = [];
			// Nothing to scroll (every case fits in view): no arrows or dots.
			if (slides.length < 2 || pageCount() < 2 || (!opt.arrows && !opt.dots)) {
				return;
			}
			var nav = document.createElement('div');
			nav.className = 's3sp-slider__nav';

			if (opt.arrows) {
				prevBtn = document.createElement('button');
				prevBtn.type = 'button';
				prevBtn.className = 's3sp-slider__arrow s3sp-slider__arrow--prev';
				prevBtn.setAttribute('aria-label', 'Previous slide');
				prevBtn.addEventListener('click', function () { go(pos - 1); });
				nav.appendChild(prevBtn);
			}
			if (opt.dots) {
				dotsWrap = document.createElement('div');
				dotsWrap.className = 's3sp-slider__dots';
				var count = pageCount();
				for (var n = 0; n < count; n++) {
					(function (idx) {
						var d = document.createElement('button');
						d.type = 'button';
						d.className = 's3sp-slider__dot';
						d.setAttribute('aria-label', 'Go to slide ' + (idx + 1));
						d.addEventListener('click', function () { go(idx); });
						dotsWrap.appendChild(d);
						dots.push(d);
					})(n);
				}
				nav.appendChild(dotsWrap);
			}
			if (opt.arrows) {
				nextBtn = document.createElement('button');
				nextBtn.type = 'button';
				nextBtn.className = 's3sp-slider__arrow s3sp-slider__arrow--next';
				nextBtn.setAttribute('aria-label', 'Next slide');
				nextBtn.addEventListener('click', function () { go(pos + 1); });
				nav.appendChild(nextBtn);
			}
			el.appendChild(nav);
			setCurrent(current);
		}

		function onScroll() {
			if (ticking) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame(function () {
				ticking = false;
				var best = 0;
				var bestDist = Infinity;
				var x = vp.scrollLeft;
				for (var k = 0; k < all.length; k++) {
					var d = Math.abs(targetFor(k - offset) - x);
					if (d < bestDist) {
						bestDist = d;
						best = k;
					}
				}
				var np = best - offset;
				var idx = infinite ? mod(np) : np;
				if (np !== pos || idx !== current) {
					pos = np;
					setCurrent(idx);
				} else {
					updateArrows();
				}
			});
			window.clearTimeout(settleT);
			settleT = window.setTimeout(settle, 140);
		}
		vp.addEventListener('scroll', onScroll, { passive: true });
		vp.addEventListener('touchstart', function () { touching = true; }, { passive: true });
		['touchend', 'touchcancel'].forEach(function (ev) {
			vp.addEventListener(ev, function () {
				touching = false;
				window.clearTimeout(settleT);
				settleT = window.setTimeout(settle, 200);
			}, { passive: true });
		});

		vp.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { e.preventDefault(); go(pos + 1); }
			if (e.key === 'ArrowLeft') { e.preventDefault(); go(pos - 1); }
		});

		/* Autoplay: pauses while hovered, focused or touched */
		function start() {
			stop();
			if (opt.autoplay && slides.length > 1) {
				timer = window.setInterval(function () {
					if (!paused && !document.hidden && !document.documentElement.classList.contains('s3sp-lb-open')) {
						if (infinite) {
							go(pos + 1);
						} else {
							var atEnd = vp.scrollLeft >= vp.scrollWidth - vp.clientWidth - 2;
							go(atEnd ? 0 : current + 1);
						}
					}
				}, opt.speed);
			}
		}
		function stop() {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		}
		['mouseenter', 'focusin', 'touchstart'].forEach(function (ev) {
			el.addEventListener(ev, function () { paused = true; }, { passive: true });
		});
		['mouseleave', 'focusout', 'touchend'].forEach(function (ev) {
			el.addEventListener(ev, function () { paused = false; }, { passive: true });
		});

		/* When every slide fits in view there is nothing to scroll: styles can center the row instead. */
		function markStatic() {
			el.classList.toggle('is-static', slides.length <= perView());
		}

		/* Rebuild dots when the layout changes (rotating a tablet, resizing a window) */
		var lastPer = perView();
		function onResize() {
			markStatic();
			var p = perView();
			var changed = applyMode();
			if (p !== lastPer || changed) {
				lastPer = p;
				buildNav();
			}
			pos = infinite ? mod(pos) : Math.min(current, slides.length - 1);
			jump(targetFor(pos));
			setCurrent(infinite ? mod(pos) : pos);
			updateArrows();
		}
		var rz = null;
		window.addEventListener('resize', function () {
			window.clearTimeout(rz);
			rz = window.setTimeout(onResize, 150);
		});
		if (window.ResizeObserver) {
			var ro = new ResizeObserver(function () {
				window.clearTimeout(rz);
				rz = window.setTimeout(onResize, 150);
			});
			ro.observe(vp);
		}

		markStatic();
		applyMode();
		if (infinite) {
			jump(targetFor(0));
		}
		buildNav();
		setCurrent(0);
		start();
	}

	/* -------------------------------------------------------------- */
	/* Background video                                                */
	/* -------------------------------------------------------------- */

	var videoObserver = null;

	function toggleFor(v) {
		return v.parentNode ? v.parentNode.querySelector('[data-s3sp-toggle]') : null;
	}

	function syncToggle(v, paused) {
		var t = toggleFor(v);
		if (!t) {
			return;
		}
		t.classList.toggle('is-paused', paused);
		t.setAttribute('aria-label', paused ? 'Play video' : 'Pause video');
	}

	function startVideo(v) {
		if (v.getAttribute('data-s3sp-paused')) {
			return; // the visitor paused it: stay paused
		}
		if (!v.getAttribute('src')) {
			v.setAttribute('src', v.getAttribute('data-src'));
		}
		var p = v.play();
		if (p && p.catch) {
			p.catch(function () { /* autoplay blocked: the poster stays visible */ syncToggle(v, true); });
		}
	}

	function initVideos() {
		if (mqReduce.matches) {
			return;
		}
		qsa('video[data-s3sp-video]').forEach(function (v) {
			if (v.getAttribute('data-s3sp-init')) {
				return;
			}
			if (v.hasAttribute('data-s3sp-nomobile') && mqMobile.matches) {
				return;
			}
			v.setAttribute('data-s3sp-init', '1');
			if (!('IntersectionObserver' in window)) {
				startVideo(v);
				return;
			}
			if (!videoObserver) {
				videoObserver = new IntersectionObserver(function (entries) {
					entries.forEach(function (en) {
						if (en.isIntersecting) {
							startVideo(en.target);
						} else if (en.target.getAttribute('src')) {
							en.target.pause();
						}
					});
				}, { rootMargin: '150px' });
			}
			videoObserver.observe(v);
		});
	}
	// Pause / play button on autoplay videos
	document.addEventListener('click', function (e) {
		var t = e.target.closest ? e.target.closest('[data-s3sp-toggle]') : null;
		if (!t) {
			return;
		}
		var v = t.parentNode.querySelector('video');
		if (!v) {
			return;
		}
		if (v.paused) {
			v.removeAttribute('data-s3sp-paused');
			startVideo(v);
		} else {
			v.setAttribute('data-s3sp-paused', '1');
			v.pause();
		}
	});
	document.addEventListener('play', function (e) {
		if (e.target && e.target.hasAttribute && e.target.hasAttribute('data-s3sp-video')) {
			syncToggle(e.target, false);
		}
	}, true);
	document.addEventListener('pause', function (e) {
		if (e.target && e.target.getAttribute && e.target.getAttribute('data-s3sp-paused')) {
			syncToggle(e.target, true);
		}
	}, true);

	if (mqMobile.addEventListener) {
		mqMobile.addEventListener('change', initVideos);
	} else if (mqMobile.addListener) {
		mqMobile.addListener(initVideos);
	}

	/* -------------------------------------------------------------- */
	/* Links to tabs and smooth scrolling for Quick Links              */
	/* -------------------------------------------------------------- */

	document.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('a[href^="#"]') : null;
		if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey) {
			return;
		}
		var hash = decodeURIComponent(a.getAttribute('href').replace(/^#/, ''));
		if (!hash) {
			return;
		}
		for (var i = 0; i < tabRegistry.length; i++) {
			if (tabRegistry[i].has(hash)) {
				e.preventDefault();
				tabRegistry[i].select(hash);
				var section = tabRegistry[i].root.closest('.s3sp') || tabRegistry[i].root;
				section.scrollIntoView({ behavior: smooth(), block: 'start' });
				if (window.history && history.replaceState) {
					history.replaceState(null, '', '#' + hash);
				}
				return;
			}
		}
		if (a.closest('.s3sp--smooth')) {
			var target = document.getElementById(hash);
			if (target) {
				e.preventDefault();
				target.scrollIntoView({ behavior: smooth(), block: 'start' });
				if (window.history && history.replaceState) {
					history.replaceState(null, '', '#' + hash);
				}
			}
		}
	});

	window.addEventListener('hashchange', function () {
		openTabFromHash(true);
	});


	/* -------------------------------------------------------------- */
	/* Lightbox (YouTube, Vimeo, MP4 videos and enlarged images)       */
	/* -------------------------------------------------------------- */

	var lb = null;
	var lbReturn = null;
	var lbTimer = null;
	var lbGroup = [];
	var lbIndex = 0;

	function lbBuild() {
		if (lb) {
			return lb;
		}
		lb = document.createElement('div');
		lb.className = 's3sp-lb';
		lb.hidden = true;
		lb.setAttribute('role', 'dialog');
		lb.setAttribute('aria-modal', 'true');
		lb.setAttribute('aria-label', 'Video');
		lb.innerHTML = '<button type="button" class="s3sp-lb__close" aria-label="Close video"></button>' +
			'<button type="button" class="s3sp-lb__nav s3sp-lb__nav--prev" aria-label="Previous image" hidden></button>' +
			'<button type="button" class="s3sp-lb__nav s3sp-lb__nav--next" aria-label="Next image" hidden></button>' +
			'<div class="s3sp-lb__box"></div><div class="s3sp-lb__count" aria-live="polite" hidden></div>';
		document.body.appendChild(lb);
		lb.addEventListener('click', function (e) {
			var t = e.target;
			if (t === lb || (t.closest && t.closest('.s3sp-lb__close'))) {
				lbClose();
			} else if (t.closest && t.closest('.s3sp-lb__nav--prev')) {
				lbStep(-1);
			} else if (t.closest && t.closest('.s3sp-lb__nav--next')) {
				lbStep(1);
			}
		});
		lb.addEventListener('keydown', function (e) {
			if (e.key === 'Tab') {
				e.preventDefault();
				var f = qsa('button', lb).filter(function (b) { return !b.hidden; });
				var i = f.indexOf(document.activeElement);
				i = e.shiftKey ? (i <= 0 ? f.length - 1 : i - 1) : (i + 1) % f.length;
				f[i].focus();
			}
		});
		var tx = null;
		lb.addEventListener('touchstart', function (e) { tx = e.touches.length === 1 ? e.touches[0].clientX : null; }, { passive: true });
		lb.addEventListener('touchend', function (e) {
			if (tx !== null && e.changedTouches.length && lbGroup.length > 1) {
				var dx = e.changedTouches[0].clientX - tx;
				if (Math.abs(dx) > 50) {
					lbStep(dx < 0 ? 1 : -1);
				}
			}
			tx = null;
		}, { passive: true });
		return lb;
	}

	/* Enlarged images: the visitor can step through every image of the same slider. */
	function lbShowImage(i) {
		var n = lbGroup.length;
		lbIndex = ((i % n) + n) % n;
		var a = lbGroup[lbIndex];
		var holder = lb.querySelector('.s3sp-lb__box');
		var img = holder.querySelector('img');
		if (!img) {
			img = document.createElement('img');
			img.className = 's3sp-lb__img';
			holder.appendChild(img);
		}
		var title = a.getAttribute('data-title') || '';
		img.alt = title;
		img.src = a.getAttribute('data-embed');
		lb.setAttribute('aria-label', title || 'Image');
		lbReturn = a;
		var count = lb.querySelector('.s3sp-lb__count');
		count.hidden = n < 2;
		count.textContent = (lbIndex + 1) + ' / ' + n;
		[1, -1].forEach(function (d) {
			if (n > 1) {
				var pre = new window.Image();
				pre.src = lbGroup[(((lbIndex + d) % n) + n) % n].getAttribute('data-embed');
			}
		});
	}

	function lbStep(d) {
		if (lb && !lb.hidden && lbGroup.length > 1) {
			lbShowImage(lbIndex + d);
		}
	}

	function lbOpenImage(link, src) {
		if (/^\s*(javascript|vbscript|data):/i.test(src)) {
			return false;
		}
		var box = lbBuild();
		var g = link.getAttribute('data-group');
		var list = g ? qsa('[data-s3sp-lightbox][data-group="' + g + '"]').filter(function (a) { return !a.closest('[data-s3sp-clone]'); }) : [];
		if (!list.length) {
			list = [link];
		}
		var di = link.getAttribute('data-index');
		var start = 0;
		list.forEach(function (a, i) { if (di !== null && a.getAttribute('data-index') === di) { start = i; } });
		window.clearTimeout(lbTimer);
		lbGroup = list;
		box.querySelector('.s3sp-lb__box').innerHTML = '';
		box.classList.add('s3sp-lb--image');
		box.querySelector('.s3sp-lb__close').setAttribute('aria-label', 'Close image');
		qsa('.s3sp-lb__nav', box).forEach(function (b) { b.hidden = list.length < 2; });
		lbShowImage(start);
		box.hidden = false;
		void box.offsetWidth;
		box.classList.add('is-open');
		document.documentElement.classList.add('s3sp-lb-open');
		box.querySelector('.s3sp-lb__close').focus();
		return true;
	}

	function lbOpen(link) {
		var src = link.getAttribute('data-embed') || '';
		var type = link.getAttribute('data-type') || '';
		if (type === 'image') {
			return lbOpenImage(link, src);
		}
		if (!/^https:\/\//i.test(src) && !(type === 'file' && /^http:\/\//i.test(src))) {
			return false;
		}
		var box = lbBuild();
		var title = link.getAttribute('data-title') || 'Video';
		var holder = box.querySelector('.s3sp-lb__box');
		window.clearTimeout(lbTimer);
		holder.innerHTML = '';
		lbGroup = [];
		box.classList.remove('s3sp-lb--image');
		box.querySelector('.s3sp-lb__close').setAttribute('aria-label', 'Close video');
		qsa('.s3sp-lb__nav, .s3sp-lb__count', box).forEach(function (b) { b.hidden = true; });
		var media;
		if (type === 'file') {
			media = document.createElement('video');
			media.controls = true;
			media.autoplay = true;
			media.setAttribute('playsinline', '');
			media.src = src;
		} else {
			media = document.createElement('iframe');
			media.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture; fullscreen');
			media.setAttribute('allowfullscreen', '');
			media.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
			media.setAttribute('title', title);
			media.src = src;
		}
		holder.appendChild(media);
		box.setAttribute('aria-label', title);
		lbReturn = link;
		box.hidden = false;
		void box.offsetWidth;
		box.classList.add('is-open');
		document.documentElement.classList.add('s3sp-lb-open');
		box.querySelector('.s3sp-lb__close').focus();
		return true;
	}

	function lbClose() {
		if (!lb || lb.hidden) {
			return;
		}
		lb.classList.remove('is-open');
		lb.querySelector('.s3sp-lb__box').innerHTML = '';
		lbGroup = [];
		document.documentElement.classList.remove('s3sp-lb-open');
		lbTimer = window.setTimeout(function () { lb.hidden = true; }, mqReduce.matches ? 0 : 220);
		if (mqReduce.matches) {
			lb.hidden = true;
		}
		if (lbReturn && lbReturn.focus) {
			lbReturn.focus({ preventScroll: true });
		}
		lbReturn = null;
	}

	document.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('[data-s3sp-lightbox]') : null;
		if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.button > 0) {
			return;
		}
		if (lbOpen(a)) {
			e.preventDefault();
		}
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && lb && !lb.hidden) {
			lbClose();
		} else if (lb && !lb.hidden && lbGroup.length > 1 && (e.key === 'ArrowRight' || e.key === 'ArrowLeft')) {
			e.preventDefault();
			lbStep(e.key === 'ArrowRight' ? 1 : -1);
		}
	});

	/* -------------------------------------------------------------- */
	/* Boot                                                            */
	/* -------------------------------------------------------------- */

	function initAll() {
		qsa('[data-s3sp-tabs]').forEach(initTabs);
		qsa('[data-s3sp-faq]').forEach(initFaq);
		qsa('[data-s3sp-slider]').forEach(initSlider);
		initVideos();
	}

	function boot() {
		initAll();
		if (window.location.hash) {
			window.setTimeout(function () { openTabFromHash(true); }, 150);
		}
		/* WPBakery's front-end editor swaps module HTML in and out. */
		var body = document.body;
		if (window.MutationObserver && body && /(vc_editor|compose-mode)/.test(body.className + ' ' + window.location.search)) {
			var t = null;
			new MutationObserver(function () {
				window.clearTimeout(t);
				t = window.setTimeout(initAll, 200);
			}).observe(body, { childList: true, subtree: true });
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
