<?php
/**
 * Order Status Pill Component
 *
 * @var string $status
 */
$status = strtoupper($status ?? 'PENDING_PAYMENT');

$config = match ($status) {
    'PENDING_PAYMENT' => [
        'label' => 'Menunggu Pembayaran',
        'class' => 'bg-warn/15 text-warn border-warn/30',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    ],
    'PAID' => [
        'label' => 'Sudah Dibayar',
        'class' => 'bg-info/15 text-info border-info/30',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    ],
    'PROCESSING' => [
        'label' => 'Sedang Diproses',
        'class' => 'bg-info/15 text-info border-info/30',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
    ],
    'SUCCESS' => [
        'label' => 'Berhasil Terkirim',
        'class' => 'bg-ok/15 text-ok border-ok/30',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
    ],
    'FAILED_PROVIDER' => [
        'label' => 'Pengiriman Gagal',
        'class' => 'bg-danger/15 text-danger border-danger/30',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>',
    ],
    'REFUND_PENDING' => [
        'label' => 'Menunggu Refund',
        'class' => 'bg-warn/15 text-warn border-warn/30',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>',
    ],
    'REFUNDED' => [
        'label' => 'Sudah Direfund',
        'class' => 'bg-plum-600/40 text-brand-400 border-plum-600',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"/>',
    ],
    'EXPIRED' => [
        'label' => 'Kedaluwarsa',
        'class' => 'bg-white/5 text-text-muted border-white/10',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>',
    ],
    'CANCELED' => [
        'label' => 'Dibatalkan',
        'class' => 'bg-white/5 text-text-muted border-white/10',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>',
    ],
    'NEEDS_REVIEW' => [
        'label' => 'Perlu Review Admin',
        'class' => 'bg-warn/20 text-warn border-warn/40',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
    ],
    default => [
        'label' => $status,
        'class' => 'bg-white/5 text-text-muted border-white/10',
        'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    ],
};
?>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border <?= esc($config['class']) ?>">
    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <?= $config['icon'] ?>
    </svg>
    <span><?= esc($config['label']) ?></span>
</span>

