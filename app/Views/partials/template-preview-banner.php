<?php if (!empty($previewTemplate)): ?>
    <div class="border-b border-[#8B5CF6]/40 bg-[#14182B] px-4 py-2.5 text-xs text-[#E9D5FF]">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <i data-lucide="eye" class="h-4 w-4 text-[#A855F7]"></i>
                <span>Previewing <strong><?= e(\App\Models\Setting::TEMPLATES[$previewTemplate] ?? $previewTemplate) ?></strong> template (visible only to admins).</span>
            </div>
            <a href="<?= url('/admin/settings') ?>" class="inline-flex items-center gap-1.5 rounded-lg border border-[#8B5CF6]/40 bg-[#1B2038] px-3 py-1 font-medium text-white transition hover:border-[#A855F7]">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>Back to Settings
            </a>
        </div>
    </div>
<?php endif; ?>
