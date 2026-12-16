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
            'confirmed_at' => 'datetime',
            'packing_estimated_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivery_estimated_at' => 'datetime',
            'distance_km' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * Hitung jarak garis lurus (km) menggunakan rumus Haversine.
     */
    public static function calculateDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    /**
     * Estimasi durasi pengiriman (jam) berdasarkan radius jarak dari pabrik:
     * - 1–5 km   (<= 5 km)   -> 1 jam
     * - 5–10 km  (<= 10 km)  -> 2 jam
     * - 10–15 km (> 10 km)   -> 3 jam
     */
    public function deliveryDurationHours(): int
    {
        $distance = (float) ($this->distance_km ?? 5);
        if ($distance <= 5) {
            return 1;
        }
        if ($distance <= 10) {
            return 2;
        }
        return 3;
    }

    /**
     * Otomatis memindahkan pesanan:
     * 1) "Sedang Dikemas" -> "Dalam Pengiriman" setelah estimasi waktu kemas terlewati.
     * 2) "Dalam Pengiriman" -> "Terkirim (Diterima)" setelah estimasi waktu pengiriman (2 jam / 4 jam) terlewati.
     */
    public static function syncAutomaticStatuses(): void
    {
        $now = now();

        $duePacking = static::where('shipping_status', 'packing')
            ->whereNotNull('packing_estimated_at')
            ->where('packing_estimated_at', '<=', $now)
            ->get();

        foreach ($duePacking as $order) {
            $shippedAt = $order->packing_estimated_at->copy();
            $etaHours = $order->deliveryDurationHours();
            $deliveryEta = $shippedAt->copy()->addHours($etaHours);

            if ($deliveryEta->lte($now)) {
                $order->update([
                    'shipping_status' => 'delivered',
                    'status' => 'completed',
                    'shipped_at' => $shippedAt,
                    'delivery_estimated_at' => $deliveryEta,
                ]);
            } else {
                $order->update([
                    'shipping_status' => 'shipping',
                    'status' => 'processing',
                    'shipped_at' => $shippedAt,
                    'delivery_estimated_at' => $deliveryEta,
                ]);
            }
        }

        static::where('shipping_status', 'shipping')
            ->whereNotNull('delivery_estimated_at')
            ->where('delivery_estimated_at', '<=', $now)
            ->update([
                'shipping_status' => 'delivered',
                'status' => 'completed',
            ]);
    }

    /**
     * Cek apakah saat ini berada dalam jam operasional open order daring (07:00 - 16:00 WIB).
     */
    public static function isOrderOpen(): bool
    {
        $nowWib = now()->timezone('Asia/Jakarta');
        $open = (int) config('tahuflow.order_open_hour', 7);
        $close = (int) config('tahuflow.order_close_hour', 16);

        $hour = (int) $nowWib->format('G');
        $minute = (int) $nowWib->format('i');

        if ($hour < $open) {
            return false;
        }
        if ($hour > $close || ($hour === $close && $minute > 0)) {
            return false;
        }

        return true;
    }

    /**
     * Hitung waktu selesai dikemas (30 menit) / estimasi mulai pengiriman otomatis:
     * - Jam operasional (07:00 - 15:00 WIB, last pengiriman kurir 15:00)
     *   & estimasi tiba (waktu konfirmasi + 30 menit kemas + durasi kirim) <= 16:00 WIB : dikirim hari yang sama
     * - Lewat jam 15:00 WIB atau estimasi tiba melebihi jam kerja (16:00 WIB) : dikirim besok mulai 07:00 WIB
     */
    public function packingEstimateFrom(\Illuminate\Support\Carbon $confirmedAt): \Illuminate\Support\Carbon
    {
        $openHour = (int) config('tahuflow.order_open_hour', 7);
        $closeHour = (int) config('tahuflow.order_close_hour', 16);
        $lastDispatchHour = 15;

        $confirmedWib = $confirmedAt->copy()->timezone('Asia/Jakarta');
        $durationHours = $this->deliveryDurationHours();

        $openLimit = $confirmedWib->copy()->setTime($openHour, 0, 0);
        $lastDispatchLimit = $confirmedWib->copy()->setTime($lastDispatchHour, 0, 0);
        $closeLimit = $confirmedWib->copy()->setTime($closeHour, 0, 0);

        $packingDoneWib = $confirmedWib->copy()->addMinutes(30);
        $estimatedArrivalWib = $packingDoneWib->copy()->addHours($durationHours);

        if (
            $confirmedWib->gte($openLimit)
            && $packingDoneWib->lte($lastDispatchLimit)
            && $estimatedArrivalWib->lte($closeLimit)
        ) {
            return $packingDoneWib->copy()->utc();
        }

        // Jika masih dini hari (< 07:00 WIB), kirim pagi hari ini jam 07:00; selain itu besok jam 07:00
        $targetDay = $confirmedWib->lt($openLimit)
            ? $confirmedWib->copy()
            : $confirmedWib->copy()->addDay();

        return $targetDay->setTime($openHour, 0, 0)->utc();
    }

    /**
     * Teks ringkas estimasi pengemasan / pengiriman untuk ditampilkan di Admin & Pelanggan.
     */
    public function getTrackingEstimateAttribute(): ?string
    {
        if ($this->shipping_status === 'packing' && $this->packing_estimated_at) {
            $etaWib = $this->packing_estimated_at->copy()->timezone('Asia/Jakarta');
            $nowWib = now()->timezone('Asia/Jakarta');
            if ($etaWib->isSameDay($nowWib)) {
                return "Dikirim hari ini est " . $etaWib->format('H.i');
            }
            return "Dikirim besok est " . $etaWib->format('H.i');
        }

        if ($this->shipping_status === 'shipping' && $this->delivery_estimated_at) {
            $distance = number_format((float) ($this->distance_km ?? 5), 1, ',', '.');
            $eta = $this->delivery_estimated_at->timezone('Asia/Jakarta')->format('H.i');
            return "Tiba est {$eta} ({$distance} km)";
        }

        if ($this->shipping_status === 'delivered' && $this->delivery_estimated_at) {
            $eta = $this->delivery_estimated_at->timezone('Asia/Jakarta')->format('d M, H.i');
            return "Diterima {$eta} WIB";
        }

        return null;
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
            'delivered' => 'Telah Dikirim',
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
