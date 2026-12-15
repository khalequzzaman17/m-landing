<?php
$days = (int)($days ?? 14);
$recentLinks = $recentLinks ?? [];
?>
<div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC] sm:text-3xl">Dashboard</h1>
        <p class="mt-1 text-sm text-[#A1A1B5]">Overview of your landing page performance and activity.</p>
    </div>
    <form method="get" action="<?= url('/admin') ?>" class="inline-flex w-fit items-center gap-2 rounded-xl border border-[#292D45] bg-[#15182B] px-3.5 py-2 text-xs font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">
        <i data-lucide="calendar" class="h-4 w-4 text-[#8B5CF6]"></i>
        <select name="days" id="daysSelect" aria-label="Select date range" class="cursor-pointer bg-transparent pr-1 text-xs font-medium text-[#F8FAFC] outline-none">
            <?php foreach ([7 => 'Last 7 Days', 14 => 'Last 14 Days', 30 => 'Last 30 Days', 90 => 'Last 90 Days'] as $value => $label): ?>
                <option value="<?= $value ?>" class="bg-[#15182B] text-[#F8FAFC]" <?= $days === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<!-- 4 Stat Cards -->
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php
    $statCards = [
        ['Total Visits', (int)$totalVisits, 'eye', 'bg-violet-500/15 text-violet-300 ring-violet-500/35', 'rgba(139, 92, 246, 0.22)'],
        ['Unique Visitors', (int)$totalVisitors, 'users', 'bg-sky-500/15 text-sky-300 ring-sky-500/35', 'rgba(56, 189, 248, 0.20)'],
        ['Total Clicks', (int)$totalClicks, 'mouse-pointer-click', 'bg-purple-500/15 text-purple-300 ring-purple-500/35', 'rgba(168, 85, 247, 0.22)'],
        ['Total Links', (int)$totalLinks, 'link-2', 'bg-indigo-500/15 text-indigo-300 ring-indigo-500/35', 'rgba(99, 102, 241, 0.20)'],
    ];
    ?>
    <?php foreach ($statCards as [$label, $value, $icon, $tone, $waveColor]): ?>
        <div class="relative overflow-hidden rounded-2xl border border-[#292D45] bg-[#15182B] p-5 transition hover:border-[#8B5CF6]/45">
            <div class="relative z-10 flex items-center justify-between">
                <span class="grid h-10 w-10 place-items-center rounded-xl ring-1 <?= e($tone) ?>">
                    <i data-lucide="<?= e($icon) ?>" class="h-5 w-5"></i>
                </span>
                <span class="rounded-full border border-[#292D45] bg-[#0D1020] px-2.5 py-0.5 text-[11px] font-medium text-[#A1A1B5]">Live</span>
            </div>
            <div class="relative z-10 mt-5">
                <p class="text-3xl font-bold tracking-tight text-[#F8FAFC]"><?= number_format($value) ?></p>
                <p class="mt-1 text-xs font-medium text-[#A1A1B5]"><?= e($label) ?></p>
            </div>
            <svg class="pointer-events-none absolute bottom-0 right-0 h-16 w-28 opacity-75" viewBox="0 0 120 64" fill="none" aria-hidden="true">
                <path d="M0 56 C24 44, 42 54, 62 34 C82 14, 98 30, 120 12 L120 64 L0 64 Z" fill="<?= e($waveColor) ?>"/>
            </svg>
        </div>
    <?php endforeach; ?>
</div>

