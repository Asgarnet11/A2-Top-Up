<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class FaqModel extends Model
{
    protected $table            = 'faqs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'question',
        'answer',
        'category',
        'sort_order',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';

    public function getActiveFaqs(?string $category = null): array
    {
        $builder = $this->where('is_active', 1);

        if ($category !== null && $category !== '') {
            $builder->where('category', $category);
        }

        return $builder->orderBy('sort_order', 'ASC')
            ->findAll();
    }
}

