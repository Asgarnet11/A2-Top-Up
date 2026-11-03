<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide">
                Audit Log <span class="text-brand-500">Aktivitas Admin</span>
            </h1>
            <p class="text-xs sm:text-sm text-text-muted mt-1">
                Catatan komprehensif seluruh tindakan administratif, perubahan harga/margin, refund, dan autentikasi. Total: <?= number_format($totalLogs, 0, ',', '.') ?> log tercatat.
            </p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-surface-card border border-white/5 rounded-2xl p-5">
        <form action="/<?= esc($adminPath) ?>/audit-log" method="get" class="flex flex-wrap items-end gap-3.5">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">Pencarian</label>
                <input type="text" name="search" value="<?= esc($search) ?>" placeholder="Aksi / Entitas / Username / IP"
                    class="w-full px-3.5 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <div class="w-48">
                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">Filter Aksi</label>
                <input type="text" name="action" value="<?= esc($action) ?>" placeholder="Contoh: order.refund"
                    class="w-full px-3.5 py-2 bg-surface-base border border-white/10 rounded-xl text-xs font-mono text-text-strong focus:outline-none focus:border-brand-500">
            </div>

            <button type="submit" class="py-2 px-4 bg-brand-500 hover:bg-brand-600 text-white rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span>Filter</span>
            </button>

            <a href="/<?= esc($adminPath) ?>/audit-log" class="py-2 px-3 bg-surface-base hover:bg-white/10 border border-white/10 text-text-muted hover:text-white rounded-xl text-xs transition-colors">
                Reset
            </a>
        </form>
    </div>

    <!-- Audit Logs Table Card -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-5 sm:p-7 space-y-4">
        <div class="overflow-x-auto -mx-5 sm:mx-0">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/5 text-text-muted uppercase tracking-wider font-semibold">
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Admin Pelaku</th>
                        <th class="py-3 px-4">Tindakan (Action)</th>
                        <th class="py-3 px-4">Entitas Terkait</th>
                        <th class="py-3 px-4">IP & Browser</th>
                        <th class="py-3 px-4 text-right">Detail Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-text-body">
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-text-muted">
                                Belum ada log aktivitas yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3.5 px-4 font-mono text-[11px] text-text-muted whitespace-nowrap">
                                    <?= esc($log['created_at']) ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-text-strong"><?= esc($log['admin_username'] ?? 'User #' . ($log['user_id'] ?? '?')) ?></div>
                                    <div class="text-[11px] text-text-muted font-mono"><?= esc($log['admin_email'] ?? '-') ?></div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <?php
                                        $isAlert = str_starts_with($log['action'], 'alert.');
                                        $isFailed = str_contains($log['action'], 'failed') || str_contains($log['action'], 'rejected');
                                    ?>
                                    <span class="inline-block px-2.5 py-0.5 rounded font-mono text-[11px] font-bold border <?= $isAlert || $isFailed ? 'bg-rose-500/10 text-rose-400 border-rose-500/30' : 'bg-brand-500/10 text-brand-400 border-brand-500/30' ?>">
                                        <?= esc($log['action']) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-text-muted">
                                    <?= esc($log['entity_type'] ?: '-') ?>
                                    <?= ! empty($log['entity_id']) ? '#' . esc($log['entity_id']) : '' ?>
                                </td>
                                <td class="py-3.5 px-4 text-[11px] text-text-muted max-w-[200px]">
                                    <div class="font-mono text-cyan-400"><?= esc($log['ip_address'] ?: '-') ?></div>
                                    <div class="truncate text-[10px]"><?= esc($log['user_agent'] ?: '-') ?></div>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <?php if (! empty($log['old_values']) || ! empty($log['new_values'])): ?>
                                        <details class="inline-block text-left">
                                            <summary class="px-2.5 py-1 bg-surface-base hover:bg-white/10 text-text-strong border border-white/10 rounded-lg text-[11px] font-medium transition-colors cursor-pointer">
                                                Diff Nilai
                                            </summary>
                                            <div class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target === this) this.parentElement.removeAttribute('open');">
                                                <div class="bg-surface-card border border-white/10 rounded-3xl p-6 max-w-xl w-full shadow-2xl space-y-4 max-h-[85vh] overflow-y-auto">
                                                    <div class="flex items-center justify-between border-b border-white/5 pb-3">
                                                        <h3 class="font-display font-bold text-base text-text-strong uppercase tracking-wide">
                                                            Detail Perubahan: <span class="text-brand-400 font-mono"><?= esc($log['action']) ?></span>
                                                        </h3>
                                                        <button type="button" onclick="this.closest('details').removeAttribute('open');" class="text-text-muted hover:text-white text-xs">Tutup</button>
                                                    </div>

                                                    <?php if (! empty($log['old_values'])): ?>
                                                        <div>
                                                            <div class="text-xs font-semibold text-rose-400 mb-1">Nilai Sebelumnya (Old Values):</div>
                                                            <pre class="p-3 bg-surface-dark border border-white/5 rounded-xl font-mono text-[10px] overflow-x-auto text-rose-300"><?= esc(json_encode(json_decode($log['old_values']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (! empty($log['new_values'])): ?>
                                                        <div>
                                                            <div class="text-xs font-semibold text-emerald-400 mb-1">Nilai Sesudahnya (New Values):</div>
                                                            <pre class="p-3 bg-surface-dark border border-white/5 rounded-xl font-mono text-[10px] overflow-x-auto text-emerald-300"><?= esc(json_encode(json_decode($log['new_values']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </details>
                                    <?php else: ?>
                                        <span class="text-text-muted/40 font-mono text-[11px]">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <?php if ($totalPages > 1): ?>
            <div class="pt-4 border-t border-white/5 flex items-center justify-between text-xs">
                <div class="text-text-muted">
                    Halaman <?= $currentPage ?> dari <?= $totalPages ?>
                </div>
                <div class="flex items-center gap-1.5">
                    <?php if ($currentPage > 1): ?>
                        <a href="?<?= http_build_query(['search' => $search, 'action' => $action, 'page' => $currentPage - 1]) ?>" class="px-3 py-1.5 rounded-lg bg-surface-base border border-white/10 text-text-strong hover:bg-white/5 transition-colors">
                            Sebelumnya
                        </a>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?<?= http_build_query(['search' => $search, 'action' => $action, 'page' => $currentPage + 1]) ?>" class="px-3 py-1.5 rounded-lg bg-surface-base border border-white/10 text-text-strong hover:bg-white/5 transition-colors">
                            Selanjutnya
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

