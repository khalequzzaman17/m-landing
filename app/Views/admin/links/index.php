<?php $search = $search ?? ''; ?>
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">Links</h1>
        <p class="mt-1 text-sm text-[#A1A1B5]"><?= (int)$pagination['total'] ?> total links in directory</p>
    </div>
    <a href="<?= url('/admin/links/create') ?>" class="btn-primary-gradient inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white">
        <i data-lucide="plus" class="h-4 w-4"></i>Add Link
    </a>
</div>

<!-- Search Bar -->
<form method="get" action="<?= url('/admin/links') ?>" class="mb-5 flex flex-col gap-3 sm:flex-row">
    <div class="relative flex-1">
        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#A1A1B5]"></i>
        <input name="q" value="<?= e($search) ?>" placeholder="Search by title or URL..." class="w-full rounded-xl border border-[#292D45] bg-[#14182B] py-2.5 pl-10 pr-4 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
    </div>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#292D45] bg-[#1B2038] px-4 py-2.5 text-sm font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">
        <i data-lucide="filter" class="h-4 w-4"></i>Filter
    </button>
    <?php if ($search !== ''): ?>
        <a href="<?= url('/admin/links') ?>" class="inline-flex items-center justify-center rounded-xl border border-[#292D45] bg-[#14182B] px-4 py-2.5 text-sm text-[#A1A1B5] transition hover:text-white">Reset</a>
    <?php endif; ?>
</form>

<!-- Links Table -->
<div class="overflow-hidden rounded-2xl border border-[#292D45] bg-[#14182B]">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[#292D45] text-sm">
            <thead class="bg-[#0D1020] text-left text-xs font-semibold uppercase tracking-wider text-[#A1A1B5]">
                <tr>
                    <th class="px-5 py-3.5">Link</th>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Clicks</th>
                    <th class="px-5 py-3.5">Status &amp; Flags</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#292D45]/70">
                <?php foreach ($pagination['items'] as $link): ?>
                    <tr class="transition hover:bg-[#1B2038]/50">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-[#292D45] bg-[#0D1020] text-[#C4B5FD]">
                                    <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-4 w-4"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="font-medium text-[#F8FAFC]"><?= e($link['title']) ?></div>
                                    <div class="max-w-xs truncate text-xs text-[#A1A1B5]"><?= e($link['url']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full border border-[#292D45] bg-[#0D1020] px-2.5 py-1 text-xs font-medium text-[#A1A1B5]">
                                <?= e($link['category_name'] ?? 'Uncategorized') ?>
                            </span>
                        </td>
                        <td class="px-5 py-4 font-medium text-[#F8FAFC]"><?= number_format((int)$link['clicks']) ?></td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap gap-2">
                                <form method="post" action="<?= url('/admin/links/' . $link['id'] . '/toggle-status') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="rounded-full px-3 py-1 text-xs font-medium transition <?= $link['status'] ? 'bg-emerald-500/15 text-emerald-300 ring-1 ring-emerald-500/30 hover:bg-emerald-500/25' : 'bg-[#0D1020] text-[#A1A1B5] ring-1 ring-[#292D45] hover:text-white' ?>">
                                        <?= $link['status'] ? 'Active' : 'Inactive' ?>
                                    </button>
                                </form>
                                <form method="post" action="<?= url('/admin/links/' . $link['id'] . '/toggle-featured') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="rounded-full px-3 py-1 text-xs font-medium transition <?= $link['is_featured'] ? 'bg-[#8B5CF6]/20 text-[#C4B5FD] ring-1 ring-[#8B5CF6]/40 hover:bg-[#8B5CF6]/30' : 'bg-[#0D1020] text-[#A1A1B5] ring-1 ring-[#292D45] hover:text-white' ?>">
                                        Featured
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#292D45] bg-[#0D1020] text-[#A1A1B5] transition hover:border-[#8B5CF6]/50 hover:text-white" href="<?= url('/admin/links/' . $link['id'] . '/edit') ?>" title="Edit">
                                    <i data-lucide="pencil" class="h-4 w-4"></i>
                                </a>
                                <form method="post" action="<?= url('/admin/links/' . $link['id'] . '/delete') ?>" data-confirm="Delete &quot;<?= e($link['title']) ?>&quot;? This action cannot be undone.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-red-500/30 bg-red-500/10 text-red-300 transition hover:bg-red-500/20" title="Delete">
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$pagination['items']): ?>
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center">
                            <p class="text-sm font-semibold text-[#F8FAFC]">No links found</p>
                            <p class="mt-1 text-xs text-[#A1A1B5]">Create a new link or adjust your search filter.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<?php $querySuffix = $search !== '' ? '&q=' . urlencode($search) : ''; ?>
<div class="mt-5 flex items-center justify-between text-sm text-[#A1A1B5]">
    <span>Page <?= (int)$pagination['page'] ?> of <?= (int)$pagination['pages'] ?></span>
    <div class="flex gap-2">
        <?php if ($pagination['page'] > 1): ?>
            <a class="rounded-xl border border-[#292D45] bg-[#14182B] px-3.5 py-2 text-xs font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50" href="<?= url('/admin/links?page=' . ($pagination['page'] - 1) . $querySuffix) ?>">Previous</a>
        <?php endif; ?>
        <?php if ($pagination['page'] < $pagination['pages']): ?>
            <a class="rounded-xl border border-[#292D45] bg-[#14182B] px-3.5 py-2 text-xs font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50" href="<?= url('/admin/links?page=' . ($pagination['page'] + 1) . $querySuffix) ?>">Next</a>
        <?php endif; ?>
    </div>
</div>
