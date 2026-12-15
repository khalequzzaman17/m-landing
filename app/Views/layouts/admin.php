<?php
$currentPath = current_path();
$isLinksSection = str_starts_with($currentPath, '/admin/links');
$isCategoriesSection = str_starts_with($currentPath, '/admin/categories');
$isSettingsSection = str_starts_with($currentPath, '/admin/settings');
$isPasswordSection = str_starts_with($currentPath, '/admin/password');

$crumbSection = 'Dashboard';
if ($isLinksSection) {
    $crumbSection = str_contains($currentPath, '/create') ? 'Add Link' : (str_contains($currentPath, '/edit') ? 'Edit Link' : 'Links');
} elseif ($isCategoriesSection) {
    $crumbSection = str_contains($currentPath, '/create') ? 'Add Category' : (str_contains($currentPath, '/edit') ? 'Edit Category' : 'Categories');
} elseif ($isSettingsSection) {
    $crumbSection = 'Settings';
} elseif ($isPasswordSection) {
    $crumbSection = 'Profile & Password';
}
?>
<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - <?= e(config('app.name')) ?></title>
    <link rel="stylesheet" href="<?= asset('/assets/css/app.css') ?>">
    <script src="<?= asset('/assets/js/tailwindcss.js') ?>"></script>
    <script src="<?= asset('/assets/js/chart.umd.min.js') ?>"></script>
    <script defer src="<?= asset('/assets/js/lucide.min.js') ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</head>
