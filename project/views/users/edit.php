<?php
use App\Core\Security;

$pageTitle = 'Editar Usuario';
$pageHeading = 'Editar usuario';
$pageDescription = 'Atualize os dados, o perfil de acesso e o status deste usuario.';
$activePage = 'users';
$pageActions = '
    <a href="/users" class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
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

<form action="/users/update" method="POST" class="space-y-6 overflow-hidden rounded-[28px] border border-white/70 bg-white/85 shadow-xl shadow-slate-300/50 backdrop-blur">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Security::csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">

    <div class="grid gap-6 px-6 py-6 lg:grid-cols-2">
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="name">Nome</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="name" name="name" type="text" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required />
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">Email</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="email" name="email" type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required />
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="birth_date">Data de nascimento</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="birth_date" name="birth_date" type="date" value="<?= htmlspecialchars($user['birth_date'] ?? '') ?>" required />
        </div>
    </div>

    <div class="grid gap-6 border-t border-slate-200/70 px-6 py-6 lg:grid-cols-2">
        <div>
            <label class="mb-3 block text-sm font-semibold text-slate-700">Perfil de acesso</label>
            <div class="space-y-4">
                <label class="flex cursor-pointer items-center gap-3 rounded-[24px] border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-cyan-300 hover:bg-cyan-50/60">
                    <input class="text-cyan-700 focus:ring-cyan-600" type="radio" name="role" value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'checked' : '' ?>>
                    <span>
                        <span class="block font-semibold text-slate-900">Administrador</span>
                        <span class="block text-sm text-slate-500">Acesso total ao painel</span>
                    </span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-[24px] border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-cyan-300 hover:bg-cyan-50/60">
                    <input class="text-cyan-700 focus:ring-cyan-600" type="radio" name="role" value="editor" <?= ($user['role'] ?? '') === 'editor' ? 'checked' : '' ?>>
                    <span>
                        <span class="block font-semibold text-slate-900">Editor</span>
                        <span class="block text-sm text-slate-500">Acesso operacional restrito</span>
                    </span>
                </label>
            </div>
        </div>

        <div>
            <label class="mb-3 block text-sm font-semibold text-slate-700">Status</label>
            <div class="space-y-4">
                <label class="flex cursor-pointer items-center gap-3 rounded-[24px] border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-emerald-300 hover:bg-emerald-50/60">
                    <input class="text-emerald-700 focus:ring-emerald-600" type="radio" name="status" value="A" <?= ($user['status'] ?? 'A') === 'A' ? 'checked' : '' ?>>
                    <span>
                        <span class="block font-semibold text-slate-900">Ativo</span>
                        <span class="block text-sm text-slate-500">Usuario liberado para acesso</span>
                    </span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-[24px] border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-slate-300 hover:bg-slate-100">
                    <input class="text-slate-700 focus:ring-slate-500" type="radio" name="status" value="I" <?= ($user['status'] ?? '') === 'I' ? 'checked' : '' ?>>
                    <span>
                        <span class="block font-semibold text-slate-900">Inativo</span>
                        <span class="block text-sm text-slate-500">Usuario sem permissao de acesso</span>
                    </span>
                </label>
            </div>
        </div>
    </div>

    <div class="border-t border-slate-200/70 px-6 py-6">
        <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">Nova senha</label>
        <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="password" name="password" type="password" placeholder="Deixe em branco para manter a atual" />
    </div>

    <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200/70 bg-slate-50/70 px-6 py-5">
        <a href="/users" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-white">Cancelar</a>
        <button class="inline-flex items-center justify-center rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">Salvar alteracoes</button>
    </div>
</form>
<?php require __DIR__ . '/../partials/app_end.php'; ?>
