<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC] sm:text-3xl">Profile</h1>
    <p class="mt-1 text-sm text-[#A1A1B5]">Manage your administrator details and account password.</p>
</div>

<div class="grid w-full gap-6 lg:grid-cols-2">
    <!-- Profile Information Form -->
    <form id="profile" method="post" action="<?= url('/admin/profile') ?>" class="rounded-2xl border border-[#292D45] bg-[#15182B] p-6">
        <?= csrf_field() ?>
        <div class="mb-5 flex items-center gap-4">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-base font-bold text-white shadow-lg shadow-[#8B5CF6]/25">
                <?= e(strtoupper(substr(auth_user()['name'] ?? 'A', 0, 1))) ?>
            </span>
            <div>
                <h2 class="text-base font-semibold text-[#F8FAFC]">Account Information</h2>
                <p class="text-xs text-[#A1A1B5]">Update your display name and login email.</p>
            </div>
        </div>

        <div class="grid gap-5">
            <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                <span>Name</span>
                <input name="name" value="<?= e(old('name', auth_user()['name'] ?? '')) ?>" required maxlength="120" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
                <?php if (isset($errors['name'])): ?><span class="text-xs text-red-300"><?= e($errors['name']) ?></span><?php endif; ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                <span>Email address</span>
                <input name="email" type="email" value="<?= e(old('email', auth_user()['email'] ?? '')) ?>" required maxlength="190" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
                <?php if (isset($errors['email'])): ?><span class="text-xs text-red-300"><?= e($errors['email']) ?></span><?php endif; ?>
            </label>

            <div class="pt-2">
                <button type="submit" class="btn-primary-gradient inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white">
                    <i data-lucide="save" class="h-4 w-4"></i>Save Profile
                </button>
            </div>
        </div>
    </form>

    <!-- Change Password Form -->
    <form method="post" action="<?= url('/admin/password') ?>" class="rounded-2xl border border-[#292D45] bg-[#15182B] p-6">
        <?= csrf_field() ?>
        <div class="mb-5 flex items-center gap-3">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#8B5CF6]/15 text-[#C4B5FD] ring-1 ring-[#8B5CF6]/30">
                <i data-lucide="lock-keyhole" class="h-5 w-5"></i>
            </span>
            <div>
                <h2 class="text-base font-semibold text-[#F8FAFC]">Change Password</h2>
                <p class="text-xs text-[#A1A1B5]">Keep your account secure with a strong password.</p>
            </div>
        </div>

        <div class="grid gap-5">
            <?php foreach ([
                'current_password' => 'Current password',
                'password' => 'New password',
                'password_confirmation' => 'Confirm new password',
            ] as $name => $label): ?>
                <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                    <span><?= e($label) ?></span>
                    <div class="relative">
                        <input id="<?= e($name) ?>" name="<?= e($name) ?>" type="password" class="w-full rounded-xl border border-[#292D45] bg-[#0D1020] py-3 pl-4 pr-12 text-sm text-[#F8FAFC] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
                        <button type="button" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-lg p-1.5 text-[#A1A1B5] transition hover:bg-[#1B2038] hover:text-white" data-toggle-password="<?= e($name) ?>" aria-label="Show password">
                            <i data-lucide="eye" class="h-4 w-4"></i>
                        </button>
                    </div>
                    <?php if (isset($errors[$name])): ?><span class="text-xs text-red-300"><?= e($errors[$name]) ?></span><?php endif; ?>
                </label>
            <?php endforeach; ?>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary-gradient inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white">
                    <i data-lucide="save" class="h-4 w-4"></i>Update Password
                </button>
                <a href="<?= url('/admin') ?>" class="rounded-xl border border-[#292D45] bg-[#1B2038] px-5 py-2.5 text-sm font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">Cancel</a>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);
            if (!input) return;
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            button.innerHTML = visible ? '<i data-lucide="eye" class="h-4 w-4"></i>' : '<i data-lucide="eye-off" class="h-4 w-4"></i>';
            if (window.lucide) lucide.createIcons();
        });
    });
});
</script>
