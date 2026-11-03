<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\BannerModel;
use App\Models\GameModel;
use App\Models\OrderModel;
use App\Models\OrderStatusLogModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\UserGameAccountModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    protected OrderModel $orderModel;
    protected GameModel $gameModel;
    protected ProductModel $productModel;
    protected BannerModel $bannerModel;
    protected PaymentModel $paymentModel;
    protected UserGameAccountModel $userGameAccountModel;

    public function __construct()
    {
        $this->orderModel            = new OrderModel();
        $this->gameModel             = new GameModel();
        $this->productModel          = new ProductModel();
        $this->bannerModel           = new BannerModel();
        $this->paymentModel          = new PaymentModel();
        $this->userGameAccountModel  = new UserGameAccountModel();
    }

    /**
     * Customer Dashboard Home (/dashboard)
     */
    public function index(): string
    {
        $userId = (int) auth()->id();
        $userEmail = (string) (auth()->user()->email ?? '');

        // Auto-link any previous guest orders made with user email
        if ($userEmail !== '') {
            $this->orderModel->linkGuestOrders($userId, $userEmail);
        }

        // 1. User's Recent Orders ("Terakhir Dibeli")
        $recentOrders = $this->orderModel
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll(4);

        // 2. Recommendations ("Mungkin Anda Suka")
        $popularGames = $this->gameModel->getPopularGames(4);

        // 3. Carousel Banners
        $banners = $this->bannerModel->getActiveBanners('hero');

        // 4. Quick Account Statistics
        $totalOrders = $this->orderModel->where('user_id', $userId)->countAllResults();
        $totalSuccess = $this->orderModel->where('user_id', $userId)->where('status', 'SUCCESS')->countAllResults();

        $spendRow = $this->orderModel
            ->selectSum('total')
            ->where('user_id', $userId)
            ->where('status', 'SUCCESS')
            ->first();
        $totalSpend = (float) ($spendRow['total'] ?? 0);

        $savedAccountsCount = $this->userGameAccountModel->where('user_id', $userId)->countAllResults();

        return view('dashboard/index', [
            'title'              => 'Dashboard - A2 Topup Game',
            'recentOrders'       => $recentOrders,
            'popularGames'       => $popularGames,
            'banners'            => $banners,
            'totalOrders'        => $totalOrders,
            'totalSuccess'       => $totalSuccess,
            'totalSpend'         => $totalSpend,
            'savedAccountsCount' => $savedAccountsCount,
        ]);
    }

    /**
     * Dashboard Game List (/dashboard/games)
     */
    public function games(): string
    {
        $query = trim((string) $this->request->getGet('q'));
        $category = trim((string) $this->request->getGet('category'));

        $builder = $this->gameModel->where('status', 'active');

        if ($category !== '' && $category !== 'all') {
            $builder->where('category', $category);
        }

        if ($query !== '') {
            $builder->groupStart()
                ->like('name', $query)
                ->orLike('publisher', $query)
                ->groupEnd();
        }

        $games = $builder->orderBy('sort_order', 'ASC')->findAll();

        return view('dashboard/games', [
            'title'            => 'Daftar Game - A2 Topup Game',
            'games'            => $games,
            'currentQuery'     => $query,
            'currentCategory'  => $category !== '' ? $category : 'all',
        ]);
    }

    /**
     * Purchase History (/dashboard/transaksi)
     * Strictly scopes query to current user_id (IDOR prevention).
     */
    public function transactions(): string
    {
        $userId = (int) auth()->id();
        $status = trim((string) $this->request->getGet('status'));
        $search = trim((string) $this->request->getGet('q'));

        $builder = $this->orderModel->where('user_id', $userId);

        if ($status !== '' && $status !== 'all') {
            $builder->where('status', $status);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('invoice_no', $search)
                ->orLike('game_name', $search)
                ->orLike('product_name', $search)
                ->orLike('customer_no', $search)
                ->groupEnd();
        }

        $orders = $builder->orderBy('id', 'DESC')->paginate(10);
        $pager = $this->orderModel->pager;

        return view('dashboard/transactions', [
            'title'         => 'Riwayat Pembelian - A2 Topup Game',
            'orders'        => $orders,
            'pager'         => $pager,
            'currentStatus' => $status !== '' ? $status : 'all',
            'searchQuery'   => $search,
        ]);
    }

    /**
     * Transaction Detail (/dashboard/transaksi/{invoice})
     * Verifies ownership: user can ONLY view their own orders.
     */
    public function transactionDetail(string $invoice): string
    {
        $userId = (int) auth()->id();

        $order = $this->orderModel->findByInvoice($invoice);
        if ($order === null) {
            throw PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        // Strict IDOR Protection: ensure order belongs to this authenticated user
        if ((int) ($order['user_id'] ?? 0) !== $userId) {
            log_message('critical', sprintf('[Security] IDOR attempt blocked: User #%d tried to access Order #%s owned by User #%s', $userId, $invoice, $order['user_id'] ?? 'guest'));
            throw PageNotFoundException::forPageNotFound('Anda tidak memiliki izin untuk melihat transaksi ini.');
        }

        $payment = $this->paymentModel->findByOrderId((int) $order['id']);
        $statusLogs = (new OrderStatusLogModel())->getLogsForOrder((int) $order['id']);

        return view('dashboard/transaction_detail', [
            'title'      => 'Detail Transaksi ' . $order['invoice_no'],
            'order'      => $order,
            'payment'    => $payment,
            'statusLogs' => $statusLogs,
        ]);
    }

    /**
     * Payments History (/dashboard/pembayaran)
     */
    public function payments(): string
    {
        $userId = (int) auth()->id();

        // Get payments for orders owned by user
        $payments = $this->paymentModel
            ->select('payments.*, orders.invoice_no, orders.game_name, orders.product_name')
            ->join('orders', 'orders.id = payments.order_id')
            ->where('orders.user_id', $userId)
            ->orderBy('payments.id', 'DESC')
            ->paginate(10);

        return view('dashboard/payments', [
            'title'    => 'Riwayat Pembayaran - A2 Topup Game',
            'payments' => $payments,
            'pager'    => $this->paymentModel->pager,
        ]);
    }

    /**
     * Notifications (/dashboard/notifikasi)
     */
    public function notifications(): string
    {
        $userId = (int) auth()->id();

        $notifications = (new OrderStatusLogModel())
            ->select('order_status_logs.*, orders.invoice_no, orders.game_name, orders.product_name')
            ->join('orders', 'orders.id = order_status_logs.order_id')
            ->where('orders.user_id', $userId)
            ->orderBy('order_status_logs.id', 'DESC')
            ->paginate(15);

        return view('dashboard/notifications', [
            'title'         => 'Notifikasi - A2 Topup Game',
            'notifications' => $notifications,
            'pager'         => (new OrderStatusLogModel())->pager,
        ]);
    }

    /**
     * Saved Game Accounts / Favorites (/dashboard/favorit)
     */
    public function favorites(): string
    {
        $userId = (int) auth()->id();
        $accounts = $this->userGameAccountModel->getUserAccounts($userId);
        $games = $this->gameModel->getActiveGames();

        return view('dashboard/favorites', [
            'title'    => 'Akun Game Tersimpan - A2 Topup Game',
            'accounts' => $accounts,
            'games'    => $games,
        ]);
    }

    /**
     * Save a new favorite game account (POST /dashboard/favorit)
     */
    public function addFavorite(): RedirectResponse
    {
        $userId = (int) auth()->id();

        $rules = [
            'game_id'     => 'required|is_natural_no_zero',
            'customer_no' => 'required|min_length[3]|max_length[100]',
            'zone_id'     => 'permit_empty|max_length[50]',
            'nickname'    => 'permit_empty|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->userGameAccountModel->insert([
            'user_id'     => $userId,
            'game_id'     => (int) $this->request->getPost('game_id'),
            'customer_no' => trim((string) $this->request->getPost('customer_no')),
            'zone_id'     => $this->request->getPost('zone_id') ? trim((string) $this->request->getPost('zone_id')) : null,
            'nickname'    => $this->request->getPost('nickname') ? trim((string) $this->request->getPost('nickname')) : null,
        ]);

        return redirect()->to(base_url('dashboard/favorit'))->with('message', 'Akun game berhasil disimpan.');
    }

    /**
     * Delete a favorite game account (POST /dashboard/favorit/delete/{id})
     * IDOR protection: checks ownership before deleting.
     */
    public function deleteFavorite(int $id): RedirectResponse
    {
        $userId = (int) auth()->id();

        $account = $this->userGameAccountModel->find($id);
        if ($account === null || (int) $account['user_id'] !== $userId) {
            return redirect()->back()->with('error', 'Akun game tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $this->userGameAccountModel->delete($id);

        return redirect()->to(base_url('dashboard/favorit'))->with('message', 'Akun game berhasil dihapus.');
    }
}
