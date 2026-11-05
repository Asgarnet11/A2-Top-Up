<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSecurityLessonsTables extends Migration
{
    public function up(): void
    {
        // 1. Alter orders table to add gateway, gateway_ref, currency safely
        if (! $this->db->fieldExists('gateway', 'orders')) {
            $this->forge->addColumn('orders', [
                'gateway' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                    'after'      => 'payment_method',
                ],
            ]);
        }
        if (! $this->db->fieldExists('gateway_ref', 'orders')) {
            $this->forge->addColumn('orders', [
                'gateway_ref' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'gateway',
                ],
            ]);
        }
        if (! $this->db->fieldExists('currency', 'orders')) {
            $this->forge->addColumn('orders', [
                'currency' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 10,
                    'default'    => 'IDR',
                    'after'      => 'total',
                ],
            ]);
        }
        if (! $this->db->fieldExists('ip_address', 'orders')) {
            $this->forge->addColumn('orders', [
                'ip_address' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 45,
                    'null'       => true,
                    'after'      => 'access_token',
                ],
            ]);
        }

        // 2. Outbox Jobs table (Transactional Outbox Pattern)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'order_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'job_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'fulfillment',
            ],
            'payload' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'processing', 'completed', 'failed'],
                'default'    => 'pending',
            ],
            'attempts' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'last_error' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'available_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'completed_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addKey(['status', 'available_at']);
        $this->forge->createTable('outbox_jobs', true);

        // 3. Promos Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'discount_type' => [
                'type'       => 'ENUM',
                'constraint' => ['fixed', 'percentage'],
                'default'    => 'fixed',
            ],
            'discount_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
            ],
            'min_order_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
            ],
            'quota_total' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'quota_remaining' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'start_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'end_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('promos', true);

        // 4. Promo Redemptions Table (Atomic & Race Condition Immune)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'promo_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'contact_hash' => [
                'type'       => 'CHAR',
                'constraint' => 64,
            ],
            'order_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'discount_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['promo_id', 'contact_hash'], 'uq_promo_contact');
        $this->forge->addKey('order_id');
        $this->forge->createTable('promo_redemptions', true);

        // 5. Risk Events Table
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'event_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'ip_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
            ],
            'contact_hash' => [
                'type'       => 'CHAR',
                'constraint' => 64,
                'null'       => true,
            ],
            'severity' => [
                'type'       => 'ENUM',
                'constraint' => ['low', 'medium', 'high', 'critical'],
                'default'    => 'medium',
            ],
            'details' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'action_taken' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'logged',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ip_address');
        $this->forge->addKey('contact_hash');
        $this->forge->addKey('created_at');
        $this->forge->createTable('risk_events', true);

        // 6. Admin Approvals Table (Two-person rule for large refunds / bulk margin changes)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'action_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'target_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
            ],
            'details' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'requested_by' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'approved_by' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'approved', 'rejected'],
                'default'    => 'pending',
            ],
            'rejection_reason' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->createTable('admin_approvals', true);

        // 7. Reconciliation Runs Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'run_date' => [
                'type' => 'DATE',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['balanced', 'discrepancy_found', 'error'],
                'default'    => 'balanced',
            ],
            'total_orders' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'total_paid' => [
                'type'       => 'DECIMAL',
                'constraint' => '14,2',
                'default'    => 0.00,
            ],
            'total_gateway' => [
                'type'       => 'DECIMAL',
                'constraint' => '14,2',
                'default'    => 0.00,
            ],
            'total_provider' => [
                'type'       => 'DECIMAL',
                'constraint' => '14,2',
                'default'    => 0.00,
            ],
            'discrepancy_count' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'details' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('run_date');
        $this->forge->createTable('reconciliation_runs', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('reconciliation_runs', true);
        $this->forge->dropTable('admin_approvals', true);
        $this->forge->dropTable('risk_events', true);
        $this->forge->dropTable('promo_redemptions', true);
        $this->forge->dropTable('promos', true);
        $this->forge->dropTable('outbox_jobs', true);
        $this->forge->dropColumn('orders', ['gateway', 'gateway_ref', 'currency']);
    }
}
