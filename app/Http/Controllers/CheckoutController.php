<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CheckoutController extends Controller
{
    public function start(Product $product)
    {
        abort_if($product->stock <= 0, 404);
        return view('checkout.form', compact('product'));
    }

    public function submit(Request $request, Product $product)
    {
        abort_if($product->stock <= 0, 404);

        $data = $request->validate([
            'fullname' => 'required|string|min:3',
            'document' => 'required|string|min:5',
            'email' => 'required|email',
            'phone' => 'required|string|min:7',
            'address' => 'required|string|min:5',
            'notes' => 'nullable|string|max:500',
        ]);

        // Generar factura PDF simple
        $invoiceNo = 'LT-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        $pdf = Pdf::loadView('checkout.invoice', [
            'product' => $product,
            'data' => $data,
            'invoiceNo' => $invoiceNo,
        ])->setPaper('a4');

        $path = 'invoices/' . $invoiceNo . '.pdf';
        Storage::disk('public')->put($path, $pdf->output());

        // Decrementar stock
        $product->decrement('stock');

        $downloadUrl = asset('storage/' . $path);
        $waNumber = '59169249186';
        $waText = rawurlencode("Hola Lo Traigo, adjunto mi factura $invoiceNo. Enlace: $downloadUrl");
        $waUrl = "https://wa.me/$waNumber?text=$waText";

        return view('checkout.success', compact('product', 'invoiceNo', 'downloadUrl', 'waUrl'));
    }
}
