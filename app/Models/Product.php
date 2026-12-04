<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['game_id', 'name', 'price'];

    public function game()       { return $this->belongsTo(Game::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
