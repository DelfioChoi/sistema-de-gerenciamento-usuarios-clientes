<?php
use App\Core\Security;

$buildQuery = function (array $overrides = []) use ($filters, $sort, $direction) {
    $params = array_merge([
        'search' => $filters['search'] ?? '',
        'status' => $filters['status'] ?? '',
        'role' => $filters['role'] ?? '',
        'sort' => $sort,
        'direction' => $direction,
    ], $overrides);

    return http_build_query(array_filter($params, fn($value) => $value !== ''));
};

$toggleDirection = function (string $column) use ($sort, $direction): string {
    if ($sort === $column && strtolower($direction) === 'asc') {
        return 'desc';
    }

    return 'asc';
};

$pageTitle = 'Usuarios';
$pageHeading = 'Usuarios';
$pageDescription = 'Gerencie perfis, status e datas de nascimento com filtros e ordenacao.';
$activePage = 'users';
$pageActions = '';

if (strtolower($_SESSION['user']['role'] ?? '') === 'admin') {
    $pageActions = '
        <a href="/users/create" class="inline-flex items-center gap-2 rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
            Novo usuario
        </a>
    ';
}

require __DIR__ . '/../partials/app_start.php';
?>
<form method="GET" action="/users" class="grid gap-4 rounded-[28px] border border-white/70 bg-white/85 p-5 shadow-xl shadow-slate-300/50 backdrop-blur lg:grid-cols-[minmax(0,1.5fr)_220px_220px_auto]">
    <input class="h-12 rounded-2xl border-slate-200 bg-slate-50 px-4 text-sm focus:border-cyan-600 focus:ring-cyan-600" type="text" name="search" placeholder="Buscar por nome ou email" value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
    <select class="h-12 rounded-2xl border-slate-200 bg-slate-50 text-sm focus:border-cyan-600 focus:ring-cyan-600" name="status">
        <option value="">Todos os status</option>
        <option value="A" <?= ($filters['status'] ?? '') === 'A' ? 'selected' : '' ?>>Ativo</option>
        <option value="I" <?= ($filters['status'] ?? '') === 'I' ? 'selected' : '' ?>>Inativo</option>
    </select>
    <select class="h-12 rounded-2xl border-slate-200 bg-slate-50 text-sm focus:border-cyan-600 focus:ring-cyan-600" name="role">
        <option value="">Todos os perfis</option>
        <option value="admin" <?= ($filters['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="editor" <?= ($filters['role'] ?? '') === 'editor' ? 'selected' : '' ?>>Editor</option>
    </select>
    <div class="flex flex-wrap gap-3">
        <button class="inline-flex h-12 items-center justify-center rounded-2xl bg-slate-950 px-5 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">Filtrar</button>
        <a class="inline-flex h-12 items-center justify-center rounded-2xl border border-slate-300 px-5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" href="/users">Limpar</a>
    </div>
</form>

<div class="overflow-hidden rounded-[28px] border border-white/70 bg-white/85 shadow-xl shadow-slate-300/50 backdrop-blur">
    <div class="flex flex-col gap-3 border-b border-slate-200/70 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-950">Lista de usuarios</h2>
            <p class="mt-1 text-sm text-slate-500">Clique no titulo de uma coluna para ordenar.</p>
        </div>
        <span class="inline-flex rounded-full bg-amber-100 px-4 py-2 text-sm font-semibold text-amber-900">
            <?= count($users) ?> de <?= $totalUsers ?> usuarios
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left">
            <thead class="bg-slate-50/90">
                <tr>
                    <?php foreach (['name' => 'Nome', 'email' => 'Email', 'birth_date' => 'Nascimento', 'role' => 'Perfil', 'status' => 'Status'] as $column => $label): ?>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.22em] text-slate-500">
                            <a href="/users?<?= $buildQuery(['sort' => $column, 'direction' => $toggleDirection($column), 'page' => 1]) ?>" class="inline-flex items-center gap-1 transition hover:text-slate-900">
                                <?= $label ?>
                                <span class="material-symbols-outlined text-[16px]">swap_vert</span>
                            </a>
                        </th>
                    <?php endforeach; ?>
                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-[0.22em] text-slate-500">Acoes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70">
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Nenhum usuario encontrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr class="transition hover:bg-slate-50/80 <?= $u['status'] === 'I' ? 'opacity-70' : '' ?>">
                            <td class="px-6 py-4 font-semibold text-slate-900"><?= htmlspecialchars($u['name']) ?></td>
                            <td class="px-6 py-4 text-sm text-slate-600"><?= htmlspecialchars($u['email']) ?></td>
                            <td class="px-6 py-4 text-sm text-slate-600"><?= htmlspecialchars($u['birth_date'] ?? '') ?></td>
                            <td class="px-6 py-4">
                                <span class="<?= strtolower($u['role']) === 'admin' ? 'bg-cyan-100 text-cyan-800' : 'bg-slate-200 text-slate-700' ?> inline-flex rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.18em]">
                                    <?= htmlspecialchars($u['role']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="<?= $u['status'] === 'A' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' ?> inline-flex rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.18em]">
                                    <?= $u['status'] === 'A' ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="/users/edit?id=<?= (int) $u['id'] ?>" class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                        Editar
                                    </a>
                                    <?php if (strtolower($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                                        <form method="POST" action="/users/delete" onsubmit="return confirm('Tem certeza que deseja desativar este usuario?')">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Security::csrfToken()) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                            <button class="inline-flex items-center gap-2 rounded-full border border-red-200 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50" type="submit">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                                Excluir
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="flex flex-col gap-3 border-t border-slate-200/70 bg-slate-50/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
        <span class="text-sm text-slate-500">Pagina <?= $page ?> de <?= $totalPages ?></span>
        <div class="flex items-center gap-2">
            <a class="inline-flex items-center rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold <?= $page <= 1 ? 'pointer-events-none opacity-50' : 'text-slate-700 hover:bg-white' ?>" href="/users?<?= $buildQuery(['page' => $page - 1]) ?>">Anterior</a>
            <a class="inline-flex items-center rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold <?= $page >= $totalPages ? 'pointer-events-none opacity-50' : 'text-slate-700 hover:bg-white' ?>" href="/users?<?= $buildQuery(['page' => $page + 1]) ?>">Proxima</a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../partials/app_end.php'; ?>
