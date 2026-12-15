<main class="ambient-hero grid min-h-screen place-items-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="mb-7 flex justify-center">
            <a href="<?= url('/') ?>" class="flex items-center gap-3 font-semibold tracking-tight text-[#F8FAFC]">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-base font-bold text-white shadow-lg shadow-[#8B5CF6]/30">M</span>
                <span class="text-lg font-bold"><?= e(config('app.name')) ?></span>
            </a>
        </div>

        <div class="glass-surface rounded-2xl p-6 shadow-2xl shadow-black/50 sm:p-8">
            <div class="mb-6 flex items-center gap-3.5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#8B5CF6]/15 text-[#C4B5FD] ring-1 ring-[#8B5CF6]/35">
                    <i data-lucide="shield-check" class="h-5 w-5"></i>
                </span>
                <div>
                    <h1 class="text-xl font-bold text-[#F8FAFC]">Admin Login</h1>
                    <p class="text-sm text-[#A1A1B5]">Sign in to manage links and analytics.</p>
                </div>
            </div>

            <?php if ($message = flash('error')): ?>
                <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                    <i data-lucide="alert-circle" class="h-4 w-4 shrink-0 text-red-400"></i>
                    <span><?= e($message) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= url('/login') ?>" class="grid gap-4">
                <?= csrf_field() ?>
                <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                    <span>Email address</span>
                    <div class="relative">
                        <i data-lucide="mail" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A1A1B5]"></i>
                        <input name="email" type="email" value="<?= e(old('email')) ?>" required autocomplete="email" placeholder="admin@example.com" class="w-full rounded-xl border border-[#292D45] bg-[#0D1020] py-3 pl-10 pr-4 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
                    </div>
                </label>

                <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                    <span>Password</span>
                    <div class="relative">
                        <i data-lucide="lock" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A1A1B5]"></i>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••" class="w-full rounded-xl border border-[#292D45] bg-[#0D1020] py-3 pl-10 pr-12 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
                        <button type="button" id="togglePassword" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg p-1.5 text-[#A1A1B5] transition hover:bg-[#1B2038] hover:text-white" aria-label="Show password">
                            <i data-lucide="eye" class="h-4 w-4"></i>
                        </button>
                    </div>
                </label>

                <button type="submit" class="btn-primary-gradient mt-2 inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-white">
                    <i data-lucide="log-in" class="h-4 w-4"></i>
                    <span>Sign In</span>
                </button>
            </form>

            <div class="mt-6 border-t border-[#292D45] pt-4 text-center">
                <a href="<?= url('/') ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#A1A1B5] transition hover:text-[#F8FAFC]">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>Back to public directory
                </a>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('togglePassword');
    const input = document.getElementById('password');
    if (!button || !input) return;

    button.addEventListener('click', () => {
        const visible = input.type === 'text';
        input.type = visible ? 'password' : 'text';
        button.innerHTML = visible ? '<i data-lucide="eye" class="h-4 w-4"></i>' : '<i data-lucide="eye-off" class="h-4 w-4"></i>';
        if (window.lucide) lucide.createIcons();
    });
});
</script>
