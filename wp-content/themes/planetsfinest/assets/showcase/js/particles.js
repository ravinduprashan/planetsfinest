/**
 * Planet's Finest — Showcase Canvas Particle & Atmosphere Engine
 *
 * Renders lightweight, product-specific environmental FX synchronized with
 * the active scene and scroll velocity:
 *   hero      — warm golden pollen & botanical motes
 *   drops     — golden cold-pressed virgin oil droplets
 *   bubbles   — crisp effervescent king coconut water bubbles
 *   splash    — silky white coconut milk droplets & mist
 *   sprinkles — playful pastel confetti & airy cream wisps
 *   embers    — rising glowing campfire embers & warm smoke sparks
 *   leaves    — drifting organic tropical leaf silhouettes
 *   crystals  — tumbling golden-amber coconut sugar crystals
 *   dust      — soft airborne stone-milled coconut flour cloud
 *
 * Respects prefers-reduced-motion, caps DPR for 60 FPS, pauses when hidden.
 */
(function (global) {
	'use strict';

	var MODES = {
		hero: {
			count: 34,
			colors: ['rgba(233,196,106,0.55)', 'rgba(127,174,46,0.45)', 'rgba(244,239,230,0.35)'],
			shape: 'orb',
			vy: [-0.28, -0.06],
			vx: [-0.18, 0.18],
			size: [1.5, 4.2],
			wobble: 0.6,
			glow: true
		},
		drops: {
			count: 32,
			colors: ['rgba(245,214,120,0.68)', 'rgba(222,184,78,0.55)', 'rgba(127,174,46,0.42)'],
			shape: 'drop',
			vy: [0.35, 1.15],
			vx: [-0.12, 0.12],
			size: [3.5, 9.5],
			wobble: 0.25,
			glow: true
		},
		bubbles: {
			count: 42,
			colors: ['rgba(255,244,230,0.55)', 'rgba(245,154,44,0.48)', 'rgba(255,255,255,0.4)'],
			shape: 'bubble',
			vy: [-1.1, -0.35],
			vx: [-0.22, 0.22],
			size: [3, 12],
			wobble: 1.1,
			glow: false
		},
		splash: {
			count: 38,
			colors: ['rgba(255,255,255,0.88)', 'rgba(232,243,248,0.75)', 'rgba(46,125,50,0.22)'],
			shape: 'splash',
			vy: [-0.45, 0.45],
			vx: [-0.55, 0.55],
			size: [3, 11],
			wobble: 0.7,
			glow: false
		},
		sprinkles: {
			count: 40,
			colors: ['rgba(106,90,168,0.55)', 'rgba(235,140,175,0.6)', 'rgba(245,194,95,0.65)', 'rgba(116,196,178,0.6)', 'rgba(255,255,255,0.85)'],
			shape: 'pill',
			vy: [0.18, 0.65],
			vx: [-0.3, 0.3],
			size: [3, 6.5],
			wobble: 0.9,
			glow: false
		},
		embers: {
			count: 46,
			colors: ['rgba(255,122,47,0.85)', 'rgba(255,186,73,0.8)', 'rgba(255,82,34,0.65)', 'rgba(255,230,180,0.5)'],
			shape: 'ember',
			vy: [-1.6, -0.45],
			vx: [-0.45, 0.45],
			size: [1.8, 5.5],
			wobble: 1.4,
			glow: true
		},
		leaves: {
			count: 26,
			colors: ['rgba(185,217,64,0.52)', 'rgba(116,176,68,0.48)', 'rgba(238,246,224,0.32)'],
			shape: 'leaf',
			vy: [0.22, 0.72],
			vx: [-0.45, 0.45],
			size: [6, 15],
			wobble: 1.2,
			glow: false
		},
		crystals: {
			count: 42,
			colors: ['rgba(196,134,42,0.65)', 'rgba(232,184,84,0.72)', 'rgba(128,78,24,0.48)', 'rgba(255,240,196,0.65)'],
			shape: 'diamond',
			vy: [0.35, 1.05],
			vx: [-0.25, 0.25],
			size: [3, 7.5],
			wobble: 0.45,
			glow: false
		},
		dust: {
			count: 44,
			colors: ['rgba(255,253,245,0.78)', 'rgba(225,218,200,0.6)', 'rgba(124,179,66,0.28)'],
			shape: 'orb',
			vy: [-0.25, 0.15],
			vx: [-0.3, 0.3],
			size: [2, 8.5],
			wobble: 0.85,
			glow: true
		}
	};

	function rand(min, max) {
		return min + Math.random() * (max - min);
	}

	function ShowcaseFX(canvas, opts) {
		this.canvas = canvas;
		this.ctx = canvas ? canvas.getContext('2d', { alpha: true }) : null;
		this.mobile = !!(opts && opts.mobile);
		this.enabled = !!(this.canvas && this.ctx && !(opts && opts.reduced));
		this.mode = 'hero';
		this.targetOpacity = 0.7;
		this.opacity = 0;
		this.scrollBoost = 0;
		this.width = 0;
		this.height = 0;
		this.dpr = 1;
		this.particles = [];
		this.raf = null;
		this.running = false;
		this.time = 0;

		if (!this.enabled) {
			return;
		}

		this._boundTick = this._tick.bind(this);
		this._boundResize = this.resize.bind(this);
		this._boundVis = this._onVisibility.bind(this);

		this.resize();
		this._seed(this.mode);
		window.addEventListener('resize', this._boundResize, { passive: true });
		document.addEventListener('visibilitychange', this._boundVis);
		this.start();
	}

	ShowcaseFX.prototype.resize = function () {
		if (!this.enabled) return;
		this.dpr = Math.min(window.devicePixelRatio || 1, this.mobile ? 1.25 : 1.5);
		this.width = window.innerWidth;
		this.height = window.innerHeight;
		this.canvas.width = Math.round(this.width * this.dpr);
		this.canvas.height = Math.round(this.height * this.dpr);
		this.ctx.setTransform(this.dpr, 0, 0, this.dpr, 0, 0);
	};

	ShowcaseFX.prototype._makeParticle = function (cfg, randomY) {
		var s = rand(cfg.size[0], cfg.size[1]) * (this.mobile ? 0.82 : 1);
		return {
			x: rand(0, this.width || 1200),
			y: randomY ? rand(0, this.height || 800) : (cfg.vy[0] < 0 ? this.height + s * 2 : -s * 2),
			vx: rand(cfg.vx[0], cfg.vx[1]),
			vy: rand(cfg.vy[0], cfg.vy[1]),
			size: s,
			angle: rand(0, Math.PI * 2),
			spin: rand(-0.025, 0.025),
			phase: rand(0, Math.PI * 2),
			depth: rand(0.45, 1.15),
			alpha: rand(0.35, 1),
			color: cfg.colors[Math.floor(Math.random() * cfg.colors.length)]
		};
	};

	ShowcaseFX.prototype._seed = function (modeName) {
		var cfg = MODES[modeName] || MODES.hero;
		var targetCount = Math.round(cfg.count * (this.mobile ? 0.45 : 1));
		this.particles = [];
		for (var i = 0; i < targetCount; i++) {
			this.particles.push(this._makeParticle(cfg, true));
		}
	};

	ShowcaseFX.prototype.setMode = function (modeName, opacity) {
		if (!this.enabled) return;
		if (typeof opacity === 'number') {
			this.targetOpacity = opacity;
		}
		if (!modeName || modeName === this.mode || !MODES[modeName]) {
			return;
		}
		this.mode = modeName;
		this._seed(modeName);
	};

	ShowcaseFX.prototype.setOpacity = function (val) {
		if (!this.enabled) return;
		this.targetOpacity = Math.max(0, Math.min(1, val));
	};

	ShowcaseFX.prototype.impulse = function (velocity) {
		if (!this.enabled) return;
		var clamped = Math.max(-18, Math.min(18, velocity * 0.015));
		this.scrollBoost = this.scrollBoost * 0.7 + clamped * 0.3;
	};

	ShowcaseFX.prototype._onVisibility = function () {
		if (document.hidden) {
			this.stop();
		} else {
			this.start();
		}
	};

	ShowcaseFX.prototype.start = function () {
		if (!this.enabled || this.running) return;
		this.running = true;
		this.raf = requestAnimationFrame(this._boundTick);
	};

	ShowcaseFX.prototype.stop = function () {
		this.running = false;
		if (this.raf) {
			cancelAnimationFrame(this.raf);
			this.raf = null;
		}
	};

	ShowcaseFX.prototype.destroy = function () {
		this.stop();
		if (!this.enabled) return;
		window.removeEventListener('resize', this._boundResize);
		document.removeEventListener('visibilitychange', this._boundVis);
	};

	ShowcaseFX.prototype._drawParticle = function (ctx, p, cfg) {
		var s = p.size * p.depth;
		ctx.save();
		ctx.translate(p.x, p.y);
		ctx.rotate(p.angle);
		ctx.globalAlpha = p.alpha * this.opacity;
		ctx.fillStyle = p.color;

		if (cfg.shape === 'bubble') {
			ctx.strokeStyle = p.color;
			ctx.lineWidth = 1.25;
			ctx.beginPath();
			ctx.arc(0, 0, s, 0, Math.PI * 2);
			ctx.stroke();
			// Specular highlight
			ctx.fillStyle = 'rgba(255,255,255,0.65)';
			ctx.beginPath();
			ctx.arc(-s * 0.32, -s * 0.32, Math.max(1, s * 0.22), 0, Math.PI * 2);
			ctx.fill();
		} else if (cfg.shape === 'drop') {
			ctx.beginPath();
			ctx.moveTo(0, -s * 1.25);
			ctx.bezierCurveTo(s * 0.9, -s * 0.2, s * 0.85, s * 0.95, 0, s);
			ctx.bezierCurveTo(-s * 0.85, s * 0.95, -s * 0.9, -s * 0.2, 0, -s * 1.25);
			ctx.fill();
		} else if (cfg.shape === 'pill') {
			var w = s * 1.9;
			var h = s * 0.65;
			var r = h * 0.5;
			ctx.beginPath();
			ctx.moveTo(-w / 2 + r, -h / 2);
			ctx.lineTo(w / 2 - r, -h / 2);
			ctx.arc(w / 2 - r, 0, r, -Math.PI / 2, Math.PI / 2);
			ctx.lineTo(-w / 2 + r, h / 2);
			ctx.arc(-w / 2 + r, 0, r, Math.PI / 2, -Math.PI / 2);
			ctx.fill();
		} else if (cfg.shape === 'leaf') {
			ctx.beginPath();
			ctx.moveTo(0, -s);
			ctx.quadraticCurveTo(s * 0.85, 0, 0, s);
			ctx.quadraticCurveTo(-s * 0.85, 0, 0, -s);
			ctx.fill();
		} else if (cfg.shape === 'diamond') {
			ctx.beginPath();
			ctx.moveTo(0, -s);
			ctx.lineTo(s * 0.8, 0);
			ctx.lineTo(0, s);
			ctx.lineTo(-s * 0.8, 0);
			ctx.closePath();
			ctx.fill();
		} else if (cfg.shape === 'splash') {
			ctx.beginPath();
			ctx.ellipse(0, 0, s * 1.15, s * 0.72, 0, 0, Math.PI * 2);
			ctx.fill();
		} else if (cfg.shape === 'ember') {
			ctx.beginPath();
			ctx.arc(0, 0, s, 0, Math.PI * 2);
			ctx.fill();
			ctx.globalAlpha = p.alpha * this.opacity * 0.32;
			ctx.beginPath();
			ctx.arc(0, 0, s * 2.6, 0, Math.PI * 2);
			ctx.fill();
		} else {
			ctx.beginPath();
			ctx.arc(0, 0, s, 0, Math.PI * 2);
			ctx.fill();
		}

		ctx.restore();
	};

	ShowcaseFX.prototype._tick = function () {
		if (!this.running) return;
		this.raf = requestAnimationFrame(this._boundTick);

		this.opacity += (this.targetOpacity - this.opacity) * 0.08;
		this.scrollBoost *= 0.9;

		var ctx = this.ctx;
		ctx.clearRect(0, 0, this.width, this.height);

		if (this.opacity < 0.015) {
			return;
		}

		this.time += 0.016;
		var cfg = MODES[this.mode] || MODES.hero;
		var w = this.width;
		var h = this.height;
		var boost = this.scrollBoost;

		for (var i = 0; i < this.particles.length; i++) {
			var p = this.particles[i];
			var driftX = Math.sin(this.time * 1.4 + p.phase) * cfg.wobble * 0.45;
			p.x += (p.vx + driftX) * p.depth;
			p.y += (p.vy - boost * 0.45) * p.depth;
			p.angle += p.spin;

			var pad = p.size * 3 + 20;
			if (p.y < -pad) {
				p.y = h + pad * 0.6;
				p.x = rand(0, w);
			} else if (p.y > h + pad) {
				p.y = -pad * 0.6;
				p.x = rand(0, w);
			}
			if (p.x < -pad) p.x = w + pad * 0.5;
			if (p.x > w + pad) p.x = -pad * 0.5;

			this._drawParticle(ctx, p, cfg);
		}
	};

	global.PFShowcaseFX = ShowcaseFX;
})(window);
