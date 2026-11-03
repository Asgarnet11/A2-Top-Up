<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan - A2 Topup</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        body { background-color: #07070a; color: #f4f4f5; font-family: system-ui, sans-serif; margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .cut-corner { clip-path: polygon(12px 0, 100% 0, 100% calc(100% - 12px), calc(100% - 12px) 100%, 0 100%, 0 12px); }
    </style>
</head>
<body class="p-4 selection:bg-rose-600 selection:text-white">
    <div class="max-w-md w-full text-center space-y-6">
        <!-- Brand Icon -->
        <a href="/" class="inline-flex items-center gap-2 mb-2">
            <img src="/assets/img/icon.svg" alt="A2 Topup" class="w-10 h-10">
            <span class="font-bold text-xl uppercase tracking-tight text-white">
                A2 <span style="color: #e2203c;">TOPUP</span>
            </span>
        </a>

        <!-- 404 Visual Card -->
        <div class="relative bg-[#0d0d12] border border-white/10 p-8 rounded-3xl shadow-2xl overflow-hidden">
            <div class="absolute top-0 right-0 w-3 h-3 border-t-2 border-r-2" style="border-color: #e2203c;"></div>
            <div class="absolute bottom-0 left-0 w-3 h-3 border-b-2 border-l-2" style="border-color: #e2203c;"></div>

            <div class="font-mono text-7xl font-black mb-3" style="color: #e2203c;">
                404
            </div>

            <h1 class="text-xl font-black uppercase tracking-wider text-white mb-2">
                Halaman Tidak Ditemukan
            </h1>

            <p class="text-xs text-zinc-400 leading-relaxed mb-6">
                Maaf, halaman atau rute yang Anda tuju tidak tersedia atau telah dipindahkan. Silakan kembali ke katalog game untuk melanjutkan transaksi top up Anda.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/" class="cut-corner px-6 py-3 text-xs font-bold uppercase tracking-wider text-white" style="background-color: #e2203c;">
                    Kembali ke Beranda
                </a>
                <a href="/game" class="px-5 py-3 rounded-xl border border-white/15 text-xs font-semibold text-zinc-300 hover:text-white bg-white/5">
                    Katalog Game
                </a>
            </div>
        </div>

        <p class="text-[11px] font-mono text-zinc-500">
            Butuh bantuan transaksi? <a href="/kontak" class="underline hover:text-zinc-300">Hubungi Layanan CS 24 Jam</a>
        </p>
    </div>
</body>
</html>
