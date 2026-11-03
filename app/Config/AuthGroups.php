<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The group that a newly registered user is added to.
     */
    public string $defaultGroup = 'user';

    /**
     * --------------------------------------------------------------------
     * Groups
     * --------------------------------------------------------------------
     * An associative array of the available groups in the system, where the keys
     * are the group names and the values are arrays of the group info.
     *
     * Whatever value you assign as the key will be used to refer to the group
     * when using functions such as:
     *      $user->addGroup('superadmin');
     *
     * @var array<string, array<string, string>>
     *
     * @see https://codeigniter4.github.io/shield/quick_start_guide/using_authorization/#change-available-groups for more info
     */
    public array $groups = [
        'owner' => [
            'title'       => 'Owner',
            'description' => 'Pemilik bisnis dengan akses penuh ke keuangan, pengaturan, dan kontrol sistem.',
        ],
        'operator' => [
            'title'       => 'Operator',
            'description' => 'Operator operasional transaksi dan penanganan pesanan.',
        ],
        'superadmin' => [
            'title'       => 'Super Admin',
            'description' => 'Complete control of the site.',
        ],
        'admin' => [
            'title'       => 'Admin',
            'description' => 'Day to day administrators of the site.',
        ],
        'developer' => [
            'title'       => 'Developer',
            'description' => 'Site programmers.',
        ],
        'user' => [
            'title'       => 'User',
            'description' => 'Pembeli dan pengguna terdaftar situs.',
        ],
        'beta' => [
            'title'       => 'Beta User',
            'description' => 'Has access to beta-level features.',
        ],
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------
     * The available permissions in the system.
     *
     * If a permission is not listed here it cannot be used.
     */
    public array $permissions = [
        'admin.access'        => 'Can access the admin area',
        'admin.settings'      => 'Can access and modify site settings',
        'admin.emergency'     => 'Can toggle emergency switches (stop checkout/fulfillment)',
        'admin.reports'       => 'Can view financial reports, revenue and margins',
        'orders.view'         => 'Can view customer orders and status logs',
        'orders.manage'       => 'Can retry, recheck status, and mark refund',
        'catalog.manage'      => 'Can manage games, products, margins and banners',
        'users.manage-admins' => 'Can manage other admins',
        'users.create'        => 'Can create new non-admin users',
        'users.edit'          => 'Can edit existing non-admin users',
        'users.delete'        => 'Can delete existing non-admin users',
        'beta.access'         => 'Can access beta-level features',
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions Matrix
     * --------------------------------------------------------------------
     * Maps permissions to groups.
     *
     * This defines group-level permissions.
     */
    public array $matrix = [
        'owner' => [
            'admin.*',
            'orders.*',
            'catalog.*',
            'users.*',
            'beta.*',
        ],
        'operator' => [
            'admin.access',
            'orders.view',
            'orders.manage',
            'catalog.manage',
        ],
        'superadmin' => [
            'admin.*',
            'orders.*',
            'catalog.*',
            'users.*',
            'beta.*',
        ],
        'admin' => [
            'admin.access',
            'orders.*',
            'catalog.*',
            'users.create',
            'users.edit',
            'users.delete',
            'beta.access',
        ],
        'developer' => [
            'admin.access',
            'admin.settings',
            'users.create',
            'users.edit',
            'beta.access',
        ],
        'user' => [],
        'beta' => [
            'beta.access',
        ],
    ];
}
