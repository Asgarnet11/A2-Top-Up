<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="space-y-8 max-w-5xl">
    <!-- Top Action & Breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-text-muted mb-1">
                <a href="/<?= esc($adminPath) ?>/transaksi" class="hover:text-text-strong transition-colors">&larr; Kembali ke Daftar Transaksi</a>
            </div>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-text-strong uppercase tracking-wide flex items-center gap-3">
                <span>Invoice: <span class="text-brand-400 font-mono"><?= esc($order['invoice_no']) ?></span></span>
            </h1>
        </div>

        <!-- Manual Actions Buttons -->
        <div class="flex flex-wrap items-center gap-2">
            <!-- 1. Recheck Provider Status -->
            <form action="/<?= esc($adminPath) ?>/transaksi/<?= esc($order['invoice_no']) ?>/recheck" method="post" onsubmit="return confirm('Cek ulang status pesanan ini langsung ke server provider?');">
                <?= csrf_field() ?>
                <button type="submit" class="px-3.5 py-2 bg-surface-base hover:bg-white/10 border border-white/10 rounded-xl text-xs font-semibold text-text-strong transition-colors flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Cek Ulang Provider</span>
                </button>
            </form>

            <!-- 2. Retry Fulfillment (Only if FAILED_PROVIDER or NEEDS_REVIEW) -->
            <?php if (in_array($order['status'], ['FAILED_PROVIDER', 'NEEDS_REVIEW'], true)): ?>
                <form action="/<?= esc($adminPath) ?>/transaksi/<?= esc($order['invoice_no']) ?>/retry" method="post" onsubmit="return confirm('Kirim ulang produk ke provider sekarang? (ref_id tetap sama untuk mencegah order ganda)');">
                    <?= csrf_field() ?>
                    <button type="submit" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-black font-semibold rounded-xl text-xs transition-colors flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                        <span>Retry Kirim (Ref ID Sama)</span>
                    </button>
                </form>
            <?php endif; ?>

            <!-- 3. Mark Refund (Sensitive: Trigger Modal) -->
            <?php if (! in_array($order['status'], ['REFUNDED', 'PENDING_PAYMENT', 'EXPIRED'], true)): ?>
                <button type="button" onclick="document.getElementById('refundModal').classList.remove('hidden')" class="px-3.5 py-2 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 text-rose-400 font-semibold rounded-xl text-xs transition-colors flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/>
                    </svg>
                    <span>Tandai Refund...</span>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Status Overview & Customer Contact Privacy -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Order Overview Card -->
        <div class="md:col-span-2 bg-surface-card border border-white/5 rounded-3xl p-6 space-y-4">
            <h2 class="font-display font-bold text-base text-text-strong uppercase tracking-wide">
                Informasi Pesanan
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <div class="text-text-muted">Game</div>
                    <div class="font-semibold text-text-strong mt-0.5"><?= esc($order['game_name'] ?? '-') ?></div>
                </div>
                <div>
                    <div class="text-text-muted">Nominal Item</div>
                    <div class="font-semibold text-text-strong mt-0.5"><?= esc($order['product_name'] ?? '-') ?></div>
                </div>
                <div>
                    <div class="text-text-muted">SKU Provider</div>
                    <div class="font-mono text-brand-400 mt-0.5"><?= esc($order['provider_sku'] ?? '-') ?></div>
                </div>
                <div>
                    <div class="text-text-muted">ID Game / No Pelanggan</div>
                    <div class="font-mono font-semibold text-text-strong mt-0.5">
                        <?= esc($order['customer_no']) ?>
                        <?= ! empty($order['zone_id']) ? '(' . esc($order['zone_id']) . ')' : '' ?>
                    </div>
                </div>
                <div>
                    <div class="text-text-muted">Nickname Akun</div>
                    <div class="font-semibold text-text-strong mt-0.5"><?= esc($order['user_nickname'] ?? '-') ?></div>
                </div>
                <div>
                    <div class="text-text-muted">Metode Bayar</div>
                    <div class="font-mono uppercase text-text-strong mt-0.5"><?= esc($order['payment_method']) ?></div>
                </div>
                <div>
                    <div class="text-text-muted">Harga Modal</div>
                    <div class="font-mono text-text-strong mt-0.5">Rp <?= number_format((float) $order['base_price'], 0, ',', '.') ?></div>
                </div>
                <div>
                    <div class="text-text-muted">Harga Jual</div>
                    <div class="font-mono text-text-strong mt-0.5">Rp <?= number_format((float) $order['sell_price'], 0, ',', '.') ?></div>
                </div>
                <div>
                    <div class="text-text-muted">Laba Kotor (Margin)</div>
                    <div class="font-mono font-semibold text-emerald-400 mt-0.5">
                        Rp <?= number_format((float) ($order['sell_price'] - $order['base_price']), 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer & Privacy Card -->
        <div class="bg-surface-card border border-white/5 rounded-3xl p-6 space-y-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-display font-bold text-base text-text-strong uppercase tracking-wide">
                        Kontak Pembeli
                    </h2>
                    <?php if ($isOwner): ?>
                        <span class="px-2 py-0.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-mono rounded">
                            Owner Unmasked
                        </span>
                    <?php else: ?>
                        <span class="px-2 py-0.5 bg-white/5 border border-white/10 text-text-muted text-[10px] font-mono rounded">
                            Operator Masked
                        </span>
                    <?php endif; ?>
                </div>

                <div class="p-3 bg-surface-base rounded-2xl border border-white/5 space-y-2">
                    <div class="text-xs text-text-muted">WhatsApp / Email:</div>
                    <div class="font-mono font-bold text-sm text-text-strong">
                        <?= esc($displayContact) ?>
                    </div>
                    <?php if (! $isOwner): ?>
                        <div class="text-[10px] text-text-muted leading-tight">
                            Kontak disamarkan untuk privasi pembeli. Data penuh hanya dapat diakses oleh akun Owner.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Current Order Status Badge -->
            <div class="pt-4 border-t border-white/5 flex items-center justify-between">
                <span class="text-xs text-text-muted">Status Saat Ini:</span>
                <?php
                    $statusClass = match ($order['status']) {
                        'SUCCESS' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                        'PENDING_PAYMENT' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                        'PAID', 'PROCESSING' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/30',
                        'FAILED_PROVIDER', 'CANCELLED' => 'bg-rose-500/10 text-rose-400 border-rose-500/30',
                        'REFUNDED', 'REFUND_PENDING' => 'bg-purple-500/10 text-purple-400 border-purple-500/30',
                        'NEEDS_REVIEW' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                        default => 'bg-white/10 text-text-muted border-white/20'
                    };
                ?>
                <span class="px-3 py-1 rounded-full border text-xs font-mono font-bold <?= $statusClass ?>">
                    <?= esc($order['status']) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Provider Transactions Details -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 space-y-4">
        <h2 class="font-display font-bold text-base text-text-strong uppercase tracking-wide flex items-center gap-2">
            <span>Transaksi Provider Digiflazz</span>
            <span class="text-xs text-text-muted font-normal font-sans">(<?= count($providerTransactions) ?> data tercatat)</span>
        </h2>

        <?php if (empty($providerTransactions)): ?>
            <div class="text-xs text-text-muted py-4 text-center bg-surface-base rounded-2xl border border-white/5">
                Belum ada transaksi yang dikirimkan ke provider untuk order ini.
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($providerTransactions as $pt): ?>
                    <?php
                        $rawResp = $pt['response_payload'] ?? $pt['raw_response'] ?? null;
                        if (is_array($rawResp)) {
                            $rawResp = json_encode($rawResp, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                        }
                    ?>
                    <div class="p-4 bg-surface-base rounded-2xl border border-white/5 space-y-3 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/5 pb-2.5">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-brand-400 font-bold uppercase"><?= esc($pt['provider'] ?? $pt['provider_code'] ?? 'PROVIDER') ?></span>
                                <span class="text-text-muted">Ref ID: <code class="text-text-strong font-mono"><?= esc($pt['ref_id']) ?></code></span>
                                <?php if (! empty($pt['buyer_sku_code'])): ?>
                                    <span class="text-text-muted">SKU: <code class="text-text-strong font-mono"><?= esc($pt['buyer_sku_code']) ?></code></span>
                                <?php elseif (! empty($pt['trx_id'])): ?>
                                    <span class="text-text-muted">Trx ID: <code class="text-text-strong font-mono"><?= esc($pt['trx_id']) ?></code></span>
                                <?php endif; ?>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-mono font-semibold <?= ($pt['status'] ?? '') === 'SUCCESS' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' : (($pt['status'] ?? '') === 'PENDING' ? 'bg-amber-500/10 text-amber-400 border-amber-500/30' : 'bg-rose-500/10 text-rose-400 border-rose-500/30') ?>">
                                <?= esc($pt['status'] ?? '-') ?> (RC: <?= esc($pt['rc'] ?? '-') ?>)
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <span class="text-text-muted">Pesan Provider:</span>
                                <span class="text-text-strong font-medium ml-1"><?= esc($pt['message'] ?: '-') ?></span>
                            </div>
                            <div>
                                <span class="text-text-muted">Serial Number (SN) / Token:</span>
                                <span class="text-emerald-400 font-mono font-bold ml-1"><?= esc($pt['sn'] ?: '-') ?></span>
                            </div>
                        </div>

                        <?php if (! empty($rawResp)): ?>
                            <details class="text-[11px] text-text-muted">
                                <summary class="cursor-pointer hover:text-text-strong font-mono">Lihat Raw Response Provider</summary>
                                <pre class="mt-2 p-3 bg-surface-dark border border-white/5 rounded-xl font-mono text-[10px] overflow-x-auto text-cyan-300"><?= esc($rawResp) ?></pre>
                            </details>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Payment Records Details -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 space-y-4">
        <h2 class="font-display font-bold text-base text-text-strong uppercase tracking-wide flex items-center gap-2">
            <span>Log Pembayaran Gateway</span>
            <span class="text-xs text-text-muted font-normal font-sans">(<?= count($payments) ?> data tercatat)</span>
        </h2>

        <?php if (empty($payments)): ?>
            <div class="text-xs text-text-muted py-4 text-center bg-surface-base rounded-2xl border border-white/5">
                Belum ada catatan pembayaran dari gateway.
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($payments as $pay): ?>
                    <div class="p-4 bg-surface-base rounded-2xl border border-white/5 space-y-2 text-xs">
                        <div class="flex items-center justify-between border-b border-white/5 pb-2">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-brand-400 font-bold uppercase"><?= esc($pay['gateway'] ?? $pay['payment_gateway'] ?? 'GATEWAY') ?></span>
                                <span class="text-text-muted font-mono uppercase"><?= esc($pay['method'] ?? $pay['payment_type'] ?? '-') ?></span>
                                <span class="text-text-muted">Ref: <code class="text-text-strong font-mono"><?= esc($pay['gateway_ref'] ?? $pay['transaction_id'] ?? '-') ?></code></span>
                            </div>
                            <span class="font-mono font-bold text-text-strong">
                                Rp <?= number_format((float) ($pay['amount'] ?? $pay['gross_amount'] ?? 0), 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-text-muted">
                            <span>Status Gateway: <strong class="text-text-strong"><?= esc($pay['status'] ?? $pay['transaction_status'] ?? '-') ?></strong></span>
                            <span>Waktu: <?= esc($pay['updated_at'] ?? $pay['created_at'] ?? '-') ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Complete Status Timeline Logs -->
    <div class="bg-surface-card border border-white/5 rounded-3xl p-6 space-y-4">
        <h2 class="font-display font-bold text-base text-text-strong uppercase tracking-wide">
            Riwayat Status Transaksi (Audit Timeline)
        </h2>

        <div class="relative pl-6 space-y-5 before:content-[''] before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-white/10">
            <?php foreach ($logs as $log): ?>
                <?php
                    $note = $log['note'] ?? null;
                    if (empty($note) && ! empty($log['payload'])) {
                        $payload = is_string($log['payload']) ? json_decode($log['payload'], true) : $log['payload'];
                        $note = is_array($payload) ? ($payload['note'] ?? json_encode($payload, JSON_UNESCAPED_UNICODE)) : (string) $log['payload'];
                    }
                ?>
                <div class="relative text-xs">
                    <div class="absolute -left-6 top-1 w-3 h-3 rounded-full bg-brand-500 border-2 border-surface-card"></div>
                    <div class="flex flex-wrap items-center justify-between gap-1 text-[11px] text-text-muted font-mono">
                        <span class="font-bold text-brand-400"><?= esc($log['created_at']) ?></span>
                        <span class="bg-white/5 px-2 py-0.5 rounded text-text-muted">Pemicu: <?= esc($log['source'] ?? $log['trigger_by'] ?? '-') ?></span>
                    </div>
                    <div class="mt-1 font-semibold text-text-strong">
                        <span class="font-mono text-text-muted"><?= esc($log['previous_status'] ?? $log['from_status'] ?? '-') ?></span>
                        <span class="text-brand-400 mx-1">&rarr;</span>
                        <span class="font-mono text-emerald-400"><?= esc($log['new_status'] ?? $log['to_status'] ?? '-') ?></span>
                    </div>
                    <?php if (! empty($note)): ?>
                        <div class="mt-1 text-text-muted leading-relaxed"><?= esc($note) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Modal Refund (Requires Password Confirmation) -->
<div id="refundModal" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-surface-card border border-white/10 rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl relative">
        <h3 class="font-display font-bold text-lg text-text-strong uppercase tracking-wide text-rose-400 flex items-center gap-2">
            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span>Konfirmasi Aksi Refund</span>
        </h3>
        <p class="text-xs text-text-muted mt-2 leading-relaxed">
            Aksi ini akan mengubah status pesanan <code class="font-mono text-brand-400 font-bold"><?= esc($order['invoice_no']) ?></code> menjadi <strong>REFUNDED</strong>. Karena ini adalah aksi sensitif keuangan, masukkan password login akun admin Anda.
        </p>

        <form action="/<?= esc($adminPath) ?>/transaksi/<?= esc($order['invoice_no']) ?>/refund" method="post" class="mt-5 space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Alasan Refund</label>
                <textarea name="refund_reason" rows="2" required placeholder="Contoh: Provider kehabisan stok, refund ke rekening pelanggan"
                    class="w-full px-3 py-2 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-brand-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-text-muted uppercase tracking-wider mb-1.5">Password Admin (Konfirmasi Ulang)</label>
                <input type="password" name="confirm_password" required placeholder="••••••••••••"
                    class="w-full px-3 py-2.5 bg-surface-base border border-white/10 rounded-xl text-xs text-text-strong focus:outline-none focus:border-rose-500">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('refundModal').classList.add('hidden')"
                    class="px-4 py-2 bg-surface-base hover:bg-white/10 text-text-muted hover:text-white rounded-xl text-xs transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-rose-500 hover:bg-rose-600 text-white font-semibold rounded-xl text-xs transition-colors cursor-pointer">
                    Setujui & Tandai Refund
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

