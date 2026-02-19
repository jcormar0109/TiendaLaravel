<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceDetail extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceDetailFactory> */
    use HasFactory;
    protected $table = 'invoice_details';
    protected $fillable = [
        'invoice_id',
        'book_id',
        'isbn',
        'title',
        'price',
        'quantity',
        'total',
        'total_tax',
        'total_with_tax',
    ];
}
