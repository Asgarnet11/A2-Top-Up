<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BannerModel;
use App\Models\FaqModel;
use App\Models\PopupModel;
use App\Services\AuditLogService;
use App\Services\ImageService;
use Config\A2Topup;
use Throwable;

class ContentController extends BaseController
{
    protected string $adminPath;
    protected BannerModel $bannerModel;
    protected FaqModel $faqModel;
    protected PopupModel $popupModel;
    protected AuditLogService $auditLogService;
    protected ImageService $imageService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->bannerModel = new BannerModel();
        $this->faqModel = new FaqModel();
        $this->popupModel = new PopupModel();
        $this->auditLogService = new AuditLogService();
        $this->imageService = new ImageService();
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

    /**
     * List all promotional popups.
     */
    public function popups()
    {
        $popups = $this->popupModel->orderBy('priority', 'DESC')->orderBy('id', 'DESC')->findAll();

        return view('admin/content/popups', [
            'adminPath' => $this->adminPath,
            'popups'    => $popups,
        ]);
    }

    public function createPopup()
    {
        return view('admin/content/popup_form', [
            'adminPath' => $this->adminPath,
            'popup'     => null,
            'isEdit'    => false,
        ]);
    }

    public function storePopup()
    {
        $rules = [
            'title'       => 'required|max_length[150]',
            'alt_text'    => 'required|max_length[255]',
            'target_url'  => 'permit_empty|max_length[255]',
            'button_text' => 'permit_empty|max_length[50]',
            'priority'    => 'required|integer',
            'is_active'   => 'in_list[0,1]',
            'frequency'   => 'in_list[once_per_session,once_per_day,once_per_week]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi form pop-up gagal: ' . implode(', ', $this->validator->getErrors()));
        }

        // Process desktop image upload or fallback
        $desktopFile = $this->request->getFile('image_desktop_file');
        $imageDesktop = trim((string) $this->request->getPost('image_desktop'));

        if ($desktopFile && $desktopFile->isValid() && ! $desktopFile->hasMoved()) {
            try {
                $processed = $this->imageService->processUploadToWebp($desktopFile, 'popups');
                $imageDesktop = $processed['path'];
            } catch (Throwable $e) {
                return redirect()->back()->withInput()->with('error', 'Upload gambar desktop gagal: ' . $e->getMessage());
            }
        }

        if (empty($imageDesktop)) {
            return redirect()->back()->withInput()->with('error', 'Gambar banner desktop wajib diunggah atau diisi.');
        }

        // Process mobile image upload (optional)
        $mobileFile = $this->request->getFile('image_mobile_file');
        $imageMobile = trim((string) $this->request->getPost('image_mobile')) ?: null;

        if ($mobileFile && $mobileFile->isValid() && ! $mobileFile->hasMoved()) {
            try {
                $processedMobile = $this->imageService->processUploadToWebp($mobileFile, 'popups');
                $imageMobile = $processedMobile['path'];
            } catch (Throwable $e) {
                return redirect()->back()->withInput()->with('error', 'Upload gambar mobile gagal: ' . $e->getMessage());
            }
        }

