<?php
use App\Core\Security;

$recaptchaSiteKey = $_ENV['RECAPTCHA_SITE_KEY'] ?? '';
$recaptchaConfigured = !empty($recaptchaSiteKey) && strpos($recaptchaSiteKey, 'seu_') !== 0;
$pageTitle = 'Novo Cliente';
$pageHeading = 'Novo cliente';
$pageDescription = 'Cadastre um novo cliente com os dados principais e validacao de seguranca.';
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
        <p class="text-sm font-bold uppercase tracking-[0.22em]">Erro no cadastro</p>
        <ul class="mt-3 space-y-2 text-sm">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="space-y-6 overflow-hidden rounded-[28px] border border-white/70 bg-white/85 shadow-xl shadow-slate-300/50 backdrop-blur" method="POST" action="/clients/store">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Security::csrfToken()) ?>">

    <div class="grid gap-6 px-6 py-6 lg:grid-cols-2">
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="fantasy_name">Nome completo</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="fantasy_name" name="fantasy_name" type="text" required />
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">Email</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="email" name="email" type="email" required />
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="cpf_cnpj">CPF/CNPJ</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="cpf_cnpj" name="cpf_cnpj" type="text" required maxlength="18" />
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-semibold text-slate-700" for="phone">Telefone</label>
            <input class="h-12 w-full rounded-2xl border-slate-200 bg-slate-50 px-4 focus:border-cyan-600 focus:ring-cyan-600" id="phone" name="phone" type="tel" required maxlength="15" />
        </div>
    </div>

    <div class="border-t border-slate-200/70 px-6 py-6">
        <p class="mb-3 text-sm font-semibold text-slate-700">Verificacao de seguranca</p>

        <?php if ($recaptchaConfigured): ?>
            <div class="rounded-[24px] border border-slate-200 bg-slate-50 p-5">
                <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($recaptchaSiteKey) ?>"></div>
            </div>
        <?php else: ?>
            <div class="rounded-[24px] border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
                Configure `RECAPTCHA_SITE_KEY` e `RECAPTCHA_SECRET_KEY` no arquivo `.env` para habilitar o reCAPTCHA.
            </div>
        <?php endif; ?>
    </div>

    <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200/70 bg-slate-50/70 px-6 py-5">
        <a href="/clients" class="inline-flex items-center justify-center rounded-full border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-white">Cancelar</a>
        <button class="inline-flex items-center justify-center rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800" type="submit">Salvar cliente</button>
    </div>
</form>

<?php if ($recaptchaConfigured): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>
<?php require __DIR__ . '/../partials/app_end.php'; ?>
