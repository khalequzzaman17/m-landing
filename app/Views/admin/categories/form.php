<?php $isEdit = (bool)$category; ?>
<div class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]"><?= $isEdit ? 'Edit Category' : 'Add Category' ?></h1>
        <p class="mt-1 text-sm text-[#A1A1B5]">Use sort order to control public directory ordering.</p>
    </div>
    <a href="<?= url('/admin/categories') ?>" class="inline-flex items-center gap-2 rounded-xl border border-[#292D45] bg-[#14182B] px-3.5 py-2 text-xs font-medium text-[#A1A1B5] transition hover:text-white">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>Back
    </a>
</div>

<form method="post" action="<?= $isEdit ? url('/admin/categories/' . $category['id'] . '/update') : url('/admin/categories') ?>" class="w-full rounded-2xl border border-[#292D45] bg-[#14182B] p-6">
    <?= csrf_field() ?>
    <div class="grid gap-5">
        <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
            <span>Name</span>
            <input name="name" value="<?= e(old('name', $category['name'] ?? '')) ?>" placeholder="e.g. Developer Tools" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            <?php if (isset($errors['name'])): ?><span class="text-xs text-red-300"><?= e($errors['name']) ?></span><?php endif; ?>
        </label>

        <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
            <span>Slug</span>
            <input name="slug" value="<?= e(old('slug', $category['slug'] ?? '')) ?>" placeholder="generated-from-name" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            <?php if (isset($errors['slug'])): ?><span class="text-xs text-red-300"><?= e($errors['slug']) ?></span><?php endif; ?>
        </label>

        <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
            <span>Sort order</span>
            <input name="sort_order" type="number" value="<?= e(old('sort_order', $category['sort_order'] ?? 0)) ?>" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
        </label>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="btn-primary-gradient inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white">
                <i data-lucide="save" class="h-4 w-4"></i>Save Category
            </button>
            <a href="<?= url('/admin/categories') ?>" class="rounded-xl border border-[#292D45] bg-[#1B2038] px-5 py-2.5 text-sm font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">Cancel</a>
        </div>
    </div>
</form>
