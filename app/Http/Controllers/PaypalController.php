<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Cart;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Customer;
use App\Models\Shipping;

class PaypalController extends Controller
{
    private $paypalClient;

    public function __construct()
    {
        $this->paypalClient = new PayPalClient;
        $this->paypalClient->setApiCredentials(config('paypal'));
        $this->paypalClient->setAccessToken($this->paypalClient->getAccessToken());
    }

    public function store(Request $request)
    {
        $session_type_discount = 0;
        $session_discount = 0;
        $session_discount_code = null;
        $existe_codigo = false;
        
        if (Session::has('session_discount_code')) {
            $existe_codigo = true;
            $session_discount_code = Session::get('session_discount_code');
            $session_type_discount = Session::get('session_type_discount');
            $session_discount = Session::get('session_discount');
        }

        $cart = Cart::content();

        $subtotal = str_replace(",", "", Cart::subtotal());
        $tax = str_replace(",", "", Cart::tax());
        $total = str_replace(",", "", Cart::total());

        $TIENDA = $request->input('tienda');
        $customer_id = $request->input('customer_id');
        $shop_id = ($TIENDA == 'eagletekmexico') ? 1 : 2;

        $config_shipping = Shipping::find($shop_id);
        $shipping = ($total < $config_shipping->shipping_from) ? $config_shipping->shipping_cost : 0;
        $total += $shipping;

        $monto_discount = 0;
        if ($existe_codigo) {
            if ($session_type_discount == 'monto') $monto_discount = $session_discount;
            if ($session_type_discount == 'porcentaje') $monto_discount = $this->porcentaje($total, $session_discount, 2);
            $total -= $monto_discount;
        }

        if (Session::has('purchase_id')) {
            $purchase_id = Session::get('purchase_id');
            $purchase = Purchase::find($purchase_id);
            $purchase->payment_method = 'PayPal';
            $purchase->status = 15; // Reabierto para Finalizar Compra
            $purchase->save();
        } else {
            $purchase = Purchase::create([
                'shop_id' => $shop_id,
                'customer_id' => $customer_id,
                'status' => 1,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'tax' => $tax,
                'total' => $total,
                'payment_method' => 'PayPal',
                'discount_code' => $session_discount_code,
                'discount' => $monto_discount,
            ]);

            $purchase_id = $purchase->id;
            $request->session()->put('purchase_id', $purchase_id);

            foreach ($cart as $art) {
                $purchase_detail = PurchaseDetail::create([
                    'purchase_id' => $purchase_id,
                    'product_id' => $art->id,
                    'key' => $art->options->key,
                    'name' => $art->name,
                    'qty' => $art->qty,
                    'price' => $art->price,
                    'type_price' => 'retail',
                ]);
            }
        }

        return $this->createPayPalOrder($purchase, $cart, $existe_codigo, $monto_discount, $TIENDA);
    }

    public function paymentPayPal(Request $request)
    {
        $purchase_id = $request->session()->get('purchase_id', 0);
        
        if (!$purchase_id) {
            Session::flash('alert', 'No se encontró la orden de compra.');
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');
        }

        $purchase = Purchase::with('purchaseDetails')->find($purchase_id);
        
        if (!$purchase) {
            Session::flash('alert', 'No se encontró la orden de compra.');
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');
        }

        $purchase->payment_method = 'PayPal';
        $purchase->status = 15; // Reabierto para Finalizar Compra
        $purchase->save();

        return $this->createPayPalOrderFromPurchase($purchase);
    }

