/**
 * initParticles(canvasId, options)
 *
 * options.getHeight  — function() returning canvas height in px
 *                      default: closes section.offsetHeight, or window.innerHeight
 */
function initParticles(canvasId, options) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var canvas = document.getElementById(canvasId);
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    options = options || {};

    var particlesArray = [];
    var frameCount = 0;
    var sparkleRefs = [];
    var mouse = { x: null, y: null, radius: 140 };

    window.addEventListener('mousemove', function(e) {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
    }, { passive: true });

    var PARTICLE_COLORS = [[148, 74, 0], [233, 195, 73], [255, 220, 197]];

    function getCanvasHeight() {
        if (typeof options.getHeight === 'function') return options.getHeight();
        var section = canvas.closest('section') || canvas.closest('main');
        return section ? section.offsetHeight : window.innerHeight;
    }

    function Particle(initial) { this.reset(initial); }

    Particle.prototype.reset = function(initial) {
        this.x = Math.random() * canvas.width;
        this.y = initial ? Math.random() * canvas.height : canvas.height + Math.random() * 20;
        var r = Math.random();
        if (r < 0.60)      { this.type = 'dust';    this.baseSize = 0.5 + Math.random() * 1.0; }
        else if (r < 0.90) { this.type = 'orb';     this.baseSize = 1.5 + Math.random() * 1.5; }
        else               { this.type = 'sparkle'; this.baseSize = 3.0 + Math.random() * 2.0; }
        this.size = this.baseSize;
        this.vx = (Math.random() - 0.5) * 0.3;
        this.vy = -(0.05 + Math.random() * 0.2);
        this.colorIndex = Math.floor(Math.random() * 3);
        if (this.type === 'dust')         this.baseAlpha = 0.08 + Math.random() * 0.18;
        else if (this.type === 'orb')     this.baseAlpha = 0.12 + Math.random() * 0.22;
        else                              this.baseAlpha = 0.20 + Math.random() * 0.30;
        this.alpha = this.baseAlpha;
        this.twinkleSpeed  = 0.02 + Math.random() * 0.04;
        this.twinkleOffset = Math.random() * Math.PI * 2;
        this.density = this.type === 'sparkle' ? 8 + Math.random() * 12 : 3 + Math.random() * 8;
    };

    Particle.prototype.draw = function() {
        var c = PARTICLE_COLORS[this.colorIndex];
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(' + c[0] + ',' + c[1] + ',' + c[2] + ',' + this.alpha + ')';
        ctx.fill();
    };

    Particle.prototype.update = function(frame) {
        if (this.type === 'sparkle') {
            var wave = Math.sin(frame * this.twinkleSpeed + this.twinkleOffset);
            this.alpha = this.baseAlpha * (0.5 + 0.5 * wave);
            this.size  = this.baseSize  * (0.85 + 0.15 * wave);
        }
        if (mouse.x !== null) {
            var dx = mouse.x - this.x;
            var dy = mouse.y - this.y;
            var dist = Math.sqrt(dx * dx + dy * dy);
            if (dist < mouse.radius) {
                var force = (mouse.radius - dist) / mouse.radius;
                this.x -= (dx / dist) * force * this.density * 0.3;
                this.y -= (dy / dist) * force * this.density * 0.3;
            }
        }
        this.x += this.vx;
        this.y += this.vy;
        if (this.x < -10) this.x = canvas.width + 10;
        if (this.x > canvas.width + 10) this.x = -10;
        if (this.y < -10) this.reset(false);
        this.draw();
    };

    function init() {
        canvas.width  = window.innerWidth;
        canvas.height = getCanvasHeight();
        var count = Math.min(Math.floor((canvas.width * canvas.height) / 12000), 120);
        particlesArray = [];
        for (var i = 0; i < count; i++) particlesArray.push(new Particle(true));
        sparkleRefs = particlesArray.filter(function(p) { return p.type === 'sparkle'; }).slice(0, 12);
    }

    function animate() {
        requestAnimationFrame(animate);
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        frameCount++;
        for (var i = 0; i < particlesArray.length; i++) particlesArray[i].update(frameCount);
        for (var a = 0; a < sparkleRefs.length; a++) {
            for (var b = a + 1; b < sparkleRefs.length; b++) {
                var dx = sparkleRefs[a].x - sparkleRefs[b].x;
                var dy = sparkleRefs[a].y - sparkleRefs[b].y;
                var d  = Math.sqrt(dx * dx + dy * dy);
                if (d < 80) {
                    ctx.beginPath();
                    ctx.moveTo(sparkleRefs[a].x, sparkleRefs[a].y);
                    ctx.lineTo(sparkleRefs[b].x, sparkleRefs[b].y);
                    ctx.strokeStyle = 'rgba(233,195,73,' + ((1 - d / 80) * 0.07) + ')';
                    ctx.lineWidth = 0.5;
                    ctx.stroke();
                }
            }
        }
    }

    init();
    animate();
    window.addEventListener('resize', init, { passive: true });
}
