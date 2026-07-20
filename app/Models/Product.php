<?php

namespace App\Models;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (request('search')) {
            $search = '%' . request('search') . '%';
            $query->where(function ($query) use ($search) {
                $query->where('product_name', 'like', $search)
                      ->orWhere('product_code', 'like', $search);
            });
        }
        return $query;
    }
}
