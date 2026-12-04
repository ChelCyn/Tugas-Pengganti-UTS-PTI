<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = ['Menunggu', 'Diproses', 'Selesai', 'Batal'];
    protected $fillable = ['code', 'customer_id', 'status', 'order_date'];
    protected $casts = ['order_date' => 'date'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function items()    { return $this->hasMany(OrderItem::class); }

    // Total = jumlah (harga x qty) seluruh item
    public function getTotalAttribute(): int
    {
        return (int) $this->items->sum(fn ($i) => $i->price * $i->quantity);
    }
}
