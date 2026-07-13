<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Panel Admin Mebel Maaff</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=Libre+Caslon+Text:wght@400;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css'])
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Hanken Grotesk', system-ui, sans-serif; -webkit-font-smoothing: antialiased; }

        /* Wood-grain texture: layered horizontal striations + scattered knots */
        .wood-grain {
            background-color: var(--color-primary);
            background-image:
                /* warm vignette */
                radial-gradient(ellipse at 30% 20%, rgba(255, 220, 180, 0.10) 0%, transparent 55%),
                radial-gradient(ellipse at 80% 80%, rgba(0, 0, 0, 0.30) 0%, transparent 60%),
                /* long grain striations */
                repeating-linear-gradient(2.5deg,
                    rgba(255, 245, 230, 0.04) 0px,
                    rgba(255, 245, 230, 0.04) 1px,
                    transparent 1px,
                    transparent 3px,
                    rgba(0, 0, 0, 0.05) 3px,
                    rgba(0, 0, 0, 0.05) 4px,
                    transparent 4px,
                    transparent 9px),
                /* cross-grain flicker */
                repeating-linear-gradient(88deg,
                    rgba(255, 255, 255, 0.025) 0px,
                    rgba(255, 255, 255, 0.025) 1px,
                    transparent 1px,
                    transparent 120px);
        }

        /* Knot: organic dark blob */
        .wood-grain::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(ellipse 90px 50px at 78% 28%, rgba(0,0,0,0.32) 0%, rgba(0,0,0,0) 70%),
                radial-gradient(ellipse 60px 30px at 18% 68%, rgba(0,0,0,0.20) 0%, rgba(0,0,0,0) 75%),
                radial-gradient(ellipse 40px 20px at 60% 92%, rgba(0,0,0,0.18) 0%, rgba(0,0,0,0) 80%);
            pointer-events: none;
        }

        /* Right panel soft linen texture (very subtle) */
        .linen {
            background-color: #faf7f5;
            background-image:
                radial-gradient(circle at 1px 1px, rgba(50, 34, 20, 0.025) 1px, transparent 0);
            background-size: 22px 22px;
        }

        /* Entrance choreography */
        @keyframes fade-rise {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fade-in {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        .anim-rise-1 { animation: fade-rise 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.05s both; }
        .anim-rise-2 { animation: fade-rise 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.15s both; }
        .anim-rise-3 { animation: fade-rise 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.25s both; }
        .anim-rise-4 { animation: fade-rise 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both; }
        .anim-rise-5 { animation: fade-rise 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.45s both; }
        .anim-rise-6 { animation: fade-rise 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.55s both; }
        .anim-fade   { animation: fade-in 1.2s ease 0.6s both; }

        /* Form input focus polish */
        .form-field input {
            transition: border-color 200ms ease, box-shadow 200ms ease, background-color 200ms ease;
        }
        .form-field input:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 4px rgba(144, 76, 46, 0.12);
            background-color: #fff;
        }
        .form-field input::placeholder {
            color: rgba(78, 69, 62, 0.35);
        }

        /* Password toggle */
        .pwd-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(78, 69, 62, 0.35);
            padding: 8px;
            border-radius: 8px;
            transition: color 180ms ease, background-color 180ms ease;
        }
        .pwd-toggle:hover {
            color: var(--color-secondary);
            background-color: rgba(144, 76, 46, 0.06);
        }

        /* Submit button shine */
        .btn-submit {
            position: relative;
            overflow: hidden;
        }
        .btn-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent 30%, rgba(255, 255, 255, 0.10) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 700ms ease;
        }
        .btn-submit:hover::after { transform: translateX(100%); }

        /* Mono for the order number */
        .font-mono { font-family: 'JetBrains Mono', ui-monospace, 'Cascadia Code', Consolas, monospace; }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.001ms !important;
                transition-duration: 0.001ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="min-h-[100dvh] grid md:grid-cols-[1.05fr_1fr]">

        {{-- ============================================================ --}}
        {{-- LEFT: Workshop brand panel                                   --}}
        {{-- ============================================================ --}}
        <div class="wood-grain relative hidden md:flex flex-col justify-between p-10 lg:p-14 overflow-hidden text-white">

            {{-- Top: brand + live indicator --}}
            <div class="relative z-10 anim-rise-1 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-white/8 backdrop-blur-sm border border-white/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px] text-white/90 icon-fill">carpenter</span>
                    </div>
                    <div>
                        <p class="font-display text-title-md leading-none tracking-tight">Mebel Maaff</p>
                        <p class="font-body text-label-sm text-white/40 mt-1 tracking-wide">Workshop &amp; Atelier</p>
                    </div>
                </div>
            </div>

            {{-- Middle: quote --}}
            <div class="relative z-10 anim-rise-2">
                <span class="font-display text-[80px] leading-none text-secondary/40 -mb-6 block select-none" aria-hidden="true">&ldquo;</span>
                <p class="font-display text-[clamp(1.65rem,2.6vw,2.1rem)] leading-[1.18] tracking-[-0.02em] text-white text-balance max-w-[26ch]">
                    Setiap keping kayu punya cerita &mdash; tugas kita menyelesaikannya dengan jujur.
                </p>
            </div>

            {{-- Bottom: copyright --}}
            <div class="relative z-10 anim-rise-4">
                <p class="font-body text-label-sm text-white/25 tracking-wide">&copy; {{ date('Y') }} Maaff Corporation</p>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- RIGHT: Login panel                                           --}}
        {{-- ============================================================ --}}
        <div class="linen flex items-center justify-center py-12 px-6 md:px-12 lg:px-20">
            <div class="w-full max-w-[420px]">

                {{-- Mobile brand --}}
                <div class="md:hidden text-center mb-10 anim-rise-1">
                    <div class="w-14 h-14 rounded-2xl bg-primary flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary/15">
                        <span class="material-symbols-outlined text-[26px] text-on-primary icon-fill">carpenter</span>
                    </div>
                    <h1 class="font-display text-headline-md text-primary tracking-tight">Mebel Maaff</h1>
                    <p class="mt-1.5 font-body text-body-sm text-on-surface-variant/55">Panel Administrasi Workshop</p>
                </div>

                {{-- Heading --}}
                <div class="mb-8 anim-rise-1">
                    <h2 class="font-display text-[clamp(1.6rem,3vw,1.9rem)] tracking-[-0.025em] text-primary leading-[1.1]">
                        Masuk ke panel
                    </h2>
                    <p class="mt-2.5 font-body text-body-md text-on-surface-variant/60 leading-relaxed max-w-[36ch]">
                        Gunakan kredensial admin yang sudah terdaftar.
                    </p>
                </div>

                {{-- Error banner --}}
                @if ($errors->any())
                    <div class="anim-rise-2 flex items-start gap-3 px-4 py-3.5 mb-6 rounded-xl bg-red-50 text-red-800 border border-red-200/70 text-body-sm leading-relaxed" role="alert">
                        <span class="material-symbols-outlined text-[19px] mt-0.5 shrink-0">error_outline</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div class="form-field anim-rise-2">
                        <label for="email" class="font-body text-label-md font-semibold text-on-surface-variant/75 mb-2 block tracking-wide">Email</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/35 pointer-events-none">
                                <span class="material-symbols-outlined text-[20px]">mail</span>
                            </span>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@mebelmaaff.com"
                                class="w-full rounded-xl border border-outline-variant/60 bg-white pl-12 pr-4 py-3.5 font-body text-body-md text-on-surface focus:outline-none"
                            >
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="form-field anim-rise-3">
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="font-body text-label-md font-semibold text-on-surface-variant/75 tracking-wide">Password</label>
                        </div>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/35 pointer-events-none">
                                <span class="material-symbols-outlined text-[20px]">lock</span>
                            </span>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="w-full rounded-xl border border-outline-variant/60 bg-white pl-12 pr-12 py-3.5 font-body text-body-md text-on-surface focus:outline-none"
                            >
                            <button type="button"
                                    id="pwd-toggle"
                                    aria-label="Tampilkan password"
                                    class="pwd-toggle">
                                <span class="material-symbols-outlined text-[20px]" id="pwd-icon">visibility</span>
                            </button>
                        </div>
                    </div>

                    {{-- Remember --}}
                    <div class="anim-rise-4 flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2.5 cursor-pointer group">
                            <input type="checkbox" name="remember" id="remember"
                                   class="w-[17px] h-[17px] rounded-md border-outline-variant/70 text-secondary focus:ring-2 focus:ring-secondary/20 cursor-pointer accent-[#904c2e]">
                            <span class="font-body text-body-sm text-on-surface-variant/60 group-hover:text-on-surface-variant transition-colors">Ingat saya</span>
                        </label>
                        <p class="font-body text-label-sm text-on-surface-variant/35 flex items-center gap-1.5">
                            <kbd class="font-mono text-[10.5px] px-1.5 py-0.5 rounded border border-outline-variant/40 bg-white text-on-surface-variant/55">Enter</kbd>
                            <span>untuk masuk</span>
                        </p>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="anim-rise-5 btn-submit btn-press w-full bg-primary text-on-primary py-4 rounded-xl font-label-md text-[15px] tracking-wide flex items-center justify-center gap-2.5 shadow-[0_8px_24px_rgba(50,34,20,0.18)] hover:shadow-[0_10px_28px_rgba(50,34,20,0.24)] transition-shadow duration-300">
                        Masuk ke Panel
                        <span class="material-symbols-outlined text-[19px]">arrow_forward</span>
                    </button>
                </form>

                {{-- Footer --}}
                <div class="mt-10 pt-7 border-t border-outline-variant/20 anim-rise-6">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-1.5 font-body text-body-sm text-on-surface-variant/45 hover:text-secondary transition-colors duration-200 group">
                        <span class="material-symbols-outlined text-[15px] transition-transform group-hover:-translate-x-0.5">arrow_back</span>
                        Kembali ke beranda
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Password show/hide toggle --}}
    <script>
        (function () {
            const input = document.getElementById('password');
            const btn   = document.getElementById('pwd-toggle');
            const icon  = document.getElementById('pwd-icon');
            if (!input || !btn || !icon) return;
            btn.addEventListener('click', function () {
                const isText = input.type === 'text';
                input.type = isText ? 'password' : 'text';
                icon.textContent = isText ? 'visibility' : 'visibility_off';
                btn.setAttribute('aria-label', isText ? 'Tampilkan password' : 'Sembunyikan password');
            });
        })();
    </script>
</body>
</html>
