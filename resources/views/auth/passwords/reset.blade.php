<!doctype html>
<html lang="id" translate="no" class="dark" data-theme="dark">

<head>
    <meta charset="utf-8" />
    <meta name="google" content="notranslate" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Atur Ulang Kata Sandi — Ibekami</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta content="Atur Ulang Kata Sandi Sistem Kasir Ibekami" name="description" />
    <meta content="Ibekami" name="author" />

    <link rel="shortcut icon" href="{{ asset('images/Ibekami.png') }}">

    <!-- Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="{{ asset('css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        :root,
        .dark {
            --background: #070709;
            --foreground: #FAFAFA;

            --glass-card-bg: linear-gradient(
                145deg,
                rgba(255, 255, 255, 0.055) 0%,
                rgba(255, 255, 255, 0.015) 55%,
                rgba(245, 158, 11, 0.025) 100%
            );
            --glass-card-border: rgba(255, 255, 255, 0.16);
            --glass-card-shadow:
                0 24px 54px rgba(0, 0, 0, 0.45),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.28),
                inset 0 -1px 0 0 rgba(255, 255, 255, 0.06),
                inset 1px 0 0 0 rgba(255, 255, 255, 0.10);

            --glass-input-bg: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0.05) 0%,
                rgba(255, 255, 255, 0.015) 100%
            );
            --glass-input-bg-hover: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0.085) 0%,
                rgba(255, 255, 255, 0.03) 100%
            );
            --glass-input-bg-focus: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0.09) 0%,
                rgba(245, 158, 11, 0.04) 100%
            );
            --glass-input-border: rgba(255, 255, 255, 0.18);
            --glass-input-border-hover: rgba(255, 255, 255, 0.30);
            --glass-input-shadow:
                inset 0 1px 0 0 rgba(255, 255, 255, 0.24),
                inset 0 -1px 0 0 rgba(255, 255, 255, 0.05),
                0 4px 14px rgba(0, 0, 0, 0.15);

            --primary: #F59E0B;
            --primary-hover: #FBBF24;
            --primary-foreground: #09090B;

            --muted-foreground: #A1A5B2;
            --placeholder: rgba(255, 255, 255, 0.38);
            --footer-text: rgba(255, 255, 255, 0.42);

            --destructive: #EF4444;
            --destructive-bg: rgba(239, 68, 68, 0.12);
            --destructive-border: rgba(239, 68, 68, 0.32);

            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --ease: 160ms cubic-bezier(0.2, 0, 0, 1);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;
            background-color: var(--background);
            color: var(--foreground);
            font-family: var(--font-sans);
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .side-rays-bg {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
            background: radial-gradient(ellipse at 85% 10%, rgba(245, 158, 11, 0.22), transparent 55%);
        }

        .side-rays-canvas {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
        }

        .auth-viewport {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .auth-container {
            width: 100%;
            max-width: 400px;
        }

        .brand-row {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--foreground);
            margin-bottom: 24px;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.03));
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22), 0 8px 20px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(16px) saturate(150%);
            -webkit-backdrop-filter: blur(16px) saturate(150%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px;
        }

        .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-title {
            font-size: 16px;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--foreground);
        }

        .heading-block {
            margin-bottom: 22px;
        }

        .heading-title {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--foreground);
            margin: 0 0 8px 0;
            line-height: 1.2;
        }

        .heading-subtitle {
            font-size: 14px;
            color: var(--muted-foreground);
            margin: 0;
            line-height: 1.5;
        }

        .auth-card {
            position: relative;
            background: var(--glass-card-bg);
            border: 1px solid var(--glass-card-border);
            border-radius: 18px;
            padding: 24px;
            backdrop-filter: blur(14px) saturate(160%);
            -webkit-backdrop-filter: blur(14px) saturate(160%);
            box-shadow: var(--glass-card-shadow);
        }

        .alert-banner {
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 12.5px;
            margin-bottom: 16px;
            line-height: 1.5;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .alert-banner.is-error {
            background-color: var(--destructive-bg);
            border: 1px solid var(--destructive-border);
            color: #FCA5A5;
        }

        .field-group {
            margin-bottom: 16px;
        }

        .field-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--foreground);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-input {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            background: var(--glass-input-bg);
            border: 1px solid var(--glass-input-border);
            border-radius: 10px;
            color: var(--foreground);
            font-family: var(--font-sans);
            font-size: 14px;
            backdrop-filter: blur(14px) saturate(150%);
            -webkit-backdrop-filter: blur(14px) saturate(150%);
            box-shadow: var(--glass-input-shadow);
            transition: border-color var(--ease), box-shadow var(--ease), background var(--ease);
        }

        .form-input.has-toggle {
            padding-right: 42px;
        }

        .form-input::placeholder {
            color: var(--placeholder);
        }

        .form-input:hover {
            background: var(--glass-input-bg-hover);
            border-color: var(--glass-input-border-hover);
        }

        .form-input:focus,
        .form-input:focus-visible {
            outline: none;
            background: var(--glass-input-bg-focus);
            border-color: rgba(245, 158, 11, 0.75);
            box-shadow:
                inset 0 1px 0 0 rgba(255, 255, 255, 0.25),
                0 0 0 3px rgba(245, 158, 11, 0.22),
                0 8px 24px rgba(245, 158, 11, 0.12);
        }

        .form-input.is-invalid {
            border-color: var(--destructive);
        }

        .eye-btn {
            position: absolute;
            right: 4px;
            width: 36px;
            height: 36px;
            background: transparent;
            border: none;
            border-radius: 7px;
            color: rgba(255, 255, 255, 0.6);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 17px;
            transition: color var(--ease), background-color var(--ease);
        }

        .eye-btn:hover {
            color: var(--foreground);
            background-color: rgba(255, 255, 255, 0.06);
        }

        .field-error {
            font-size: 12px;
            color: #F87171;
            margin-top: 6px;
        }

        .btn-submit {
            width: 100%;
            height: 44px;
            margin-top: 4px;
            background: linear-gradient(180deg, #FBBF24 0%, #F59E0B 100%);
            border: 1px solid #FDE68A;
            border-radius: 10px;
            color: var(--primary-foreground);
            font-family: var(--font-sans);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 8px 20px rgba(245, 158, 11, 0.25);
            transition: filter var(--ease), transform var(--ease), box-shadow var(--ease);
        }

        .btn-submit:hover:not(:disabled) {
            filter: brightness(1.06);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.45), 0 10px 24px rgba(245, 158, 11, 0.32);
        }

        .btn-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .back-row {
            margin-top: 18px;
            text-align: center;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--muted-foreground);
            text-decoration: none;
            transition: color var(--ease);
        }

        .back-link:hover {
            color: var(--foreground);
        }

        .auth-footer {
            margin-top: 26px;
            text-align: center;
            font-size: 12.5px;
            color: var(--footer-text);
        }
    </style>
