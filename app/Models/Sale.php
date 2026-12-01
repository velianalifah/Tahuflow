<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Label status pesanan & pengiriman yang seragam untuk Admin & Pelanggan.
     */
    public function getShippingLabelAttribute(): string
    {
        $shipping = $this->shipping_status ?: match ($this->status) {
            'pending' => 'waiting',
            'processing' => 'packing',
            'completed', 'paid' => 'delivered',
            'cancelled' => 'cancelled',
            default => 'waiting',
        };

        return match ($shipping) {
            'waiting' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi Admin',
            'packing' => 'Sedang Dikemas',
            'shipping' => 'Dalam Pengiriman',
            'delivered' => 'Selesai / Diterima',
            'rejected' => 'Ditolak Admin',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($shipping),
        };
    }

    public function getPaymentLabelAttribute(): string
    {
        $payment = $this->payment_status ?: ($this->status === 'paid' || $this->status === 'completed' ? 'paid' : 'unpaid');

        return match ($payment) {
            'paid' => 'Lunas (Transfer Bank)',
            'unpaid' => 'Menunggu Pembayaran',
            'failed' => 'Pembayaran Gagal',
            'expired' => 'Kedaluwarsa',
            default => ucfirst($payment),
        };
    }
}