    private function createPayPalOrder($purchase, $cart, $existe_codigo, $monto_discount, $tienda)
    {
        try {
            $items = [];
            $subtotal = 0;

            // Agregar items del carrito
            foreach ($cart as $art) {
                $price = (float) $art->price;
                $quantity = (int) $art->qty;
                
                $items[] = [
                    'name' => substr($art->name, 0, 127),
                    'quantity' => $quantity,
                    'unit_amount' => [
                        'currency_code' => 'MXN',
                        'value' => number_format($price, 2, '.', '')
                    ]
                ];
                
                $subtotal += ($price * $quantity);
            }

            // Calcular breakdown
            $shipping = (float) $purchase->shipping;
            $tax = (float) $purchase->tax;
            $discount = (float) $monto_discount;
            
            // Aplicar descuento al item_total
            $item_total = $subtotal - $discount;
            $total = $item_total + $shipping + $tax;

            $data = [
                'intent' => 'CAPTURE',
                'application_context' => [
                    'brand_name' => ($tienda == 'eagletekmexico') ? 'Eagletek México' : 'ZiotRobotik',
                    'landing_page' => 'BILLING',
                    'user_action' => 'PAY_NOW',
                    'return_url' => url('/payment/paypal/status'),
                    'cancel_url' => url('/payment/paypal/status')
                ],
                'purchase_units' => [
                    [
                        'reference_id' => 'purchase_' . $purchase->id,
                        'description' => ($tienda == 'eagletekmexico') ? 'Compra a Eagletek México' : 'Compra a ZiotRobotik',
                        'amount' => [
                            'currency_code' => 'MXN',
                            'value' => number_format($total, 2, '.', ''),
                            'breakdown' => [
                                'item_total' => [
                                    'currency_code' => 'MXN',
                                    'value' => number_format($item_total, 2, '.', '')
                                ],
                                'shipping' => [
                                    'currency_code' => 'MXN',
                                    'value' => number_format($shipping, 2, '.', '')
                                ],
                                'tax_total' => [
                                    'currency_code' => 'MXN',
                                    'value' => number_format($tax, 2, '.', '')
                                ]
                            ]
                        ],
                        'items' => $items
                    ]
                ]
            ];

            // Agregar descuento si existe
            if ($discount > 0) {
                $data['purchase_units'][0]['amount']['breakdown']['discount'] = [
                    'currency_code' => 'MXN',
                    'value' => number_format($discount, 2, '.', '')
                ];
            }

            $response = $this->paypalClient->createOrder($data);

            if (isset($response['status']) && $response['status'] === 'CREATED') {
                // Guardar order_id en sesión
                Session::put('paypal_order_id', $response['id']);
                
                // Buscar approval_url
                foreach ($response['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        return redirect($link['href']);
                    }
                }
            }

            Session::flash('alert', 'Error al crear la orden de PayPal');
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');

        } catch (\Exception $ex) {
            \Log::error('PayPal Error: ' . $ex->getMessage());
            Session::flash('alert', 'Ocurrió un error al procesar el pago: ' . $ex->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');
        }
    }

    private function createPayPalOrderFromPurchase($purchase)
    {
        try {
            $items = [];
            $subtotal = 0;

            // Agregar items desde purchase details
            if ($purchase->purchaseDetails) {
                foreach ($purchase->purchaseDetails as $detail) {
                    $price = (float) $detail->price;
                    $quantity = (int) $detail->qty;
                    
                    $items[] = [
                        'name' => substr($detail->name, 0, 127),
                        'quantity' => $quantity,
                        'unit_amount' => [
                            'currency_code' => 'MXN',
                            'value' => number_format($price, 2, '.', '')
                        ]
                    ];
                    
                    $subtotal += ($price * $quantity);
                }
            }

            // Calcular breakdown
            $shipping = (float) $purchase->shipping;
            $tax = (float) $purchase->tax;
            $discount = (float) $purchase->discount;
            
            // Aplicar descuento al item_total
            $item_total = $subtotal - $discount;
            $total = (float) $purchase->total;

            $data = [
                'intent' => 'CAPTURE',
                'application_context' => [
                    'brand_name' => 'Abbaster',
                    'landing_page' => 'BILLING',
                    'user_action' => 'PAY_NOW',
                    'return_url' => url('/payment/paypal/status'),
                    'cancel_url' => url('/payment/paypal/status')
                ],
                'purchase_units' => [
                    [
                        'reference_id' => 'purchase_' . $purchase->id,
                        'description' => 'Compra a abbaster.com',
                        'amount' => [
                            'currency_code' => 'MXN',
                            'value' => number_format($total, 2, '.', ''),
                            'breakdown' => [
                                'item_total' => [
                                    'currency_code' => 'MXN',
                                    'value' => number_format($item_total, 2, '.', '')
                                ],
                                'shipping' => [
                                    'currency_code' => 'MXN',
                                    'value' => number_format($shipping, 2, '.', '')
                                ],
                                'tax_total' => [
                                    'currency_code' => 'MXN',
                                    'value' => number_format($tax, 2, '.', '')
                                ]
                            ]
                        ],
                        'items' => $items
                    ]
                ]
            ];

            // Agregar descuento si existe
            if ($discount > 0) {
                $data['purchase_units'][0]['amount']['breakdown']['discount'] = [
                    'currency_code' => 'MXN',
                    'value' => number_format($discount, 2, '.', '')
                ];
            }

            $response = $this->paypalClient->createOrder($data);

            if (isset($response['status']) && $response['status'] === 'CREATED') {
                // Guardar order_id en sesión
                Session::put('paypal_order_id', $response['id']);
                
                // Buscar approval_url
                foreach ($response['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        return redirect($link['href']);
                    }
                }
            }

            Session::flash('alert', 'Error al crear la orden de PayPal');
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');

        } catch (\Exception $ex) {
            \Log::error('PayPal Error: ' . $ex->getMessage());
            Session::flash('alert', 'Ocurrió un error al procesar el pago: ' . $ex->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');
        }
    }

    // Paypal process payment after it is done
    public function getPaymentStatus(Request $request)
    {
        $purchase_id = $request->session()->get('purchase_id', 0);
        $_tienda = '';
        
        $purchase = Purchase::find($purchase_id);
        if (!$purchase) {
            Session::flash('alert', 'No se encontró la orden de compra.');
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');
        }
        
        if ($purchase->shop_id == 1) $_tienda = 'eagletekmexico';
        if ($purchase->shop_id == 2) $_tienda = 'ziotrobotik';

        // Get the order ID from PayPal
        $order_id = $request->query('token');
        
        if (empty($order_id)) {
            if ($purchase_id) {
                $purchase->status = 4; // Cancelled
                $purchase->save();
            }
            Session::flash('alert', 'Proceso de pago no completado.');
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');
        }

        try {
            // Capture the payment
            $response = $this->paypalClient->capturePaymentOrder($order_id);

            if (isset($response['status']) && $response['status'] === 'COMPLETED') {
                // Payment is successful
                if ($purchase_id) {
                    $purchase->status = 3; // Paid
                    $purchase->paypal_order_id = $order_id;
                    $purchase->transaction_id = $response['id'] ?? null;
                    $purchase->save();
                }
                
                Cart::destroy();
                Session::forget('session_discount_code');
                Session::forget('session_type_discount');
                Session::forget('session_discount');
                Session::forget('paypal_order_id');
                
                Session::flash('alert', 'Pago procesado correctamente!');
                Session::flash('alert-class', 'alert-success');
                return redirect('/shopping-cart/payment-success');
            }

            $purchase->status = 4; // Failed
            $purchase->save();

            Session::flash('alert', 'Ocurrió un error inesperado y el proceso de pago ha fallado.');
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');

        } catch (\Exception $ex) {
            \Log::error('PayPal Capture Error: ' . $ex->getMessage());
            
            $purchase->status = 4; // Failed
            $purchase->save();

            Session::flash('alert', 'Error al capturar el pago: ' . $ex->getMessage());
            Session::flash('alert-class', 'alert-danger');
            return redirect('/shopping-cart');
        }
    }

    private function porcentaje($cantidad, $porciento, $decimales = 2)
    {
        return round($cantidad * $porciento / 100, $decimales);
    }
}