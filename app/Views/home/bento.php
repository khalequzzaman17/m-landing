<?php
$usedCategoryIcons = [];
$categoryIconMap = [];
foreach ($categories as $cat) {
    $categoryIconMap[(int)$cat['id']] = category_icon($cat['name'], $cat['slug'] ?? '', $usedCategoryIcons);
}
$previewQuery = !empty($previewTemplate) ? '?preview=' . urlencode($previewTemplate) : '';
$totalActiveLinks = count($links);
?>
<?php include dirname(__DIR__) . '/partials/template-preview-banner.php'; ?>

<main class="ambient-hero min-h-screen px-4 py-8 sm:px-6 sm:py-12">
    <div class="mx-auto max-w-6xl space-y-6">
        <!-- Top Bento Row: Hero Search Tile + Directory Overview Tile -->
        <div class="grid gap-5 lg:grid-cols-3">
            <section class="glass-surface rounded-3xl p-6 sm:p-8 lg:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <a href="<?= url('/' . $previewQuery) ?>" class="flex items-center gap-3 font-semibold text-[#F8FAFC]">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-base font-bold text-white shadow-lg shadow-[#8B5CF6]/30">M</span>
                        <span class="text-lg font-bold"><?= e(config('app.name')) ?></span>
                    </a>
                    <a href="<?= url('/login') ?>" class="inline-flex items-center gap-2 rounded-full border border-[#292D45] bg-[#0D1020] px-4 py-2 text-xs font-semibold text-[#F8FAFC] transition hover:border-[#8B5CF6]/60">
                        <i data-lucide="shield" class="h-3.5 w-3.5 text-[#8B5CF6]"></i>Admin
                    </a>
                </div>

                <h1 class="mt-7 text-3xl font-bold tracking-tight text-[#F8FAFC] sm:text-4xl">
                    <?= $activeCategory ? e($activeCategory['name']) : 'Discover &amp; Access <span class="text-accent-gradient">Useful Links</span>' ?>
                </h1>
                <p class="mt-2.5 max-w-xl text-sm leading-relaxed text-[#A1A1B5]">
                    <?= $activeCategory ? 'Curated destinations and tools inside ' . e($activeCategory['name']) . '.' : 'Bento-organized link directory with instant search and verified redirects.' ?>
                </p>

                <form class="mt-6 flex flex-col gap-2.5 sm:flex-row" method="get" action="<?= url($activeCategory ? '/category/' . $activeCategory['slug'] : '/') ?>">
                    <?php if (!empty($previewTemplate)): ?>
                        <input type="hidden" name="preview" value="<?= e($previewTemplate) ?>">
                    <?php endif; ?>
                    <div class="relative flex-1">
                        <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A1A1B5]"></i>
                        <input name="q" value="<?= e($search) ?>" class="w-full rounded-xl border border-[#292D45] bg-[#0D1020] py-3 pl-11 pr-4 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25" placeholder="Search links...">
                    </div>
                    <button type="submit" class="btn-primary-gradient inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white">
                        <i data-lucide="search" class="h-4 w-4"></i>Search
                    </button>
                </form>
            </section>

            <aside class="glass-surface flex flex-col justify-between rounded-3xl p-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#8B5CF6]/35 bg-[#8B5CF6]/10 px-3 py-1 text-xs font-medium text-[#C4B5FD]">
                        <i data-lucide="layout-grid" class="h-3.5 w-3.5"></i>Bento Directory
                    </span>
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-[#292D45] bg-[#0D1020] p-4">
                            <p class="text-xs text-[#A1A1B5]">Links</p>
                            <p class="mt-1 text-2xl font-bold text-[#F8FAFC]"><?= $totalActiveLinks ?></p>
                        </div>
                        <div class="rounded-2xl border border-[#292D45] bg-[#0D1020] p-4">
                            <p class="text-xs text-[#A1A1B5]">Categories</p>
                            <p class="mt-1 text-2xl font-bold text-[#F8FAFC]"><?= count($categories) ?></p>
                        </div>
                    </div>
                </div>

                <?php if (($supportChannel['enabled'] ?? false) && filter_var($supportChannel['url'] ?? '', FILTER_VALIDATE_URL)): ?>
                    <div class="mt-5">
                        <?php $class = 'w-full flex justify-center'; include dirname(__DIR__) . '/partials/support-channel.php'; ?>
                    </div>
                <?php else: ?>
                    <p class="mt-5 text-xs text-[#A1A1B5]">Every outbound link passes through a 5-second safety preview.</p>
                <?php endif; ?>
            </aside>
        </div>

        <!-- Category Bento Chips -->
        <div class="flex flex-wrap gap-2">
            <a href="<?= url('/' . $previewQuery) ?>" class="rounded-full px-4 py-2 text-xs font-semibold transition <?= !$activeCategory ? 'bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] text-white shadow-md shadow-[#8B5CF6]/25' : 'border border-[#292D45] bg-[#14182B] text-[#A1A1B5] hover:border-[#8B5CF6]/50 hover:text-white' ?>">
                All
            </a>
            <?php foreach ($categories as $category): ?>
                <?php
                    $isCurrent = ($activeCategory['id'] ?? null) == $category['id'];
                    $catIcon = $categoryIconMap[(int)$category['id']] ?? 'globe';
                ?>
                <a href="<?= url('/category/' . $category['slug'] . $previewQuery) ?>" class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold transition <?= $isCurrent ? 'bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] text-white shadow-md shadow-[#8B5CF6]/25' : 'border border-[#292D45] bg-[#14182B] text-[#A1A1B5] hover:border-[#8B5CF6]/50 hover:text-white' ?>">
                    <i data-lucide="<?= e($catIcon) ?>" class="h-3.5 w-3.5"></i>
                    <span><?= e($category['name']) ?></span>
                    <span class="opacity-70">(<?= (int)($category['link_count'] ?? 0) ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Bento Links Grid -->
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($links as $link): ?>
                <article class="ambient-card-glow group flex flex-col justify-between rounded-2xl border border-[#292D45] bg-[#14182B] p-5 transition duration-200 hover:-translate-y-1 hover:bg-[#1B2038]/85 <?= $link['is_featured'] ? 'ring-1 ring-[#8B5CF6]/35' : '' ?>">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="grid h-11 w-11 place-items-center rounded-xl border border-[#292D45] bg-[#0D1020] text-[#C4B5FD]">
                                <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-5 w-5"></i>
                            </span>
                            <?php if ($link['is_featured']): ?>
                                <span class="rounded-full bg-[#8B5CF6]/15 px-2.5 py-1 text-[11px] font-semibold text-[#C4B5FD] ring-1 ring-[#8B5CF6]/30">Featured</span>
                            <?php endif; ?>
                        </div>
                        <h2 class="mt-4 text-base font-semibold text-[#F8FAFC]"><?= e($link['title']) ?></h2>
                        <p class="mt-1 truncate text-xs text-[#A1A1B5]"><?= e(url_host($link['url'])) ?> · <?= e($link['category_name'] ?? 'Uncategorized') ?></p>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-[#292D45]/70 pt-4">
                        <span class="text-xs text-[#A1A1B5]"><?= e(format_clicks((int)$link['clicks'])) ?> clicks</span>
                        <a href="<?= url('/go/' . $link['id']) ?>" target="_blank" rel="noopener" class="btn-primary-gradient inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold text-white">
                            Visit <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>

            <?php if (!$links): ?>
                <div class="rounded-2xl border border-[#292D45] bg-[#14182B] p-10 text-center sm:col-span-2 lg:col-span-3">
                    <p class="text-sm font-semibold text-[#F8FAFC]">No links found</p>
                    <p class="mt-1 text-xs text-[#A1A1B5]">Try another search or category.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
