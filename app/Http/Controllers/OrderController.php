<?php

namespace App\Http\Controllers;

use App\Models\{Order, Customer, Service};
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['customer', 'service'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create', [
            'customers' => Customer::orderBy('nama')->get(),
            'services'  => Service::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id'  => 'required|exists:services,id',
            'berat'       => 'required|numeric|min:0.1',
            'catatan'     => 'nullable|string',
        ]);

        $service = Service::findOrFail($data['service_id']);

        $data['total']  = (int) round($data['berat'] * $service->harga_per_kg);
        $data['status'] = 'Diterima';
        $data['kode']   = 'LDR-' . now()->format('ymdHis');

        $order = Order::create($data);

        return redirect()->route('orders.show', $order)->with('success', 'Transaksi berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'service']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:Diterima,Dicuci,Selesai,Diambil']);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status ' . $order->kode . ' diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Transaksi dihapus.');
    }
}