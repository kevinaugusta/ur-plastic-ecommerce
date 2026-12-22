<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'order_number', 'recipient_name', 'email', 'phone',
        'address', 'city', 'province', 'postal_code', 'company',
        'shipping_method', 'shipping_cost', 'subtotal', 'discount_amount',
        'total', 'promo_code', 'special_note', 'payment_method',
        'payment_status', 'order_status', 'paid_at', 'invoice_number',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public static function generateOrderNumber()
    {
        $date = now()->format('Ymd');
        $last = self::whereDate('created_at', today())->count() + 1;
        return 'UR-' . $date . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'confirmed' => 'info',
            'processing' => 'primary',
            'shipped' => 'secondary',
            'delivered' => 'success',
            'cancelled' => 'danger',
        ];
        return $badges[$this->order_status] ?? 'secondary';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Pending',
            'confirmed' => 'Dikonfirmasi',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'delivered' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        return $labels[$this->order_status] ?? $this->order_status;
    }

    public function getPaymentMethodLabelAttribute()
    {
        $labels = [
            'bca_va' => 'BCA Virtual Account',
            'bri_va' => 'BRI Virtual Account',
            'cimb_va' => 'CIMB Virtual Account',
            'mandiri_va' => 'Mandiri Virtual Account',
            'qris' => 'QRIS',
        ];
        return $labels[$this->payment_method] ?? $this->payment_method;
    }
}
