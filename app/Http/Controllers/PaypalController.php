<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaypalController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $baseURL;

    public function __construct()
    {
        $mode = env('PAYPAL_MODE', 'sandbox');
        
        if ($mode === 'live') {
            $this->clientId = env('PAYPAL_LIVE_CLIENT_ID');
            $this->clientSecret = env('PAYPAL_LIVE_CLIENT_SECRET');
            $this->baseURL = 'https://api-m.paypal.com';
        } else {
            $this->clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
            $this->clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');
            $this->baseURL = 'https://api-m.sandbox.paypal.com';
        }
    }

    /**
     * Get PayPal Access Token
     *
     * @return string|null
     */
    private function getAccessToken()
    {
        try {
            $response = Http::withBasicAuth($this->clientId, $this->clientSecret)
                ->asForm()
                ->post("{$this->baseURL}/v1/oauth2/token", [
                    'grant_type' => 'client_credentials',
                ]);

            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            Log::error('PayPal Access Token Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('PayPal Access Token Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create PayPal Order
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createOrder(Request $request)
    {
        try {
            $amount = $request->input('amount');
            $currency = $request->input('currency', 'MXN');

            if (!$amount) {
                return response()->json(['error' => 'Amount is required'], 400);
            }

            $accessToken = $this->getAccessToken();

            if (!$accessToken) {
                return response()->json(['error' => 'Failed to obtain access token'], 500);
            }

            $response = Http::withToken($accessToken)
                ->post("{$this->baseURL}/v2/checkout/orders", [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'amount' => [
                                'currency_code' => $currency,
                                'value' => $amount,
                            ],
                        ],
                    ],
                ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            Log::error('PayPal Create Order Error: ' . $response->body());
            return response()->json(['error' => 'Failed to create order. ' . $response->body()], 500);
        } catch (\Exception $e) {
            Log::error('PayPal Create Order Exception: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred'], 500);
        }
    }

    /**
     * Capture PayPal Order
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function captureOrder(Request $request)
    {
        try {
            $orderID = $request->input('orderID');

            if (!$orderID) {
                return response()->json(['error' => 'Order ID is required'], 400);
            }

            $accessToken = $this->getAccessToken();

            if (!$accessToken) {
                return response()->json(['error' => 'Failed to obtain access token'], 500);
            }

            $response = Http::withToken($accessToken)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->withBody('{}', 'application/json')
                ->post("{$this->baseURL}/v2/checkout/orders/{$orderID}/capture");

            if ($response->successful()) {
                // Generate the thermal receipt ticket
                $cartItems = session('cart', []);
                $products = collect();
                $total = 0;
                
                $itemsForPdf = [];
                if (!empty($cartItems)) {
                    $dbProducts = \App\Models\Product::whereIn('id', array_keys($cartItems))->get()->keyBy('id');
                    foreach ($cartItems as $productId => $quantity) {
                        if ($dbProducts->has($productId)) {
                            $product  = $dbProducts[$productId];
                            $subtotal = $product->price * $quantity;
                            $total   += $subtotal;
                            $itemsForPdf[] = [
                                'name' => $product->name,
                                'quantity' => $quantity,
                                'subtotal' => $subtotal
                            ];
                        }
                    }
                }

                $folio = 'MOS-' . strtoupper(substr(uniqid(), -6));
                $cliente = auth()->check() ? auth()->user()->name : 'Cliente General';

                // ── Small ticket (58mm Anjet) ────────────────────────────
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('ticket.pdf', [
                    'folio'   => $folio,
                    'cliente' => $cliente,
                    'items'   => $itemsForPdf,
                    'total'   => $total,
                ]);
                $pdf->setPaper([0, 0, 164, 800], 'portrait');

                $ticketsDir = storage_path('app/public/tickets');
                if (!file_exists($ticketsDir)) {
                    mkdir($ticketsDir, 0755, true);
                }

                $fileNameSmall = 'ticket-' . $folio . '-small.pdf';
                $pdf->save($ticketsDir . '/' . $fileNameSmall);
                $ticketUrl = asset('storage/tickets/' . $fileNameSmall);

                // ── Large ticket (80mm EC PM 80330) ──────────────────────
                $pdfLarge = \Barryvdh\DomPDF\Facade\Pdf::loadView('ticket.pdf_large', [
                    'folio'   => $folio,
                    'cliente' => $cliente,
                    'items'   => $itemsForPdf,
                    'total'   => $total,
                ]);
                // 80mm ≈ 227pt width; auto height
                $pdfLarge->setPaper([0, 0, 227, 900], 'portrait');

                $fileNameLarge = 'ticket-' . $folio . '-large.pdf';
                $pdfLarge->save($ticketsDir . '/' . $fileNameLarge);
                $ticketUrlLarge = asset('storage/tickets/' . $fileNameLarge);

                // Insert ticket record into database for history (use small URL as reference)
                \App\Models\Ticket::create([
                    'folio'   => $folio,
                    'cliente' => $cliente,
                    'total'   => $total,
                    'items'   => $itemsForPdf,
                    'pdf_url' => $ticketUrl,
                ]);

                // Clear the cart session directly
                session()->forget('cart');

                $resData = $response->json();
                $resData['ticket_url']       = $ticketUrl;
                $resData['ticket_url_large'] = $ticketUrlLarge;

                return response()->json($resData);
            }

            Log::error('PayPal Capture Order Error: ' . $response->body());
            return response()->json(['error' => 'Failed to capture order. ' . $response->body()], 500);
        } catch (\Exception $e) {
            Log::error('PayPal Capture Order Exception: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred'], 500);
        }
    }
}
