<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Form tambah pesanan
    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        $products = Product::where('availability', 'Ready')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('customers', 'products'));
    }

    // Menyimpan pesanan
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Cegah produk yang sama dimasukkan berkali-kali
        $productIds = collect($data['items'])
            ->pluck('product_id');

        if ($productIds->count() !== $productIds->unique()->count()) {
            throw ValidationException::withMessages([
                'items' => 'Produk yang sama tidak boleh dimasukkan berulang. Silakan gabungkan jumlahnya.',
            ]);
        }

        DB::transaction(function () use ($data) {

            $total = 0;
            $orderItems = [];

            // Periksa stok dan kunci data produk
            foreach ($data['items'] as $item) {

                $product = Product::where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = $item['quantity'];

                if ($product->availability !== 'Ready' ||
                    $product->stock < $quantity) {

                    throw ValidationException::withMessages([
                        'items' => 'Stok produk ' . $product->name .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $product->stock,
                    ]);
                }

                $price = $product->price;
                $subtotal = $price * $quantity;

                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];

                $total += $subtotal;
            }

            // Buat pesanan
            $order = Order::create([
                'order_number' => 'MC-' . strtoupper(Str::random(8)),
                'customer_id' => $data['customer_id'] ?? null,
                'order_date' => now(),
                'total' => $total,
                'status' => 'Pending',
                'notes' => $data['notes'] ?? null,
            ]);

            // Simpan detail pesanan dan kurangi stok
            foreach ($orderItems as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product = $item['product'];

                $product->stock -= $item['quantity'];

                $product->availability = $product->stock > 0
                    ? 'Ready'
                    : 'Sold Out';

                $product->save();
            }
        });

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Menampilkan detail pesanan
    public function show(Order $order)
    {
        $order->load('customer', 'items.product');

        return view('orders.show', compact('order'));
    }

    // Mengubah status pesanan
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:Pending,Completed,Cancelled',
        ]);

        DB::transaction(function () use ($data, $order) {

            $order = Order::with('items.product')
                ->lockForUpdate()
                ->findOrFail($order->id);

            $oldStatus = $order->status;
            $newStatus = $data['status'];

            // Jika pesanan dibatalkan, kembalikan stok
            if ($oldStatus !== 'Cancelled' && $newStatus === 'Cancelled') {

                foreach ($order->items as $item) {

                    $product = Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->stock += $item->quantity;

                        $product->availability = $product->stock > 0
                            ? 'Ready'
                            : 'Sold Out';

                        $product->save();
                    }
                }
            }

            // Jika pesanan batal diaktifkan kembali
            if ($oldStatus === 'Cancelled' && $newStatus !== 'Cancelled') {

                foreach ($order->items as $item) {

                    $product = Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product ||
                        $product->stock < $item->quantity) {

                        throw ValidationException::withMessages([
                            'status' => 'Stok tidak mencukupi untuk mengaktifkan kembali pesanan.',
                        ]);
                    }
                }

                // Kurangi kembali stok
                foreach ($order->items as $item) {

                    $product = Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    $product->stock -= $item->quantity;

                    $product->availability = $product->stock > 0
                        ? 'Ready'
                        : 'Sold Out';

                    $product->save();
                }
            }

            $order->update([
                'status' => $newStatus,
            ]);
        });

        return redirect()->route('orders.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // Menghapus pesanan
    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {

            $order->load('items');

            // Jika pesanan belum dibatalkan,
            // stok dikembalikan sebelum pesanan dihapus
            if ($order->status !== 'Cancelled') {

                foreach ($order->items as $item) {

                    $product = Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->stock += $item->quantity;

                        $product->availability = $product->stock > 0
                            ? 'Ready'
                            : 'Sold Out';

                        $product->save();
                    }
                }
            }

            $order->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dihapus dan stok telah disesuaikan.');
    }
}
