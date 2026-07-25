@extends('layouts.app')

@section('title', 'Weather — Kisan Khidmat Ghar Saaj')

@section('content')

<section class="page-banner" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
    <div class="container">
        <h1><i class="bi bi-cloud-sun"></i> <span data-i18n="weather.title">Weather & Advisory</span></h1>
        <p class="mb-0 text-white-50" data-i18n="weather.subtitle">Live weather for Saaj, Rajouri</p>
    </div>
</section>

<!-- Weather Widget -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Current Weather -->
                <div class="weather-scene-card" id="weatherCurrent">
                    <!-- Animated background canvas -->
                    <canvas id="weatherCanvas" class="weather-canvas"></canvas>
                    <!-- Dark readability overlay -->
                    <div class="weather-overlay"></div>
                    <!-- Live badge -->
                    <span class="weather-live-badge">● Live weather view</span>
                    <!-- Content -->
                    <div class="weather-content">
                        <div class="weather-loading">
                            <div class="spinner-border text-light" role="status"></div>
                            <p class="mt-3 mb-0">Loading weather data…</p>
                        </div>
                    </div>
                </div>

                <!-- 3-Day Forecast -->
                <div class="row mt-4 g-3" id="weatherForecast">
                    <!-- Filled by JS -->
                </div>

                <!-- Advisory -->
                <div class="card mt-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold" style="color: var(--kkg-green);"><i class="bi bi-info-circle"></i> Farmer Advisory</h5>
                        <p class="text-muted mb-0" id="weatherAdvisory">
            Check the weather before spraying pesticides or applying fertilizers. Avoid irrigation if heavy rain is forecast in the next 48 hours.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ===== Weather Scene Card ===== */
