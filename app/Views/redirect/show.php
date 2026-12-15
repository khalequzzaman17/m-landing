<main class="ambient-hero grid min-h-screen place-items-center px-4 py-12">
    <div class="w-full max-w-xl">
        <!-- Centered Brand Logo -->
        <div class="mb-7 flex justify-center">
            <a href="<?= url('/') ?>" class="flex items-center gap-3 font-semibold tracking-tight text-[#F8FAFC]">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-base font-bold text-white shadow-lg shadow-[#8B5CF6]/30">M</span>
                <span class="text-lg font-bold"><?= e(config('app.name')) ?></span>
            </a>
        </div>

        <!-- Redirect Card -->
        <section class="glass-surface rounded-2xl p-6 text-center shadow-2xl shadow-black/50 sm:p-8">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-[#8B5CF6] to-[#A855F7] text-white shadow-lg shadow-[#8B5CF6]/35">
                <i data-lucide="external-link" class="h-7 w-7"></i>
            </div>

            <h1 class="mt-6 text-2xl font-bold tracking-tight text-[#F8FAFC] sm:text-3xl">You are being redirected...</h1>
            <p class="mt-2.5 text-sm text-[#A1A1B5]">
                Please wait a few seconds. You will be taken to <span class="font-medium text-[#F8FAFC]"><?= e($link['title']) ?></span> shortly.
            </p>

            <!-- Countdown Indicator -->
            <div class="mt-6 flex justify-center">
                <div class="relative grid h-20 w-20 place-items-center rounded-full border-2 border-[#292D45] bg-[#0D1020]">
                    <div class="absolute inset-0 rounded-full border-2 border-[#8B5CF6] border-t-transparent opacity-80"></div>
                    <span id="countdown" class="text-2xl font-bold text-[#F8FAFC]">5</span>
                </div>
            </div>

            <!-- Destination URL Preview -->
            <div class="mt-6 rounded-xl border border-[#292D45] bg-[#0D1020] px-4 py-3 text-xs text-[#C4B5FD] sm:text-sm">
                <span class="break-all"><?= e($link['url']) ?></span>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="<?= e($link['url']) ?>" rel="noopener noreferrer" class="btn-primary-gradient inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold text-white">
                    <span>Go Now</span>
                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                </a>
                <a href="<?= url('/') ?>" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#292D45] bg-[#1B2038] px-5 py-3 text-sm font-medium text-[#F8FAFC] transition hover:border-[#8B5CF6]/50">
                    <i data-lucide="home" class="h-4 w-4"></i>
                    <span>Back Home</span>
                </a>
            </div>
        </section>

        <!-- Destination Safety Notice -->
        <div class="mt-5 flex items-center justify-center gap-2 text-center text-xs text-[#A1A1B5]">
            <i data-lucide="shield-check" class="h-4 w-4 shrink-0 text-[#8B5CF6]"></i>
            <span>You are leaving <?= e(config('app.name')) ?>. Ensure the destination is safe and trusted.</span>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const target = <?= json_safe($link['url']) ?>;
    const countdown = document.getElementById('countdown');
    let seconds = 5;

    const timer = setInterval(() => {
        seconds -= 1;
        if (countdown) countdown.textContent = Math.max(0, seconds).toString();
        if (seconds <= 0) {
            clearInterval(timer);
            window.location.href = target;
        }
    }, 1000);
});
</script>
