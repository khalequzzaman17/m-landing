<?php $isEdit = (bool)$link; ?>
<div class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]"><?= $isEdit ? 'Edit Link' : 'Add Link' ?></h1>
        <p class="mt-1 text-sm text-[#A1A1B5]">Configure destination URL, category, icon, and visibility.</p>
    </div>
    <a href="<?= url('/admin/links') ?>" class="inline-flex items-center gap-2 rounded-xl border border-[#292D45] bg-[#14182B] px-3.5 py-2 text-xs font-medium text-[#A1A1B5] transition hover:text-white">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>Back
    </a>
</div>

<form method="post" action="<?= $isEdit ? url('/admin/links/' . $link['id'] . '/update') : url('/admin/links') ?>" class="w-full rounded-2xl border border-[#292D45] bg-[#14182B] p-6">
    <?= csrf_field() ?>
    <div class="grid gap-5">
        <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
            <span>Title</span>
            <input name="title" value="<?= e(old('title', $link['title'] ?? '')) ?>" placeholder="e.g. GitHub" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            <?php if (isset($errors['title'])): ?><span class="text-xs text-red-300"><?= e($errors['title']) ?></span><?php endif; ?>
        </label>

        <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
            <span>Destination URL</span>
            <input name="url" value="<?= e(old('url', $link['url'] ?? '')) ?>" placeholder="https://example.com" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            <?php if (isset($errors['url'])): ?><span class="text-xs text-red-300"><?= e($errors['url']) ?></span><?php endif; ?>
        </label>

        <div class="grid gap-5 sm:grid-cols-2">
            <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                <span>Category</span>
                <select name="category_id" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
                    <option value="">Uncategorized</option>
                    <?php foreach ($categories as $category): ?>
                        <?php $selected = old('category_id', $link['category_id'] ?? '') == $category['id']; ?>
                        <option value="<?= (int)$category['id'] ?>" <?= $selected ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                <span>Lucide icon name</span>
                <input name="icon" value="<?= e(old('icon', $link['icon'] ?? 'link')) ?>" placeholder="link, github, figma..." class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            </label>
        </div>

        <div class="flex flex-wrap gap-5 rounded-xl border border-[#292D45] bg-[#0D1020] p-4">
            <input type="hidden" name="status" value="0">
            <input type="hidden" name="is_featured" value="0">
            <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-[#F8FAFC]">
                <input type="checkbox" name="status" value="1" class="h-4 w-4 rounded accent-[#8B5CF6]" <?= old('status', $link['status'] ?? 1) ? 'checked' : '' ?>>
                <span>Active (visible publicly)</span>
            </label>
            <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-[#F8FAFC]">
                <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded accent-[#8B5CF6]" <?= old('is_featured', $link['is_featured'] ?? 0) ? 'checked' : '' ?>>
                <span>Featured</span>
            </label>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="btn-primary-gradient inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white">
                <i data-lucide="save" class="h-4 w-4"></i>Save Link
            </button>
            <a href="<?= url('/admin/links') ?>" class="rounded-xl border border-[#292D45] bg-[#1B2038] px-5 py-2.5 text-sm font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">Cancel</a>
        </div>
    </div>
</form>
