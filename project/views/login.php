<?php use App\Core\Security; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>AdminSuite - Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(251, 191, 36, 0.16), transparent 26%),
                radial-gradient(circle at bottom right, rgba(14, 116, 144, 0.18), transparent 30%),
                linear-gradient(160deg, #020617 0%, #0f172a 48%, #111827 100%);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="min-h-screen px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <?php if (!empty($flash)): ?>
        <div id="login-toast" class="fixed right-4 top-4 z-50 max-w-sm rounded-3xl border border-red-200 bg-red-50 px-5 py-4 text-red-800 shadow-2xl shadow-red-950/20">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-red-600">error</span>
                <div class="flex-1">
                    <p class="text-sm font-bold uppercase tracking-[0.22em]">Falha no acesso</p>
                    <p class="mt-2 text-sm"><?= htmlspecialchars($flash['message']) ?></p>
                </div>
                <button type="button" class="text-red-500 transition hover:text-red-700" onclick="document.getElementById('login-toast').remove()">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <main class="mx-auto grid min-h-[calc(100vh-4rem)] w-full max-w-6xl items-center gap-8 lg:grid-cols-[1.1fr_minmax(380px,460px)]">
        <section class="hidden rounded-[36px] border border-white/10 bg-white/5 p-10 text-white shadow-2xl shadow-cyan-950/20 backdrop-blur lg:block">
            <div class="max-w-xl">
                <div class="inline-flex items-center gap-3 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-amber-200">
                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                    Painel seguro
                </div>
                <h1 class="mt-8 text-5xl font-bold leading-tight">Controle usuarios, clientes e operacoes em um unico lugar.</h1>
                <p class="mt-6 text-lg leading-8 text-slate-300">Entre no painel para acompanhar cadastros, administrar acessos e manter a base organizada com rapidez.</p>
                <div class="mt-10 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-sm font-bold uppercase tracking-[0.2em] text-cyan-200">Usuarios</p>
                        <p class="mt-2 text-sm text-slate-300">Gestao de perfis, status e datas de nascimento.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-200">Clientes</p>
                        <p class="mt-2 text-sm text-slate-300">Base central com filtros, ordenacao e validacoes.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-[36px] border border-white/70 bg-white/90 shadow-2xl shadow-black/30 backdrop-blur">
            <div class="border-b border-slate-200/70 px-7 py-7 sm:px-9">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-[22px] bg-slate-950 text-white shadow-lg shadow-slate-950/20">
                        <span class="material-symbols-outlined">shield_lock</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.28em] text-cyan-700">AdminSuite</p>
                        <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-950">Acessar painel</h2>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-500">Use seu email e sua senha para entrar no ambiente administrativo.</p>
            </div>

            <form method="POST" class="space-y-6 px-7 py-7 sm:px-9">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Security::csrfToken()) ?>">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">E-mail</label>
                    <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="email" name="email" placeholder="voce@empresa.com" required type="email" value="<?= htmlspecialchars($oldEmail ?? '') ?>" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">Senha</label>
                    <div class="relative">
                        <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 pr-12 focus:border-cyan-600 focus:ring-cyan-600" id="password" name="password" placeholder="Digite sua senha" required type="password" />
                        <button id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 transition hover:text-slate-700" type="button">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>

                <button class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-slate-950 px-6 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">
                    Entrar
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </form>

            <div class="border-t border-slate-200/70 bg-slate-50/80 px-7 py-5 text-sm text-slate-500 sm:px-9">
                Acesso protegido por sessao segura, CSRF e controle de tentativas de login.
            </div>
        </section>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('toggle-password');

        togglePassword?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            togglePassword.querySelector('.material-symbols-outlined').textContent = isPassword ? 'visibility_off' : 'visibility';
        });

        const toast = document.getElementById('login-toast');
        if (toast) {
            window.setTimeout(() => {
                toast.remove();
            }, 5000);
        }
    </script>
</body>
</html>