        // Parse show_on routes (array or newline/comma-separated)
        $rawShowOn = $this->request->getPost('show_on');
        if (is_array($rawShowOn)) {
            $showOnRoutes = array_values(array_filter(array_map('trim', $rawShowOn)));
        } else {
            $showOnRoutes = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) $rawShowOn))));
        }
        if (empty($showOnRoutes)) {
            $showOnRoutes = ['/', '/game'];
        }

        $startAt = trim((string) $this->request->getPost('start_at')) ?: null;
        $endAt = trim((string) $this->request->getPost('end_at')) ?: null;

        $data = [
            'title'         => trim((string) $this->request->getPost('title')),
            'image_desktop' => $imageDesktop,
            'image_mobile'  => $imageMobile ?: $imageDesktop,
            'alt_text'      => trim((string) $this->request->getPost('alt_text')),
            'target_url'    => trim((string) $this->request->getPost('target_url')) ?: null,
            'button_text'   => trim((string) $this->request->getPost('button_text')) ?: 'Klaim Promo',
            'start_at'      => $startAt,
            'end_at'        => $endAt,
            'is_active'     => (int) $this->request->getPost('is_active'),
            'priority'      => (int) $this->request->getPost('priority'),
            'show_on'       => json_encode($showOnRoutes, JSON_UNESCAPED_SLASHES),
            'frequency'     => trim((string) $this->request->getPost('frequency')),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $id = $this->popupModel->insert($data);

        (new \App\Services\CatalogService())->purgeCache();

        $this->auditLogService->log('popup.create', 'popup', (string) $id, null, $data);

        return redirect()->to(base_url($this->adminPath . '/konten/popup'))
            ->with('message', 'Pop-up banner promo berhasil ditambahkan.');
    }

    public function editPopup(int $id)
    {
        $popup = $this->popupModel->find($id);

        if (! $popup) {
            return redirect()->to(base_url($this->adminPath . '/konten/popup'))
                ->with('error', 'Pop-up promo tidak ditemukan.');
        }

        return view('admin/content/popup_form', [
            'adminPath' => $this->adminPath,
            'popup'     => $popup,
            'isEdit'    => true,
        ]);
    }

    public function updatePopup(int $id)
    {
        $popup = $this->popupModel->find($id);

        if (! $popup) {
            return redirect()->to(base_url($this->adminPath . '/konten/popup'))
                ->with('error', 'Pop-up promo tidak ditemukan.');
        }

        $rules = [
            'title'       => 'required|max_length[150]',
            'alt_text'    => 'required|max_length[255]',
            'target_url'  => 'permit_empty|max_length[255]',
            'button_text' => 'permit_empty|max_length[50]',
            'priority'    => 'required|integer',
            'is_active'   => 'in_list[0,1]',
            'frequency'   => 'in_list[once_per_session,once_per_day,once_per_week]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi form pop-up gagal: ' . implode(', ', $this->validator->getErrors()));
        }

        $imageDesktop = trim((string) $this->request->getPost('image_desktop')) ?: $popup['image_desktop'];
        $desktopFile = $this->request->getFile('image_desktop_file');
        if ($desktopFile && $desktopFile->isValid() && ! $desktopFile->hasMoved()) {
            try {
                $processed = $this->imageService->processUploadToWebp($desktopFile, 'popups');
                $imageDesktop = $processed['path'];
            } catch (Throwable $e) {
                return redirect()->back()->withInput()->with('error', 'Upload gambar desktop gagal: ' . $e->getMessage());
            }
        }

        $imageMobile = trim((string) $this->request->getPost('image_mobile')) ?: $popup['image_mobile'];
        $mobileFile = $this->request->getFile('image_mobile_file');
        if ($mobileFile && $mobileFile->isValid() && ! $mobileFile->hasMoved()) {
            try {
                $processedMobile = $this->imageService->processUploadToWebp($mobileFile, 'popups');
                $imageMobile = $processedMobile['path'];
            } catch (Throwable $e) {
                return redirect()->back()->withInput()->with('error', 'Upload gambar mobile gagal: ' . $e->getMessage());
            }
        }

        $rawShowOn = $this->request->getPost('show_on');
        if (is_array($rawShowOn)) {
            $showOnRoutes = array_values(array_filter(array_map('trim', $rawShowOn)));
        } else {
            $showOnRoutes = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string) $rawShowOn))));
        }
        if (empty($showOnRoutes)) {
            $showOnRoutes = ['/', '/game'];
        }

        $startAt = trim((string) $this->request->getPost('start_at')) ?: null;
        $endAt = trim((string) $this->request->getPost('end_at')) ?: null;

        $data = [
            'title'         => trim((string) $this->request->getPost('title')),
            'image_desktop' => $imageDesktop,
            'image_mobile'  => $imageMobile ?: $imageDesktop,
            'alt_text'      => trim((string) $this->request->getPost('alt_text')),
            'target_url'    => trim((string) $this->request->getPost('target_url')) ?: null,
            'button_text'   => trim((string) $this->request->getPost('button_text')) ?: 'Klaim Promo',
            'start_at'      => $startAt,
            'end_at'        => $endAt,
            'is_active'     => (int) $this->request->getPost('is_active'),
            'priority'      => (int) $this->request->getPost('priority'),
            'show_on'       => json_encode($showOnRoutes, JSON_UNESCAPED_SLASHES),
            'frequency'     => trim((string) $this->request->getPost('frequency')),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $this->popupModel->update($id, $data);

        (new \App\Services\CatalogService())->purgeCache();

        $this->auditLogService->log('popup.update', 'popup', (string) $id, $popup, $data);

        return redirect()->to(base_url($this->adminPath . '/konten/popup'))
            ->with('message', 'Pop-up banner promo berhasil diperbarui.');
    }

    public function deletePopup(int $id)
    {
        $popup = $this->popupModel->find($id);

        if ($popup) {
            $this->popupModel->delete($id);
            (new \App\Services\CatalogService())->purgeCache();
            $this->auditLogService->log('popup.delete', 'popup', (string) $id, $popup);
        }

        return redirect()->to(base_url($this->adminPath . '/konten/popup'))
            ->with('message', 'Pop-up promo berhasil dihapus.');
    }

    public function togglePopup(int $id)
    {
        $popup = $this->popupModel->find($id);

        if ($popup) {
            $newStatus = $popup['is_active'] ? 0 : 1;
            $this->popupModel->update($id, ['is_active' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')]);
            (new \App\Services\CatalogService())->purgeCache();
            $this->auditLogService->log('popup.toggle', 'popup', (string) $id, ['is_active' => $popup['is_active']], ['is_active' => $newStatus]);
        }

        return redirect()->to(base_url($this->adminPath . '/konten/popup'))
            ->with('message', 'Status pop-up promo berhasil diubah.');
    }
}