<body class="min-h-screen bg-[#080914] text-[#F8FAFC] antialiased selection:bg-[#8B5CF6]/30 selection:text-white">
    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop" class="fixed inset-0 z-40 hidden bg-black/65 backdrop-blur-sm lg:hidden"></div>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-[#292D45] bg-[#0D1020] p-4 transition-all duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
            <!-- Brand -->
            <div class="flex items-center justify-between px-1.5 pt-1">
                <a href="<?= url('/admin') ?>" class="flex items-center gap-3 text-[#F8FAFC]">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-base font-bold text-white shadow-lg shadow-[#8B5CF6]/30">M</span>
                    <div class="min-w-0">
                        <span class="block truncate text-sm font-bold tracking-tight"><?= e(config('app.name')) ?></span>
                        <span class="block text-[11px] text-[#A1A1B5]">Admin Panel</span>
                    </div>
                </a>
                <button type="button" id="sidebarCloseBtn" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#292D45] text-[#A1A1B5] hover:text-white lg:hidden" aria-label="Close navigation">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="mt-6 flex-1 space-y-1 overflow-y-auto pr-0.5 text-sm font-medium" aria-label="Admin navigation">
                <a class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?= active_nav('/admin') ?>" href="<?= url('/admin') ?>">
                    <i data-lucide="home" class="h-4 w-4 shrink-0"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Links Expandable -->
                <div class="pt-1">
                    <button type="button" data-accordion-toggle="navLinksGroup" aria-expanded="<?= $isLinksSection ? 'true' : 'false' ?>" class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left transition <?= $isLinksSection ? 'bg-[#15182B] text-[#F8FAFC]' : 'text-[#A1A1B5] hover:bg-[#1B2038] hover:text-[#F8FAFC]' ?>">
                        <span class="flex items-center gap-3">
                            <i data-lucide="link-2" class="h-4 w-4 shrink-0"></i>
                            <span>Links</span>
                        </span>
                        <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-150 <?= $isLinksSection ? 'rotate-180' : '' ?>" data-accordion-chevron></i>
                    </button>
                    <div id="navLinksGroup" class="mt-1 space-y-1 pl-9 <?= $isLinksSection ? '' : 'hidden' ?>">
                        <a href="<?= url('/admin/links') ?>" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs transition <?= $currentPath === '/admin/links' ? 'bg-[#8B5CF6]/15 font-semibold text-[#C4B5FD]' : 'text-[#A1A1B5] hover:text-[#F8FAFC]' ?>">
                            <i data-lucide="list" class="h-3.5 w-3.5"></i>All Links
                        </a>
                        <a href="<?= url('/admin/links/create') ?>" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs transition <?= $currentPath === '/admin/links/create' ? 'bg-[#8B5CF6]/15 font-semibold text-[#C4B5FD]' : 'text-[#A1A1B5] hover:text-[#F8FAFC]' ?>">
                            <i data-lucide="plus-circle" class="h-3.5 w-3.5"></i>Add Link
                        </a>
                    </div>
                </div>

                <!-- Categories Expandable -->
                <div>
                    <button type="button" data-accordion-toggle="navCategoriesGroup" aria-expanded="<?= $isCategoriesSection ? 'true' : 'false' ?>" class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left transition <?= $isCategoriesSection ? 'bg-[#15182B] text-[#F8FAFC]' : 'text-[#A1A1B5] hover:bg-[#1B2038] hover:text-[#F8FAFC]' ?>">
                        <span class="flex items-center gap-3">
                            <i data-lucide="folder" class="h-4 w-4 shrink-0"></i>
                            <span>Categories</span>
                        </span>
                        <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-150 <?= $isCategoriesSection ? 'rotate-180' : '' ?>" data-accordion-chevron></i>
                    </button>
                    <div id="navCategoriesGroup" class="mt-1 space-y-1 pl-9 <?= $isCategoriesSection ? '' : 'hidden' ?>">
                        <a href="<?= url('/admin/categories') ?>" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs transition <?= $currentPath === '/admin/categories' ? 'bg-[#8B5CF6]/15 font-semibold text-[#C4B5FD]' : 'text-[#A1A1B5] hover:text-[#F8FAFC]' ?>">
                            <i data-lucide="folders" class="h-3.5 w-3.5"></i>All Categories
                        </a>
                        <a href="<?= url('/admin/categories/create') ?>" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs transition <?= $currentPath === '/admin/categories/create' ? 'bg-[#8B5CF6]/15 font-semibold text-[#C4B5FD]' : 'text-[#A1A1B5] hover:text-[#F8FAFC]' ?>">
                            <i data-lucide="folder-plus" class="h-3.5 w-3.5"></i>Add Category
                        </a>
                    </div>
                </div>

                <a class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?= active_nav('/admin/settings') ?>" href="<?= url('/admin/settings') ?>">
                    <i data-lucide="settings" class="h-4 w-4 shrink-0"></i>
                    <span>Settings</span>
                </a>
                <a class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition <?= active_nav('/admin/password') ?>" href="<?= url('/admin/password') ?>">
                    <i data-lucide="user-round" class="h-4 w-4 shrink-0"></i>
                    <span>Profile</span>
                </a>

                <div class="pt-3">
                    <a class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[#A1A1B5] transition hover:bg-[#1B2038] hover:text-[#F8FAFC]" href="<?= url('/') ?>" target="_blank" rel="noopener noreferrer">
                        <i data-lucide="external-link" class="h-4 w-4 shrink-0"></i>
                        <span>View Site</span>
                    </a>
                </div>
            </nav>

            <!-- Logout -->
            <form method="post" action="<?= url('/logout') ?>" class="mt-4 border-t border-[#292D45] pt-4">
                <?= csrf_field() ?>
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl border border-red-500/30 bg-red-500/5 px-3.5 py-2.5 text-left text-sm font-medium text-red-300 transition hover:border-red-500/50 hover:bg-red-500/15 hover:text-red-200">
                    <i data-lucide="log-out" class="h-4 w-4 shrink-0"></i>
                    <span>Logout</span>
                </button>
            </form>
        </aside>

        <!-- Right Content Column -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Top Navigation Bar -->
            <header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-[#292D45] bg-[#0D1020]/90 px-4 py-3 backdrop-blur-md sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" id="sidebarToggleBtn" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#292D45] bg-[#15182B] text-[#A1A1B5] transition hover:border-[#8B5CF6]/50 hover:text-white" aria-label="Toggle sidebar">
                        <i data-lucide="menu" class="h-4 w-4"></i>
                    </button>
                    <nav aria-label="Breadcrumb" class="hidden items-center gap-2 text-xs font-medium text-[#A1A1B5] sm:flex">
                        <a href="<?= url('/admin') ?>" class="transition hover:text-[#F8FAFC]">Admin</a>
                        <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-[#52587A]"></i>
                        <span class="text-[#F8FAFC]"><?= e($crumbSection) ?></span>
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    <a href="<?= url('/') ?>" target="_blank" rel="noopener noreferrer" class="hidden items-center gap-2 rounded-xl border border-[#292D45] bg-[#15182B] px-3.5 py-2 text-xs font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50 hover:bg-[#1B2038] sm:inline-flex">
                        <span>View Site</span>
                        <i data-lucide="external-link" class="h-3.5 w-3.5 text-[#A1A1B5]"></i>
                    </a>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button type="button" id="profileMenuBtn" aria-expanded="false" class="flex items-center gap-2.5 rounded-xl border border-[#292D45] bg-[#15182B] px-2.5 py-1.5 text-xs font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">
                            <span class="relative grid h-7 w-7 place-items-center rounded-full bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-xs font-bold text-white">
                                <?= e(strtoupper(substr(auth_user()['name'] ?? 'A', 0, 1))) ?>
                            </span>
                            <span class="hidden max-w-[100px] truncate sm:inline"><?= e(auth_user()['name'] ?? 'Admin') ?></span>
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#A1A1B5]"></i>
                        </button>

                        <div id="profileMenu" class="absolute right-0 mt-2 hidden w-48 overflow-hidden rounded-xl border border-[#292D45] bg-[#15182B] py-1.5 shadow-2xl shadow-black/60">
                            <div class="border-b border-[#292D45] px-3.5 py-2">
                                <p class="truncate text-xs font-semibold text-[#F8FAFC]"><?= e(auth_user()['name'] ?? 'Admin') ?></p>
                                <p class="truncate text-[11px] text-[#A1A1B5]"><?= e(auth_user()['email'] ?? '') ?></p>
                            </div>
                            <a href="<?= url('/admin/password') ?>" class="flex items-center gap-2.5 px-3.5 py-2 text-xs text-[#A1A1B5] transition hover:bg-[#1B2038] hover:text-white">
                                <i data-lucide="user-round" class="h-3.5 w-3.5"></i>Profile
                            </a>
                            <form method="post" action="<?= url('/logout') ?>" class="border-t border-[#292D45] pt-1">
                                <?= csrf_field() ?>
                                <button type="submit" class="flex w-full items-center gap-2.5 px-3.5 py-2 text-left text-xs text-red-300 transition hover:bg-red-500/10">
                                    <i data-lucide="log-out" class="h-3.5 w-3.5"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="min-w-0 flex-1 p-4 sm:p-6 lg:p-8">
                <div class="w-full">
                    <?php if ($message = flash('success')): ?>
                        <div data-toast class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200 shadow-lg shadow-emerald-950/20">
                            <div class="flex items-center gap-3">
                                <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-emerald-400"></i>
                                <span><?= e($message) ?></span>
                            </div>
                            <button type="button" data-toast-close class="rounded-lg p-1 text-emerald-300/80 hover:bg-emerald-500/15 hover:text-emerald-100" aria-label="Dismiss">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                    <?php endif; ?>
                    <?php if ($message = flash('error')): ?>
                        <div data-toast class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200 shadow-lg shadow-red-950/20">
                            <div class="flex items-center gap-3">
                                <i data-lucide="alert-circle" class="h-4 w-4 shrink-0 text-red-400"></i>
                                <span><?= e($message) ?></span>
                            </div>
                            <button type="button" data-toast-close class="rounded-lg p-1 text-red-300/80 hover:bg-red-500/15 hover:text-red-100" aria-label="Dismiss">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?= $content ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
        <div class="w-full max-w-md rounded-2xl border border-[#292D45] bg-[#15182B] p-6 shadow-2xl">
            <div class="flex items-start gap-4">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-red-500/15 text-red-400 ring-1 ring-red-500/30">
                    <i data-lucide="trash-2" class="h-5 w-5"></i>
                </span>
                <div class="min-w-0">
                    <h3 id="confirmModalTitle" class="text-base font-semibold text-[#F8FAFC]">Confirm action</h3>
                    <p id="confirmModalMessage" class="mt-1.5 text-sm leading-relaxed text-[#A1A1B5]">Are you sure you want to proceed?</p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" id="confirmCancelBtn" class="rounded-xl border border-[#292D45] bg-[#1B2038] px-4 py-2 text-sm font-medium text-[#F8FAFC] transition hover:border-[#3B4163]">Cancel</button>
                <button type="button" id="confirmProceedBtn" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-500">Delete</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');

            const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

            const setMobileSidebar = (open) => {
                if (!sidebar || !backdrop) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
            };

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', () => {
                    if (isDesktop()) {
                        sidebar.classList.toggle('lg:hidden');
                    } else {
                        const isClosed = sidebar.classList.contains('-translate-x-full');
                        setMobileSidebar(isClosed);
                    }
                });
            }
            if (closeBtn) closeBtn.addEventListener('click', () => setMobileSidebar(false));
            if (backdrop) backdrop.addEventListener('click', () => setMobileSidebar(false));

            // Sidebar Accordions
            document.querySelectorAll('[data-accordion-toggle]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = document.getElementById(btn.dataset.accordionToggle);
                    if (!target) return;
                    const hidden = target.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                    const chevron = btn.querySelector('[data-accordion-chevron]');
                    if (chevron) chevron.classList.toggle('rotate-180', !hidden);
                });
            });

            // Profile Dropdown
            const profileBtn = document.getElementById('profileMenuBtn');
            const profileMenu = document.getElementById('profileMenu');
            if (profileBtn && profileMenu) {
                profileBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const hidden = profileMenu.classList.toggle('hidden');
                    profileBtn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                });
                document.addEventListener('click', (e) => {
                    if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
                        profileMenu.classList.add('hidden');
                        profileBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            // Toast dismiss
            document.querySelectorAll('[data-toast-close]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const toast = btn.closest('[data-toast]');
                    if (toast) toast.remove();
                });
            });

            // Confirmation Modal
            const modal = document.getElementById('confirmModal');
            const msgEl = document.getElementById('confirmModalMessage');
            const cancelBtn = document.getElementById('confirmCancelBtn');
            const proceedBtn = document.getElementById('confirmProceedBtn');
            let pendingForm = null;

            document.querySelectorAll('form[data-confirm]').forEach((form) => {
                form.addEventListener('submit', (e) => {
                    if (form.dataset.confirmed === '1') return;
                    e.preventDefault();
                    pendingForm = form;
                    if (msgEl) msgEl.textContent = form.dataset.confirm || 'Are you sure you want to delete this item?';
                    if (modal) {
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    }
                });
            });

            const closeModal = () => {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                pendingForm = null;
            };

            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
            }
            if (proceedBtn) {
                proceedBtn.addEventListener('click', () => {
                    if (!pendingForm) return;
                    pendingForm.dataset.confirmed = '1';
                    pendingForm.submit();
                });
            }
        });
    </script>
</body>
</html>
