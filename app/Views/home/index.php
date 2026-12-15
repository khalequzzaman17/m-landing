<?php
$usedCategoryIcons = [];
$categoryIconMap = [];
foreach ($categories as $cat) {
    $categoryIconMap[(int)$cat['id']] = category_icon($cat['name'], $cat['slug'] ?? '', $usedCategoryIcons);
}
$categoryTones = [
    'bg-violet-500/15 text-violet-300 ring-violet-500/30',
    'bg-sky-500/15 text-sky-300 ring-sky-500/30',
    'bg-purple-500/15 text-purple-300 ring-purple-500/30',
    'bg-pink-500/15 text-pink-300 ring-pink-500/30',
    'bg-rose-500/15 text-rose-300 ring-rose-500/30',
    'bg-indigo-500/15 text-indigo-300 ring-indigo-500/30',
];

$featuredLinks = array_values(array_filter($links, static fn(array $item): bool => (int)($item['is_featured'] ?? 0) === 1));
$popularLinks = $links;
usort($popularLinks, static fn(array $a, array $b): int => (int)$b['clicks'] <=> (int)$a['clicks']);
$popularLinks = array_slice($popularLinks, 0, 8);
?>
<?php include dirname(__DIR__) . '/partials/template-preview-banner.php'; ?>

