<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\FaqModel;

class Content extends BaseController
{
    public function caraOrder(): string
    {
        return view('content/cara_order', [
            'title'           => 'Panduan Cara Order Top Up Game',
            'metaDescription' => 'Panduan langkah demi langkah cara top up game dan voucher digital di A2 Topup Game. Cepat, mudah, dan otomatis 24 jam.',
        ]);
    }

    public function faq(): string
    {
        $faqModel = new FaqModel();
        $faqs = $faqModel->getActiveFaqs();

        return view('content/faq', [
            'title'           => 'Pertanyaan yang Sering Diajukan (FAQ)',
            'metaDescription' => 'Temukan jawaban atas pertanyaan seputar proses top up otomatis, metode pembayaran QRIS/VA, cek status invoice, dan layanan CS A2 Topup.',
            'faqs'            => $faqs,
        ]);
    }

    public function syarat(): string
    {
        return view('content/syarat', [
            'title'           => 'Syarat dan Ketentuan Layanan',
            'metaDescription' => 'Syarat dan ketentuan resmi penggunaan layanan top up game dan produk digital A2 Topup Game.',
        ]);
    }

    public function privasi(): string
    {
        return view('content/privasi', [
            'title'           => 'Kebijakan Privasi Pengguna',
            'metaDescription' => 'Kebijakan privasi dan perlindungan data pribadi pelanggan di A2 Topup Game sesuai standar keamanan dan UU PDP.',
        ]);
    }

    public function kontak(): string
    {
        return view('content/kontak', [
            'title'           => 'Hubungi Layanan Pelanggan (CS)',
            'metaDescription' => 'Hubungi tim Customer Service A2 Topup Game melalui WhatsApp atau email resmi untuk bantuan transaksi dan kendala pesanan.',
        ]);
    }
}

