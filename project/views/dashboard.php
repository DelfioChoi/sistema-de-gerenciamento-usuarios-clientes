<?php
$pageTitle = 'Dashboard';
$pageHeading = 'Visao geral';
$pageDescription = 'Acompanhe os numeros principais e os ultimos cadastros do sistema.';
$activePage = 'dashboard';
$pageActions = '
    <a href="/clients" class="inline-flex items-center gap-2 rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
        <span class="material-symbols-outlined text-[18px]">groups</span>
        Ver clientes
    </a>
';

require __DIR__ . '/partials/app_start.php';
?>
<div class="grid gap-5 lg:grid-cols-2">
    <article class="overflow-hidden rounded-[28px] border border-white/70 bg-slate-950 text-white shadow-xl shadow-slate-300/50">
        <div class="flex items-start justify-between gap-4 px-6 py-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.28em] text-cyan-300">Clientes</p>
                <h2 class="mt-3 text-4xl font-bold tracking-tight"><?= (int) $totalClients ?></h2>
                <p class="mt-3 max-w-sm text-sm text-slate-300">Total de clientes cadastrados na base hoje.</p>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10">
                <span class="material-symbols-outlined text-[28px]">groups</span>
            </div>
        </div>
    </article>

    <article class="overflow-hidden rounded-[28px] border border-white/70 bg-white/85 shadow-xl shadow-slate-300/50 backdrop-blur">
        <div class="flex items-start justify-between gap-4 px-6 py-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.28em] text-emerald-700">Ativos</p>
                <h2 class="mt-3 text-4xl font-bold tracking-tight text-slate-950"><?= (int) $activeClients ?></h2>
                <p class="mt-3 max-w-sm text-sm text-slate-500">Clientes com status ativo e aptos para operacao.</p>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                <span class="material-symbols-outlined text-[28px]">verified</span>
            </div>
        </div>
    </article>
</div>

<div class="grid gap-6 xl:grid-cols-[minmax(0,1.7fr)_minmax(320px,0.9fr)]">
    <section class="overflow-hidden rounded-[28px] border border-white/70 bg-white/85 shadow-xl shadow-slate-300/50 backdrop-blur">
        <div class="flex items-center justify-between border-b border-slate-200/70 px-6 py-5">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-950">Ultimos clientes cadastrados</h2>
                <p class="mt-1 text-sm text-slate-500">Os registros mais recentes entram aqui automaticamente.</p>
            </div>
            <a href="/clients" class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-200">
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                Ver todos
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left">
                <thead class="bg-slate-50/90">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.22em] text-slate-500">Cliente</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.22em] text-slate-500">E-mail</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.22em] text-slate-500">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-[0.22em] text-slate-500">Acao</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    <?php if (empty($recentClients)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">Nenhum cliente cadastrado ainda.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentClients as $client): ?>
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900"><?= htmlspecialchars($client['fantasy_name']) ?></p>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600"><?= htmlspecialchars($client['email']) ?></td>
                                <td class="px-6 py-4">
                                    <span class="<?= $client['status'] === 'A' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' ?> inline-flex rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.18em]">
                                        <?= $client['status'] === 'A' ? 'Ativo' : 'Inativo' ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="/clients/edit?id=<?= (int) $client['id'] ?>" class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                        Editar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-[28px] border border-white/70 bg-white/85 shadow-xl shadow-slate-300/50 backdrop-blur">
        <div class="border-b border-slate-200/70 px-6 py-5">
            <h2 class="text-xl font-bold tracking-tight text-slate-950">Atividades recentes</h2>
            <p class="mt-1 text-sm text-slate-500">Somente os ultimos cadastros aparecem aqui.</p>
        </div>

        <div class="space-y-4 px-6 py-6">
            <?php if (empty($recentClients)): ?>
                <p class="text-sm text-slate-500">Sem atividades recentes.</p>
            <?php else: ?>
                <?php foreach ($recentClients as $client): ?>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/80 px-4 py-4">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-cyan-100 text-cyan-800">
                                <span class="material-symbols-outlined text-[20px]">person_add</span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900"><?= htmlspecialchars($client['fantasy_name']) ?></p>
                                <p class="mt-1 text-sm text-slate-500"><?= htmlspecialchars($client['email']) ?></p>
                                <p class="mt-2 text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Novo cadastro</p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/partials/app_end.php'; ?>
