<?php
$templateMeta = [
    'modern' => [
        'desc' => 'Full dark-mode SaaS directory with hero search, category cards, and featured links.',
        'icon' => 'layout-template',
    ],
    'classic' => [
        'desc' => 'Centered compact panel layout for quick single-column link lists.',
        'icon' => 'align-center',
    ],
    'bento' => [
        'desc' => 'Asymmetric bento grid with stats tile, category chips, and spotlight cards.',
        'icon' => 'layout-grid',
    ],
    'minimal' => [
        'desc' => 'Clean link-in-bio stream with centered profile header and full-width link rows.',
        'icon' => 'list',
    ],
];
?>
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC] sm:text-3xl">Settings</h1>
    <p class="mt-1 text-sm text-[#A1A1B5]">Manage site title, URL, public template, and support channel configuration.</p>
</div>

<form method="post" action="<?= url('/admin/settings') ?>" class="w-full rounded-2xl border border-[#292D45] bg-[#15182B] p-6">
    <?= csrf_field() ?>

    <!-- General Site Settings -->
    <div class="mb-8 border-b border-[#292D45] pb-6">
        <h2 class="text-base font-semibold text-[#F8FAFC]">General Site Settings</h2>
        <p class="mt-1 text-xs text-[#A1A1B5]">Override the site title and canonical URL from the database without editing .env.</p>

        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                <span>Site Title</span>
                <input name="site_title" value="<?= e($siteTitle ?? config('app.name', 'M Landing')) ?>" required maxlength="120" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            </label>

            <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                <span>Site URL</span>
                <input name="site_url" type="url" value="<?= e($siteUrl ?? config('app.url', '')) ?>" required maxlength="255" placeholder="https://example.com" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            </label>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-base font-semibold text-[#F8FAFC]">Public Templates</h2>
        <span class="text-xs text-[#A1A1B5]">Click Preview to inspect any template live in a new tab</span>
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-2">
        <?php foreach ($templates as $key => $label): ?>
            <?php
                $meta = $templateMeta[$key] ?? ['desc' => '', 'icon' => 'layout'];
                $isActive = $activeTemplate === $key;
            ?>
            <div class="group relative flex flex-col justify-between rounded-2xl border p-4 transition <?= $isActive ? 'border-[#8B5CF6] bg-[#1B2038]/80 ring-1 ring-[#8B5CF6]/40' : 'border-[#292D45] bg-[#0D1020] hover:border-[#8B5CF6]/50' ?>">
                <label class="flex cursor-pointer items-start gap-3.5">
                    <input type="radio" name="site_template" value="<?= e($key) ?>" class="mt-1 h-4 w-4 accent-[#8B5CF6]" <?= $isActive ? 'checked' : '' ?>>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-semibold text-[#F8FAFC]"><?= e($label) ?></span>
                            <?php if ($isActive): ?>
                                <span class="rounded-full bg-[#8B5CF6]/20 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#C4B5FD]">Active</span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-1 text-xs leading-relaxed text-[#A1A1B5]"><?= e($meta['desc']) ?></p>

                        <!-- Mini Visual Wireframe -->
                        <div class="mt-3 rounded-xl border border-[#292D45] bg-[#080914] p-2.5">
                            <?php if ($key === 'modern'): ?>
                                <div class="space-y-1.5">
                                    <div class="mx-auto h-2.5 w-20 rounded bg-[#8B5CF6]/40"></div>
                                    <div class="mx-auto h-2 w-28 rounded bg-[#292D45]"></div>
                                    <div class="grid grid-cols-4 gap-1.5 pt-1">
                                        <div class="h-5 rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                        <div class="h-5 rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                        <div class="h-5 rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                        <div class="h-5 rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                    </div>
                                </div>
                            <?php elseif ($key === 'classic'): ?>
                                <div class="mx-auto max-w-[140px] space-y-1.5 rounded-lg border border-[#292D45] bg-[#14182B] p-2">
                                    <div class="mx-auto h-3 w-3 rounded bg-[#8B5CF6]/60"></div>
                                    <div class="h-2 w-full rounded bg-[#292D45]"></div>
                                    <div class="h-2 w-full rounded bg-[#292D45]"></div>
                                </div>
                            <?php elseif ($key === 'bento'): ?>
                                <div class="grid grid-cols-3 gap-1.5">
                                    <div class="col-span-2 h-6 rounded bg-[#14182B] ring-1 ring-[#8B5CF6]/40"></div>
                                    <div class="h-6 rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                    <div class="h-4 rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                    <div class="h-4 rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                    <div class="h-4 rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                </div>
                            <?php else: ?>
                                <div class="mx-auto max-w-[160px] space-y-1.5">
                                    <div class="mx-auto h-3.5 w-3.5 rounded-full bg-[#8B5CF6]/60"></div>
                                    <div class="h-2.5 w-full rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                    <div class="h-2.5 w-full rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                    <div class="h-2.5 w-full rounded bg-[#14182B] ring-1 ring-[#292D45]"></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </label>

                <div class="mt-3 flex items-center justify-end border-t border-[#292D45]/70 pt-3">
                    <a href="<?= url('/?preview=' . urlencode($key)) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-[#292D45] bg-[#14182B] px-3 py-1.5 text-xs font-medium text-[#C4B5FD] transition hover:border-[#8B5CF6] hover:text-white">
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                        <span>Preview</span>
                        <i data-lucide="arrow-up-right" class="h-3 w-3"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-8 border-t border-[#292D45] pt-6">
        <h2 class="text-base font-semibold text-[#F8FAFC]">Support Channel</h2>
        <p class="mt-1 text-xs text-[#A1A1B5]">Show a support/channel button on the public landing page.</p>

        <div class="mt-4 grid gap-5">
            <label class="inline-flex cursor-pointer items-center gap-3 text-sm font-medium text-[#F8FAFC]">
                <input type="checkbox" name="support_channel_enabled" value="1" class="h-4 w-4 rounded accent-[#8B5CF6]" <?= $supportChannelEnabled === '1' ? 'checked' : '' ?>>
                <span>Show support channel button</span>
            </label>

            <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                <span>Button label</span>
                <input name="support_channel_label" value="<?= e($supportChannelLabel) ?>" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            </label>

            <label class="grid gap-2 text-sm font-medium text-[#F8FAFC]">
                <span>Channel URL</span>
                <input name="support_channel_url" value="<?= e($supportChannelUrl) ?>" placeholder="https://t.me/yourchannel" class="rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-sm text-[#F8FAFC] placeholder-[#6B7280] outline-none transition focus:border-[#8B5CF6] focus:ring-2 focus:ring-[#8B5CF6]/25">
            </label>

            <div class="rounded-xl border border-[#292D45] bg-[#0D1020] p-4">
                <p class="mb-3 text-xs font-medium text-[#A1A1B5]">Live Preview</p>
                <?php
                    $supportChannel = [
                        'enabled' => true,
                        'label' => $supportChannelLabel ?: 'Telegram Channel',
                        'url' => $supportChannelUrl ?: 'https://t.me/example',
                    ];
                    $class = 'inline-flex';
                    include dirname(__DIR__, 2) . '/partials/support-channel.php';
                ?>
            </div>
        </div>
    </div>

    <button type="submit" class="btn-primary-gradient mt-6 inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white">
        <i data-lucide="save" class="h-4 w-4"></i>Save Settings
    </button>
</form>
