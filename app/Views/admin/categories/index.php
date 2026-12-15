<?php
$usedCategoryIcons = [];
?>
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC] sm:text-3xl">Categories</h1>
        <p class="mt-1 text-sm text-[#A1A1B5]">Sort and organize public directory categories and view link counts.</p>
    </div>
    <a href="<?= url('/admin/categories/create') ?>" class="btn-primary-gradient inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white">
        <i data-lucide="plus" class="h-4 w-4"></i>Add Category
    </a>
</div>

<div class="overflow-hidden rounded-2xl border border-[#292D45] bg-[#15182B]">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[#292D45] text-sm">
            <thead class="bg-[#0D1020] text-left text-xs font-semibold uppercase tracking-wider text-[#A1A1B5]">
                <tr>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Slug</th>
                    <th class="px-5 py-3.5">Links</th>
                    <th class="px-5 py-3.5">Sort Order</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#292D45]/70">
                <?php foreach ($categories as $category): ?>
                    <?php
                        $catIcon = category_icon($category['name'], $category['slug'] ?? '', $usedCategoryIcons);
                        $linkCount = (int)($category['link_count'] ?? 0);
                    ?>
                    <tr class="transition hover:bg-[#1B2038]/50">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-[#292D45] bg-[#0D1020] text-[#C4B5FD]">
                                    <i data-lucide="<?= e($catIcon) ?>" class="h-4 w-4"></i>
                                </span>
                                <span class="font-medium text-[#F8FAFC]"><?= e($category['name']) ?></span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="rounded-lg border border-[#292D45] bg-[#0D1020] px-2.5 py-1 text-xs text-[#C4B5FD]"><?= e($category['slug']) ?></span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full bg-[#8B5CF6]/15 px-2.5 py-0.5 text-xs font-medium text-[#C4B5FD]">
                                <?= $linkCount ?> <?= $linkCount === 1 ? 'link' : 'links' ?>
                            </span>
                        </td>
                        <td class="px-5 py-4 text-[#A1A1B5]"><?= (int)$category['sort_order'] ?></td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#292D45] bg-[#0D1020] text-[#A1A1B5] transition hover:border-[#8B5CF6]/50 hover:text-white" href="<?= url('/admin/categories/' . $category['id'] . '/edit') ?>" title="Edit">
                                    <i data-lucide="pencil" class="h-4 w-4"></i>
                                </a>
                                <form method="post" action="<?= url('/admin/categories/' . $category['id'] . '/delete') ?>" data-confirm="Delete category &quot;<?= e($category['name']) ?>&quot;? Existing links will become uncategorized.">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-red-500/30 bg-red-500/10 text-red-300 transition hover:bg-red-500/20" title="Delete">
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$categories): ?>
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center">
                            <p class="text-sm font-semibold text-[#F8FAFC]">No categories yet</p>
                            <p class="mt-1 text-xs text-[#A1A1B5]">Add your first category to group links.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
