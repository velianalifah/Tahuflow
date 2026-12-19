<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PelangganEndToEndTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure open order window is open during automated tests regardless of clock time
        config([
            'tahuflow.order_open_hour'          => 0,
            'tahuflow.order_close_hour'         => 24,
            'tahuflow.payment_gateway_mode'     => 'sandbox',
            'tahuflow.payment_gateway_secret'   => 'test-gateway-secret-key',
            'tahuflow.payment_gateway_endpoint' => '',
        ]);
    }

    public function test_login_active_inactive_wrong_password_and_role_redirect(): void
    {
        $admin = User::factory()->admin()->create([
            'email'     => 'admin@adr.test',
            'password'  => Hash::make('admin123'),
            'is_active' => true,
        ]);

        $pelanggan = User::factory()->create([
            'email'     => 'budi@adr.test',
            'password'  => Hash::make('budi123'),
            'role'      => 'pelanggan',
            'is_active' => true,
        ]);

        User::factory()->inactive()->create([
            'email'     => 'nonaktif@adr.test',
            'password'  => Hash::make('budi123'),
            'role'      => 'pelanggan',
        ]);

        // Wrong password
        $this->from('/login')->post('/login', [
            'email'    => 'budi@adr.test',
            'password' => 'salah123',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();

        // Inactive account
        $this->from('/login')->post('/login', [
            'email'    => 'nonaktif@adr.test',
            'password' => 'budi123',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();

        // Active pelanggan -> pelanggan.dashboard
        $this->post('/login', [
            'email'    => 'budi@adr.test',
            'password' => 'budi123',
        ])->assertRedirect(route('pelanggan.dashboard'));
        $this->assertAuthenticatedAs($pelanggan);

        // Logout -> /login and block protected routes
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('pelanggan.dashboard'))->assertRedirect(route('login'));

        // Active admin -> admin dashboard
        $this->post('/login', [
            'email'    => 'admin@adr.test',
            'password' => 'admin123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_role_access_restrictions_and_deactivated_middleware(): void
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan', 'is_active' => true]);
        $admin = User::factory()->admin()->create(['is_active' => true]);
        $deactivated = User::factory()->inactive()->create(['role' => 'pelanggan']);

        // Pelanggan cannot access Admin URLs
        $this->actingAs($pelanggan)->get(route('dashboard'))->assertForbidden();
        $this->actingAs($pelanggan)->get(route('products.index'))->assertForbidden();
        $this->actingAs($pelanggan)->get(route('sales.index'))->assertForbidden();
        $this->actingAs($pelanggan)->get(route('customers.index'))->assertForbidden();
        $this->actingAs($pelanggan)->get(route('reports.sales'))->assertForbidden();

        // Admin cannot access Pelanggan URLs
        $this->actingAs($admin)->get(route('pelanggan.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('pelanggan.catalog'))->assertForbidden();
        $this->actingAs($admin)->get(route('pelanggan.orderForm'))->assertForbidden();
        $this->actingAs($admin)->get(route('pelanggan.orders'))->assertForbidden();

        // Deactivated user gets logged out by CheckRole
        $this->actingAs($deactivated)
            ->get(route('pelanggan.dashboard'))
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_pelanggan_can_change_password_with_validation(): void
    {
        $pelanggan = User::factory()->create([
            'email'     => 'ubah@adr.test',
            'password'  => Hash::make('sandilama'),
            'role'      => 'pelanggan',
            'is_active' => true,
        ]);

        // Wrong current password
        $this->actingAs($pelanggan)
            ->from(route('profile.edit'))
            ->post(route('password.update'), [
                'current_password'      => 'tidaksama',
                'password'              => 'sandibaru1',
                'password_confirmation' => 'sandibaru1',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('current_password');

        // Confirmation mismatch
        $this->actingAs($pelanggan)
            ->from(route('profile.edit'))
            ->post(route('password.update'), [
                'current_password'      => 'sandilama',
                'password'              => 'sandibaru1',
                'password_confirmation' => 'beda1234',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('password');

        // Successful password change
        $this->actingAs($pelanggan)
            ->from(route('profile.edit'))
            ->post(route('password.update'), [
                'current_password'      => 'sandilama',
                'password'              => 'sandibaru1',
                'password_confirmation' => 'sandibaru1',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $pelanggan->refresh();
        $this->assertTrue(Hash::check('sandibaru1', $pelanggan->password));
    }

    public function test_catalog_shows_only_active_products_and_stock_status(): void
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan', 'is_active' => true]);

        Product::create([
            'code'      => 'TH-PTH-01',
            'name'      => 'Tahu Putih',
            'unit'      => 'pack',
            'price'     => 12000,
            'stock'     => 40,
            'is_active' => true,
        ]);

        Product::create([
            'code'      => 'TH-KNG-01',
            'name'      => 'Tahu Kuning',
            'unit'      => 'papan',
            'price'     => 35000,
            'stock'     => 0,
            'is_active' => true,
        ]);

        Product::create([
            'code'      => 'TH-NON-01',
            'name'      => 'Tahu Nonaktif Rahasia',
            'unit'      => 'pack',
            'price'     => 99000,
            'stock'     => 100,
            'is_active' => false,
        ]);

        $response = $this->actingAs($pelanggan)->get(route('pelanggan.catalog'));
        $response->assertOk()
            ->assertSee('Tahu Putih')
            ->assertSee('Tahu Kuning')
            ->assertSee('Stok Sedang Habis')
            ->assertDontSee('Tahu Nonaktif Rahasia');

        // Filter by jenis
        $this->actingAs($pelanggan)
            ->get(route('pelanggan.catalog', ['jenis' => 'Tahu Putih']))
            ->assertOk()
            ->assertSee('TH-PTH-01')
            ->assertDontSee('TH-KNG-01')
            ->assertViewHas('products', fn ($items) => $items->count() === 1 && $items->first()->code === 'TH-PTH-01');
    }

    public function test_place_order_validates_stock_inactive_product_and_multi_product_prices(): void
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan', 'is_active' => true]);

        $putih = Product::create([
            'code'      => 'TH-PTH-10',
            'name'      => 'Tahu Putih',
            'unit'      => 'pack',
            'price'     => 10000,
            'stock'     => 10,
            'is_active' => true,
        ]);

        $kuning = Product::create([
            'code'      => 'TH-KNG-10',
            'name'      => 'Tahu Kuning',
            'unit'      => 'papan',
            'price'     => 25000,
            'stock'     => 5,
            'is_active' => true,
        ]);

        $inactive = Product::create([
            'code'      => 'TH-OFF-10',
            'name'      => 'Tahu Nonaktif',
            'unit'      => 'pack',
            'price'     => 15000,
            'stock'     => 20,
            'is_active' => false,
        ]);

        $today = Carbon::now('Asia/Jakarta')->toDateString();

        // 1. Reject inactive product
        $this->actingAs($pelanggan)
            ->from(route('pelanggan.orderForm'))
            ->post(route('pelanggan.placeOrder'), [
                'items'         => [['product_id' => $inactive->id, 'qty' => 2]],
                'needed_date'   => $today,
                'pickup_method' => 'pickup',
            ])
            ->assertRedirect(route('pelanggan.orderForm'))
            ->assertSessionHasErrors();

        $this->assertDatabaseCount('sales', 0);

        // 2. Reject insufficient stock
        $this->actingAs($pelanggan)
            ->from(route('pelanggan.orderForm'))
            ->post(route('pelanggan.placeOrder'), [
                'items'         => [['product_id' => $kuning->id, 'qty' => 8]],
                'needed_date'   => $today,
                'pickup_method' => 'pickup',
            ])
            ->assertRedirect(route('pelanggan.orderForm'))
            ->assertSessionHasErrors();

        $this->assertEquals(5, (float) $kuning->fresh()->stock);
        $this->assertDatabaseCount('sales', 0);

        // 3. Multi-product order succeeds with delivery method
        $response = $this->actingAs($pelanggan)
            ->post(route('pelanggan.placeOrder'), [
                'items' => [
                    ['product_id' => $putih->id, 'qty' => 3],
                    ['product_id' => $kuning->id, 'qty' => 2],
                ],
                'needed_date'      => $today,
                'pickup_method'    => 'delivery',
                'delivery_address' => 'Jl. Kebon Jeruk No. 12, Bandung',
                'latitude'         => -6.9315,
                'longitude'        => 107.4930,
                'notes'            => 'Tolong dipisah kemasannya',
            ]);

        $sale = Sale::first();
        $this->assertNotNull($sale);
        $response->assertRedirect(route('pelanggan.orderDetail', $sale->id));

        $this->assertEquals(80000, (float) $sale->total); // 3*10000 + 2*25000
        $this->assertEquals('waiting', $sale->shipping_status);
        $this->assertEquals('unpaid', $sale->payment_status);
        $this->assertEquals('delivery', $sale->pickup_method);
        $this->assertEquals($today, $sale->needed_date->toDateString());
        $this->assertEquals(7, (float) $putih->fresh()->stock);
        $this->assertEquals(3, (float) $kuning->fresh()->stock);

        // Price change afterwards must NOT alter existing sale_items prices
        $putih->update(['price' => 20000]);
        $itemPutih = SaleItem::where('sale_id', $sale->id)->where('product_id', $putih->id)->first();
        $this->assertEquals(10000, (float) $itemPutih->price);
        $this->assertEquals(30000, (float) $itemPutih->subtotal);
    }

    public function test_cancel_order_rules_before_after_confirmation_and_after_shipping(): void
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan', 'is_active' => true]);
        $product = Product::create([
            'code'      => 'TH-CNC-01',
            'name'      => 'Tahu Putih',
            'unit'      => 'pack',
            'price'     => 15000,
            'stock'     => 20,
            'is_active' => true,
        ]);

        $today = Carbon::now('Asia/Jakarta')->toDateString();

        // Create Order 1 (waiting)
        $this->actingAs($pelanggan)->post(route('pelanggan.placeOrder'), [
            'items'         => [['product_id' => $product->id, 'qty' => 4]],
            'needed_date'   => $today,
            'pickup_method' => 'pickup',
        ]);
        $orderWaiting = Sale::latest('id')->first();
        $this->assertEquals(16, (float) $product->fresh()->stock);

        // Cancel while waiting -> stock restored once
        $this->actingAs($pelanggan)
            ->post(route('pelanggan.cancelOrder', $orderWaiting->id))
            ->assertSessionHas('success');

        $orderWaiting->refresh();
        $this->assertEquals('cancelled', $orderWaiting->shipping_status);
        $this->assertTrue($orderWaiting->stock_restored);
        $this->assertEquals(20, (float) $product->fresh()->stock);

        // Second cancel attempt does NOT double-restore stock
        $this->actingAs($pelanggan)
            ->post(route('pelanggan.cancelOrder', $orderWaiting->id))
            ->assertSessionHasErrors();
        $this->assertEquals(20, (float) $product->fresh()->stock);

        // Create Order 2, simulate Admin confirmed/packing AND paid
        $this->actingAs($pelanggan)->post(route('pelanggan.placeOrder'), [
            'items'         => [['product_id' => $product->id, 'qty' => 5]],
            'needed_date'   => $today,
            'pickup_method' => 'pickup',
        ]);
        $orderPackingPaid = Sale::latest('id')->first();
        $orderPackingPaid->update([
            'shipping_status' => 'packing',
            'status'          => 'processing',
            'confirmed_at'    => now(),
            'payment_status'  => 'paid',
            'paid_amount'     => $orderPackingPaid->total,
            'paid_at'         => now(),
        ]);
        $this->assertEquals(15, (float) $product->fresh()->stock);

        // Cancel while packing (before shipping) -> restores stock & marks refund pending separately
        $this->actingAs($pelanggan)
            ->post(route('pelanggan.cancelOrder', $orderPackingPaid->id))
            ->assertSessionHas('success');

        $orderPackingPaid->refresh();
        $this->assertEquals('cancelled', $orderPackingPaid->shipping_status);
        $this->assertEquals('paid', $orderPackingPaid->payment_status);
        $this->assertEquals('pending', $orderPackingPaid->refund_status);
        $this->assertEquals(20, (float) $product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'item_id'   => $product->id,
            'type'      => 'in',
            'reference' => 'CANCEL-' . $orderPackingPaid->invoice_no,
        ]);

        // Create Order 3 & move to shipping -> cannot be cancelled
        $this->actingAs($pelanggan)->post(route('pelanggan.placeOrder'), [
            'items'         => [['product_id' => $product->id, 'qty' => 2]],
            'needed_date'   => $today,
            'pickup_method' => 'delivery',
            'delivery_address' => 'Jl. Asia Afrika No. 1',
            'latitude'         => -6.921,
            'longitude'        => 107.610,
        ]);
        $orderShipped = Sale::latest('id')->first();
        $orderShipped->update([
            'shipping_status' => 'shipping',
            'status'          => 'processing',
            'shipped_at'      => now(),
        ]);

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.cancelOrder', $orderShipped->id))
            ->assertSessionHasErrors();
        $this->assertEquals('shipping', $orderShipped->fresh()->shipping_status);
        $this->assertEquals(18, (float) $product->fresh()->stock);
    }

    public function test_payment_gateway_va_webhook_signature_and_idempotency(): void
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan', 'is_active' => true]);
        $product = Product::create([
            'code'      => 'TH-PAY-01',
            'name'      => 'Tahu Kuning',
            'unit'      => 'papan',
            'price'     => 30000,
            'stock'     => 10,
            'is_active' => true,
        ]);

        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $this->actingAs($pelanggan)->post(route('pelanggan.placeOrder'), [
            'items'         => [['product_id' => $product->id, 'qty' => 2]],
            'needed_date'   => $today,
            'pickup_method' => 'pickup',
        ]);
        $sale = Sale::latest('id')->first();

        // Cannot initiate payment while waiting confirmation
        $this->actingAs($pelanggan)
            ->post(route('pelanggan.pay', $sale->id), ['bank_code' => 'BCA'])
            ->assertSessionHasErrors();

        // Simulate Admin confirmation while payment is still unpaid
        $sale->update([
            'shipping_status' => 'packing',
            'status'          => 'processing',
            'confirmed_at'    => now(),
        ]);

        // Unpaid confirmed order must display "Menunggu Pembayaran", not "Sedang Dikemas"
        $this->actingAs($pelanggan)
            ->get(route('pelanggan.orderDetail', $sale->id))
            ->assertOk()
            ->assertSee('Menunggu Pembayaran')
            ->assertDontSee('Sedang Dikemas')
            ->assertDontSee('Sedang Disiapkan');

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.dashboard'))
            ->assertOk()
            ->assertViewHas('waitingPaymentCount', 1)
            ->assertViewHas('processingOrShippingCount', 0);

        // Initiate payment -> generates VA & redirects to payment page
        $this->actingAs($pelanggan)
            ->post(route('pelanggan.pay', $sale->id), ['bank_code' => 'BNI'])
            ->assertRedirect(route('pelanggan.payment', $sale->id));

        $sale->refresh();
        $this->assertNotNull($sale->payment_gateway_ref);
        $this->assertNotNull($sale->va_number);
        $this->assertEquals('BNI', $sale->bank_code);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.payment', $sale->id))
            ->assertOk()
            ->assertSee($sale->va_number);

        // Reject invalid signature webhook
        $this->postJson(route('payment.webhook'), [
            'gateway_reference' => $sale->payment_gateway_ref,
            'invoice_no'        => $sale->invoice_no,
            'status'            => 'settlement',
            'signature'         => 'invalid-signature',
        ])->assertForbidden();

        $this->assertEquals('unpaid', $sale->fresh()->payment_status);

        // Valid HMAC signature webhook updates status to paid
        $gateway = app(PaymentGatewayService::class);
        $sig = $gateway->generateSignature(
            $sale->payment_gateway_ref,
            $sale->invoice_no,
            (float) $sale->total,
            'settlement'
        );

        $this->postJson(route('payment.webhook'), [
            'gateway_reference' => $sale->payment_gateway_ref,
            'invoice_no'        => $sale->invoice_no,
            'amount'            => (float) $sale->total,
            'status'            => 'settlement',
            'signature'         => $sig,
        ])->assertOk()->assertJson([
            'success'           => true,
            'already_processed' => false,
            'payment_status'    => 'paid',
        ]);

        $paidAt = $sale->fresh()->paid_at;
        $this->assertEquals('paid', $sale->fresh()->payment_status);
        $this->assertNotNull($paidAt);

        // Duplicate webhook (even with failed) is ignored idempotently without modifying paid_at
        $sigFailed = $gateway->generateSignature(
            $sale->payment_gateway_ref,
            $sale->invoice_no,
            (float) $sale->total,
            'failed'
        );

        $this->postJson(route('payment.webhook'), [
            'gateway_reference' => $sale->payment_gateway_ref,
            'invoice_no'        => $sale->invoice_no,
            'status'            => 'failed',
            'signature'         => $sigFailed,
        ])->assertOk()->assertJson([
            'success'           => true,
            'already_processed' => true,
            'payment_status'    => 'paid',
        ]);

        $this->assertEquals($paidAt->toDateTimeString(), $sale->fresh()->paid_at->toDateTimeString());
    }

    public function test_invoice_pdf_tracking_dashboard_and_cross_customer_protection(): void
    {
        $owner = User::factory()->create(['name' => 'Pemilik Pesanan', 'role' => 'pelanggan', 'is_active' => true]);
        $intruder = User::factory()->create(['name' => 'Pelanggan Lain', 'role' => 'pelanggan', 'is_active' => true]);

        $product = Product::create([
            'code'      => 'TH-INV-01',
            'name'      => 'Tahu Putih',
            'unit'      => 'pack',
            'price'     => 15000,
            'stock'     => 30,
            'is_active' => true,
        ]);

        $today = Carbon::now('Asia/Jakarta')->toDateString();

        // Order 1: delivery in shipping
        $this->actingAs($owner)->post(route('pelanggan.placeOrder'), [
            'items'            => [['product_id' => $product->id, 'qty' => 2]],
            'needed_date'      => $today,
            'pickup_method'    => 'delivery',
            'delivery_address' => 'Jl. Merdeka No. 99',
            'latitude'         => -6.9310,
            'longitude'        => 107.4930,
        ]);
        $deliverySale = Sale::latest('id')->first();
        $deliverySale->update([
            'shipping_status' => 'shipping',
            'status'          => 'processing',
            'confirmed_at'    => now()->subHours(2),
            'shipped_at'      => now()->subMinutes(30),
            'courier_name'    => 'Kang Asep',
            'courier_phone'   => '081200011122',
            'shipping_notes'  => 'Sedang menuju alamat tujuan',
        ]);

        // Order 2: pickup still waiting
        $this->actingAs($owner)->post(route('pelanggan.placeOrder'), [
            'items'         => [['product_id' => $product->id, 'qty' => 1]],
            'needed_date'   => $today,
            'pickup_method' => 'pickup',
        ]);
        $pickupSale = Sale::latest('id')->first();

        // Dashboard real counts
        $this->actingAs($owner)->get(route('pelanggan.dashboard'))
            ->assertOk()
            ->assertSee('Pemilik Pesanan')
            ->assertViewHas('totalOrdersCount', 2)
            ->assertViewHas('waitingConfirmationCount', 1)
            ->assertViewHas('waitingPaymentCount', 2)
            ->assertViewHas('processingOrShippingCount', 1);

        // Tracking detail for delivery
        $this->actingAs($owner)->get(route('pelanggan.orderDetail', $deliverySale->id))
            ->assertOk()
            ->assertSee('Kang Asep')
            ->assertSee('Sedang menuju alamat tujuan')
            ->assertSee('Dalam Perjalanan Pengiriman');

        // Tracking detail for waiting pickup (no courier shown + explicit waiting shipping message)
        $this->actingAs($owner)->get(route('pelanggan.orderDetail', $pickupSale->id))
            ->assertOk()
            ->assertSee('Ambil Sendiri')
            ->assertSee('Pesanan belum diproses untuk pengiriman')
            ->assertDontSee('Informasi Kurir');

        // Invoice HTML & PDF
        $this->actingAs($owner)->get(route('pelanggan.invoice', $deliverySale->id))
            ->assertOk()
            ->assertSee('Pabrik Tahu ADR')
            ->assertSee($deliverySale->invoice_no)
            ->assertSee('Diantar');

        $pdfResponse = $this->actingAs($owner)->get(route('pelanggan.invoicePdf', $deliverySale->id));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        // Cross-customer protection: intruder gets 403 on every endpoint
        $this->actingAs($intruder)->get(route('pelanggan.orderDetail', $deliverySale->id))->assertForbidden();
        $this->actingAs($intruder)->get(route('pelanggan.track', $deliverySale->id))->assertForbidden();
        $this->actingAs($intruder)->post(route('pelanggan.pay', $deliverySale->id), ['bank_code' => 'BCA'])->assertForbidden();
        $this->actingAs($intruder)->get(route('pelanggan.payment', $deliverySale->id))->assertForbidden();
        $this->actingAs($intruder)->post(route('pelanggan.cancelOrder', $pickupSale->id))->assertForbidden();
        $this->actingAs($intruder)->get(route('pelanggan.invoice', $deliverySale->id))->assertForbidden();
        $this->actingAs($intruder)->get(route('pelanggan.invoicePdf', $deliverySale->id))->assertForbidden();
    }

    public function test_lacak_pengiriman_page_renders_database_data_security_and_fallbacks(): void
    {
        $owner = User::factory()->create(['name' => 'Pelanggan Lacak', 'role' => 'pelanggan', 'is_active' => true]);
        $intruder = User::factory()->create(['role' => 'pelanggan', 'is_active' => true]);
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $product = Product::create([
            'code'      => 'TH-TRK-01',
            'name'      => 'Tahu Kuning',
            'unit'      => 'papan',
            'price'     => 35000,
            'stock'     => 25,
            'is_active' => true,
        ]);

        $today = Carbon::now('Asia/Jakarta')->toDateString();

        // 1. Order in shipping with courier info
        $this->actingAs($owner)->post(route('pelanggan.placeOrder'), [
            'items'            => [['product_id' => $product->id, 'qty' => 2]],
            'needed_date'      => $today,
            'pickup_method'    => 'delivery',
            'delivery_address' => 'Jl. Cihampelas No. 50, Bandung',
            'latitude'         => -6.9000,
            'longitude'        => 107.6000,
        ]);
        $shippingSale = Sale::latest('id')->first();
        $shippingSale->update([
            'payment_status'  => 'paid',
            'paid_amount'     => $shippingSale->total,
            'paid_at'         => now()->subHours(2),
            'confirmed_at'    => now()->subHours(3),
            'shipped_at'      => now()->subMinutes(20),
            'shipping_status' => 'shipping',
            'status'          => 'processing',
            'distance_km'     => 4.2,
            'courier_name'    => 'Kang Dadang',
            'courier_phone'   => '081299887766',
            'shipping_notes'  => 'Kurir sedang menuju lokasi tujuan.',
        ]);

        // 2. Order still waiting without courier info (must show "Belum ditentukan", not fake data)
        $this->actingAs($owner)->post(route('pelanggan.placeOrder'), [
            'items'            => [['product_id' => $product->id, 'qty' => 1]],
            'needed_date'      => $today,
            'pickup_method'    => 'delivery',
            'delivery_address' => 'Jl. Dago No. 12, Bandung',
            'latitude'         => -6.8850,
            'longitude'        => 107.6150,
        ]);
        $waitingSale = Sale::latest('id')->first();
        $waitingSale->update([
            'distance_km' => null,
            'latitude'    => null,
            'longitude'   => null,
        ]);

        // Guest & Admin & Intruder access restrictions
        $this->post(route('logout'));
        $this->get(route('pelanggan.track', $shippingSale->id))->assertRedirect(route('login'));
        $this->actingAs($admin)->get(route('pelanggan.track', $shippingSale->id))->assertForbidden();
        $this->actingAs($intruder)->get(route('pelanggan.track', $shippingSale->id))->assertForbidden();

        // Owner sees full tracking info with GPS Leaflet map & single topbar back button
        $shippingResponse = $this->actingAs($owner)->get(route('pelanggan.track', $shippingSale->id));
        $shippingResponse->assertOk()
            ->assertViewIs('pelanggan.track')
            ->assertViewHas('deliveryStage', 2)
            ->assertSee('Lacak Pengiriman')
            ->assertSee('Kembali ke Detail Pesanan')
            ->assertDontSee('track-back-link')
            ->assertSee('Peta Rute Pengiriman')
            ->assertSee('trackingMap')
            ->assertSee('Pabrik Tahu ADR')
            ->assertSee('4,2 km')
            ->assertSee('Riwayat Perubahan Status')
            ->assertSee('Pesanan Dibuat')
            ->assertSee('Dikonfirmasi')
            ->assertSee('Dikemas')
            ->assertSee('Dalam Perjalanan')
            ->assertSee('Tiba / Selesai')
            ->assertSee('Kang Dadang')
            ->assertSee('081299887766')
            ->assertSee('Kurir sedang menuju lokasi tujuan.')
            ->assertSee($shippingSale->invoice_no)
            ->assertSee('Unduh Invoice PDF')
            ->assertSee(route('pelanggan.invoicePdf', $shippingSale->id), false);

        // Waiting order without courier/GPS must show "Belum ditentukan" and fallback notice
        $this->actingAs($owner)
            ->get(route('pelanggan.track', $waitingSale->id))
            ->assertOk()
            ->assertViewHas('deliveryStage', 0)
            ->assertSee('Belum ditentukan')
            ->assertSee('Lokasi GPS tujuan belum tersedia')
            ->assertSee('Jarak pengiriman belum tersedia')
            ->assertSee('Pesanan belum diproses untuk pengiriman')
            ->assertSee('pelangganLiveTime')
            ->assertSee('liveSyncText');

        // Real-time JSON endpoint security & payload
        $this->post(route('logout'));
        $this->get(route('pelanggan.trackStatus', $shippingSale->id))->assertRedirect(route('login'));
        $this->actingAs($admin)->getJson(route('pelanggan.trackStatus', $shippingSale->id))->assertForbidden();
        $this->actingAs($intruder)->getJson(route('pelanggan.trackStatus', $shippingSale->id))->assertForbidden();

        $this->actingAs($owner)
            ->getJson(route('pelanggan.trackStatus', $shippingSale->id))
            ->assertOk()
            ->assertJson([
                'shipping_status' => 'shipping',
                'delivery_stage'  => 2,
                'courier_name'    => 'Kang Dadang',
                'courier_phone'   => '081299887766',
                'is_pickup'       => false,
            ])
            ->assertJsonStructure([
                'shipping_status',
                'status_label',
                'status_badge_class',
                'delivery_stage',
                'eta_display',
                'server_time_wib',
                'timeline' => [
                    ['key', 'title', 'description', 'time_formatted', 'state'],
                ],
            ]);

        // Auto-syncs status when delivery_estimated_at has passed
        $shippingSale->update(['delivery_estimated_at' => now()->subMinute()]);
        $this->actingAs($owner)
            ->getJson(route('pelanggan.trackStatus', $shippingSale->id))
            ->assertOk()
            ->assertJson([
                'shipping_status' => 'delivered',
                'delivery_stage'  => 3,
            ]);
    }

    public function test_midtrans_core_api_charge_sha512_webhook_and_status_sync(): void
    {
        config([
            'tahuflow.payment_gateway_mode'     => 'sandbox',
            'tahuflow.payment_gateway_key'      => 'SB-Mid-client-testkey',
            'tahuflow.payment_gateway_secret'   => 'SB-Mid-server-testsecret',
            'tahuflow.payment_gateway_endpoint' => 'https://api.sandbox.midtrans.com/v2/charge',
        ]);

        $pelanggan = User::factory()->create(['role' => 'pelanggan', 'is_active' => true]);
        $product = Product::create([
            'code'      => 'TH-MID-01',
            'name'      => 'Tahu Putih',
            'unit'      => 'pack',
            'price'     => 25000,
            'stock'     => 10,
            'is_active' => true,
        ]);

        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $this->actingAs($pelanggan)->post(route('pelanggan.placeOrder'), [
            'items'         => [['product_id' => $product->id, 'qty' => 2]],
            'needed_date'   => $today,
            'pickup_method' => 'pickup',
        ]);
        $sale = Sale::latest('id')->first();
        $sale->update([
            'shipping_status' => 'packing',
            'status'          => 'processing',
            'confirmed_at'    => now(),
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code'        => '201',
                'status_message'     => 'Success, Bank Transfer transaction is created',
                'transaction_id'     => 'midtrans-tx-uuid-123',
                'order_id'           => $sale->invoice_no,
                'gross_amount'       => '50000.00',
                'payment_type'       => 'bank_transfer',
                'transaction_status' => 'pending',
                'va_numbers'         => [
                    ['bank' => 'bca', 'va_number' => '123456789012345'],
                ],
            ], 200),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code'        => '200',
                'transaction_id'     => 'midtrans-tx-uuid-123',
                'order_id'           => $sale->invoice_no,
                'gross_amount'       => '50000.00',
                'transaction_status' => 'settlement',
            ], 200),
        ]);

        // 1. Charge VA via Midtrans Core API
        $this->actingAs($pelanggan)
            ->post(route('pelanggan.pay', $sale->id), ['bank_code' => 'BCA'])
            ->assertRedirect(route('pelanggan.payment', $sale->id));

        $sale->refresh();
        $this->assertEquals('123456789012345', $sale->va_number);
        $this->assertEquals($sale->invoice_no, $sale->payment_gateway_ref);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.payment', $sale->id))
            ->assertOk()
            ->assertSee('123456789012345')
            ->assertDontSee('Midtrans (SANDBOX)')
            ->assertDontSee('Instruksi Pembayaran Midtrans');

        // 2. Reject invalid SHA512 Midtrans webhook signature
        $this->postJson(route('payment.webhook'), [
            'order_id'           => $sale->invoice_no,
            'status_code'        => '200',
            'gross_amount'       => '50000.00',
            'signature_key'      => 'invalid-sha512',
            'transaction_status' => 'settlement',
        ])->assertForbidden();
        $this->assertEquals('unpaid', $sale->fresh()->payment_status);

        // 3. Accept valid SHA512 Midtrans webhook signature
        $gateway = app(PaymentGatewayService::class);
        $midtransSig = $gateway->generateMidtransSignature($sale->invoice_no, '200', '50000.00');

        $this->postJson(route('payment.webhook'), [
            'order_id'           => $sale->invoice_no,
            'status_code'        => '200',
            'gross_amount'       => '50000.00',
            'signature_key'      => $midtransSig,
            'transaction_status' => 'settlement',
        ])->assertOk()->assertJson([
            'success'           => true,
            'already_processed' => false,
            'payment_status'    => 'paid',
        ]);
        $this->assertEquals('paid', $sale->fresh()->payment_status);

        // 4. Live status sync endpoint also works gracefully for unpaid order
        $sale->update(['payment_status' => 'unpaid', 'paid_amount' => 0, 'paid_at' => null]);
        $sale->payments()->update(['status' => 'pending', 'paid_at' => null]);

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.checkPaymentStatus', $sale->id))
            ->assertSessionHas('success');
        $this->assertEquals('paid', $sale->fresh()->payment_status);
    }
}