.weather-scene-card {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    min-height: 340px;
    /* Illustrated green mountain-valley background (CSS-only, no image file) */
    background:
        /* Sky gradient */
        linear-gradient(180deg,
            #1a3a5c 0%,
            #2d5a8c 15%,
            #4a7c4e 40%,
            #3a6b3a 60%,
            #2d5016 85%,
            #1a3008 100%
        ),
        /* Sun/moon glow spot */
        radial-gradient(ellipse 300px 200px at 75% 20%, rgba(255,220,100,0.25), transparent 70%),
        /* Mountain layer 3 (farthest, lightest) */
        linear-gradient(180deg, transparent 35%, #3a5a3a 40%, #2d4a2d 50%, transparent 52%),
        /* Mountain layer 2 */
        linear-gradient(180deg, transparent 45%, #2d4a28 50%, #1e3a1e 60%, transparent 62%),
        /* Mountain layer 1 (closest, darkest) */
        linear-gradient(180deg, transparent 55%, #1e3a12 60%, #152a0c 75%, #0d1a06 100%);
    background-blend-mode: normal, screen, normal, normal, normal;
}

/* Stylized mountain silhouettes using clip-path pseudo-elements */
.weather-scene-card::before {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 55%;
    background:
        /* Far mountains */
        linear-gradient(135deg, #3a6b4e 0%, #2d5538 100%);
    clip-path: polygon(0 60%, 8% 45%, 15% 55%, 22% 35%, 30% 50%, 38% 30%, 45% 45%,
                       52% 25%, 60% 40%, 68% 28%, 75% 45%, 82% 32%, 90% 48%, 100% 35%,
                       100% 100%, 0 100%);
    z-index: 1;
    opacity: 0.7;
}

.weather-scene-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 40%;
    background: linear-gradient(180deg, #1e3a12 0%, #0d1a06 100%);
    clip-path: polygon(0 50%, 10% 30%, 18% 45%, 25% 20%, 33% 40%, 42% 25%,
                       50% 35%, 58% 18%, 66% 38%, 74% 22%, 82% 42%, 90% 28%, 100% 40%,
                       100% 100%, 0 100%);
    z-index: 2;
    opacity: 0.85;
}

/* Canvas for animated weather effects */
.weather-canvas {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 3;
    pointer-events: none;
}

/* Dark overlay for text readability */
.weather-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 4;
    pointer-events: none;
    background: linear-gradient(180deg,
        rgba(0,0,0,0.15) 0%,
        rgba(0,0,0,0.25) 40%,
        rgba(0,0,0,0.4) 100%
    );
    transition: background 1.5s ease;
}

/* Night mode overlay */
.weather-overlay.night {
    background: linear-gradient(180deg,
        rgba(5,10,30,0.55) 0%,
        rgba(5,10,30,0.45) 40%,
        rgba(5,10,30,0.6) 100%
    );
}

/* Thunderstorm flash overlay */
.weather-flash {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 5;
    background: rgba(255,255,255,0);
    pointer-events: none;
    transition: background 0.08s ease-out;
}

.weather-flash.flash {
    background: rgba(255,255,255,0.7);
}

/* Live badge */
.weather-live-badge {
    position: absolute;
    top: 14px; right: 14px;
    z-index: 7;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    color: #fff;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.25);
    letter-spacing: 0.3px;
}

.weather-live-badge::before {
    content: '';
    display: inline-block;
    width: 7px; height: 7px;
    background: #00ff88;
    border-radius: 50%;
    margin-right: 5px;
    vertical-align: middle;
    animation: livePulse 2s ease-in-out infinite;
}

@keyframes livePulse {
    0%, 100% { opacity: 1; box-shadow: 0 0 4px #00ff88; }
    50% { opacity: 0.5; box-shadow: 0 0 0px #00ff88; }
}

/* Content layer */
.weather-content {
    position: relative;
    z-index: 6;
    padding: 2rem;
    text-align: center;
    color: #fff;
}

/* Smooth fade between weather scenes */
.weather-canvas, .weather-overlay {
    transition: opacity 1.2s ease;
}

.weather-canvas.fading { opacity: 0; }
</style>

<script>
/* ============================================================
   Weather Scene Animator
   Lightweight canvas-based animated weather effects.
   No libraries, no video — just canvas + requestAnimationFrame.
   ============================================================ */

(function() {
    'use strict';

    // ---- Config ----
    const lat = 33.42;
    const lon = 74.35;

    // ---- DOM ----
    const card        = document.getElementById('weatherCurrent');
    const canvas      = document.getElementById('weatherCanvas');
    const overlay     = document.querySelector('.weather-overlay');
    const contentDiv  = document.querySelector('.weather-content');
    const ctx         = canvas.getContext('2d');

    // ---- Canvas sizing (with devicePixelRatio for crispness) ----
    let W = 0, H = 0, dpr = 1;
    function resizeCanvas() {
        const rect = card.getBoundingClientRect();
        dpr = Math.min(window.devicePixelRatio || 1, 2); // cap at 2x for perf
        W = rect.width;
        H = rect.height;
        canvas.width  = W * dpr;
        canvas.height = H * dpr;
        canvas.style.width  = W + 'px';
        canvas.style.height = H + 'px';
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    // ---- Particle systems ----
    let particles   = [];
    let clouds      = [];
    let stars       = [];
    let mistPatches = [];
    let animationId  = null;
    let currentEffect = null;
    let isNight       = false;
    let flashTimer    = 0;
    let nextFlashAt   = 0;

    function rand(min, max) { return Math.random() * (max - min) + min; }

    // -- Rain particles --
    function spawnRain(count, speedMul) {
        for (let i = 0; i < count; i++) {
            particles.push({
                x: rand(0, W),
                y: rand(-H, 0),
                len: rand(10, 22),
                speed: rand(4, 8) * speedMul,
                opacity: rand(0.3, 0.7),
                angle: 0.15 // slight slant
            });
        }
    }

    // -- Snow particles --
    function spawnSnow(count) {
        for (let i = 0; i < count; i++) {
            particles.push({
                x: rand(0, W),
                y: rand(-H, 0),
                r: rand(1.5, 3.5),
                speed: rand(0.5, 1.8),
                drift: rand(-0.5, 0.5),
                opacity: rand(0.5, 0.9),
                phase: rand(0, Math.PI * 2)
            });
        }
    }

    // -- Clouds --
    function spawnClouds(count) {
        clouds = [];
        for (let i = 0; i < count; i++) {
            clouds.push({
                x: rand(0, W),
                y: rand(10, H * 0.35),
                w: rand(80, 160),
                h: rand(25, 45),
                speed: rand(0.1, 0.3),
                opacity: rand(0.15, 0.35)
            });
        }
    }

    // -- Stars (night) --
    function spawnStars(count) {
        stars = [];
        for (let i = 0; i < count; i++) {
            stars.push({
                x: rand(0, W),
                y: rand(0, H * 0.45),
                r: rand(0.5, 1.5),
                phase: rand(0, Math.PI * 2),
                speed: rand(0.01, 0.03)
            });
        }
    }

    // -- Mist / fog --
    function spawnMist(count) {
        mistPatches = [];
        for (let i = 0; i < count; i++) {
            mistPatches.push({
                x: rand(-100, W),
                y: rand(H * 0.3, H * 0.8),
                w: rand(120, 250),
                h: rand(40, 80),
                speed: rand(0.2, 0.5),
                opacity: rand(0.08, 0.2)
            });
        }
    }

    // ---- Drawing helpers ----

    function drawRainDrop(p) {
        ctx.strokeStyle = 'rgba(180,210,255,' + p.opacity + ')';
        ctx.lineWidth = 1.2;
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        ctx.lineTo(p.x - p.len * p.angle, p.y - p.len);
        ctx.stroke();
    }

    function drawSnowflake(p) {
        ctx.fillStyle = 'rgba(255,255,255,' + p.opacity + ')';
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fill();
    }

    function drawCloud(c) {
        const grd = ctx.createRadialGradient(c.x + c.w/2, c.y + c.h/2, 0, c.x + c.w/2, c.y + c.h/2, c.w/2);
        grd.addColorStop(0, 'rgba(255,255,255,' + c.opacity + ')');
        grd.addColorStop(1, 'rgba(255,255,255,0)');
        ctx.fillStyle = grd;
        ctx.beginPath();
        ctx.ellipse(c.x + c.w/2, c.y + c.h/2, c.w/2, c.h/2, 0, 0, Math.PI * 2);
        ctx.fill();
    }

    function drawStar(s) {
        const twinkle = 0.4 + 0.6 * Math.abs(Math.sin(s.phase));
        ctx.fillStyle = 'rgba(255,255,240,' + twinkle + ')';
        ctx.beginPath();
        ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
        ctx.fill();
    }

    function drawMist(m) {
        const grd = ctx.createRadialGradient(m.x + m.w/2, m.y + m.h/2, 0, m.x + m.w/2, m.y + m.h/2, m.w/2);
        grd.addColorStop(0, 'rgba(200,210,200,' + m.opacity + ')');
        grd.addColorStop(1, 'rgba(200,210,200,0)');
        ctx.fillStyle = grd;
        ctx.beginPath();
        ctx.ellipse(m.x + m.w/2, m.y + m.h/2, m.w/2, m.h/2, 0, 0, Math.PI * 2);
        ctx.fill();
    }

    function drawSunGlow() {
        // Soft warm glow in upper right
        const cx = W * 0.75, cy = H * 0.2;
        const grd = ctx.createRadialGradient(cx, cy, 0, cx, cy, W * 0.4);
        grd.addColorStop(0, 'rgba(255,220,100,0.2)');
        grd.addColorStop(0.5, 'rgba(255,200,80,0.08)');
        grd.addColorStop(1, 'rgba(255,200,80,0)');
        ctx.fillStyle = grd;
        ctx.fillRect(0, 0, W, H);
    }

    function drawMoonGlow() {
        const cx = W * 0.75, cy = H * 0.2;
        const grd = ctx.createRadialGradient(cx, cy, 0, cx, cy, W * 0.25);
        grd.addColorStop(0, 'rgba(200,210,255,0.15)');
        grd.addColorStop(1, 'rgba(200,210,255,0)');
        ctx.fillStyle = grd;
        ctx.fillRect(0, 0, W, H);
    }

    function triggerLightning() {
        const flashEl = document.querySelector('.weather-flash');
        if (!flashEl) return;
        flashEl.classList.add('flash');
        setTimeout(function() { flashEl.classList.remove('flash'); }, 80);
        // Double flash sometimes
        if (Math.random() > 0.5) {
            setTimeout(function() {
                flashEl.classList.add('flash');
                setTimeout(function() { flashEl.classList.remove('flash'); }, 60);
            }, 150);
        }
    }

    // ---- Animation loop ----
    function animate() {
        ctx.clearRect(0, 0, W, H);

        // Night: stars + moon glow
        if (isNight) {
            drawMoonGlow();
            for (var i = 0; i < stars.length; i++) {
                var s = stars[i];
                s.phase += s.speed;
                drawStar(s);
            }
        } else if (currentEffect === 'clear' || currentEffect === 'cloudy') {
            drawSunGlow();
        }

        // Clouds (for cloudy, rain, thunderstorm, drizzle)
        if (['cloudy','rain','thunderstorm','drizzle','fog'].indexOf(currentEffect) !== -1) {
            for (var i = 0; i < clouds.length; i++) {
                var c = clouds[i];
                c.x += c.speed;
                if (c.x > W + c.w) c.x = -c.w;
                drawCloud(c);
            }
        }

        // Mist / fog
        if (currentEffect === 'fog') {
            for (var i = 0; i < mistPatches.length; i++) {
                var m = mistPatches[i];
                m.x += m.speed;
                if (m.x > W + m.w) m.x = -m.w;
                drawMist(m);
            }
        }

        // Rain / drizzle
        if (currentEffect === 'rain' || currentEffect === 'drizzle' || currentEffect === 'thunderstorm') {
            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];
                p.y += p.speed;
                p.x -= p.speed * p.angle;
                if (p.y > H) { p.y = rand(-30, -5); p.x = rand(0, W); }
                if (p.x < -20) p.x = W + 20;
                drawRainDrop(p);
            }
        }

        // Snow
        if (currentEffect === 'snow') {
            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];
                p.y += p.speed;
                p.phase += 0.02;
                p.x += Math.sin(p.phase) * 0.6 + p.drift;
                if (p.y > H) { p.y = rand(-20, -5); p.x = rand(0, W); }
                drawSnowflake(p);
            }
        }

        // Thunderstorm lightning
        if (currentEffect === 'thunderstorm') {
            flashTimer += 16;
            if (flashTimer >= nextFlashAt) {
                triggerLightning();
                flashTimer = 0;
                nextFlashAt = rand(3000, 8000);
            }
        }

        animationId = requestAnimationFrame(animate);
    }

    // ---- Scene transition ----
    function setScene(effect, night) {
        // Fade out canvas smoothly
        if (currentEffect !== null && currentEffect !== effect) {
            canvas.classList.add('fading');
            setTimeout(function() {
                initScene(effect, night);
                canvas.classList.remove('fading');
            }, 600);
        } else {
            initScene(effect, night);
        }
    }

    function initScene(effect, night) {
        currentEffect = effect;
        isNight = night;
        particles = [];

        // Night overlay
        if (night) {
            overlay.classList.add('night');
            spawnStars(35);
        } else {
            overlay.classList.remove('night');
            stars = [];
        }

        // Clouds for non-clear weather
        var cloudCount = 0;
        if (effect === 'cloudy') cloudCount = 5;
        else if (effect === 'rain' || effect === 'drizzle') cloudCount = 4;
        else if (effect === 'thunderstorm') cloudCount = 6;
        else if (effect === 'fog') cloudCount = 3;
        else if (effect === 'snow') cloudCount = 4;

        if (cloudCount > 0) {
            spawnClouds(cloudCount);
        } else {
            clouds = [];
        }

        // Weather-specific particles
        if (effect === 'rain') {
            spawnRain(120, 1.3);
        } else if (effect === 'drizzle') {
            spawnRain(50, 0.8);
        } else if (effect === 'thunderstorm') {
            spawnRain(150, 1.8);
            flashTimer = 0;
            nextFlashAt = rand(2000, 5000);
        } else if (effect === 'snow') {
            spawnSnow(60);
        } else if (effect === 'fog') {
            spawnMist(5);
        } else {
            mistPatches = [];
        }

        // Start animation
        if (animationId) cancelAnimationFrame(animationId);
        animate();
    }

    // ---- Weather code → scene mapping ----
    function codeToEffect(code) {
        if ([95, 96, 99].indexOf(code) !== -1) return 'thunderstorm';
        if ([65, 82].indexOf(code) !== -1) return 'thunderstorm';
        if ([61, 63, 80, 81].indexOf(code) !== -1) return 'rain';
        if ([51, 53, 55].indexOf(code) !== -1) return 'drizzle';
        if ([71, 73, 75].indexOf(code) !== -1) return 'snow';
        if ([45, 48].indexOf(code) !== -1) return 'fog';
        if ([0, 1].indexOf(code) !== -1) return 'clear';
        if ([2, 3].indexOf(code) !== -1) return 'cloudy';
        return 'clear';
    }

    // ---- Add flash overlay element ----
    var flashEl = document.createElement('div');
    flashEl.className = 'weather-flash';
    card.appendChild(flashEl);

    // ---- Resize handler ----
    var resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            resizeCanvas();
        }, 200);
    });

    // ---- Fetch weather + render ----
    resizeCanvas();

    (async function fetchWeather() {
        try {
            var url = 'https://api.open-meteo.com/v1/forecast?latitude=' + lat +
                '&longitude=' + lon +
                '&current=temperature_2m,relative_humidity_2m,precipitation,weather_code,wind_speed_10m,is_day' +
                '&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max' +
                '&timezone=Asia%2FKolkata&forecast_days=4';

            var res = await fetch(url);
            var data = await res.json();

            var codeMap = {
                0: ['☀️', 'Clear sky'], 1: ['🌤️', 'Mainly clear'], 2: ['⛅', 'Partly cloudy'],
                3: ['☁️', 'Overcast'], 45: ['🌫️', 'Fog'], 48: ['🌫️', 'Fog'],
                51: ['🌦️', 'Light drizzle'], 53: ['🌦️', 'Drizzle'], 55: ['🌧️', 'Heavy drizzle'],
                61: ['🌧️', 'Light rain'], 63: ['🌧️', 'Rain'], 65: ['⛈️', 'Heavy rain'],
                71: ['🌨️', 'Light snow'], 73: ['🌨️', 'Snow'], 75: ['❄️', 'Heavy snow'],
                80: ['🌧️', 'Rain showers'], 81: ['🌧️', 'Rain showers'], 82: ['⛈️', 'Violent showers'],
                95: ['⛈️', 'Thunderstorm'], 96: ['⛈️', 'Thunderstorm'], 99: ['⛈️', 'Thunderstorm'],
            };

            var cur = data.current;
            var curMapped = codeMap[cur.weather_code] || ['🌡️', 'Unknown'];
            var curIcon = curMapped[0];
            var curDesc = curMapped[1];

            // Determine effect + night mode
            var effect = codeToEffect(cur.weather_code);
            var night = (cur.is_day === 0 || cur.is_day === false);

            // Render current weather content
            contentDiv.innerHTML =
                '<p class="text-white-50 mb-1"><i class="bi bi-geo-alt"></i> Saaj, Rajouri (J&K)</p>' +
                '<div style="font-size: 4rem;">' + curIcon + '</div>' +
                '<h2 class="display-3 fw-bold mb-0">' + Math.round(cur.temperature_2m) + '°C</h2>' +
                '<p class="lead text-white-50">' + curDesc + '</p>' +
                '<div class="row mt-3">' +
                    '<div class="col-4">' +
                        '<p class="mb-0"><i class="bi bi-droplet"></i></p>' +
                        '<p class="mb-0 fw-bold">' + cur.relative_humidity_2m + '%</p>' +
                        '<p class="small text-white-50">Humidity</p>' +
                    '</div>' +
                    '<div class="col-4">' +
                        '<p class="mb-0"><i class="bi bi-wind"></i></p>' +
                        '<p class="mb-0 fw-bold">' + Math.round(cur.wind_speed_10m) + ' km/h</p>' +
                        '<p class="small text-white-50">Wind</p>' +
                    '</div>' +
                    '<div class="col-4">' +
                        '<p class="mb-0"><i class="bi bi-cloud-rain"></i></p>' +
                        '<p class="mb-0 fw-bold">' + cur.precipitation + ' mm</p>' +
                        '<p class="small text-white-50">Rain</p>' +
                    '</div>' +
                '</div>';

            // Start animated scene
            setScene(effect, night);

            // Render 3-day forecast
            var dayNames = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
            var forecastHTML = '';

            for (var i = 1; i < 4; i++) {
                var date = new Date(data.daily.time[i]);
                var label = i === 1 ? 'Tomorrow' : dayNames[date.getDay()];
                var dayMapped = codeMap[data.daily.weather_code[i]] || ['🌡️', '—'];
                var icon = dayMapped[0];
                var desc = dayMapped[1];
                var rainProb = data.daily.precipitation_probability_max[i] || 0;

                forecastHTML +=
                    '<div class="col-md-4">' +
                        '<div class="card border-0 shadow-sm text-center h-100">' +
                            '<div class="card-body p-3">' +
                                '<p class="fw-bold mb-1" style="color: var(--kkg-green);">' + label + '</p>' +
                                '<div style="font-size: 2.5rem;">' + icon + '</div>' +
                                '<p class="small text-muted mb-1">' + desc + '</p>' +
                                '<p class="mb-0"><strong>' + Math.round(data.daily.temperature_2m_max[i]) + '°</strong> / <span class="text-muted">' + Math.round(data.daily.temperature_2m_min[i]) + '°</span></p>' +
                                '<p class="small text-primary mb-0"><i class="bi bi-droplet"></i> ' + rainProb + '%</p>' +
                            '</div>' +
                        '</div>' +
                    '</div>';
            }

            document.getElementById('weatherForecast').innerHTML = forecastHTML;

            // Update advisory based on weather
            var advisory = '';
            if (cur.precipitation > 5 || data.daily.precipitation_probability_max[1] > 70) {
                advisory = '⚠️ Rain expected — avoid spraying pesticides and fertilizers for the next 48 hours. Ensure proper drainage in fields.';
            } else if (cur.temperature_2m > 35) {
                advisory = '🔥 High temperature — irrigate crops early morning or evening. Provide shade to livestock and poultry.';
            } else if (cur.relative_humidity_2m > 80) {
                advisory = '💨 High humidity — monitor crops for fungal diseases. Ensure good ventilation in storage.';
            } else if (cur.wind_speed_10m > 30) {
                advisory = '💨 Strong winds expected — secure loose structures and delay spraying.';
            } else {
                advisory = '✅ Weather conditions are favourable for normal farming activities including spraying and irrigation.';
            }
            document.getElementById('weatherAdvisory').textContent = advisory;

        } catch (err) {
            contentDiv.innerHTML =
                '<div style="padding: 2rem; text-align: center;">' +
                    '<i class="bi bi-exclamation-triangle" style="font-size: 3rem;"></i>' +
                    '<p class="mt-3 mb-0">Unable to load live weather. Please check back later or call us at {{ $settings['contact_phone1'] ?? '+91 70065 96673' }}.</p>' +
                '</div>';
        }
    })();

})();
</script>

@endsection