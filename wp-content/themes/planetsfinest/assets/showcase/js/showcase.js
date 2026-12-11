/**
 * Planet's Finest — Immersive 3D Product Showcase Controller
 *
 * Orchestrates:
 *  - Lenis smooth scrolling synced with GSAP ScrollTrigger
 *  - Text splitting for character, word & manifesto reveals
 *  - Hero 3D orbital product ring (scroll-scrubbed)
 *  - Manifesto scroll-lit copy & animated counters
 *  - Desktop Cinematic Theater: single pinned viewport, 4-beat scroll-scrubbed
 *    storytelling timeline per product (Intro → 3D Interaction → Details → Exit)
 *    with unique data-driven recipes & seamless overlapping transitions
 *  - Mobile Compact Mode: flow-based scenes with scroll-scrubbed 3D visuals
 *    and staggered detail reveals (no long pins, zero horizontal overflow)
 *  - Finale 3D-assembling collection grid & closing reveal
 *  - HUD (adaptive light/dark nav, ticker, progress bar, side rail, full-screen menu)
 *  - Full reduced-motion & no-GSAP fallback
 */
(function () {
	'use strict';

	var docEl = document.documentElement;
	var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hasGSAP = typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';

	var nav = document.getElementById('xp-nav');
	var ticker = nav ? nav.querySelector('.xp-ticker') : null;
	var tickerIndex = nav ? nav.querySelector('.xp-ticker-index') : null;
	var tickerName = nav ? nav.querySelector('.xp-ticker-name') : null;
	var progressBar = document.querySelector('.xp-progress span');
	var rail = document.querySelector('.xp-rail');
	var railDots = Array.prototype.slice.call(document.querySelectorAll('.xp-rail-dot'));
	var menu = document.getElementById('xp-menu');
	var menuBtn = document.querySelector('.xp-menu-btn');
	var curtain = document.querySelector('.xp-curtain');
	var fxCanvas = document.getElementById('xp-fx');
	var theater = document.getElementById('xp-theater');
	var scenes = Array.prototype.slice.call(document.querySelectorAll('.xp-scene'));

	var lenis = null;
	var fx = null;
	var masterST = null;
	var masterDur = 1;
	var sceneMeta = [];
	var isCinematic = false;

	/* ======================================================================
	   HELPERS — text splitting, HUD state, menu, smooth jump
	   ====================================================================== */

	function pad2(n) {
		return n < 10 ? '0' + n : String(n);
	}

	function parseRecipe(el) {
		try {
			return JSON.parse(el.getAttribute('data-recipe') || '{}');
		} catch (e) {
			return {};
		}
	}

	function splitChars(el) {
		if (!el || el.dataset.didSplit) return [];
		el.dataset.didSplit = '1';
		var text = el.textContent || '';
		el.textContent = '';
		var units = [];
		for (var i = 0; i < text.length; i++) {
			var ch = text[i];
			if (ch === ' ') {
				el.appendChild(document.createTextNode(' '));
				continue;
			}
			var mask = document.createElement('span');
			mask.className = 'xp-split-mask';
			var unit = document.createElement('span');
			unit.className = 'xp-split-unit';
			unit.textContent = ch;
			mask.appendChild(unit);
			el.appendChild(mask);
			units.push(unit);
		}
		return units;
	}

	function splitWordsMasked(el) {
		if (!el || el.dataset.didSplit) return el ? Array.prototype.slice.call(el.querySelectorAll('.xp-split-unit')) : [];
		el.dataset.didSplit = '1';
		var units = [];

		function walk(node) {
			var children = Array.prototype.slice.call(node.childNodes);
			children.forEach(function (child) {
				if (child.nodeType === 3) {
					var parts = child.nodeValue.split(/(\s+)/);
					var frag = document.createDocumentFragment();
					parts.forEach(function (part) {
						if (!part) return;
						if (/^\s+$/.test(part)) {
							frag.appendChild(document.createTextNode(part));
						} else {
							var mask = document.createElement('span');
							mask.className = 'xp-split-mask';
							var unit = document.createElement('span');
							unit.className = 'xp-split-unit';
							unit.textContent = part;
							mask.appendChild(unit);
							frag.appendChild(mask);
							units.push(unit);
						}
					});
					node.replaceChild(frag, child);
				} else if (child.nodeType === 1) {
					walk(child);
				}
			});
		}

		walk(el);
		return units;
	}

	function splitWordsInline(el) {
		if (!el || el.dataset.didSplit) return el ? Array.prototype.slice.call(el.querySelectorAll('.xp-word-unit')) : [];
		el.dataset.didSplit = '1';
		var words = (el.textContent || '').trim().split(/\s+/);
		el.textContent = '';
		var units = [];
		words.forEach(function (w, idx) {
			var span = document.createElement('span');
			span.className = 'xp-word-unit';
			span.textContent = w;
			el.appendChild(span);
			if (idx < words.length - 1) {
				el.appendChild(document.createTextNode(' '));
			}
			units.push(span);
		});
		return units;
	}

	function setNavTone(tone) {
		var t = tone === 'light' ? 'light' : 'dark';
		if (nav && nav.getAttribute('data-tone') !== t) {
			nav.setAttribute('data-tone', t);
		}
		if (rail && rail.getAttribute('data-tone') !== t) {
			rail.setAttribute('data-tone', t);
		}
	}

	function setActiveProduct(idx, showHUD) {
		if (ticker) {
			ticker.classList.toggle('is-visible', !!showHUD);
		}
		if (rail) {
			rail.classList.toggle('is-visible', !!showHUD && isCinematic);
		}
		if (idx < 0 || idx >= sceneMeta.length) return;
		var meta = sceneMeta[idx];
		if (tickerIndex) tickerIndex.textContent = pad2(idx + 1);
		if (tickerName) tickerName.textContent = meta.short;
		railDots.forEach(function (dot, i) {
			dot.classList.toggle('is-active', i === idx);
		});
		if (showHUD) {
			setNavTone(meta.recipe.theme);
			if (fx) fx.setMode(meta.recipe.particles, 0.85);
		}
	}

	function toggleMenu(open) {
		if (!menu || !menuBtn) return;
		var next = typeof open === 'boolean' ? open : !menu.classList.contains('is-open');
		menu.classList.toggle('is-open', next);
		menu.setAttribute('aria-hidden', next ? 'false' : 'true');
		menuBtn.setAttribute('aria-expanded', next ? 'true' : 'false');
		if (next) {
			setNavTone('dark');
			if (lenis) lenis.stop();
		} else {
			if (lenis) lenis.start();
			if (window.ScrollTrigger) window.ScrollTrigger.update();
		}
	}

	function jumpToProduct(index, toIntro) {
		var idx = Math.max(0, Math.min(scenes.length - 1, parseInt(index, 10) || 0));
		toggleMenu(false);

		var targetY = 0;
		if (isCinematic && masterST && sceneMeta[idx]) {
			var offsetUnits = toIntro ? 1.85 : 6.7;
			var ratio = Math.max(0, Math.min(0.995, (sceneMeta[idx].startAt + offsetUnits) / masterDur));
			targetY = masterST.start + (masterST.end - masterST.start) * ratio;
		} else if (scenes[idx]) {
			var rect = scenes[idx].getBoundingClientRect();
			targetY = (window.scrollY || window.pageYOffset) + rect.top;
		}

		if (curtain && isCinematic && !reducedMotion) {
			curtain.classList.add('is-on');
			setTimeout(function () {
				if (lenis) {
					lenis.scrollTo(targetY, { immediate: true });
				} else {
					window.scrollTo(0, targetY);
				}
				if (window.ScrollTrigger) window.ScrollTrigger.update();
				setTimeout(function () {
					curtain.classList.remove('is-on');
				}, 90);
			}, 260);
		} else if (lenis) {
			lenis.scrollTo(targetY, { duration: 1.1 });
		} else {
			window.scrollTo({ top: targetY, behavior: reducedMotion ? 'auto' : 'smooth' });
		}
	}

	/* ======================================================================
	   MENU & JUMP BINDINGS (always active, even in reduced motion)
	   ====================================================================== */
	if (menuBtn) {
		menuBtn.addEventListener('click', function () {
			toggleMenu();
		});
	}
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && menu && menu.classList.contains('is-open')) {
			toggleMenu(false);
		}
	});

	Array.prototype.slice.call(document.querySelectorAll('[data-jump]')).forEach(function (link) {
		link.addEventListener('click', function (e) {
			e.preventDefault();
			var idx = link.getAttribute('data-jump');
			var toIntro = link.getAttribute('href') === '#xp-theater';
			jumpToProduct(idx, toIntro);
		});
	});

	// Collect metadata for all scenes
	sceneMeta = scenes.map(function (el, i) {
		var recipe = parseRecipe(el);
		var titleEl = el.querySelector('.xp-title');
		var shortName = railDots[i] && railDots[i].querySelector('.xp-rail-label')
			? railDots[i].querySelector('.xp-rail-label').textContent
			: (titleEl ? titleEl.textContent : '');
		return {
			el: el,
			index: i,
			recipe: recipe,
			short: shortName,
			statTarget: parseFloat(el.getAttribute('data-stat') || '0') || 0,
			startAt: 0
		};
	});

	/* ======================================================================
	   REDUCED MOTION OR MISSING GSAP FALLBACK
	   ====================================================================== */
	if (reducedMotion || !hasGSAP) {
		docEl.classList.add('xp-reduced');
		window.addEventListener('scroll', function () {
			var max = Math.max(1, docEl.scrollHeight - window.innerHeight);
			var p = Math.min(1, Math.max(0, (window.scrollY || window.pageYOffset) / max));
			if (progressBar) progressBar.style.transform = 'scaleX(' + p + ')';
		}, { passive: true });
		return;
	}

	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;
	gsap.registerPlugin(ScrollTrigger);
	ScrollTrigger.config({ ignoreMobileResize: true });

	/* ======================================================================
	   SMOOTH SCROLL (Lenis) + GLOBAL PROGRESS BAR + FX CANVAS
	   ====================================================================== */
	if (typeof window.Lenis !== 'undefined') {
		lenis = new window.Lenis({
			duration: 1.15,
			easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
			smoothWheel: true,
			smoothTouch: false
		});
		lenis.on('scroll', function (e) {
			ScrollTrigger.update();
			if (fx && typeof e.velocity === 'number') {
				fx.impulse(e.velocity * 12);
			}
		});
		gsap.ticker.add(function (time) {
			lenis.raf(time * 1000);
		});
		gsap.ticker.lagSmoothing(0);
	}

	if (typeof window.PFShowcaseFX !== 'undefined' && fxCanvas) {
		fx = new window.PFShowcaseFX(fxCanvas, {
			mobile: window.innerWidth < 900,
			reduced: false
		});
	}

	// Bail cleanly if the showcase DOM is not present (e.g., Coming Soon mode)
	if (!theater && !document.getElementById('xp-hero')) {
		return;
	}

	// Global scroll progress bar
	if (progressBar) {
		gsap.to(progressBar, {
			scaleX: 1,
			ease: 'none',
			scrollTrigger: {
				trigger: document.body,
				start: 'top top',
				end: 'bottom bottom',
				scrub: 0.15
			}
		});
	}

	/* ======================================================================
	   HERO ANIMATIONS (entrance + scroll-scrubbed 3D spatial depth fly-through)
	   ====================================================================== */
	(function initHero() {
		var hero = document.getElementById('xp-hero');
		if (!hero) return;

		var floatCards = Array.prototype.slice.call(hero.querySelectorAll('.xp-float-card'));
		var copy = hero.querySelector('.xp-hero-copy');
		var cue = hero.querySelector('.xp-scroll-cue');
		var eyebrow = hero.querySelector('.xp-hero-eyebrow');
		var lede = hero.querySelector('.xp-hero-lede');
		var cta = hero.querySelector('.xp-btn');
		var chars = [];

		Array.prototype.slice.call(hero.querySelectorAll('[data-split]')).forEach(function (line) {
			chars = chars.concat(splitChars(line));
		});

		// Resting subtle 3D tilt per card
		floatCards.forEach(function (card) {
			var rot = parseFloat(card.getAttribute('data-rot') || '0');
			var dx = parseFloat(card.getAttribute('data-dx') || '0');
			gsap.set(card, {
				rotateZ: rot,
				rotateY: dx < 0 ? 14 : -14,
				rotateX: 4
			});
		});

		// Entrance choreography
		var introTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
		if (eyebrow) introTl.from(eyebrow, { y: 18, opacity: 0, duration: 0.7 }, 0.1);
		if (chars.length) {
			introTl.from(chars, {
				yPercent: 130,
				rotateX: -40,
				opacity: 0,
				duration: 0.95,
				stagger: 0.025
			}, 0.18);
		}
		if (lede) introTl.from(lede, { y: 20, opacity: 0, duration: 0.8 }, 0.52);
		if (cta) introTl.from(cta, { y: 18, opacity: 0, duration: 0.75 }, 0.65);

		if (floatCards.length) {
			floatCards.forEach(function (card, idx) {
				var dx = parseFloat(card.getAttribute('data-dx') || '0');
				var dy = parseFloat(card.getAttribute('data-dy') || '0');
				introTl.from(card, {
					x: -dx * 90,
					y: -dy * 60 + 40,
					scale: 0.55,
					opacity: 0,
					duration: 1.25,
					ease: 'power3.out'
				}, 0.16 + idx * 0.055);
			});
		}

		// Scroll-scrubbed 3D depth fly-through & radial parting
		var heroScroll = gsap.timeline({
			scrollTrigger: {
				trigger: hero,
				start: 'top top',
				end: 'bottom top',
				scrub: 0.6,
				onEnter: function () {
					setNavTone('dark');
					setActiveProduct(-1, false);
					if (fx) fx.setMode('hero', 0.7);
				},
				onEnterBack: function () {
					setNavTone('dark');
					setActiveProduct(-1, false);
					if (fx) fx.setMode('hero', 0.7);
				}
			}
		});

		floatCards.forEach(function (card) {
			var dx = parseFloat(card.getAttribute('data-dx') || '0');
			var dy = parseFloat(card.getAttribute('data-dy') || '0');
			var depth = parseFloat(card.getAttribute('data-depth') || '1');
			heroScroll.to(card, {
				x: (dx * 24 * depth) + 'vw',
				y: (dy * 18 * depth - 8) + 'vh',
				scale: 1 + 0.42 * depth,
				rotateY: dx < 0 ? 34 : -34,
				rotateX: -12,
				opacity: 0,
				ease: 'none'
			}, 0);
		});

		if (copy) {
			heroScroll.to(copy, { y: -90, opacity: 0, scale: 0.94, ease: 'none' }, 0);
		}
		if (cue) {
			heroScroll.to(cue, { opacity: 0, y: 16, ease: 'none' }, 0);
		}

		// Subtle multi-depth pointer parallax on desktop
		if (floatCards.length && window.matchMedia('(pointer: fine)').matches) {
			var movers = floatCards.map(function (card) {
				var inner = card.querySelector('.xp-float-card-inner');
				var depth = parseFloat(card.getAttribute('data-depth') || '1');
				return inner ? {
					depth: depth,
					qx: gsap.quickTo(inner, 'x', { duration: 0.85, ease: 'power3.out' }),
					qy: gsap.quickTo(inner, 'y', { duration: 0.85, ease: 'power3.out' })
				} : null;
			});
			hero.addEventListener('pointermove', function (e) {
				var rx = e.clientX / window.innerWidth - 0.5;
				var ry = e.clientY / window.innerHeight - 0.5;
				movers.forEach(function (m) {
					if (!m) return;
					m.qx(rx * -34 * m.depth);
					m.qy(ry * -24 * m.depth);
				});
			}, { passive: true });
		}
	})();

	/* ======================================================================
	   MANIFESTO — word-by-word scroll illumination + count-up stats
	   ====================================================================== */
	(function initManifesto() {
		var section = document.getElementById('xp-manifesto');
		if (!section) return;

		var textEl = section.querySelector('[data-words]');
		var words = splitWordsInline(textEl);
		if (words.length) {
			gsap.to(words, {
				opacity: 1,
				stagger: 0.06,
				ease: 'none',
				scrollTrigger: {
					trigger: section,
					start: 'top 76%',
					end: 'bottom 58%',
					scrub: 0.45
				}
			});
		}

		Array.prototype.slice.call(section.querySelectorAll('[data-count]')).forEach(function (el) {
			var target = parseInt(el.getAttribute('data-count'), 10) || 0;
			var suffix = el.getAttribute('data-suffix') || '';
			var obj = { v: 0 };
			gsap.to(obj, {
				v: target,
				duration: 1.4,
				ease: 'power2.out',
				onUpdate: function () {
					el.textContent = Math.round(obj.v) + suffix;
				},
				scrollTrigger: {
					trigger: el,
					start: 'top 88%',
					toggleActions: 'play none none reverse'
				}
			});
		});
	})();

	/* ======================================================================
	   SCENE ANIMATION RECIPES (Enter / Object / Motion / Exit)
	   ====================================================================== */
	var ENTER_CLIPS = {
		iris:         { from: 'circle(0% at 50% 50%)',          to: 'circle(150% at 50% 50%)' },
		irisLeft:     { from: 'circle(0% at 15% 50%)',          to: 'circle(160% at 15% 50%)' },
		rise:         { from: 'inset(100% 0% 0% 0%)',           to: 'inset(0% 0% 0% 0%)' },
		split:        { from: 'inset(0% 50% 0% 50%)',           to: 'inset(0% 0% 0% 0%)' },
		shutter:      { from: 'inset(50% 0% 50% 0%)',           to: 'inset(0% 0% 0% 0%)' },
		curtainRight: { from: 'inset(0% 0% 0% 100%)',           to: 'inset(0% 0% 0% 0%)' },
		curtainLeft:  { from: 'inset(0% 100% 0% 0%)',           to: 'inset(0% 0% 0% 0%)' },
		diagonal:     { from: 'polygon(0% 0%, 0% 0%, 0% 0%, 0% 0%)', to: 'polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)' }
	};

	function addObjectEntrance(tl, recipe, els, t0) {
		var holder = els.holder;
		var obj = els.obj;
		var bleed = els.bleed;

		switch (recipe.object) {
			case 'emerge':
				tl.fromTo(holder,
					{ y: 150, scale: 0.72, opacity: 0 },
					{ y: 0, scale: 1, opacity: 1, duration: 1.75, ease: 'power3.out' },
					t0 + 0.35
				);
				tl.fromTo(obj,
					{ rotateX: 28, rotateY: -24, rotateZ: 4 },
					{ rotateX: 3, rotateY: -6, rotateZ: 0, duration: 1.75, ease: 'power3.out' },
					t0 + 0.35
				);
				break;

			case 'immersive':
				if (bleed) {
					tl.fromTo(bleed,
						{ autoAlpha: 0 },
						{ autoAlpha: 1, duration: 0.7, ease: 'power2.out' },
						t0 + 0.1
					);
					tl.fromTo(bleed.querySelector('img'),
						{ scale: 1.24 },
						{ scale: 1.02, duration: 2.1, ease: 'power1.inOut' },
						t0 + 0.1
					);
					tl.to(bleed, { autoAlpha: 0, duration: 0.9, ease: 'power2.inOut' }, t0 + 1.55);
				}
				tl.fromTo(holder,
					{ y: 120, scale: 0.68, opacity: 0 },
					{ y: 0, scale: 1, opacity: 1, duration: 1.5, ease: 'power3.out' },
					t0 + 0.9
				);
				tl.fromTo(obj,
					{ rotateX: 26, rotateY: -22 },
					{ rotateX: 3, rotateY: -6, duration: 1.5, ease: 'power3.out' },
					t0 + 0.9
				);
				break;

			case 'drop':
				tl.fromTo(holder,
					{ y: -180, scale: 0.72, opacity: 0 },
					{ y: 0, scale: 1, opacity: 1, duration: 1.75, ease: 'power3.out' },
					t0 + 0.35
				);
				tl.fromTo(obj,
					{ rotateX: -34, rotateY: 18, rotateZ: -9 },
					{ rotateX: 2, rotateY: 4, rotateZ: 0, duration: 1.75, ease: 'power3.out' },
					t0 + 0.35
				);
				break;

			case 'unfold':
				tl.fromTo(holder,
					{ y: 100, scale: 0.65, opacity: 0 },
					{ y: 0, scale: 1, opacity: 1, duration: 1.8, ease: 'power3.out' },
					t0 + 0.35
				);
				tl.fromTo(obj,
					{ rotateX: -72, rotateY: 16 },
					{ rotateX: 2, rotateY: -4, duration: 1.8, ease: 'power3.out' },
					t0 + 0.35
				);
				break;

			case 'slideTilt':
				tl.fromTo(holder,
					{ xPercent: -95, y: 30, scale: 0.76, opacity: 0 },
					{ xPercent: 0, y: 0, scale: 1, opacity: 1, duration: 1.8, ease: 'power3.out' },
					t0 + 0.35
				);
				tl.fromTo(obj,
					{ rotateY: 46, rotateZ: -10, rotateX: 12 },
					{ rotateY: -8, rotateZ: 0, rotateX: 2, duration: 1.8, ease: 'power3.out' },
					t0 + 0.35
				);
				break;

			case 'spinIn':
				tl.fromTo(holder,
					{ scale: 0.52, y: 60, opacity: 0 },
					{ scale: 1, y: 0, opacity: 1, duration: 1.95, ease: 'power3.out' },
					t0 + 0.3
				);
				tl.fromTo(obj,
					{ rotateY: -200, rotateX: 16 },
					{ rotateY: -6, rotateX: 2, duration: 1.95, ease: 'power2.out' },
					t0 + 0.3
				);
				break;

			case 'tumble':
				tl.fromTo(holder,
					{ xPercent: 60, y: -110, scale: 0.62, opacity: 0 },
					{ xPercent: 0, y: 0, scale: 1, opacity: 1, duration: 1.85, ease: 'power3.out' },
					t0 + 0.35
				);
				tl.fromTo(obj,
					{ rotateX: 36, rotateY: 54, rotateZ: 16 },
					{ rotateX: 2, rotateY: -6, rotateZ: 0, duration: 1.85, ease: 'power3.out' },
					t0 + 0.35
				);
				break;

			case 'riseBlur':
				tl.fromTo(holder,
					{ y: 140, scale: 0.78, opacity: 0, filter: 'blur(14px)' },
					{ y: 0, scale: 1, opacity: 1, filter: 'blur(0px)', duration: 1.85, ease: 'power3.out' },
					t0 + 0.35
				);
				tl.fromTo(obj,
					{ rotateX: 22, rotateY: 14 },
					{ rotateX: 2, rotateY: -4, duration: 1.85, ease: 'power3.out' },
					t0 + 0.35
				);
				break;

			case 'zoomDepth':
			default:
				tl.fromTo(holder,
					{ scale: 0.36, y: 70, opacity: 0 },
					{ scale: 1, y: 0, opacity: 1, duration: 1.85, ease: 'power3.out' },
					t0 + 0.3
				);
				tl.fromTo(obj,
					{ rotateX: 28, rotateY: -38 },
					{ rotateX: 4, rotateY: -8, duration: 1.85, ease: 'power3.out' },
					t0 + 0.3
				);
				break;
		}
	}

	function addObjectInteraction(tl, recipe, els, t0) {
		var holder = els.holder;
		var obj = els.obj;
		var lens = els.lens;
		var sheen = els.sheen;
		var shadow = els.shadow;

		// Sheen sweep & lens zoom across the interaction beat
		if (sheen) {
			tl.fromTo(sheen, { xPercent: -65 }, { xPercent: 75, duration: 2.6, ease: 'none' }, t0);
		}
		if (lens) {
			tl.to(lens, { scale: 1.12, duration: 1.4, ease: 'power1.inOut' }, t0)
			  .to(lens, { scale: 1.03, duration: 1.3, ease: 'power1.inOut' }, t0 + 1.4);
		}

		switch (recipe.motion) {
			case 'push':
				tl.to(holder, { scale: 1.18, y: -14, duration: 1.4, ease: 'power1.inOut' }, t0)
				  .to(holder, { scale: 1.05, y: 0, duration: 1.3, ease: 'power1.inOut' }, t0 + 1.4);
				tl.to(obj, { rotateY: -22, rotateX: 10, duration: 1.4, ease: 'power1.inOut' }, t0)
				  .to(obj, { rotateY: 14, rotateX: -4, duration: 1.3, ease: 'power1.inOut' }, t0 + 1.4);
				break;

			case 'pan':
				tl.to(holder, { xPercent: 14, scale: 1.12, duration: 1.35, ease: 'power1.inOut' }, t0)
				  .to(holder, { xPercent: -10, scale: 1.08, duration: 1.35, ease: 'power1.inOut' }, t0 + 1.35);
				tl.to(obj, { rotateY: -26, rotateX: 6, duration: 1.35, ease: 'power1.inOut' }, t0)
				  .to(obj, { rotateY: 20, rotateX: -5, duration: 1.35, ease: 'power1.inOut' }, t0 + 1.35);
				break;

			case 'float':
				tl.to(holder, { y: -32, scale: 1.13, duration: 1.4, ease: 'sine.inOut' }, t0)
				  .to(holder, { y: 8, scale: 1.06, duration: 1.3, ease: 'sine.inOut' }, t0 + 1.4);
				tl.to(obj, { rotateY: 22, rotateZ: 4.5, rotateX: -8, duration: 1.4, ease: 'sine.inOut' }, t0)
				  .to(obj, { rotateY: -12, rotateZ: -3, rotateX: 4, duration: 1.3, ease: 'sine.inOut' }, t0 + 1.4);
				if (shadow) {
					tl.to(shadow, { scale: 0.76, opacity: 0.45, duration: 1.4, ease: 'sine.inOut' }, t0)
					  .to(shadow, { scale: 1, opacity: 0.85, duration: 1.3, ease: 'sine.inOut' }, t0 + 1.4);
				}
				break;

			case 'pour':
				tl.to(holder, { scale: 1.14, y: -12, duration: 1.4, ease: 'power1.inOut' }, t0)
				  .to(holder, { scale: 1.04, y: 4, duration: 1.3, ease: 'power1.inOut' }, t0 + 1.4);
				tl.to(obj, { rotateZ: -14, rotateY: 24, rotateX: -10, duration: 1.4, ease: 'power1.inOut' }, t0)
				  .to(obj, { rotateZ: 6, rotateY: -14, rotateX: 5, duration: 1.3, ease: 'power1.inOut' }, t0 + 1.4);
				break;

			case 'orbit':
			default:
				tl.to(holder, { scale: 1.14, y: -10, duration: 1.4, ease: 'power1.inOut' }, t0)
				  .to(holder, { scale: 1.05, y: 0, duration: 1.3, ease: 'power1.inOut' }, t0 + 1.4);
				tl.to(obj, { rotateY: 28, rotateX: -9, duration: 1.4, ease: 'power1.inOut' }, t0)
				  .to(obj, { rotateY: -16, rotateX: 5, duration: 1.3, ease: 'power1.inOut' }, t0 + 1.4);
				break;
		}
	}

	function addObjectExit(tl, recipe, els, t0, isLast) {
		var holder = els.holder;
		var obj = els.obj;
		var shadow = els.shadow;

		if (isLast) {
			// Gentle settle for the final scene before unpinning into the Finale
			tl.to(holder, { scale: 0.9, y: -18, duration: 1.2, ease: 'power2.inOut' }, t0);
			return;
		}

		if (shadow) {
			tl.to(shadow, { opacity: 0, scale: 0.5, duration: 0.9, ease: 'power2.in' }, t0);
		}

		switch (recipe.exit) {
			case 'spinOut':
				tl.to(holder, { scale: 0.55, opacity: 0, duration: 1.3, ease: 'power2.in' }, t0);
				tl.to(obj, { rotateY: 185, rotateX: -15, duration: 1.3, ease: 'power2.in' }, t0);
				break;

			case 'flyUp':
				tl.to(holder, { y: '-48vh', scale: 0.78, opacity: 0, duration: 1.3, ease: 'power2.in' }, t0);
				tl.to(obj, { rotateX: 34, rotateZ: -6, duration: 1.3, ease: 'power2.in' }, t0);
				break;

			case 'sink':
				tl.to(holder, { y: '44vh', scale: 0.74, opacity: 0, duration: 1.3, ease: 'power2.in' }, t0);
				tl.to(obj, { rotateX: -28, rotateZ: 6, duration: 1.3, ease: 'power2.in' }, t0);
				break;

			case 'shrink':
				tl.to(holder, { scale: 0.28, opacity: 0, duration: 1.3, ease: 'power2.in' }, t0);
				tl.to(obj, { rotateZ: -16, rotateY: -40, duration: 1.3, ease: 'power2.in' }, t0);
				break;

			case 'zoomThrough':
			default:
				tl.to(holder, { scale: 1.72, opacity: 0, duration: 1.3, ease: 'power2.in' }, t0);
				tl.to(obj, { rotateY: recipe.side === 'right' ? 36 : -36, rotateX: -8, duration: 1.3, ease: 'power2.in' }, t0);
				break;
		}
	}

	/* ======================================================================
	   RESPONSIVE MODES via gsap.matchMedia()
	   ====================================================================== */
	var mm = gsap.matchMedia();

	/* ----------------------------------------------------------------------
	   DESKTOP CINEMATIC MODE (>= 900px wide & >= 600px tall)
	   ---------------------------------------------------------------------- */
	mm.add('(min-width: 900px) and (min-height: 600px)', function () {
		docEl.classList.add('xp-cinematic');
		docEl.classList.remove('xp-compact');
		isCinematic = true;

		var SEG = 10;
		var OVERLAP = 1.65;
		var totalScenes = scenes.length;
		masterDur = SEG + Math.max(0, totalScenes - 1) * (SEG - OVERLAP);

		var masterTl = gsap.timeline({
			scrollTrigger: {
				trigger: theater,
				start: 'top top',
				end: function () {
					var perScene = Math.min(window.innerHeight * 2.45, 2200);
					return '+=' + Math.round(totalScenes * perScene);
				},
				pin: true,
				scrub: 0.65,
				anticipatePin: 1,
				invalidateOnRefresh: true,
				onEnter: function () {
					setActiveProduct(0, true);
				},
				onEnterBack: function () {
					setActiveProduct(totalScenes - 1, true);
				},
				onLeave: function () {
					setActiveProduct(-1, false);
					setNavTone('light');
					if (fx) fx.setOpacity(0);
				},
				onLeaveBack: function () {
					setActiveProduct(-1, false);
					setNavTone('dark');
					if (fx) fx.setMode('hero', 0.7);
				},
				onUpdate: function (self) {
					var t = masterTl.time();
					var active = 0;
					for (var i = 0; i < sceneMeta.length; i++) {
						if (t >= sceneMeta[i].startAt - 0.15) {
							active = i;
						}
					}
					if (self.isActive) {
						setActiveProduct(active, true);
					}
					if (fx) fx.impulse(self.getVelocity());
				}
			}
		});
		masterST = masterTl.scrollTrigger;

		// Build each product scene on the master timeline
		scenes.forEach(function (scene, idx) {
			var meta = sceneMeta[idx];
			var recipe = meta.recipe;
			var isLast = idx === totalScenes - 1;
			var startAt = idx * (SEG - OVERLAP);
			meta.startAt = startAt;

			var els = {
				bgPhoto: scene.querySelector('.xp-bg-photo'),
				glow: scene.querySelector('.xp-bg-glow'),
				word: scene.querySelector('.xp-word'),
				bleed: scene.querySelector('.xp-bleed'),
				crops: Array.prototype.slice.call(scene.querySelectorAll('.xp-crop')),
				shadow: scene.querySelector('.xp-shadow'),
				holder: scene.querySelector('.xp-holder'),
				obj: scene.querySelector('.xp-object'),
				lens: scene.querySelector('.xp-lens'),
				sheen: scene.querySelector('.xp-sheen'),
				intro: scene.querySelector('.xp-intro'),
				callouts: Array.prototype.slice.call(scene.querySelectorAll('.xp-callout')),
				dim: scene.querySelector('.xp-dim'),
				details: scene.querySelector('.xp-details'),
				eyebrow: scene.querySelector('.xp-eyebrow'),
				titleWords: splitWordsMasked(scene.querySelector('.xp-title')),
				desc: scene.querySelector('.xp-desc'),
				statBox: scene.querySelector('.xp-stat'),
				statNum: scene.querySelector('.xp-stat-num'),
				specs: Array.prototype.slice.call(scene.querySelectorAll('.xp-spec')),
				chips: Array.prototype.slice.call(scene.querySelectorAll('.xp-chips li')),
				actions: scene.querySelector('.xp-actions')
			};

			// Initial stacked state
			var clip = ENTER_CLIPS[recipe.enter] || ENTER_CLIPS.iris;
			gsap.set(scene, {
				zIndex: idx + 1,
				autoAlpha: idx === 0 ? 1 : 0,
				clipPath: clip.from
			});
			gsap.set(els.details, { autoAlpha: 0 });
			if (els.specs.length) gsap.set(els.specs, { '--line': 0 });

			// ---- BEAT 1: PRODUCT INTRODUCTION (0.0 → 2.4) ----
			masterTl.set(scene, { autoAlpha: 1 }, startAt);
			masterTl.to(scene, {
				clipPath: clip.to,
				duration: 1.55,
				ease: 'power2.inOut'
			}, startAt);

			addObjectEntrance(masterTl, recipe, els, startAt);

			if (els.shadow) {
				masterTl.fromTo(els.shadow,
					{ scale: 0.35, opacity: 0 },
					{ scale: 1, opacity: 0.85, duration: 1.6, ease: 'power3.out' },
					startAt + 0.35
				);
			}
			if (els.glow) {
				masterTl.fromTo(els.glow,
					{ scale: 0.55, opacity: 0.25 },
					{ scale: 1.15, opacity: 1, duration: 2.2, ease: 'power2.out' },
					startAt + 0.1
				);
			}
			if (els.word) {
				masterTl.fromTo(els.word,
					{ xPercent: idx % 2 === 0 ? 18 : -22, opacity: 0 },
					{ xPercent: idx % 2 === 0 ? -16 : 16, opacity: 1, duration: 8.6, ease: 'none' },
					startAt + 0.2
				);
			}
			if (els.intro) {
				masterTl.fromTo(els.intro,
					{ y: 38, autoAlpha: 0 },
					{ y: 0, autoAlpha: 1, duration: 1.15, ease: 'power3.out' },
					startAt + 0.75
				);
			}

			// ---- BEAT 2: PRODUCT INTERACTION (2.4 → 5.2) ----
			if (els.intro) {
				masterTl.to(els.intro, { y: -24, autoAlpha: 0, duration: 0.75, ease: 'power2.in' }, startAt + 2.35);
			}

			addObjectInteraction(masterTl, recipe, els, startAt + 2.4);

			if (els.crops.length) {
				els.crops.forEach(function (crop, cIdx) {
					var dir = cIdx % 2 === 0 ? -1 : 1;
					masterTl.fromTo(crop,
						{ scale: 0.35, opacity: 0, y: dir * 65, rotate: dir * -14 },
						{ scale: 1, opacity: 0.92, y: dir * -22, rotate: dir * 10, duration: 2.4, ease: 'power2.out' },
						startAt + 2.2 + cIdx * 0.22
					);
				});
			}

			if (els.callouts.length) {
				els.callouts.forEach(function (callout, cIdx) {
					var line = callout.querySelector('.xp-callout-line');
					var cStart = startAt + 2.75 + cIdx * 0.32;
					masterTl.fromTo(callout,
						{ autoAlpha: 0, y: 16 },
						{ autoAlpha: 1, y: 0, duration: 0.65, ease: 'power2.out' },
						cStart
					);
					if (line) {
						masterTl.fromTo(line,
							{ scaleX: 0 },
							{ scaleX: 1, duration: 0.6, ease: 'power2.out' },
							cStart
						);
					}
					masterTl.to(callout,
						{ autoAlpha: 0, y: -12, duration: 0.55, ease: 'power2.in' },
						startAt + 4.7 + cIdx * 0.08
					);
				});
			}

			// ---- BEAT 3: PRODUCT DETAILS (5.2 → 8.2) ----
			var shiftX = recipe.side === 'right' ? '-22vw' : '22vw';
			var angleY = recipe.side === 'right' ? 18 : -18;

			masterTl.to(els.holder, {
				x: shiftX,
				xPercent: 0,
				y: 0,
				scale: 0.94,
				duration: 1.35,
				ease: 'power3.inOut'
			}, startAt + 5.15);

			masterTl.to(els.obj, {
				rotateY: angleY,
				rotateX: 4,
				rotateZ: 0,
				duration: 1.35,
				ease: 'power3.inOut'
			}, startAt + 5.15);

			if (els.shadow) {
				masterTl.to(els.shadow, {
					x: shiftX,
					scale: 0.92,
					opacity: 0.78,
					duration: 1.35,
					ease: 'power3.inOut'
				}, startAt + 5.15);
			}
			if (els.glow) {
				masterTl.to(els.glow, { x: shiftX, scale: 1.05, duration: 1.35, ease: 'power2.inOut' }, startAt + 5.15);
			}
			if (els.crops.length) {
				masterTl.to(els.crops, { opacity: 0.32, scale: 0.85, duration: 1.1, ease: 'power2.out' }, startAt + 5.2);
			}

			// Reveal details panel with staggered typography & spec lines
			masterTl.set(els.details, { autoAlpha: 1 }, startAt + 5.45);
			if (els.eyebrow) {
				masterTl.fromTo(els.eyebrow, { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: 0.65, ease: 'power3.out' }, startAt + 5.5);
			}
			if (els.titleWords.length) {
				masterTl.fromTo(els.titleWords,
					{ yPercent: 112, opacity: 0 },
					{ yPercent: 0, opacity: 1, duration: 0.85, stagger: 0.055, ease: 'power3.out' },
					startAt + 5.6
				);
			}
			if (els.desc) {
				masterTl.fromTo(els.desc, { y: 18, opacity: 0 }, { y: 0, opacity: 0.84, duration: 0.7, ease: 'power3.out' }, startAt + 5.9);
			}
			if (els.statBox) {
				masterTl.fromTo(els.statBox, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, ease: 'power3.out' }, startAt + 6.05);
			}
			if (els.statNum && meta.statTarget > 0) {
				var counter = { v: 0 };
				masterTl.to(counter, {
					v: meta.statTarget,
					duration: 0.95,
					ease: 'power2.out',
					onUpdate: function () {
						els.statNum.textContent = String(Math.round(counter.v));
					}
				}, startAt + 6.05);
			}
			if (els.specs.length) {
				masterTl.fromTo(els.specs,
					{ y: 14, opacity: 0, '--line': 0 },
					{ y: 0, opacity: 1, '--line': 1, duration: 0.65, stagger: 0.08, ease: 'power2.out' },
					startAt + 6.2
				);
			}
			if (els.chips.length) {
				masterTl.fromTo(els.chips,
					{ y: 12, opacity: 0, scale: 0.92 },
					{ y: 0, opacity: 1, scale: 1, duration: 0.55, stagger: 0.06, ease: 'power2.out' },
					startAt + 6.45
				);
			}
			if (els.actions) {
				masterTl.fromTo(els.actions, { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, ease: 'power2.out' }, startAt + 6.6);
			}

			// ---- BEAT 4: TRANSITION OUT TO NEXT PRODUCT (8.2 → 10.0) ----
			if (!isLast) {
				masterTl.to(els.details, { autoAlpha: 0, y: -22, duration: 0.8, ease: 'power2.in' }, startAt + 8.15);
				if (els.crops.length) {
					masterTl.to(els.crops, { opacity: 0, scale: 0.45, duration: 0.85, ease: 'power2.in' }, startAt + 8.2);
				}
				if (els.dim) {
					masterTl.to(els.dim, { opacity: 0.35, duration: 1.2, ease: 'power1.in' }, startAt + 8.4);
				}
				addObjectExit(masterTl, recipe, els, startAt + 8.3, false);
				masterTl.set(scene, { autoAlpha: 0 }, startAt + SEG);
			} else {
				addObjectExit(masterTl, recipe, els, startAt + 8.8, true);
			}
		});

		// Pointer 3D tilt on active scene's .xp-pointer
		var pointerCleanups = [];
		if (window.matchMedia('(pointer: fine)').matches) {
			var pointers = scenes.map(function (s) {
				var el = s.querySelector('.xp-pointer');
				return el ? {
					rx: gsap.quickTo(el, 'rotateX', { duration: 0.65, ease: 'power3.out' }),
					ry: gsap.quickTo(el, 'rotateY', { duration: 0.65, ease: 'power3.out' })
				} : null;
			});
			var onMove = function (e) {
				var nx = e.clientX / window.innerWidth - 0.5;
				var ny = e.clientY / window.innerHeight - 0.5;
				pointers.forEach(function (p) {
					if (!p) return;
					p.ry(nx * 14);
					p.rx(ny * -10);
				});
			};
			window.addEventListener('pointermove', onMove, { passive: true });
			pointerCleanups.push(function () {
				window.removeEventListener('pointermove', onMove);
			});
		}

		return function () {
			docEl.classList.remove('xp-cinematic');
			isCinematic = false;
			masterST = null;
			pointerCleanups.forEach(function (fn) { fn(); });
			scenes.forEach(function (s) {
				gsap.set(s, { clearProps: 'all' });
				var d = s.querySelector('.xp-details');
				if (d) gsap.set(d, { clearProps: 'all' });
			});
		};
	});

	/* ----------------------------------------------------------------------
	   MOBILE / COMPACT MODE (< 900px wide or < 600px tall)
	   ---------------------------------------------------------------------- */
	mm.add('(max-width: 899px), (max-height: 599px)', function () {
		docEl.classList.add('xp-compact');
		docEl.classList.remove('xp-cinematic');
		isCinematic = false;

		scenes.forEach(function (scene, idx) {
			var meta = sceneMeta[idx];
			var recipe = meta.recipe;
			var visual = scene.querySelector('.xp-scene-visual');
			var holder = scene.querySelector('.xp-holder');
			var obj = scene.querySelector('.xp-object');
			var lens = scene.querySelector('.xp-lens');
			var sheen = scene.querySelector('.xp-sheen');
			var word = scene.querySelector('.xp-word');
			var crops = Array.prototype.slice.call(scene.querySelectorAll('.xp-crop'));
			var details = scene.querySelector('.xp-details');
			var titleWords = splitWordsMasked(scene.querySelector('.xp-title'));
			var specs = Array.prototype.slice.call(scene.querySelectorAll('.xp-spec'));
			var statNum = scene.querySelector('.xp-stat-num');

			// Update HUD & particles when this scene is in view
			ScrollTrigger.create({
				trigger: scene,
				start: 'top 55%',
				end: 'bottom 45%',
				onEnter: function () { setActiveProduct(idx, true); },
				onEnterBack: function () { setActiveProduct(idx, true); }
			});

			// Scroll-scrubbed 3D product stage (no long pins — smooth & touch-friendly)
			if (visual && holder && obj) {
				var vTl = gsap.timeline({
					scrollTrigger: {
						trigger: visual,
						start: 'top 92%',
						end: 'bottom top',
						scrub: 0.5
					}
				});

				var dir = idx % 2 === 0 ? 1 : -1;
				vTl.fromTo(holder,
					{ scale: 0.72, y: 55, opacity: 0.2 },
					{ scale: 1.06, y: 0, opacity: 1, duration: 0.45, ease: 'power2.out' },
					0
				).to(holder,
					{ scale: 0.94, y: -42, duration: 0.55, ease: 'power1.in' },
					0.45
				);

				vTl.fromTo(obj,
					{ rotateY: dir * -24, rotateX: 16 },
					{ rotateY: dir * 18, rotateX: -8, duration: 1, ease: 'none' },
					0
				);

				if (lens) {
					vTl.fromTo(lens, { scale: 1 }, { scale: 1.12, duration: 1, ease: 'none' }, 0);
				}
				if (sheen) {
					vTl.fromTo(sheen, { xPercent: -65 }, { xPercent: 75, duration: 1, ease: 'none' }, 0);
				}
				if (word) {
					vTl.fromTo(word, { xPercent: dir * 14 }, { xPercent: dir * -16, duration: 1, ease: 'none' }, 0);
				}
				if (crops.length) {
					crops.forEach(function (c, cIdx) {
						vTl.fromTo(c,
							{ y: (cIdx % 2 === 0 ? 45 : -35), scale: 0.7 },
							{ y: (cIdx % 2 === 0 ? -35 : 40), scale: 1, duration: 1, ease: 'none' },
							0
						);
					});
				}
			}

			// Staggered details reveal
			if (details) {
				var dTl = gsap.timeline({
					scrollTrigger: {
						trigger: details,
						start: 'top 84%',
						toggleActions: 'play none none reverse'
					}
				});
				if (titleWords.length) {
					dTl.from(titleWords, { yPercent: 110, opacity: 0, duration: 0.7, stagger: 0.045, ease: 'power3.out' }, 0);
				}
				if (specs.length) {
					dTl.fromTo(specs,
						{ y: 16, opacity: 0, '--line': 0 },
						{ y: 0, opacity: 1, '--line': 1, duration: 0.6, stagger: 0.07, ease: 'power2.out' },
						0.2
					);
				}
				if (statNum && meta.statTarget > 0) {
					var cObj = { v: 0 };
					dTl.to(cObj, {
						v: meta.statTarget,
						duration: 0.9,
						ease: 'power2.out',
						onUpdate: function () { statNum.textContent = String(Math.round(cObj.v)); }
					}, 0.15);
				}
			}
		});

		return function () {
			docEl.classList.remove('xp-compact');
		};
	});

	/* ======================================================================
	   FINALE — 3D-assembling collection grid + closing reveal
	   ====================================================================== */
	(function initFinale() {
		var finale = document.getElementById('xp-collection');
		if (finale) {
			var tiles = Array.prototype.slice.call(finale.querySelectorAll('.xp-tile'));
			ScrollTrigger.create({
				trigger: finale,
				start: 'top 60%',
				onEnter: function () {
					setActiveProduct(-1, false);
					setNavTone('light');
					if (fx) fx.setOpacity(0);
				},
				onEnterBack: function () {
					setActiveProduct(-1, false);
					setNavTone('light');
					if (fx) fx.setOpacity(0);
				}
			});

			if (tiles.length) {
				gsap.from(tiles, {
					y: 70,
					rotateX: 18,
					scale: 0.9,
					opacity: 0,
					stagger: 0.06,
					duration: 0.85,
					ease: 'power3.out',
					scrollTrigger: {
						trigger: finale,
						start: 'top 76%',
						toggleActions: 'play none none reverse'
					}
				});
			}
		}

		var closing = document.querySelector('.xp-closing');
		if (closing) {
			ScrollTrigger.create({
				trigger: closing,
				start: 'top 55%',
				onEnter: function () {
					setNavTone('dark');
					if (fx) fx.setMode('hero', 0.55);
				},
				onEnterBack: function () {
					setNavTone('dark');
					if (fx) fx.setMode('hero', 0.55);
				}
			});

			var closingWords = splitWordsMasked(closing.querySelector('.xp-closing-title'));
			if (closingWords.length) {
				gsap.from(closingWords, {
					yPercent: 115,
					opacity: 0,
					stagger: 0.08,
					duration: 0.95,
					ease: 'power3.out',
					scrollTrigger: {
						trigger: closing,
						start: 'top 74%',
						toggleActions: 'play none none reverse'
					}
				});
			}
		}
	})();

	// Refresh ScrollTrigger once all fonts/images settle
	window.addEventListener('load', function () {
		ScrollTrigger.refresh();
	});
})();
