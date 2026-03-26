<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class StripeController extends Controller
{
    public function createCheckout(Request $request)
    {
        try {
            $cartItems = session('cart', []);
            if (empty($cartItems)) {
                return response()->json(['error' => 'Carrito vacío'], 400);
            }

            $dbProducts = \App\Models\Product::whereIn('id', array_keys($cartItems))->get()->keyBy('id');
            $lineItems = [];
            $total = 0;

            foreach ($cartItems as $productId => $quantity) {
                if (!$dbProducts->has($productId)) {
                    continue;
                }
                $product = $dbProducts[$productId];
                $amount = (int) round($product->price * 100);
                $subtotal = $product->price * $quantity;
                $total += $subtotal;
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'mxn',
                        'product_data' => [
                            'name' => $product->name,
                        ],
                        'unit_amount' => $amount,
                    ],
                    'quantity' => $quantity,
                ];
            }

            if (empty($lineItems)) {
                return response()->json(['error' => 'No hay productos válidos'], 400);
            }

            Stripe::setApiKey(env('STRIPE_SECRET'));

            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('stripe.cancel'),
                'currency' => 'mxn',
                'metadata' => [
                    'user_id' => auth()->check() ? auth()->id() : null,
                ],
            ]);

            return response()->json(['url' => $session->url]);
        } catch (\Exception $e) {
            Log::error('Stripe createCheckout error: ' . $e->getMessage());
            return response()->json(['error' => 'Error al crear sesión de pago'], 500);
        }
    }

    public function success(Request $request)
    {
        try {
            $sessionId = $request->query('session_id');
            if (!$sessionId) {
                return redirect()->route('cart.index')->with('info', 'No se encontró la sesión de pago.');
            }

            Stripe::setApiKey(env('STRIPE_SECRET'));
            $session = StripeSession::retrieve($sessionId);

            if ($session->payment_status !== 'paid') {
                return redirect()->route('cart.index')->with('info', 'El pago no fue completado.');
            }

            $cartItems = session('cart', []);
            $itemsForPdf = [];
            $total = 0;
            if (!empty($cartItems)) {
                $dbProducts = \App\Models\Product::whereIn('id', array_keys($cartItems))->get()->keyBy('id');
                foreach ($cartItems as $productId => $quantity) {
                    if ($dbProducts->has($productId)) {
                        $product = $dbProducts[$productId];
                        $subtotal = $product->price * $quantity;
                        $total += $subtotal;
                        $itemsForPdf[] = [
                            'name' => $product->name,
                            'quantity' => $quantity,
                            'subtotal' => $subtotal,
                        ];
                    }
                }
            }

            $folio = 'MOS-' . strtoupper(substr(uniqid(), -6));
            $cliente = auth()->check() ? auth()->user()->name : 'Cliente General';

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('ticket.pdf', [
                'folio' => $folio,
                'cliente' => $cliente,
                'items' => $itemsForPdf,
                'total' => $total,
            ]);
            $pdf->setPaper([0, 0, 164, 800], 'portrait');

            $ticketsDir = storage_path('app/public/tickets');
            if (!file_exists($ticketsDir)) {
                mkdir($ticketsDir, 0755, true);
            }
            $fileNameSmall = 'ticket-' . $folio . '-small.pdf';
            $pdf->save($ticketsDir . '/' . $fileNameSmall);
            $ticketUrl = asset('storage/tickets/' . $fileNameSmall);

            $pdfLarge = \Barryvdh\DomPDF\Facade\Pdf::loadView('ticket.pdf_large', [
                'folio' => $folio,
                'cliente' => $cliente,
                'items' => $itemsForPdf,
                'total' => $total,
            ]);
            $pdfLarge->setPaper([0, 0, 227, 900], 'portrait');
            $fileNameLarge = 'ticket-' . $folio . '-large.pdf';
            $pdfLarge->save($ticketsDir . '/' . $fileNameLarge);
            $ticketUrlLarge = asset('storage/tickets/' . $fileNameLarge);

            \App\Models\Ticket::create([
                'folio' => $folio,
                'cliente' => $cliente,
                'total' => $total,
                'items' => $itemsForPdf,
                'pdf_url' => $ticketUrl,
            ]);

            session()->forget('cart');

            return redirect()
                ->route('cart.index')
                ->with([
                    'ticket_url' => $ticketUrl,
                    'ticket_url_large' => $ticketUrlLarge,
                    'stripe_success' => true,
                ]);
        } catch (\Exception $e) {
            Log::error('Stripe success error: ' . $e->getMessage());
            return redirect()->route('cart.index')->with('info', 'Ocurrió un problema al confirmar el pago.');
        }
    }

    public function cancel()
    {
        return redirect()->route('cart.index')->with('info', 'Pago cancelado en Stripe.');
    }
}