<header class="glass-header sticky top-0 z-40">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
        <a href="<?= url('/') ?>" class="flex items-center gap-3 font-semibold tracking-tight text-[#F8FAFC]">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-sm font-bold text-white shadow-lg shadow-[#8B5CF6]/30">M</span>
            <span class="text-base font-bold"><?= e(config('app.name')) ?></span>
        </a>

        <nav class="hidden items-center gap-7 text-sm font-medium text-[#A1A1B5] md:flex">
            <a href="<?= url('/') ?>" class="transition hover:text-[#F8FAFC] <?= !$activeCategory ? 'text-[#F8FAFC]' : '' ?>">Home</a>
            <a href="<?= url('/#categories') ?>" class="transition hover:text-[#F8FAFC]">Categories</a>
            <a href="<?= url('/#about') ?>" class="transition hover:text-[#F8FAFC]">About</a>
            <a href="<?= url('/#contact') ?>" class="transition hover:text-[#F8FAFC]">Contact</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="<?= url('/login') ?>" class="btn-primary-gradient hidden items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-white sm:inline-flex">
                <i data-lucide="user-round" class="h-4 w-4"></i>
                <span>Admin Login</span>
            </a>
            <button type="button" id="mobileNavToggle" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#292D45] bg-[#14182B] text-[#A1A1B5] transition hover:border-[#8B5CF6]/50 hover:text-white md:hidden" aria-label="Toggle menu" aria-expanded="false">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
        </div>
    </div>

    <div id="mobileNavPanel" class="hidden border-t border-[#292D45] bg-[#0D1020] px-4 py-4 md:hidden">
        <nav class="grid gap-1.5 text-sm font-medium">
            <a href="<?= url('/') ?>" class="rounded-xl px-3.5 py-2.5 text-[#F8FAFC] hover:bg-[#1B2038]">Home</a>
            <a href="<?= url('/#categories') ?>" class="rounded-xl px-3.5 py-2.5 text-[#A1A1B5] hover:bg-[#1B2038] hover:text-[#F8FAFC]">Categories</a>
            <a href="<?= url('/#about') ?>" class="rounded-xl px-3.5 py-2.5 text-[#A1A1B5] hover:bg-[#1B2038] hover:text-[#F8FAFC]">About</a>
            <a href="<?= url('/#contact') ?>" class="rounded-xl px-3.5 py-2.5 text-[#A1A1B5] hover:bg-[#1B2038] hover:text-[#F8FAFC]">Contact</a>
            <a href="<?= url('/login') ?>" class="btn-primary-gradient mt-2 inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 font-medium text-white">
                <i data-lucide="user-round" class="h-4 w-4"></i>Admin Login
            </a>
        </nav>
    </div>
</header>

<?php if ($activeCategory): ?>
    <!-- CATEGORY PAGE (/category/{slug}) -->
    <main class="ambient-hero min-h-[calc(100vh-140px)]">
        <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-12">
            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-[#A1A1B5] sm:text-sm">
                <a href="<?= url('/') ?>" class="transition hover:text-[#F8FAFC]">Home</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-[#52587A]"></i>
                <a href="<?= url('/#categories') ?>" class="transition hover:text-[#F8FAFC]">Category</a>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-[#52587A]"></i>
                <span class="text-[#F8FAFC]"><?= e($activeCategory['name']) ?></span>
            </nav>

            <!-- Category Header -->
            <div class="glass-surface rounded-2xl p-6 sm:p-8">
                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                    <div class="flex items-start gap-4 sm:items-center">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#8B5CF6]/25 to-[#A855F7]/15 text-[#C4B5FD] ring-1 ring-[#8B5CF6]/40">
                            <i data-lucide="<?= e($categoryIconMap[(int)$activeCategory['id']] ?? 'folder-open') ?>" class="h-7 w-7"></i>
                        </span>
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC] sm:text-3xl"><?= e($activeCategory['name']) ?></h1>
                            <p class="mt-1.5 text-sm text-[#A1A1B5]">Useful resources, tools, and curated links in <?= e($activeCategory['name']) ?>.</p>
                        </div>
                    </div>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full border border-[#292D45] bg-[#0D1020] px-4 py-1.5 text-xs font-semibold text-[#F8FAFC]">
                        <span class="h-2 w-2 rounded-full bg-[#8B5CF6]"></span>
                        <?= count($links) ?> <?= count($links) === 1 ? 'Link' : 'Links' ?>
                    </span>
                </div>

                <!-- Search & Category Pills -->
                <div class="mt-6 border-t border-[#292D45] pt-6">
                    <form class="flex flex-col gap-3 sm:flex-row" method="get" action="<?= url('/category/' . $activeCategory['slug']) ?>">
                        <div class="relative flex-1">
                            <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A1A1B5]"></i>
                            <input name="q" value="<?= e($search) ?>" class="w-full rounded-xl border border-[#292D45] bg-[#0D1020] py-3 pl-11 pr-4 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25" placeholder="Search in <?= e($activeCategory['name']) ?>...">
                        </div>
                        <button type="submit" class="btn-primary-gradient inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold text-white">
                            <i data-lucide="search" class="h-4 w-4"></i>Search
                        </button>
                        <?php if ($search !== ''): ?>
                            <a href="<?= url('/category/' . $activeCategory['slug']) ?>" class="inline-flex items-center justify-center rounded-xl border border-[#292D45] bg-[#1B2038] px-4 py-3 text-sm font-medium text-[#A1A1B5] transition hover:text-white">Reset</a>
                        <?php endif; ?>
                    </form>

                    <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
                        <a href="<?= url('/') ?>" class="whitespace-nowrap rounded-full border border-[#292D45] bg-[#0D1020] px-3.5 py-1.5 text-xs font-medium text-[#A1A1B5] transition hover:border-[#8B5CF6]/50 hover:text-white">All Categories</a>
                        <?php foreach ($categories as $category): ?>
                            <?php $isCurrent = (int)$activeCategory['id'] === (int)$category['id']; ?>
                            <a href="<?= url('/category/' . $category['slug']) ?>" class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-medium transition <?= $isCurrent ? 'bg-gradient-to-r from-[#8B5CF6] to-[#A855F7] text-white shadow-md shadow-[#8B5CF6]/25' : 'border border-[#292D45] bg-[#0D1020] text-[#A1A1B5] hover:border-[#8B5CF6]/50 hover:text-white' ?>">
                                <?= e($category['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Category Link Cards -->
            <div class="mt-6 grid gap-3.5">
                <?php foreach ($links as $link): ?>
                    <article class="ambient-card-glow group flex flex-col justify-between gap-4 rounded-2xl border border-[#292D45] bg-[#14182B]/90 p-5 transition duration-200 hover:-translate-y-0.5 hover:bg-[#1B2038]/80 sm:flex-row sm:items-center">
                        <div class="flex min-w-0 items-center gap-4">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-[#292D45] bg-[#0D1020] text-[#C4B5FD] transition group-hover:border-[#8B5CF6]/50">
                                <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-5 w-5"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="truncate text-base font-semibold text-[#F8FAFC]"><?= e($link['title']) ?></h2>
                                    <?php if ($link['is_featured']): ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#8B5CF6]/15 px-2.5 py-0.5 text-[11px] font-medium text-[#C4B5FD] ring-1 ring-[#8B5CF6]/30">
                                            <i data-lucide="sparkles" class="h-3 w-3"></i>Featured
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p class="mt-1 truncate text-sm text-[#A1A1B5]"><?= e(url_host($link['url'])) ?></p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-5 sm:justify-end">
                            <div class="inline-flex items-center gap-2 text-xs font-medium text-[#A1A1B5]">
                                <i data-lucide="bar-chart-2" class="h-4 w-4 text-[#8B5CF6]"></i>
                                <span><?= e(format_clicks((int)$link['clicks'])) ?> clicks</span>
                            </div>
                            <a href="<?= url('/go/' . $link['id']) ?>" target="_blank" rel="noopener" class="btn-primary-gradient inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium text-white">
                                <span>Visit Now</span>
                                <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>

                <?php if (!$links): ?>
                    <div class="rounded-2xl border border-[#292D45] bg-[#14182B] p-10 text-center">
                        <span class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-[#1B2038] text-[#A1A1B5]">
                            <i data-lucide="search-x" class="h-6 w-6"></i>
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-[#F8FAFC]">No links found</h3>
                        <p class="mt-1 text-sm text-[#A1A1B5]">Try adjusting your search or browse another category.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
<?php else: ?>
    <!-- PUBLIC HOMEPAGE (/) -->
    <main>
        <!-- Hero Section -->
        <section class="ambient-hero relative overflow-hidden border-b border-[#292D45]/70">
            <div class="mx-auto max-w-6xl px-4 pb-14 pt-14 text-center sm:px-6 sm:pb-18 sm:pt-20">
                <div class="mx-auto inline-flex items-center gap-2 rounded-full border border-[#8B5CF6]/35 bg-[#14182B]/90 px-4 py-1.5 text-xs font-medium text-[#E9D5FF] shadow-lg shadow-[#8B5CF6]/10 sm:text-sm">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5 text-[#A855F7]"></i>
                    <span>Your All-in-One Link Directory</span>
                </div>

                <h1 class="mx-auto mt-6 max-w-3xl text-4xl font-bold tracking-tight text-[#F8FAFC] sm:text-5xl lg:text-6xl lg:leading-[1.12]">
                    Discover &amp; Access Useful Links in <span class="text-accent-gradient">One Place</span>
                </h1>

                <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-[#A1A1B5] sm:text-lg">
                    A clean and organized collection of important links, tools, resources, and more — all in one landing page.
                </p>

                <!-- Search Form -->
                <form class="mx-auto mt-8 flex max-w-2xl flex-col gap-3 rounded-2xl border border-[#292D45] bg-[#0D1020]/90 p-2 shadow-2xl shadow-black/40 sm:flex-row sm:items-center" method="get" action="<?= url('/') ?>">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#A1A1B5]"></i>
                        <input name="q" value="<?= e($search) ?>" class="w-full bg-transparent py-3 pl-12 pr-4 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none sm:text-base" placeholder="Search links, tools, resources...">
                    </div>
                    <button type="submit" class="btn-primary-gradient inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold text-white">
                        <span>Search</span>
                    </button>
                </form>

                <?php if (($supportChannel['enabled'] ?? false) && filter_var($supportChannel['url'] ?? '', FILTER_VALIDATE_URL)): ?>
                    <div class="mt-6 flex justify-center">
                        <?php $class = 'inline-flex'; include dirname(__DIR__) . '/partials/support-channel.php'; ?>
                    </div>
                <?php endif; ?>

                <!-- Category Cards -->
                <div id="categories" class="mt-12 grid grid-cols-2 gap-3.5 sm:grid-cols-3 lg:grid-cols-5">
                    <?php foreach ($categories as $index => $category): ?>
                        <?php
                            $catIcon = $categoryIconMap[(int)$category['id']] ?? 'globe';
                            $catTone = $categoryTones[$index % count($categoryTones)];
                            $linkCount = (int)($category['link_count'] ?? 0);
                        ?>
                        <a href="<?= url('/category/' . $category['slug']) ?>" class="ambient-card-glow group flex flex-col items-center rounded-2xl border border-[#292D45] bg-[#14182B]/85 p-5 text-center transition duration-200 hover:-translate-y-1 hover:bg-[#1B2038]/85">
                            <span class="grid h-12 w-12 place-items-center rounded-xl ring-1 transition group-hover:scale-105 <?= e($catTone) ?>">
                                <i data-lucide="<?= e($catIcon) ?>" class="h-5 w-5"></i>
                            </span>
                            <h2 class="mt-3.5 text-sm font-semibold text-[#F8FAFC]"><?= e($category['name']) ?></h2>
                            <span class="mt-1 inline-flex items-center gap-1 text-xs text-[#A1A1B5]">
                                <?= $linkCount ?> <?= $linkCount === 1 ? 'Link' : 'Links' ?>
                                <i data-lucide="chevron-right" class="h-3 w-3 transition group-hover:translate-x-0.5"></i>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php if ($search !== ''): ?>
            <!-- Search Results -->
            <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-[#F8FAFC]">Search Results</h2>
                        <p class="mt-1 text-sm text-[#A1A1B5]">Showing <?= count($links) ?> result(s) for "<?= e($search) ?>"</p>
                    </div>
                    <a href="<?= url('/') ?>" class="inline-flex items-center gap-2 rounded-xl border border-[#292D45] bg-[#14182B] px-4 py-2 text-sm text-[#A1A1B5] transition hover:border-[#8B5CF6]/50 hover:text-white">
                        <i data-lucide="x" class="h-4 w-4"></i>Clear search
                    </a>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($links as $link): ?>
                        <article class="ambient-card-glow group flex flex-col justify-between rounded-2xl border border-[#292D45] bg-[#14182B] p-5 transition duration-200 hover:-translate-y-1 hover:bg-[#1B2038]/80">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <span class="grid h-11 w-11 place-items-center rounded-xl border border-[#292D45] bg-[#0D1020] text-[#C4B5FD]">
                                        <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-5 w-5"></i>
                                    </span>
                                    <?php if ($link['is_featured']): ?>
                                        <span class="rounded-full bg-[#8B5CF6]/15 px-2.5 py-1 text-xs font-medium text-[#C4B5FD] ring-1 ring-[#8B5CF6]/30">Featured</span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="mt-4 text-base font-semibold text-[#F8FAFC]"><?= e($link['title']) ?></h3>
                                <p class="mt-1 truncate text-xs text-[#A1A1B5]"><?= e(url_host($link['url'])) ?> · <?= e($link['category_name'] ?? 'Uncategorized') ?></p>
                            </div>
                            <div class="mt-5 flex items-center justify-between border-t border-[#292D45]/70 pt-4">
                                <span class="text-xs text-[#A1A1B5]"><?= e(format_clicks((int)$link['clicks'])) ?> clicks</span>
                                <a href="<?= url('/go/' . $link['id']) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm font-medium text-[#C4B5FD] transition hover:text-white">
                                    Visit Now <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <?php if (!$links): ?>
                        <div class="rounded-2xl border border-[#292D45] bg-[#14182B] p-10 text-center sm:col-span-2 lg:col-span-3">
                            <p class="text-base font-semibold text-[#F8FAFC]">No matching links found</p>
                            <p class="mt-1 text-sm text-[#A1A1B5]">Try another keyword or explore our categories above.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php else: ?>
            <!-- Featured Links -->
            <?php if ($featuredLinks): ?>
                <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-[#F8FAFC] sm:text-2xl">Featured Links</h2>
                            <p class="mt-1 text-sm text-[#A1A1B5]">Hand-picked tools and essential resources.</p>
                        </div>
                        <span class="hidden items-center gap-1.5 rounded-full border border-[#8B5CF6]/30 bg-[#8B5CF6]/10 px-3 py-1 text-xs font-medium text-[#C4B5FD] sm:inline-flex">
                            <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>Curated
                        </span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($featuredLinks as $link): ?>
                            <article class="ambient-card-glow group flex flex-col justify-between rounded-2xl border border-[#292D45] bg-[#14182B] p-5 transition duration-200 hover:-translate-y-1 hover:bg-[#1B2038]/80">
                                <div>
                                    <div class="flex items-start justify-between gap-3">
                                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-[#8B5CF6]/20 to-[#A855F7]/10 text-[#C4B5FD] ring-1 ring-[#8B5CF6]/30">
                                            <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-5 w-5"></i>
                                        </span>
                                        <span class="rounded-full bg-[#8B5CF6]/15 px-2.5 py-1 text-xs font-medium text-[#C4B5FD] ring-1 ring-[#8B5CF6]/30">Featured</span>
                                    </div>
                                    <h3 class="mt-4 text-base font-semibold text-[#F8FAFC]"><?= e($link['title']) ?></h3>
                                    <p class="mt-1 truncate text-xs text-[#A1A1B5]"><?= e(url_host($link['url'])) ?> · <?= e($link['category_name'] ?? 'Uncategorized') ?></p>
                                </div>
                                <div class="mt-5 flex items-center justify-between border-t border-[#292D45]/70 pt-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs text-[#A1A1B5]">
                                        <i data-lucide="bar-chart-2" class="h-3.5 w-3.5 text-[#8B5CF6]"></i>
                                        <?= e(format_clicks((int)$link['clicks'])) ?> clicks
                                    </span>
                                    <a href="<?= url('/go/' . $link['id']) ?>" target="_blank" rel="noopener" class="btn-primary-gradient inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-semibold text-white">
                                        Visit Now <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Popular Links -->
            <section class="mx-auto max-w-6xl px-4 pb-14 pt-4 sm:px-6">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-[#F8FAFC] sm:text-2xl">Popular Links</h2>
                        <p class="mt-1 text-sm text-[#A1A1B5]">Most visited links across the directory.</p>
                    </div>
                </div>

                <?php if ($popularLinks): ?>
                    <div class="grid gap-3.5 md:grid-cols-2">
                        <?php foreach ($popularLinks as $link): ?>
                            <article class="ambient-card-glow group flex items-center justify-between gap-4 rounded-2xl border border-[#292D45] bg-[#14182B]/90 p-4 transition duration-200 hover:-translate-y-0.5 hover:bg-[#1B2038]/80">
                                <div class="flex min-w-0 items-center gap-3.5">
                                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-[#292D45] bg-[#0D1020] text-[#C4B5FD]">
                                        <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-5 w-5"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-semibold text-[#F8FAFC] sm:text-base"><?= e($link['title']) ?></h3>
                                        <p class="mt-0.5 truncate text-xs text-[#A1A1B5]">
                                            <?= e($link['category_name'] ?? 'Uncategorized') ?> · <?= e(format_clicks((int)$link['clicks'])) ?> clicks
                                        </p>
                                    </div>
                                </div>
                                <a href="<?= url('/go/' . $link['id']) ?>" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-[#292D45] bg-[#0D1020] px-3.5 py-2 text-xs font-semibold text-[#F8FAFC] transition hover:border-[#8B5CF6] hover:bg-[#8B5CF6]/15">
                                    <span>Visit</span>
                                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="rounded-2xl border border-[#292D45] bg-[#14182B] p-10 text-center">
                        <p class="text-base font-semibold text-[#F8FAFC]">No links published yet</p>
                        <p class="mt-1 text-sm text-[#A1A1B5]">Add links from the admin dashboard to display them here.</p>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <!-- About & Contact -->
        <section id="about" class="border-t border-[#292D45]/70 bg-[#0D1020]/60">
            <div class="mx-auto grid max-w-6xl gap-6 px-4 py-12 sm:px-6 md:grid-cols-2">
                <div class="rounded-2xl border border-[#292D45] bg-[#14182B]/80 p-6">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#8B5CF6]/15 text-[#C4B5FD] ring-1 ring-[#8B5CF6]/30">
                            <i data-lucide="compass" class="h-5 w-5"></i>
                        </span>
                        <h2 class="text-lg font-semibold text-[#F8FAFC]">About <?= e(config('app.name')) ?></h2>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-[#A1A1B5]">
                        <?= e(config('app.name')) ?> organizes essential tools, developer resources, and frequently used destinations in one fast, verified directory with safe outbound redirect previews.
                    </p>
                </div>

                <div id="contact" class="rounded-2xl border border-[#292D45] bg-[#14182B]/80 p-6">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#A855F7]/15 text-[#E9D5FF] ring-1 ring-[#A855F7]/30">
                            <i data-lucide="life-buoy" class="h-5 w-5"></i>
                        </span>
                        <h2 class="text-lg font-semibold text-[#F8FAFC]">Support &amp; Contact</h2>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-[#A1A1B5]">
                        Need help or want to suggest a resource? Reach out through our official support channel or manage directory links from the admin panel.
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <?php $class = 'inline-flex'; include dirname(__DIR__) . '/partials/support-channel.php'; ?>
                        <a href="<?= url('/login') ?>" class="inline-flex items-center gap-2 rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-2.5 text-sm font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">
                            <i data-lucide="shield" class="h-4 w-4 text-[#8B5CF6]"></i>Admin Portal
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php endif; ?>

<footer class="border-t border-[#292D45] bg-[#080914]">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-6 text-xs text-[#A1A1B5] sm:flex-row sm:px-6">
        <div class="flex items-center gap-2.5">
            <span class="grid h-7 w-7 place-items-center rounded-lg bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-xs font-bold text-white">M</span>
            <span class="font-medium text-[#F8FAFC]"><?= e(config('app.name')) ?></span>
            <span>· Curated Link Directory</span>
        </div>
        <div class="flex items-center gap-5">
            <a href="<?= url('/') ?>" class="transition hover:text-[#F8FAFC]">Home</a>
            <a href="<?= url('/#categories') ?>" class="transition hover:text-[#F8FAFC]">Categories</a>
            <a href="<?= url('/login') ?>" class="transition hover:text-[#F8FAFC]">Admin</a>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('mobileNavToggle');
    const panel = document.getElementById('mobileNavPanel');
    if (!toggle || !panel) return;

    toggle.addEventListener('click', () => {
        const isHidden = panel.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
    });
});
</script>
