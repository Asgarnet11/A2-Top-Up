<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GameModel;
use App\Models\ProductModel;
use App\Models\ProductPriceHistoryModel;
use App\Services\AuditLogService;
use Config\A2Topup;

class CatalogController extends BaseController
{
    protected string $adminPath;
    protected GameModel $gameModel;
    protected ProductModel $productModel;
    protected ProductPriceHistoryModel $priceHistoryModel;
    protected AuditLogService $auditLogService;

    public function __construct()
    {
        /** @var A2Topup $config */
        $config = config('A2Topup');
        $this->adminPath = $config->adminPath ?? 'admin-cp';
        $this->gameModel = new GameModel();
        $this->productModel = new ProductModel();
        $this->priceHistoryModel = new ProductPriceHistoryModel();
        $this->auditLogService = new AuditLogService();
    }

    /**
     * List all games.
     */
    public function games()
    {
        $db = \Config\Database::connect();
        $games = $db->table('games')
            ->select('games.*, COUNT(products.id) as product_count')
            ->join('products', 'products.game_id = games.id', 'left')
            ->groupBy('games.id')
            ->orderBy('games.sort_order', 'ASC')
            ->orderBy('games.name', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/catalog/games', [
            'adminPath' => $this->adminPath,
            'games'     => $games,
        ]);
    }

    /**
     * Show create game form.
     */
    public function createGame()
    {
        return view('admin/catalog/game_form', [
            'adminPath' => $this->adminPath,
            'game'      => null,
            'isEdit'    => false,
        ]);
    }

    /**
     * Store new game.
     */
    public function storeGame()
    {
        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'slug'             => 'required|alpha_dash|is_unique[games.slug]',
            'category'         => 'required|max_length[50]',
            'user_id_label'    => 'required|max_length[50]',
            'status'           => 'in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: periksa input Anda.');
        }

        $data = [
            'name'          => trim((string) $this->request->getPost('name')),
            'slug'          => strtolower(trim((string) $this->request->getPost('slug'))),
            'category'      => trim((string) $this->request->getPost('category')),
            'publisher'     => trim((string) $this->request->getPost('publisher')) ?: null,
            'image'         => trim((string) ($this->request->getPost('image') ?: $this->request->getPost('icon'))) ?: null,
            'has_zone'      => (int) ($this->request->getPost('has_zone') ?? $this->request->getPost('has_zone_id') ?? 0),
            'zone_label'    => trim((string) $this->request->getPost('zone_label')) ?: 'Server / Zone ID',
            'user_id_label' => trim((string) $this->request->getPost('user_id_label')) ?: 'User ID',
            'rules_regex'   => trim((string) ($this->request->getPost('rules_regex') ?: $this->request->getPost('validation_regex'))) ?: '^[0-9]{4,12}$',
            'instructions'  => trim((string) $this->request->getPost('instructions')) ?: null,
            'status'        => (string) ($this->request->getPost('status') ?? 'active'),
            'is_popular'    => (int) ($this->request->getPost('is_popular') ?? 0),
            'sort_order'    => (int) ($this->request->getPost('sort_order') ?? 0),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $id = $this->gameModel->insert($data);

        (new \App\Services\CatalogService())->purgeCache($data['slug']);

        $this->auditLogService->log(
            'game.create',
            'game',
            (string) $id,
            null,
            $data
        );

        return redirect()->to(base_url($this->adminPath . '/katalog/game'))
            ->with('message', 'Game "' . esc($data['name']) . '" berhasil ditambahkan.');
    }

    /**
     * Show edit game form.
     */
    public function editGame(int $id)
    {
        $game = $this->gameModel->find($id);

        if (! $game) {
            return redirect()->to(base_url($this->adminPath . '/katalog/game'))
                ->with('error', 'Game tidak ditemukan.');
        }

        return view('admin/catalog/game_form', [
            'adminPath' => $this->adminPath,
            'game'      => $game,
            'isEdit'    => true,
        ]);
    }

    /**
     * Update existing game.
     */
    public function updateGame(int $id)
    {
        $game = $this->gameModel->find($id);

        if (! $game) {
            return redirect()->to(base_url($this->adminPath . '/katalog/game'))
                ->with('error', 'Game tidak ditemukan.');
        }

        $rules = [
            'name'          => 'required|min_length[2]|max_length[100]',
            'slug'          => "required|alpha_dash|is_unique[games.slug,id,{$id}]",
            'category'      => 'required|max_length[50]',
            'user_id_label' => 'required|max_length[50]',
            'status'        => 'in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: periksa input Anda.');
        }

        $data = [
            'name'          => trim((string) $this->request->getPost('name')),
            'slug'          => strtolower(trim((string) $this->request->getPost('slug'))),
            'category'      => trim((string) $this->request->getPost('category')),
            'publisher'     => trim((string) $this->request->getPost('publisher')) ?: null,
            'image'         => trim((string) ($this->request->getPost('image') ?: $this->request->getPost('icon'))) ?: ($game['image'] ?? null),
            'has_zone'      => (int) ($this->request->getPost('has_zone') ?? $this->request->getPost('has_zone_id') ?? ($game['has_zone'] ?? 0)),
            'zone_label'    => trim((string) $this->request->getPost('zone_label')) ?: 'Server / Zone ID',
            'user_id_label' => trim((string) $this->request->getPost('user_id_label')) ?: 'User ID',
            'rules_regex'   => trim((string) ($this->request->getPost('rules_regex') ?: $this->request->getPost('validation_regex'))) ?: ($game['rules_regex'] ?? '^[0-9]{4,12}$'),
            'instructions'  => trim((string) $this->request->getPost('instructions')) ?: null,
            'status'        => (string) ($this->request->getPost('status') ?? 'active'),
            'is_popular'    => (int) ($this->request->getPost('is_popular') ?? 0),
            'sort_order'    => (int) ($this->request->getPost('sort_order') ?? 0),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $this->gameModel->update($id, $data);

        (new \App\Services\CatalogService())->purgeCache($data['slug']);

        $this->auditLogService->log(
            'game.update',
            'game',
            (string) $id,
            $game,
            $data
        );

        return redirect()->to(base_url($this->adminPath . '/katalog/game'))
            ->with('message', 'Game "' . esc($data['name']) . '" berhasil diperbarui.');
    }

    /**
     * List products (denominations) for a game.
     */
    public function products(int $gameId)
    {
        $game = $this->gameModel->find($gameId);

        if (! $game) {
            return redirect()->to(base_url($this->adminPath . '/katalog/game'))
                ->with('error', 'Game tidak ditemukan.');
        }

        $products = $this->productModel->where('game_id', $gameId)
            ->orderBy('sell_price', 'ASC')
            ->findAll();

        return view('admin/catalog/products', [
            'adminPath' => $this->adminPath,
            'game'      => $game,
            'products'  => $products,
        ]);
    }

    /**
     * Show create product form.
     */
    public function createProduct(int $gameId)
    {
        $game = $this->gameModel->find($gameId);

        if (! $game) {
            return redirect()->to(base_url($this->adminPath . '/katalog/game'))
                ->with('error', 'Game tidak ditemukan.');
        }

        return view('admin/catalog/product_form', [
            'adminPath' => $this->adminPath,
            'game'      => $game,
            'product'   => null,
            'isEdit'    => false,
        ]);
    }

    /**
     * Store new product with Margin Guard check.
     */
    public function storeProduct(int $gameId)
    {
        $game = $this->gameModel->find($gameId);

        if (! $game) {
            return redirect()->to(base_url($this->adminPath . '/katalog/game'))
                ->with('error', 'Game tidak ditemukan.');
        }

        $rules = [
            'name'         => 'required|max_length[100]',
            'provider_sku' => 'required|max_length[100]',
            'base_price'   => 'required|numeric|greater_than_equal_to[0]',
            'margin_type'  => 'in_list[percentage,fixed]',
            'margin_value' => 'required|numeric',
            'status'       => 'in_list[active,inactive,empty]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: periksa data nominal.');
        }

        $basePrice = (float) $this->request->getPost('base_price');
        $marginType = (string) $this->request->getPost('margin_type');
        $marginValue = (float) $this->request->getPost('margin_value');
        $status = (string) $this->request->getPost('status');

        // Calculate sell price
        if ($marginType === 'percentage') {
            $marginAmount = round(($basePrice * $marginValue) / 100);
            $sellPrice = $basePrice + $marginAmount;
        } else {
            $sellPrice = $basePrice + $marginValue;
        }

        $warningMessage = null;

        // MARGIN GUARD: Auto-hide if negative margin detected!
        if ($sellPrice < $basePrice) {
            $status = 'inactive';
            $warningMessage = 'Peringatan Keamanan: Terdeteksi margin negatif! Produk otomatis dinonaktifkan (status inactive) demi melindungi saldo.';

            $this->auditLogService->log(
                'alert.negative_margin',
                'product',
                'new',
                null,
                [
                    'game_id'      => $gameId,
                    'name'         => $this->request->getPost('name'),
                    'base_price'   => $basePrice,
                    'sell_price'   => $sellPrice,
                    'margin_value' => $marginValue,
                    'action_taken' => 'forced_inactive',
                ]
            );
        }

        $data = [
            'game_id'      => $gameId,
            'name'         => trim((string) $this->request->getPost('name')),
            'provider_sku' => trim((string) $this->request->getPost('provider_sku')),
            'base_price'   => $basePrice,
            'margin_type'  => $marginType,
            'margin_value' => $marginValue,
            'sell_price'   => $sellPrice,
            'status'       => $status,
            'is_promo'     => (int) $this->request->getPost('is_promo'),
            'promo_price'  => $this->request->getPost('promo_price') ? (float) $this->request->getPost('promo_price') : null,
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        $id = $this->productModel->insert($data);

        (new \App\Services\CatalogService())->purgeCache($game['slug'] ?? null);

        $this->auditLogService->log(
            'product.create',
            'product',
            (string) $id,
            null,
            $data
        );

        $redirect = redirect()->to(base_url($this->adminPath . '/katalog/game/' . $gameId . '/nominal'));

        if ($warningMessage) {
            return $redirect->with('warning', $warningMessage);
        }

        return $redirect->with('message', 'Nominal berhasil ditambahkan.');
    }

    /**
     * Show edit product form.
     */
    public function editProduct(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            return redirect()->to(base_url($this->adminPath . '/katalog/game'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $game = $this->gameModel->find($product['game_id']);

        return view('admin/catalog/product_form', [
            'adminPath' => $this->adminPath,
            'game'      => $game,
            'product'   => $product,
            'isEdit'    => true,
        ]);
    }

    /**
     * Update product with Margin Guard check.
     */
    public function updateProduct(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            return redirect()->to(base_url($this->adminPath . '/katalog/game'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'name'         => 'required|max_length[100]',
            'provider_sku' => 'required|max_length[100]',
            'base_price'   => 'required|numeric|greater_than_equal_to[0]',
            'margin_type'  => 'in_list[percentage,fixed]',
            'margin_value' => 'required|numeric',
            'status'       => 'in_list[active,inactive,empty]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: periksa data nominal.');
        }

        $basePrice = (float) $this->request->getPost('base_price');
        $marginType = (string) $this->request->getPost('margin_type');
        $marginValue = (float) $this->request->getPost('margin_value');
        $status = (string) $this->request->getPost('status');

        // Calculate sell price
        if ($marginType === 'percentage') {
            $marginAmount = round(($basePrice * $marginValue) / 100);
            $sellPrice = $basePrice + $marginAmount;
        } else {
            $sellPrice = $basePrice + $marginValue;
        }

        $warningMessage = null;

        // MARGIN GUARD: Auto-hide if negative margin detected!
        if ($sellPrice < $basePrice) {
            $status = 'inactive';
            $warningMessage = 'Peringatan Keamanan: Terdeteksi margin negatif! Produk otomatis dinonaktifkan (status inactive) demi melindungi saldo.';

            $this->auditLogService->log(
                'alert.negative_margin',
                'product',
                (string) $id,
                $product,
                [
                    'base_price'   => $basePrice,
                    'sell_price'   => $sellPrice,
                    'margin_value' => $marginValue,
                    'action_taken' => 'forced_inactive',
                ]
            );
        }

        $data = [
            'name'         => trim((string) $this->request->getPost('name')),
            'provider_sku' => trim((string) $this->request->getPost('provider_sku')),
            'base_price'   => $basePrice,
            'margin_type'  => $marginType,
            'margin_value' => $marginValue,
            'sell_price'   => $sellPrice,
            'status'       => $status,
            'is_promo'     => (int) $this->request->getPost('is_promo'),
            'promo_price'  => $this->request->getPost('promo_price') ? (float) $this->request->getPost('promo_price') : null,
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        $this->productModel->update($id, $data);

        $game = $this->gameModel->find((int) $product['game_id']);
        (new \App\Services\CatalogService())->purgeCache($game['slug'] ?? null);

        // Record price history if price changed
        if ((float) $product['sell_price'] !== $sellPrice || (float) $product['base_price'] !== $basePrice) {
            $this->priceHistoryModel->insert([
                'product_id'     => $id,
                'old_base_price' => (float) $product['base_price'],
                'new_base_price' => $basePrice,
                'old_sell_price' => (float) $product['sell_price'],
                'new_sell_price' => $sellPrice,
                'change_reason'  => 'Diubah manual oleh admin (' . (auth()->user()->username ?? 'admin') . ')',
                'created_at'     => date('Y-m-d H:i:s'),
            ]);
        }

        $this->auditLogService->log(
            'product.update',
            'product',
            (string) $id,
            $product,
            $data
        );

        $redirect = redirect()->to(base_url($this->adminPath . '/katalog/game/' . $product['game_id'] . '/nominal'));

        if ($warningMessage) {
            return $redirect->with('warning', $warningMessage);
        }

        return $redirect->with('message', 'Nominal berhasil diperbarui.');
    }
}