</head>

<body>
    <!-- WebGL2 Golden SideRays Background -->
    <div id="sideRaysContainer" class="side-rays-bg" aria-hidden="true">
        <canvas id="sideRaysCanvas" class="side-rays-canvas" aria-hidden="true"></canvas>
    </div>

    <main class="auth-viewport">
        <div class="auth-container">
            <a href="{{ route('login') }}" class="brand-row">
                <span class="brand-icon">
                    <img src="{{ asset('images/Ibekami.png') }}" alt="Ibekami" width="20" height="20">
                </span>
                <span class="brand-title">Ibekami</span>
            </a>

            <div class="heading-block">
                <h1 class="heading-title">Atur ulang kata sandi</h1>
                <p class="heading-subtitle">Buat kata sandi baru yang kuat untuk akun Ibekami Anda.</p>
            </div>

            <section class="auth-card">
                @if (session()->has('error'))
                    <div class="alert-banner is-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST" id="resetForm" novalidate>
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="field-group">
                        <div class="field-header">
                            <label for="email" class="field-label">Email</label>
                        </div>
                        <input
                            id="email"
                            type="email"
                            class="form-input @error('email') is-invalid @enderror"
                            name="email"
                            value="{{ $email ?? old('email') }}"
                            placeholder="nama@ibekami.id"
                            required
                            autocomplete="email">
                        @error('email')
                            <div class="field-error" role="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <div class="field-header">
                            <label for="password" class="field-label">Kata sandi baru</label>
                        </div>
                        <div class="input-wrapper">
                            <input
                                id="password"
                                type="password"
                                class="form-input has-toggle @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                required
                                autocomplete="new-password"
                                autofocus>
                            <button type="button" class="eye-btn js-toggle-pass" data-target="password" aria-label="Tampilkan kata sandi">
                                <i class="las la-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error" role="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <div class="field-header">
                            <label for="password-confirm" class="field-label">Konfirmasi kata sandi</label>
                        </div>
                        <div class="input-wrapper">
                            <input
                                id="password-confirm"
                                type="password"
                                class="form-input has-toggle"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi baru"
                                required
                                autocomplete="new-password">
                            <button type="button" class="eye-btn js-toggle-pass" data-target="password-confirm" aria-label="Tampilkan konfirmasi kata sandi">
                                <i class="las la-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="submitResetBtn">
                        Simpan Kata Sandi Baru
                    </button>
                </form>

                <div class="back-row">
                    <a href="{{ route('login') }}" class="back-link">
                        <i class="las la-arrow-left" aria-hidden="true"></i>
                        <span>Kembali ke halaman masuk</span>
                    </a>
                </div>
            </section>

            <footer class="auth-footer">
                &copy; {{ date('Y') }} Ibekami, Ikhtiar Berkah
            </footer>
        </div>
    </main>

    <script>
        (function() {
            document.querySelectorAll('.js-toggle-pass').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var input = document.getElementById(btn.getAttribute('data-target'));
                    var icon = btn.querySelector('i');
                    if (!input || !icon) return;
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('la-eye');
                        icon.classList.add('la-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('la-eye-slash');
                        icon.classList.add('la-eye');
                    }
                });
            });

            var form = document.getElementById('resetForm');
            var submitBtn = document.getElementById('submitResetBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Menyimpan...';
                });
            }

            // WebGL2 SideRays Background (matching login screen)
            const container = document.getElementById('sideRaysContainer');
            const canvas = document.getElementById('sideRaysCanvas');
            if (!container || !canvas) return;

            const gl = canvas.getContext('webgl2', { alpha: true, premultipliedAlpha: true, antialias: false, depth: false, stencil: false });
            if (!gl) return;

            const VERTEX = `#version 300 es
const vec2 corners[3] = vec2[3](vec2(-1.0, -1.0), vec2(3.0, -1.0), vec2(-1.0, 3.0));
void main() { gl_Position = vec4(corners[gl_VertexID], 0.0, 1.0); }`;

            const FRAGMENT = `#version 300 es
precision highp float;
uniform vec2 uResolution;
uniform float uTime;
out vec4 fragColor;
float hash(vec2 p) { p = fract(p * vec2(123.34, 456.21)); p += dot(p, p + 45.32); return fract(p.x * p.y); }
float noise(vec2 p) {
  vec2 i = floor(p), f = p - i;
  vec2 w = f * f * f * (f * (f * 6.0 - 15.0) + 10.0);
  return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), w.x), mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), w.x), w.y);
}
float shafts(float u, float t, float seed, float aa) {
  float sway = 0.4 * sin(t * 0.31 + seed) + 0.24 * sin(t * 0.17 + seed * 2.3);
  float n = 0.7 * noise(vec2(u + sway + seed, t * 0.3)) + 0.3 * noise(vec2(u * 2.4 + sway * 1.5 + seed * 1.7, t * 0.45 + 3.0));
  float s = mix(smoothstep(0.22, 0.78, n), 0.5, aa);
  return mix(0.05, 1.0, s);
}
float motes(vec2 p, float cell, float t, float seed) {
  p += vec2(t * 0.021, -t * 0.013) + seed * 7.31;
  vec2 grid = p / cell, id = floor(grid), f = grid - id;
  float h = hash(id + seed);
  if (h > 0.5) return 0.0;
  vec2 center = 0.25 + 0.5 * vec2(hash(id + 1.7 + seed), hash(id + 3.1 + seed));
  center += 0.1 * vec2(sin(t * 0.7 + h * 31.0), cos(t * 0.6 + h * 23.0));
  float size = mix(0.035, 0.09, hash(id + 5.3 + seed));
  float edge = length(fwidth(grid)) * 0.7;
  float twinkle = 0.55 + 0.45 * sin(t * 1.9 + h * 41.0);
  return (1.0 - smoothstep(size - edge, size + edge, length(f - center))) * twinkle;
}
void main() {
  float aspect = uResolution.x / uResolution.y;
  vec2 q = (gl_FragCoord.xy - 0.5 * uResolution) / uResolution.y;
  vec2 source = vec2(aspect * 0.5 + 0.1, 0.62);
  float heading = -2.48 - 0.192 + 0.035 * sin(uTime * 0.21);
  vec2 v = q - source;
  float r = length(v);
  float angle = mod(atan(v.y, v.x) - heading + 3.14159265, 6.28318531) - 3.14159265;
  float u = angle * 5.0;
  float aa = smoothstep(0.12, 0.45, fwidth(u));
  float spread = 0.585;
  float fanA = exp(-pow((angle + spread * 0.22) / spread, 2.0) * 1.4);
  float fanB = exp(-pow((angle - spread * 0.22) / (spread * 1.15), 2.0) * 1.4);
  float lightA = fanA * shafts(u, uTime, 0.0, aa);
  float lightB = fanB * shafts(u * 0.83, uTime * 0.6, 17.0, aa);
  float reach = 1.0 / (1.0 + pow(r / 0.4, 0.78));
  vec3 cA = vec3(1.0, 0.769, 0.42), cB = vec3(0.961, 0.62, 0.043);
  vec3 glowColor = mix(cA, cB, 0.5);
  vec3 light = (cA * lightA * 0.5 + cB * lightB * 0.5) * 2.0 * reach + glowColor * 1.38 * exp(-pow(r / 0.4, 2.0));
  float sparkle = motes(q, 0.06, uTime, 0.0) + 0.7 * motes(q, 0.038, uTime * 0.8, 9.0);
  light += mix(glowColor, vec3(1.0), 0.6) * sparkle * (lightA + lightB) * reach * 0.7;
  light *= 1.76;
  float peak = max(light.r, max(light.g, light.b));
  float mapped = 1.0 - exp(-peak);
  vec3 tone = mix(light * (mapped / max(peak, 1e-4)), vec3(mapped), smoothstep(0.7, 1.0, mapped) * 0.55);
  vec3 shown = clamp(tone * 0.95, 0.0, 1.0);
  float alpha = max(shown.r, max(shown.g, shown.b));
  fragColor = vec4(min(clamp(shown * alpha, 0.0, 1.0), vec3(alpha)), alpha);
}`;

            function compile(type, src) {
                const s = gl.createShader(type);
                gl.shaderSource(s, src);
                gl.compileShader(s);
                return gl.getShaderParameter(s, gl.COMPILE_STATUS) ? s : null;
            }
            const vs = compile(gl.VERTEX_SHADER, VERTEX);
            const fs = compile(gl.FRAGMENT_SHADER, FRAGMENT);
            if (!vs || !fs) return;
            const prog = gl.createProgram();
            gl.attachShader(prog, vs);
            gl.attachShader(prog, fs);
            gl.linkProgram(prog);
            if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return;

            const uRes = gl.getUniformLocation(prog, 'uResolution');
            const uTime = gl.getUniformLocation(prog, 'uTime');
            const vao = gl.createVertexArray();
            let t = Math.random() * 100, last = performance.now();

            function resize() {
                const r = container.getBoundingClientRect();
                const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
                canvas.width = Math.max(1, Math.round(r.width * dpr));
                canvas.height = Math.max(1, Math.round(r.height * dpr));
            }
            window.addEventListener('resize', resize);
            resize();

            function draw(now) {
                t += Math.min((now - last) / 1000, 0.05);
                last = now;
                gl.viewport(0, 0, canvas.width, canvas.height);
                gl.useProgram(prog);
                gl.bindVertexArray(vao);
                gl.uniform2f(uRes, canvas.width, canvas.height);
                gl.uniform1f(uTime, t);
                gl.drawArrays(gl.TRIANGLES, 0, 3);
                requestAnimationFrame(draw);
            }
            requestAnimationFrame(draw);
        })();
    </script>
</body>

</html>
