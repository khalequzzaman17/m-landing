<?php if (($supportChannel['enabled'] ?? false) && filter_var($supportChannel['url'] ?? '', FILTER_VALIDATE_URL)): ?>
    <a href="<?= e($supportChannel['url']) ?>" target="_blank" rel="noopener noreferrer" class="<?= e($class ?? '') ?>">
        <span class="inline-flex items-center justify-center gap-2.5 rounded-xl border border-[#8B5CF6]/40 bg-[#14182B] px-5 py-2.5 text-sm font-medium text-[#F8FAFC] shadow-lg shadow-[#8B5CF6]/10 transition hover:border-[#A855F7] hover:bg-[#1B2038]">
            <span class="grid h-7 w-7 place-items-center rounded-lg bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-white">
                <i data-lucide="send" class="h-3.5 w-3.5"></i>
            </span>
            <span><?= e($supportChannel['label'] ?? 'Telegram Channel') ?></span>
            <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#A1A1B5]"></i>
        </span>
    </a>
<?php endif; ?>