<!-- Middle Analytics Row: Chart + Top Links -->
<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <section class="rounded-2xl border border-[#292D45] bg-[#15182B] p-5 sm:p-6 lg:col-span-2">
        <div class="mb-5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-[#8B5CF6]/15 text-[#C4B5FD]">
                    <i data-lucide="bar-chart-3" class="h-4 w-4"></i>
                </span>
                <div>
                    <h2 class="text-base font-semibold text-[#F8FAFC]">Visits Overview</h2>
                    <p class="text-xs text-[#A1A1B5]">Daily visits and unique visitors over the last <?= $days ?> days.</p>
                </div>
            </div>
        </div>
        <div class="h-72">
            <canvas id="visitorChart"></canvas>
        </div>
    </section>

    <section class="rounded-2xl border border-[#292D45] bg-[#15182B] p-5 sm:p-6">
        <div class="mb-5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-[#A855F7]/15 text-[#E9D5FF]">
                    <i data-lucide="flame" class="h-4 w-4"></i>
                </span>
                <h2 class="text-base font-semibold text-[#F8FAFC]">Top Links</h2>
            </div>
            <a href="<?= url('/admin/links') ?>" class="inline-flex items-center gap-1 text-xs font-medium text-[#C4B5FD] transition hover:text-white">
                View All <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </div>

        <div class="space-y-3">
            <?php foreach ($topLinks as $link): ?>
                <div class="flex items-center justify-between gap-3 rounded-xl border border-[#292D45]/70 bg-[#0D1020]/80 p-3 transition hover:border-[#8B5CF6]/40">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#15182B] text-[#C4B5FD] ring-1 ring-[#292D45]">
                            <i data-lucide="<?= e(lucide_icon($link['icon'] ?? 'link')) ?>" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-[#F8FAFC]"><?= e($link['title']) ?></p>
                            <p class="truncate text-xs text-[#A1A1B5]"><?= e($link['category_name'] ?? 'Uncategorized') ?></p>
                        </div>
                    </div>
                    <span class="shrink-0 text-xs font-semibold text-[#C4B5FD]"><?= e(format_clicks((int)$link['clicks'])) ?> clicks</span>
                </div>
            <?php endforeach; ?>

            <?php if (!$topLinks): ?>
                <div class="rounded-xl border border-[#292D45] bg-[#0D1020] p-6 text-center text-xs text-[#A1A1B5]">
                    No links recorded yet.
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<!-- Bottom Row: Recent Links + Quick Actions -->
<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <section class="overflow-hidden rounded-2xl border border-[#292D45] bg-[#15182B] p-5 sm:p-6 lg:col-span-2">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-[#8B5CF6]/15 text-[#C4B5FD]">
                    <i data-lucide="link-2" class="h-4 w-4"></i>
                </span>
                <h2 class="text-base font-semibold text-[#F8FAFC]">Recent Links</h2>
            </div>
            <a href="<?= url('/admin/links') ?>" class="inline-flex items-center gap-1 text-xs font-medium text-[#C4B5FD] transition hover:text-white">
                View All <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#292D45] text-sm">
                <thead class="text-left text-xs font-semibold uppercase tracking-wider text-[#A1A1B5]">
                    <tr>
                        <th class="py-3 pr-3">#</th>
                        <th class="px-3 py-3">Title</th>
                        <th class="px-3 py-3">Category</th>
                        <th class="px-3 py-3">Clicks</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="py-3 pl-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#292D45]/70">
                    <?php foreach ($recentLinks as $idx => $link): ?>
                        <tr class="transition hover:bg-[#1B2038]/50">
                            <td class="py-3.5 pr-3 text-xs text-[#A1A1B5]"><?= $idx + 1 ?></td>
                            <td class="px-3 py-3.5 font-medium text-[#F8FAFC]"><?= e($link['title']) ?></td>
                            <td class="px-3 py-3.5">
                                <span class="inline-flex rounded-full bg-[#8B5CF6]/15 px-2.5 py-0.5 text-xs font-medium text-[#C4B5FD]">
                                    <?= e($link['category_name'] ?? 'Uncategorized') ?>
                                </span>
                            </td>
                            <td class="px-3 py-3.5 text-[#F8FAFC]"><?= number_format((int)$link['clicks']) ?></td>
                            <td class="px-3 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium <?= $link['status'] ? 'bg-emerald-500/15 text-emerald-300' : 'bg-[#0D1020] text-[#A1A1B5]' ?>">
                                    <?= $link['status'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td class="py-3.5 pl-3">
                                <div class="flex justify-end gap-2">
                                    <a href="<?= url('/admin/links/' . $link['id'] . '/edit') ?>" class="rounded-lg p-1.5 text-[#A1A1B5] transition hover:bg-[#1B2038] hover:text-white" title="Edit">
                                        <i data-lucide="pencil" class="h-4 w-4"></i>
                                    </a>
                                    <form method="post" action="<?= url('/admin/links/' . $link['id'] . '/delete') ?>" data-confirm="Delete &quot;<?= e($link['title']) ?>&quot;?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="rounded-lg p-1.5 text-red-300/80 transition hover:bg-red-500/15 hover:text-red-200" title="Delete">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$recentLinks): ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-[#A1A1B5]">No links created yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-2xl border border-[#292D45] bg-[#15182B] p-5 sm:p-6">
        <div class="mb-4 flex items-center gap-2.5">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-[#8B5CF6]/15 text-[#C4B5FD]">
                <i data-lucide="zap" class="h-4 w-4"></i>
            </span>
            <h2 class="text-base font-semibold text-[#F8FAFC]">Quick Actions</h2>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <a href="<?= url('/admin/links/create') ?>" class="flex items-center justify-center gap-2 rounded-xl border border-[#8B5CF6]/40 bg-[#8B5CF6]/15 px-3 py-4 text-xs font-semibold text-[#F8FAFC] transition hover:border-[#A855F7] hover:bg-[#8B5CF6]/25">
                <i data-lucide="plus" class="h-4 w-4 text-[#C4B5FD]"></i>
                <span>Add Link</span>
            </a>
            <a href="<?= url('/admin/categories/create') ?>" class="flex items-center justify-center gap-2 rounded-xl border border-[#292D45] bg-[#0D1020] px-3 py-4 text-xs font-semibold text-[#F8FAFC] transition hover:border-[#8B5CF6]/50 hover:bg-[#1B2038]">
                <i data-lucide="folder-plus" class="h-4 w-4 text-[#A1A1B5]"></i>
                <span>Add Category</span>
            </a>
            <a href="<?= url('/admin/settings') ?>" class="flex items-center justify-center gap-2 rounded-xl border border-[#292D45] bg-[#0D1020] px-3 py-4 text-xs font-semibold text-[#F8FAFC] transition hover:border-[#8B5CF6]/50 hover:bg-[#1B2038]">
                <i data-lucide="settings" class="h-4 w-4 text-[#A1A1B5]"></i>
                <span>Site Settings</span>
            </a>
            <a href="<?= url('/admin/password#profile') ?>" class="flex items-center justify-center gap-2 rounded-xl border border-[#292D45] bg-[#0D1020] px-3 py-4 text-xs font-semibold text-[#F8FAFC] transition hover:border-[#8B5CF6]/50 hover:bg-[#1B2038]">
                <i data-lucide="user-cog" class="h-4 w-4 text-[#A1A1B5]"></i>
                <span>Edit Profile</span>
            </a>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const daysSelect = document.getElementById('daysSelect');
    if (daysSelect && daysSelect.form) {
        daysSelect.addEventListener('change', () => daysSelect.form.submit());
    }

    const canvas = document.getElementById('visitorChart');
    if (!canvas || typeof Chart === 'undefined') return;

    const ctx = canvas.getContext('2d');
    const visitsGradient = ctx.createLinearGradient(0, 0, 0, 280);
    visitsGradient.addColorStop(0, 'rgba(139, 92, 246, 0.40)');
    visitsGradient.addColorStop(1, 'rgba(139, 92, 246, 0.0)');

    const visitorsGradient = ctx.createLinearGradient(0, 0, 0, 280);
    visitorsGradient.addColorStop(0, 'rgba(168, 85, 247, 0.20)');
    visitorsGradient.addColorStop(1, 'rgba(168, 85, 247, 0.0)');

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: <?= json_safe($visitorStats['labels']) ?>,
            datasets: [
                {
                    label: 'Visits',
                    data: <?= json_safe($visitorStats['visits']) ?>,
                    borderColor: '#8B5CF6',
                    backgroundColor: visitsGradient,
                    borderWidth: 2.5,
                    pointRadius: 2.5,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#C084FC',
                    fill: true,
                    tension: 0.38
                },
                {
                    label: 'Unique Visitors',
                    data: <?= json_safe($visitorStats['visitors']) ?>,
                    borderColor: '#A855F7',
                    backgroundColor: visitorsGradient,
                    borderWidth: 2,
                    pointRadius: 2,
                    pointHoverRadius: 4,
                    pointBackgroundColor: '#A855F7',
                    fill: true,
                    tension: 0.38
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    labels: { color: '#A1A1B5', usePointStyle: true, boxWidth: 8 }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#A1A1B5', maxRotation: 0 },
                    grid: { color: 'rgba(41, 45, 69, 0.45)' }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#A1A1B5', precision: 0 },
                    grid: { color: 'rgba(41, 45, 69, 0.45)' }
                }
            }
        }
    });
});
</script>
