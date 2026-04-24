<?php
$pageTitle = $pageTitle ?? 'AdminSuite';
$pageHeading = $pageHeading ?? $pageTitle;
$pageDescription = $pageDescription ?? '';
$activePage = $activePage ?? '';
$currentUser = $_SESSION['user'] ?? [];
$navigationItems = [
    'dashboard' => ['label' => 'Dashboard', 'href' => '/dashboard', 'icon' => 'dashboard'],
    'users' => ['label' => 'Usuarios', 'href' => '/users', 'icon' => 'group'],
    'clients' => ['label' => 'Clientes', 'href' => '/clients', 'icon' => 'apartment'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(251, 191, 36, 0.14), transparent 28%),
                radial-gradient(circle at top right, rgba(14, 116, 144, 0.12), transparent 25%),
                linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
            color: #0f172a;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="min-h-screen text-slate-900">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">
        <aside class="hidden lg:flex lg:min-h-screen lg:flex-col border-r border-white/70 bg-slate-950 text-slate-100">
            <div class="border-b border-white/10 px-7 py-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/20">
                        <span class="material-symbols-outlined">shield</span>
                    </div>
                    <div>
                        <p class="text-lg font-bold tracking-tight">AdminSuite</p>
                        <p class="text-sm text-slate-400">Painel de operacao</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 space-y-2 px-4 py-6">
                <?php foreach ($navigationItems as $key => $item): ?>
                    <?php $isActive = $activePage === $key; ?>
                    <a class="<?= $isActive ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/10' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?> flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition" href="<?= htmlspecialchars($item['href']) ?>">
                        <span class="material-symbols-outlined text-[20px]"><?= htmlspecialchars($item['icon']) ?></span>
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="border-t border-white/10 px-4 py-5">
                <div class="rounded-2xl bg-white/5 px-4 py-4">
                    <p class="text-sm font-semibold text-white"><?= htmlspecialchars($currentUser['name'] ?? 'Usuario') ?></p>
                    <p class="mt-1 text-xs uppercase tracking-[0.2em] text-slate-400"><?= htmlspecialchars($currentUser['role'] ?? '') ?></p>
                </div>
                <a class="mt-4 flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white" href="/logout">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    Sair
                </a>
            </div>
        </aside>

        <main class="min-w-0 px-4 py-4 sm:px-6 sm:py-6 lg:px-8 lg:py-8">
            <div class="mx-auto max-w-7xl space-y-6">
                <header class="overflow-hidden rounded-[28px] border border-white/70 bg-white/80 shadow-xl shadow-slate-200/60 backdrop-blur">
                    <div class="border-b border-slate-200/70 px-5 py-4 sm:px-7">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-950 text-white lg:hidden">
                                    <span class="material-symbols-outlined">dashboard</span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-cyan-700">AdminSuite</p>
                                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl"><?= htmlspecialchars($pageHeading) ?></h1>
                                    <?php if ($pageDescription !== ''): ?>
                                        <p class="mt-2 max-w-2xl text-sm text-slate-500 sm:text-base"><?= htmlspecialchars($pageDescription) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if (!empty($pageActions)): ?>
                                <div class="flex flex-wrap items-center gap-3">
                                    <?= $pageActions ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 px-5 py-4 sm:px-7 lg:hidden">
                        <?php foreach ($navigationItems as $key => $item): ?>
                            <?php $isActive = $activePage === $key; ?>
                            <a class="<?= $isActive ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?> inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition" href="<?= htmlspecialchars($item['href']) ?>">
                                <span class="material-symbols-outlined text-[18px]"><?= htmlspecialchars($item['icon']) ?></span>
                                <?= htmlspecialchars($item['label']) ?>
                            </a>
                        <?php endforeach; ?>
                        <a class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-200" href="/logout">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            Sair
                        </a>
                    </div>
                </header>

                <section class="space-y-6">
