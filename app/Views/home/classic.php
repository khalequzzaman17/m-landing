<?php include dirname(__DIR__) . '/partials/template-preview-banner.php'; ?>
<main class="ambient-hero min-h-screen px-4 py-10 sm:py-14">
    <section class="glass-surface mx-auto max-w-xl rounded-2xl p-6 text-center shadow-2xl shadow-black/50 sm:p-8">
        <div class="mx-auto mb-5 grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-xl font-bold text-white shadow-lg shadow-[#8B5CF6]/35">
            M
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]"><?= e(config('app.name')) ?></h1>
        <p class="mt-2.5 text-sm leading-relaxed text-[#A1A1B5]">
            Choose from the curated links below. Each link opens through a short verification screen before redirecting.
        </p>

        <?php if (($supportChannel['enabled'] ?? false) && filter_var($supportChannel['url'] ?? '', FILTER_VALIDATE_URL)): ?>
            <div class="mt-5 flex justify-center">
                <?php $class = 'inline-flex'; include dirname(__DIR__) . '/partials/support-channel.php'; ?>
            </div>
        <?php endif; ?>

        <form class="mt-6 flex gap-2" method="get" action="<?= url($activeCategory ? '/category/' . $activeCategory['slug'] : '/') ?>">
            <div class="relative min-w-0 flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A1A1B5]"></i>
                <input name="q" value="<?= e($search) ?>" class="w-full rounded-xl border border-[#292D45] bg-[#0D1020] py-2.5 pl-10 pr-4 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25" placeholder="Search links...">
            </div>
            <button type="submit" class="btn-primary-gradient inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-medium text-white">
                <i data-lucide="search" class="h-4 w-4"></i>
            </button>
        </form>

        <div class="mt-4 flex flex-wrap justify-center gap-2">
            <a href="<?= url('/') ?>" class="rounded-full px-3.5 py-1 text-xs font-medium transition <?= !$activeCategory ? 'bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] text-white' : 'border border-[#292D45] bg-[#0D1020] text-[#A1A1B5] hover:text-white' ?>">All</a>
            <?php foreach ($categories as $category): ?>
                <?php $isCurrent = ($activeCategory['id'] ?? null) == $category['id']; ?>
                <a href="<?= url('/category/' . $category['slug']) ?>" class="rounded-full px-3.5 py-1 text-xs font-medium transition <?= $isCurrent ? 'bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] text-white' : 'border border-[#292D45] bg-[#0D1020] text-[#A1A1B5] hover:text-white' ?>">
                    <?= e($category['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="mt-6 space-y-3 text-left">
            <?php foreach ($links as $link): ?>
                <a href="<?= url('/go/' . $link['id']) ?>" target="_blank" rel="noopener" class="ambient-card-glow group flex items-center justify-between gap-3 rounded-xl border border-[#292D45] bg-[#0D1020]/90 p-3.5 transition hover:border-[#8B5CF6]/50 hover:bg-[#1B2038]">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#14182B] text-[#C4B5FD] ring-1 ring-[#292D45]">
                            <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#F8FAFC]"><?= e($link['title']) ?></p>
                            <p class="truncate text-xs text-[#A1A1B5]"><?= e(url_host($link['url'])) ?></p>
                        </div>
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] px-3 py-1.5 text-xs font-semibold text-white">
                        Visit <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                    </span>
                </a>
            <?php endforeach; ?>

            <?php if (!$links): ?>
                <div class="rounded-xl border border-[#292D45] bg-[#0D1020] p-6 text-center text-sm text-[#A1A1B5]">No links found.</div>
            <?php endif; ?>
        </div>

        <div class="mt-6 border-t border-[#292D45] pt-4 text-xs text-[#A1A1B5]">
            <a href="<?= url('/login') ?>" class="transition hover:text-[#F8FAFC]">Admin Login</a>
        </div>
    </section>
</main>
