<?php
$usedCategoryIcons = [];
$categoryIconMap = [];
foreach ($categories as $cat) {
    $categoryIconMap[(int)$cat['id']] = category_icon($cat['name'], $cat['slug'] ?? '', $usedCategoryIcons);
}
$previewQuery = !empty($previewTemplate) ? '?preview=' . urlencode($previewTemplate) : '';
?>
<?php include dirname(__DIR__) . '/partials/template-preview-banner.php'; ?>

<main class="ambient-hero min-h-screen px-4 py-12 sm:py-16">
    <div class="mx-auto max-w-2xl">
        <!-- Profile / Brand Header -->
        <header class="text-center">
            <a href="<?= url('/' . $previewQuery) ?>" class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-2xl font-bold text-white shadow-xl shadow-[#8B5CF6]/35">
                M
            </a>
            <h1 class="mt-5 text-2xl font-bold tracking-tight text-[#F8FAFC] sm:text-3xl">
                <?= $activeCategory ? e($activeCategory['name']) : e(config('app.name')) ?>
            </h1>
            <p class="mt-2 text-sm text-[#A1A1B5]">
                <?= $activeCategory ? 'Curated links in ' . e($activeCategory['name']) : 'All important links and resources in one minimal stream.' ?>
            </p>

            <?php if (($supportChannel['enabled'] ?? false) && filter_var($supportChannel['url'] ?? '', FILTER_VALIDATE_URL)): ?>
                <div class="mt-5 flex justify-center">
                    <?php $class = 'inline-flex'; include dirname(__DIR__) . '/partials/support-channel.php'; ?>
                </div>
            <?php endif; ?>
        </header>

        <!-- Minimal Search -->
        <form class="mt-7 flex gap-2" method="get" action="<?= url($activeCategory ? '/category/' . $activeCategory['slug'] : '/') ?>">
            <?php if (!empty($previewTemplate)): ?>
                <input type="hidden" name="preview" value="<?= e($previewTemplate) ?>">
            <?php endif; ?>
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A1A1B5]"></i>
                <input name="q" value="<?= e($search) ?>" class="w-full rounded-xl border border-[#292D45] bg-[#14182B] py-2.5 pl-10 pr-4 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25" placeholder="Filter links...">
            </div>
            <button type="submit" class="btn-primary-gradient rounded-xl px-4 py-2.5 text-sm font-semibold text-white">Search</button>
        </form>

        <!-- Category Pills -->
        <div class="mt-4 flex flex-wrap justify-center gap-2">
            <a href="<?= url('/' . $previewQuery) ?>" class="rounded-full px-3.5 py-1.5 text-xs font-medium transition <?= !$activeCategory ? 'bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] text-white' : 'border border-[#292D45] bg-[#14182B] text-[#A1A1B5] hover:text-white' ?>">
                All
            </a>
            <?php foreach ($categories as $category): ?>
                <?php
                    $isCurrent = ($activeCategory['id'] ?? null) == $category['id'];
                    $catIcon = $categoryIconMap[(int)$category['id']] ?? 'globe';
                ?>
                <a href="<?= url('/category/' . $category['slug'] . $previewQuery) ?>" class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-medium transition <?= $isCurrent ? 'bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] text-white' : 'border border-[#292D45] bg-[#14182B] text-[#A1A1B5] hover:text-white' ?>">
                    <i data-lucide="<?= e($catIcon) ?>" class="h-3 w-3"></i>
                    <span><?= e($category['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Minimal Bio Link Stack -->
        <section class="mt-7 space-y-3">
            <?php foreach ($links as $link): ?>
                <a href="<?= url('/go/' . $link['id']) ?>" target="_blank" rel="noopener" class="ambient-card-glow group flex items-center justify-between gap-4 rounded-2xl border border-[#292D45] bg-[#14182B] px-4 py-3.5 transition duration-200 hover:-translate-y-0.5 hover:border-[#8B5CF6]/60 hover:bg-[#1B2038]">
                    <div class="flex min-w-0 items-center gap-3.5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#0D1020] text-[#C4B5FD] ring-1 ring-[#292D45]">
                            <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#F8FAFC]"><?= e($link['title']) ?></p>
                            <p class="truncate text-xs text-[#A1A1B5]"><?= e(url_host($link['url'])) ?></p>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-3">
                        <?php if ($link['is_featured']): ?>
                            <span class="hidden rounded-full bg-[#8B5CF6]/15 px-2 py-0.5 text-[11px] font-medium text-[#C4B5FD] sm:inline-flex">Featured</span>
                        <?php endif; ?>
                        <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#A1A1B5] transition group-hover:text-white"></i>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if (!$links): ?>
                <div class="rounded-2xl border border-[#292D45] bg-[#14182B] p-8 text-center text-sm text-[#A1A1B5]">No links found.</div>
            <?php endif; ?>
        </section>

        <footer class="mt-10 flex items-center justify-center gap-4 text-xs text-[#A1A1B5]">
            <span><?= e(config('app.name')) ?></span>
            <span>·</span>
            <a href="<?= url('/login') ?>" class="transition hover:text-white">Admin Login</a>
        </footer>
    </div>
</main>
