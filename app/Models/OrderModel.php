<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'invoice_no',
        'user_id',
        'contact',
        'contact_type',
        'game_id',
        'product_id',
        'customer_no',
        'zone_id',
        'game_name',
        'product_name',
        'base_price',
        'sell_price',
        'fee',
        'total',
        'price_snapshot',
        'payment_method',
        'gateway',
        'gateway_ref',
        'currency',
        'status',
        'idempotency_key',
        'access_token',
        'ip_address',
        'notes',
        'paid_at',
        'completed_at',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Find order by invoice number.
     */
    public function findByInvoice(string $invoiceNo): ?array
    {
        return $this->where('invoice_no', $invoiceNo)->first();
    }

    /**
     * Find order by idempotency key.
     */
    public function findByIdempotencyKey(string $key): ?array
    {
        return $this->where('idempotency_key', $key)->first();
    }

    /**
     * Link previous guest orders to newly registered / logged in user by matching contact.
     */
    public function linkGuestOrders(int $userId, string $email, ?string $phone = null): int
    {
        $builder = $this->builder();
        $builder->where('user_id IS NULL', null, false);
        $builder->groupStart();
        $builder->where('contact', $email);
        if (!empty($phone)) {
            $builder->orWhere('contact', $phone);
        }
        $builder->groupEnd();
        $builder->update([
            'user_id'    => $userId,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->db->affectedRows();
    }
}

