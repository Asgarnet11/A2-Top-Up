<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-2xl text-text-strong uppercase tracking-wide">
                Persetujuan Dua Orang (Two-Person Rule)
            </h1>
            <p class="text-xs text-text-muted mt-1">
                Permintaan aksi sensitif (seperti refund &gt; Rp 200.000) wajib disetujui oleh administrator kedua sebelum dieksekusi.
            </p>
        </div>
    </div>

    <div class="bg-surface-card border border-white/5 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/5 bg-white/[0.02] text-text-muted font-mono uppercase tracking-wider">
                        <th class="py-3.5 px-4">ID</th>
                        <th class="py-3.5 px-4">Aksi &amp; Target</th>
                        <th class="py-3.5 px-4">Nominal</th>
                        <th class="py-3.5 px-4">Pemohon</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (empty($approvals)): ?>
                        <tr>
                            <td colspan="6" class="py-10 text-center text-text-muted">
                                Belum ada permintaan persetujuan dua orang.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($approvals as $item): ?>
                            <?php
                                $details = json_decode((string) ($item['details'] ?? '{}'), true) ?: [];
                                $isSelf = (int) $item['requested_by'] === $currentUserId;
                            ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3.5 px-4 font-mono text-text-muted">#<?= (int) $item['id'] ?></td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-text-strong uppercase"><?= esc($item['action_type']) ?></div>
                                    <div class="font-mono text-brand-400">
                                        <a href="/<?= esc($adminPath) ?>/transaksi/<?= esc($item['target_id']) ?>" class="hover:underline">
                                            <?= esc($item['target_id']) ?>
                                        </a>
                                    </div>
                                    <?php if (! empty($details['reason'])): ?>
                                        <div class="text-text-muted mt-1"><?= esc($details['reason']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-text-strong">
                                    Rp <?= number_format((float) $item['amount'], 0, ',', '.') ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-text-strong font-semibold"><?= esc($item['requester_name'] ?? 'Admin #' . $item['requested_by']) ?></span>
                                    <div class="text-text-muted font-mono"><?= esc($item['created_at'] ?? '') ?></div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <?php if ($item['status'] === 'pending'): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/30 font-mono font-bold uppercase">Pending</span>
                                    <?php elseif ($item['status'] === 'approved'): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 font-mono font-bold uppercase">Approved</span>
                                    <?php elseif ($item['status'] === 'completed'): ?>
                                        <span class="px-2.5 py-1 rounded-full bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 font-mono font-bold uppercase">Completed</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-full bg-rose-500/15 text-rose-300 border border-rose-500/30 font-mono font-bold uppercase">Rejected</span>
                                    <?php endif; ?>
                                    <?php if (! empty($item['approver_name'])): ?>
                                        <div class="text-text-muted mt-1 font-mono">Oleh: <?= esc($item['approver_name']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <?php if ($item['status'] === 'pending'): ?>
                                        <?php if ($isSelf): ?>
                                            <span class="text-amber-400 font-mono">Menunggu admin lain</span>
                                        <?php else: ?>
                                            <div class="inline-flex flex-col sm:flex-row gap-2 items-end sm:items-center justify-end">
                                                <form action="/<?= esc($adminPath) ?>/persetujuan/<?= (int) $item['id'] ?>/approve" method="post" class="inline-flex items-center gap-1.5">
                                                    <?= csrf_field() ?>
                                                    <input type="password" name="confirm_password" required placeholder="Password Anda"
                                                        class="w-28 px-2 py-1.5 rounded-lg bg-surface-base border border-white/10 text-xs text-text-strong focus:outline-none focus:border-emerald-500">
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold cursor-pointer">
                                                        Setujui
                                                    </button>
                                                </form>
                                                <form action="/<?= esc($adminPath) ?>/persetujuan/<?= (int) $item['id'] ?>/reject" method="post" class="inline-flex items-center gap-1.5">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="rejection_reason" value="Ditolak oleh peninjau.">
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/80 hover:bg-rose-500 text-white font-semibold cursor-pointer">
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-text-muted font-mono">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
