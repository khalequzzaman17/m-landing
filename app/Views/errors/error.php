<main class="ambient-hero grid min-h-screen place-items-center px-4 py-16">
    <section class="glass-surface w-full max-w-lg rounded-2xl p-7 text-center shadow-2xl shadow-black/50 sm:p-9">
        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-[#8B5CF6]/15 text-[#C4B5FD] ring-1 ring-[#8B5CF6]/35">
            <i data-lucide="triangle-alert" class="h-7 w-7"></i>
        </div>
        <p class="mt-6 inline-flex rounded-full border border-[#292D45] bg-[#0D1020] px-3 py-1 text-xs font-semibold text-[#C4B5FD]">Error <?= (int)$status ?></p>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-[#F8FAFC] sm:text-3xl"><?= e($title) ?></h1>
        <p class="mt-2.5 text-sm leading-relaxed text-[#A1A1B5]"><?= e($message) ?></p>
        <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="<?= url('/') ?>" class="btn-primary-gradient inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white">
                <i data-lucide="home" class="h-4 w-4"></i>Home
            </a>
            <a href="<?= url('/login') ?>" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#292D45] bg-[#1B2038] px-5 py-2.5 text-sm font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">
                <i data-lucide="shield" class="h-4 w-4"></i>Admin Login
            </a>
        </div>
    </section>
</main>
