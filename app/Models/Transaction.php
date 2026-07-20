<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (request('search')) {
            $search = '%' . request('search') . '%';
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('product_name','like',$search)
                  ->orWhere('product_code','like',$search);
            });
        }
        return $query;
    }
}
