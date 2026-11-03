<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BannerModel;
use App\Models\FaqModel;
use App\Services\AuditLogService;
use Config\A2Topup;

class ContentController extends BaseController
{
    protected string $adminPath;
    protected BannerModel $bannerModel;
    protected FaqModel $faqModel;
    protected AuditLogService $auditLogService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->bannerModel = new BannerModel();
        $this->faqModel = new FaqModel();
        $this->auditLogService = new AuditLogService();
    }

    /**
     * List all promotional banners.
     */
    public function banners()
    {
        $banners = $this->bannerModel->orderBy('sort_order', 'ASC')->findAll();

        return view('admin/content/banners', [
            'adminPath' => $this->adminPath,
            'banners'   => $banners,
        ]);
    }

    public function createBanner()
    {
        return view('admin/content/banner_form', [
            'adminPath' => $this->adminPath,
            'banner'    => null,
            'isEdit'    => false,
        ]);
    }

    public function storeBanner()
    {
        $rules = [
            'title'      => 'required|max_length[100]',
            'image'      => 'required|valid_url_strict',
            'position'   => 'required|max_length[50]',
            'sort_order' => 'required|integer',
            'is_active'  => 'in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi form banner gagal.');
        }

        $data = [
            'title'      => trim((string) $this->request->getPost('title')),
            'subtitle'   => trim((string) $this->request->getPost('subtitle')) ?: null,
            'image'      => trim((string) $this->request->getPost('image')),
            'target_url' => trim((string) $this->request->getPost('target_url')) ?: null,
            'position'   => trim((string) $this->request->getPost('position')),
            'badge'      => trim((string) $this->request->getPost('badge')) ?: 'Promo',
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => (int) $this->request->getPost('is_active'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $id = $this->bannerModel->insert($data);

        (new \App\Services\CatalogService())->purgeCache();

        $this->auditLogService->log('banner.create', 'banner', (string) $id, null, $data);

        return redirect()->to(base_url($this->adminPath . '/konten/banner'))
            ->with('message', 'Banner berhasil ditambahkan.');
    }

    public function editBanner(int $id)
    {
        $banner = $this->bannerModel->find($id);

        if (! $banner) {
            return redirect()->to(base_url($this->adminPath . '/konten/banner'))
                ->with('error', 'Banner tidak ditemukan.');
        }

        return view('admin/content/banner_form', [
            'adminPath' => $this->adminPath,
            'banner'    => $banner,
            'isEdit'    => true,
        ]);
    }

    public function updateBanner(int $id)
    {
        $banner = $this->bannerModel->find($id);

        if (! $banner) {
            return redirect()->to(base_url($this->adminPath . '/konten/banner'))
                ->with('error', 'Banner tidak ditemukan.');
        }

        $rules = [
            'title'      => 'required|max_length[100]',
            'image'      => 'required|valid_url_strict',
            'position'   => 'required|max_length[50]',
            'sort_order' => 'required|integer',
            'is_active'  => 'in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi form banner gagal.');
        }

        $data = [
            'title'      => trim((string) $this->request->getPost('title')),
            'subtitle'   => trim((string) $this->request->getPost('subtitle')) ?: null,
            'image'      => trim((string) $this->request->getPost('image')),
            'target_url' => trim((string) $this->request->getPost('target_url')) ?: null,
            'position'   => trim((string) $this->request->getPost('position')),
            'badge'      => trim((string) $this->request->getPost('badge')) ?: 'Promo',
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => (int) $this->request->getPost('is_active'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $this->bannerModel->update($id, $data);

        (new \App\Services\CatalogService())->purgeCache();

        $this->auditLogService->log('banner.update', 'banner', (string) $id, $banner, $data);

        return redirect()->to(base_url($this->adminPath . '/konten/banner'))
            ->with('message', 'Banner berhasil diperbarui.');
    }

    public function deleteBanner(int $id)
    {
        $banner = $this->bannerModel->find($id);

        if ($banner) {
            $this->bannerModel->delete($id);
            (new \App\Services\CatalogService())->purgeCache();
            $this->auditLogService->log('banner.delete', 'banner', (string) $id, $banner);
        }

        return redirect()->to(base_url($this->adminPath . '/konten/banner'))
            ->with('message', 'Banner berhasil dihapus.');
    }

    /**
     * List all FAQs.
     */
    public function faqs()
    {
        $faqs = $this->faqModel->orderBy('sort_order', 'ASC')->findAll();

        return view('admin/content/faqs', [
            'adminPath' => $this->adminPath,
            'faqs'      => $faqs,
        ]);
    }

    public function createFaq()
    {
        return view('admin/content/faq_form', [
            'adminPath' => $this->adminPath,
            'faq'       => null,
            'isEdit'    => false,
        ]);
    }

    public function storeFaq()
    {
        $rules = [
            'question'   => 'required|max_length[255]',
            'answer'     => 'required',
            'category'   => 'required|max_length[50]',
            'sort_order' => 'required|integer',
            'is_active'  => 'in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi form FAQ gagal.');
        }

        $data = [
            'question'   => trim((string) $this->request->getPost('question')),
            'answer'     => trim((string) $this->request->getPost('answer')),
            'category'   => trim((string) $this->request->getPost('category')),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => (int) $this->request->getPost('is_active'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $id = $this->faqModel->insert($data);

        (new \App\Services\CatalogService())->purgeCache();

        $this->auditLogService->log('faq.create', 'faq', (string) $id, null, $data);

        return redirect()->to(base_url($this->adminPath . '/konten/faq'))
            ->with('message', 'FAQ berhasil ditambahkan.');
    }

    public function editFaq(int $id)
    {
        $faq = $this->faqModel->find($id);

        if (! $faq) {
            return redirect()->to(base_url($this->adminPath . '/konten/faq'))
                ->with('error', 'FAQ tidak ditemukan.');
        }

        return view('admin/content/faq_form', [
            'adminPath' => $this->adminPath,
            'faq'       => $faq,
            'isEdit'    => true,
        ]);
    }

    public function updateFaq(int $id)
    {
        $faq = $this->faqModel->find($id);

        if (! $faq) {
            return redirect()->to(base_url($this->adminPath . '/konten/faq'))
                ->with('error', 'FAQ tidak ditemukan.');
        }

        $rules = [
            'question'   => 'required|max_length[255]',
            'answer'     => 'required',
            'category'   => 'required|max_length[50]',
            'sort_order' => 'required|integer',
            'is_active'  => 'in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi form FAQ gagal.');
        }

        $data = [
            'question'   => trim((string) $this->request->getPost('question')),
            'answer'     => trim((string) $this->request->getPost('answer')),
            'category'   => trim((string) $this->request->getPost('category')),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => (int) $this->request->getPost('is_active'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $this->faqModel->update($id, $data);

        (new \App\Services\CatalogService())->purgeCache();

        $this->auditLogService->log('faq.update', 'faq', (string) $id, $faq, $data);

        return redirect()->to(base_url($this->adminPath . '/konten/faq'))
            ->with('message', 'FAQ berhasil diperbarui.');
    }

    public function deleteFaq(int $id)
    {
        $faq = $this->faqModel->find($id);

        if ($faq) {
            $this->faqModel->delete($id);
            (new \App\Services\CatalogService())->purgeCache();
            $this->auditLogService->log('faq.delete', 'faq', (string) $id, $faq);
        }

        return redirect()->to(base_url($this->adminPath . '/konten/faq'))
            ->with('message', 'FAQ berhasil dihapus.');
    }
}
