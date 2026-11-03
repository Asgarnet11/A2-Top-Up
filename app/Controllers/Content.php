<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\FaqModel;

class Content extends BaseController
{
    public function caraOrder(): string
    {
        return view('content/cara_order', [
            'title' => 'Panduan Cara Order Top Up Game',
        ]);
    }

    public function faq(): string
    {
        $faqModel = new FaqModel();
        $faqs = $faqModel->getActiveFaqs();

        return view('content/faq', [
            'title' => 'Pertanyaan yang Sering Diajukan (FAQ)',
            'faqs'  => $faqs,
        ]);
    }

    public function syarat(): string
    {
        return view('content/syarat', [
            'title' => 'Syarat dan Ketentuan Layanan',
        ]);
    }

    public function privasi(): string
    {
        return view('content/privasi', [
            'title' => 'Kebijakan Privasi Pengguna',
        ]);
    }

    public function kontak(): string
    {
        return view('content/kontak', [
            'title' => 'Hubungi Layanan Pelanggan (CS)',
        ]);
    }
}

