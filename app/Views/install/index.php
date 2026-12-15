<main class="ambient-hero min-h-screen px-4 py-12">
    <div class="mx-auto max-w-3xl">
        <div class="mb-7 flex items-center gap-3.5">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-white shadow-lg shadow-[#8B5CF6]/30">
                <i data-lucide="wrench" class="h-5 w-5"></i>
            </span>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Installer</h1>
                <p class="text-sm text-[#A1A1B5]">Configure the application environment and import the database schema.</p>
            </div>
        </div>

        <?php if ($message = flash('error')): ?>
            <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                <i data-lucide="alert-circle" class="h-4 w-4 shrink-0 text-red-400"></i>
                <span><?= e($message) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($installed): ?>
            <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-400"></i>
                <span>The configured database is reachable. Running the installer again will re-import seed data.</span>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= url('/install') ?>" class="glass-surface rounded-2xl p-6 shadow-2xl shadow-black/50 sm:p-8">
            <?= csrf_field() ?>
            <div class="grid gap-5 sm:grid-cols-2">
                <?php
                $fields = [
                    'app_name' => ['Application name', old('app_name', config('app.name', 'M Landing'))],
                    'app_url' => ['Application URL', old('app_url', config('app.url', 'http://127.0.0.1:8000'))],
                    'db_host' => ['Database host', old('db_host', config('db.host', '127.0.0.1'))],
                    'db_port' => ['Database port', old('db_port', config('db.port', '3306'))],
                    'db_database' => ['Database name', old('db_database', config('db.database', 'm_landing'))],
                    'db_username' => ['Database username', old('db_username', config('db.username', 'root'))],
                    'db_password' => ['Database password', old('db_password', config('db.password', ''))],
                    'session_name' => ['Session name', old('session_name', config('session.name', 'm_landing_session'))],
                ];
                ?>
                <?php foreach ($fields as $name => [$label, $value]): ?>
                    <label class="grid gap-2 text-sm font-medium text-[#F8FAFC] <?= in_array($name, ['app_url', 'db_password'], true) ? 'sm:col-span-2' : '' ?>">
                        <span><?= e($label) ?></span>
                        <input name="<?= e($name) ?>" value="<?= e($value) ?>" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
                        <?php if (isset($errors[$name])): ?><span class="text-xs text-red-300"><?= e($errors[$name]) ?></span><?php endif; ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="btn-primary-gradient inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white">
                    <i data-lucide="database" class="h-4 w-4"></i>Install
                </button>
                <a href="<?= url('/login') ?>" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#292D45] bg-[#1B2038] px-5 py-3 text-sm font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">
                    <i data-lucide="log-in" class="h-4 w-4"></i>Login
                </a>
            </div>
        </form>
    </div>
</main>
