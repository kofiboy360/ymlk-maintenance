/* YMLK Maintenance – interactions */
(function () {
	'use strict';
	var body = document.body;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var ac = getComputedStyle(document.documentElement).getPropertyValue('--ac').trim() || '#C9A24B';

	/* ---- login panel ---- */
	function open() { body.classList.add('ym-login-open'); var p = document.querySelector('.ym-panel'); p.setAttribute('aria-hidden', 'false'); setTimeout(function () { var i = p.querySelector('input[name=log]'); if (i) i.focus(); }, 300); }
	function close() { body.classList.remove('ym-login-open'); document.querySelector('.ym-panel').setAttribute('aria-hidden', 'true'); }
	document.querySelectorAll('[data-ym-open]').forEach(function (b) { b.addEventListener('click', open); });
	document.querySelectorAll('[data-ym-close]').forEach(function (b) { b.addEventListener('click', close); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
	if (/[?&]login=1/.test(location.search)) open();

	/* ---- countdown ---- */
	var c = document.querySelector('.ym-count');
	if (c) {
		var target = parseInt(c.getAttribute('data-launch'), 10), els = {};
		['d', 'h', 'm', 's'].forEach(function (u) { els[u] = c.querySelector('[data-u="' + u + '"]'); });
		var tick = function () {
			var diff = Math.max(0, target - Date.now()), v = {
				d: Math.floor(diff / 864e5), h: Math.floor(diff / 36e5) % 24, m: Math.floor(diff / 6e4) % 60, s: Math.floor(diff / 1e3) % 60
			};
			Object.keys(v).forEach(function (u) {
				var t = (v[u] < 10 ? '0' : '') + v[u];
				if (els[u].textContent !== t) { els[u].textContent = t; els[u].classList.remove('tick'); void els[u].offsetWidth; els[u].classList.add('tick'); }
			});
			if (diff <= 0) { clearInterval(iv); setTimeout(function () { location.reload(); }, 4000); }
		};
		var iv = setInterval(tick, 1000); tick();
	}

	/* ---- progress ---- */
	var pr = document.querySelector('.ym-progress');
	if (pr) {
		var pct = Math.min(100, parseInt(pr.getAttribute('data-progress'), 10) || 0), bar = pr.querySelector('.ym-bar i'), num = pr.querySelector('[data-pct]');
		setTimeout(function () {
			bar.style.width = pct + '%';
			var start = null;
			var step = function (ts) { if (!start) start = ts; var k = Math.min(1, (ts - start) / 1800); num.textContent = Math.round(pct * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(step); };
			requestAnimationFrame(step);
		}, 500);
	}

	if (reduce) return;

	/* ---- cursor spotlight + card tilt ---- */
	var spot = document.querySelector('.ym-spot'), card = document.querySelector('[data-tilt]'), moveT;
	window.addEventListener('pointermove', function (e) {
		if (e.pointerType !== 'mouse') return;
		spot.style.transform = 'translate(' + e.clientX + 'px,' + e.clientY + 'px)';
		body.classList.add('ym-moving'); clearTimeout(moveT); moveT = setTimeout(function () { body.classList.remove('ym-moving'); }, 2500);
		if (card && window.innerWidth > 900) {
			var r = card.getBoundingClientRect(), x = (e.clientX - (r.left + r.width / 2)) / r.width, y = (e.clientY - (r.top + r.height / 2)) / r.height;
			card.style.transform = 'perspective(1200px) rotateX(' + (-y * 4).toFixed(2) + 'deg) rotateY(' + (x * 5).toFixed(2) + 'deg)';
		}
	});
	document.addEventListener('mouseleave', function () { if (card) card.style.transform = ''; });

	/* ---- constellation canvas ---- */
	var cv = document.getElementById('ym-net');
	if (!cv || !cv.getContext) return;
	var ctx = cv.getContext('2d'), W, H, dpr, pts = [], mouse = { x: -9999, y: -9999 };
	function hexToRgb(h) {
		h = h.replace('#', ''); if (h.length === 3) h = h.split('').map(function (x) { return x + x; }).join('');
		var n = parseInt(h, 16); return isNaN(n) ? [201, 162, 75] : [(n >> 16) & 255, (n >> 8) & 255, n & 255];
	}
	var rgb = hexToRgb(ac);
	function size() {
		dpr = Math.min(2, window.devicePixelRatio || 1); W = cv.clientWidth; H = cv.clientHeight;
		cv.width = W * dpr; cv.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		var n = Math.round(Math.min(90, (W * H) / 16000)); pts = [];
		for (var i = 0; i < n; i++) pts.push({ x: Math.random() * W, y: Math.random() * H, vx: (Math.random() - .5) * .35, vy: (Math.random() - .5) * .35, r: Math.random() * 1.6 + .6 });
	}
	window.addEventListener('resize', size); size();
	window.addEventListener('pointermove', function (e) { mouse.x = e.clientX; mouse.y = e.clientY; });
	window.addEventListener('pointerleave', function () { mouse.x = mouse.y = -9999; });
	var running = true;
	document.addEventListener('visibilitychange', function () { running = !document.hidden; if (running) requestAnimationFrame(draw); });
	function draw() {
		if (!running) return;
		ctx.clearRect(0, 0, W, H);
		for (var i = 0; i < pts.length; i++) {
			var p = pts[i];
			var dx = p.x - mouse.x, dy = p.y - mouse.y, d2 = dx * dx + dy * dy;
			if (d2 < 22000) { var f = (22000 - d2) / 22000 * .6; p.vx += dx / 900 * f; p.vy += dy / 900 * f; }
			p.vx *= .985; p.vy *= .985;
			if (Math.abs(p.vx) < .05) p.vx += (Math.random() - .5) * .04;
			if (Math.abs(p.vy) < .05) p.vy += (Math.random() - .5) * .04;
			p.x += p.vx; p.y += p.vy;
			if (p.x < -20) p.x = W + 20; if (p.x > W + 20) p.x = -20; if (p.y < -20) p.y = H + 20; if (p.y > H + 20) p.y = -20;
			for (var j = i + 1; j < pts.length; j++) {
				var q = pts[j], ex = p.x - q.x, ey = p.y - q.y, e2 = ex * ex + ey * ey;
				if (e2 < 15000) { ctx.strokeStyle = 'rgba(' + rgb.join(',') + ',' + (0.16 * (1 - e2 / 15000)).toFixed(3) + ')'; ctx.lineWidth = 1; ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y); ctx.stroke(); }
			}
			if (d2 < 30000) { ctx.strokeStyle = 'rgba(' + rgb.join(',') + ',' + (0.35 * (1 - d2 / 30000)).toFixed(3) + ')'; ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(mouse.x, mouse.y); ctx.stroke(); }
			ctx.fillStyle = 'rgba(' + rgb.join(',') + ',.75)'; ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2); ctx.fill();
		}
		requestAnimationFrame(draw);
	}
	requestAnimationFrame(draw);
})();
