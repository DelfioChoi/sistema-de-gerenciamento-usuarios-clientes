<?php
use App\Core\Security;

$pageTitle = 'Editar Cliente';
$pageHeading = 'Editar cliente';
$pageDescription = 'Atualize os dados cadastrais e o status deste cliente.';
$activePage = 'clients';
$pageActions = '
    <a href="/clients" class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        Voltar
    </a>
';

require __DIR__ . '/../partials/app_start.php';
?>
<?php if (!empty($errors)): ?>
    <div class="rounded-[28px] border border-red-200 bg-red-50/90 px-6 py-5 text-red-800 shadow-lg shadow-red-100/70">
        <p class="text-sm font-bold uppercase tracking-[0.22em]">Erro na atualizacao</p>
        <ul class="mt-3 space-y-2 text-sm">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="/clients/update" method="POST" class="space-y-6 overflow-hidden rounded-[28px] border border-white/70 bg-white/85 shadow-xl shadow-slate-300/50 backdrop-blur">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Security::csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= (int) $client['id'] ?>">

    <div class="grid gap-6 px-6 py-6 lg:grid-cols-2">
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="fantasy_name">Nome</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="fantasy_name" name="fantasy_name" type="text" value="<?= htmlspecialchars($client['fantasy_name']) ?>" required />
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">Email</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="email" name="email" type="email" value="<?= htmlspecialchars($client['email']) ?>" required />
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="cpf_cnpj">CPF/CNPJ</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="cpf_cnpj" name="cpf_cnpj" type="text" value="<?= htmlspecialchars($client['cpf_cnpj']) ?>" required />
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="phone">Telefone</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="phone" name="phone" type="text" value="<?= htmlspecialchars($client['phone']) ?>" required />
        </div>
    </div>

    <div class="border-t border-slate-200/70 px-6 py-6">
        <label class="mb-3 block text-sm font-semibold text-slate-700">Status</label>
        <div class="grid gap-4 md:grid-cols-2">
            <label class="flex cursor-pointer items-center gap-3 rounded-[24px] border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-emerald-300 hover:bg-emerald-50/60">
                <input class="text-emerald-700 focus:ring-emerald-600" type="radio" name="status" value="A" <?= $client['status'] === 'A' ? 'checked' : '' ?>>
                <span>
                    <span class="block font-semibold text-slate-900">Ativo</span>
                    <span class="block text-sm text-slate-500">Cliente disponivel para operacao</span>
                </span>
            </label>
            <label class="flex cursor-pointer items-center gap-3 rounded-[24px] border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-slate-300 hover:bg-slate-100">
                <input class="text-slate-700 focus:ring-slate-500" type="radio" name="status" value="I" <?= $client['status'] === 'I' ? 'checked' : '' ?>>
                <span>
                    <span class="block font-semibold text-slate-900">Inativo</span>
                    <span class="block text-sm text-slate-500">Cliente temporariamente desativado</span>
                </span>
            </label>
        </div>
    </div>

    <div class="flex flex-wrap justify-between gap-3 border-t border-slate-200/70 bg-slate-50/70 px-6 py-5">
        <button class="inline-flex items-center justify-center rounded-full border border-red-200 px-5 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-50" type="submit" form="delete-client-form">Excluir cliente</button>
        <div class="flex flex-wrap gap-3">
            <a href="/clients" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-white">Cancelar</a>
            <button class="inline-flex items-center justify-center rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">Salvar alteracoes</button>
        </div>
    </div>
</form>

<form id="delete-client-form" method="POST" action="/clients/delete" onsubmit="return confirm('Tem certeza que deseja desativar este cliente?')">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Security::csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= (int) $client['id'] ?>">
</form>
<?php require __DIR__ . '/../partials/app_end.php'; ?>
