<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Resources\Preference;
use MercadoPago\Resources\Preference\Item;
use MercadoPago\Resources\Preference\BackUrls;
use MercadoPago\Resources\Preference\Shipment;
use Cart;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Customer;
use App\Models\Shipping;
use App\Models\Shop;

/**
 * Controlador MercadoPago moderno usando SDK v3.x oficial
 * 
 * Migrado desde implementación legacy para compatibilidad con:
 * - Laravel 12.25
 * - PHP 8.4
 * - MercadoPago SDK v3.5
 */
class MercadoPagoController extends Controller
{
    /**
     * Constructor - Inicializa configuración de MercadoPago
     */
    public function __construct()
    {
        // Configurar SDK con access token desde .env
        $access_token = env('MP_ACCESS_TOKEN');
        
        if (!$access_token) {
            throw new \Exception('MP_ACCESS_TOKEN no configurado en .env');
        }
        
        MercadoPagoConfig::setAccessToken($access_token);
        // Usar LOCAL para desarrollo/testing
        MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);
        
        Log::info('MercadoPago SDK configurado', [
            'access_token' => substr($access_token, 0, 20) . '...',
            'environment' => 'LOCAL'
        ]);
    }

    /**
     * Calcular porcentaje de descuento
     */
    private function porcentaje($cantidad, $porciento, $decimales = 2)
    {
        return round($cantidad * $porciento / 100, $decimales);
    }

    /**
     * Crear preferencia de pago MercadoPago
     * 
     * Mantiene compatibilidad con estructura legacy:
     * - Carrito de compras
     * - Sistema de descuentos
     * - Multi-tienda
     * - Cálculo de envío
     */
    public function payment(Request $request)
    {
        try {
            // 1. SISTEMA DE DESCUENTOS (compatible con legacy)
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

            // 2. CARRITO Y CÁLCULOS (compatible con legacy)
            $cart = Cart::content();
            $subtotal = (float) str_replace(',', '', Cart::subtotal());
            $tax = (float) str_replace(',', '', Cart::tax());
            $total = (float) str_replace(',', '', Cart::total());

            // 3. MULTI-TIENDA (compatible con legacy)
            $TIENDA = $request->get('cart_title');
            $customer_id = $request->session()->has('customer_id') 
                ? $request->session()->get('customer_id') 
                : 0;
            $shop_id = ($TIENDA == 'eagletekmexico') ? 1 : 2;

            // 4. CÁLCULO DE ENVÍO (compatible con legacy)
            $config_shipping = Shipping::find($shop_id);
            $shipping = ($total < $config_shipping->shipping_from) 
                ? $config_shipping->shipping_cost 
                : 0;
            $total += $shipping;

            // 5. APLICAR DESCUENTOS (compatible con legacy)
            $monto_discount = 0;
            if ($existe_codigo) {
                if ($session_type_discount == 'monto') {
                    $monto_discount = $session_discount;
                }
                if ($session_type_discount == 'porcentaje') {
                    $monto_discount = $this->porcentaje($total, $session_discount, 2);
                }
                $total -= $monto_discount;
            }

            if (Session::has('discount_admin')) {
                $descuento_admin = Session::get('discount_admin');
                $total -= $descuento_admin;
            }

            // 6. GESTIÓN DE PURCHASE (compatible con legacy)
            if (Session::has('purchase_id')) {
                // Purchase existente - solo actualizar método de pago
                $purchase_id = Session::get('purchase_id');
                $purchase = Purchase::find($purchase_id);
                $purchase->payment_method = 'MercadoPago';
                $purchase->status = 15; // Reabierto para Finalizar Compra
                $purchase->save();
            } else {
                // Crear nuevo Purchase
                $purchase = Purchase::create([
                    'shop_id' => $shop_id,
                    'customer_id' => $customer_id,
                    'status' => 1,
                    'subtotal' => $subtotal,
                    'shipping' => $shipping,
                    'tax' => $tax,
                    'total' => $total,
                    'payment_method' => 'MercadoPago',
                    'discount_code' => $session_discount_code,
                    'discount' => $monto_discount,
                ]);

                $purchase_id = $purchase->id;
                $request->session()->put('purchase_id', $purchase_id);

                // Crear detalles de la compra
                foreach ($cart as $art) {
                    PurchaseDetail::create([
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

            // 7. CREAR PREFERENCIA MERCADOPAGO (SDK v3.x)
            // Crear items como arrays (más compatible)
            $items = [];
            foreach ($cart as $art) {
                $items[] = [
                    'id' => (string) $art->id,
                    'title' => $art->name,
                    'quantity' => (int) $art->qty,
                    'unit_price' => (float) $art->price,
                    'currency_id' => 'MXN'
                ];
            }

            // Crear preferencia con array structure (más confiable)
            $preference_data = [
                'items' => $items,
                'external_reference' => (string) $purchase_id,
                'statement_descriptor' => 'ABBASTER-' . $shop_id,
                'back_urls' => [
                    'success' => route('mp.pay') . '?status=success&purchase_id=' . $purchase_id,
                    'pending' => route('mp.pay') . '?status=pending&purchase_id=' . $purchase_id,
                    'failure' => route('mp.pay') . '?status=failure&purchase_id=' . $purchase_id
                ],
                'auto_return' => 'approved'
            ];

            // Agregar shipping si es necesario
            if ($shipping > 0) {
                $preference_data['shipments'] = [
                    'cost' => $shipping,
                    'mode' => 'not_specified'
                ];
            }

            // 8. CREAR PREFERENCIA EN MERCADOPAGO
            Log::info('Datos de preferencia a enviar', [
                'preference_data' => $preference_data,
                'access_token' => substr(env('MP_ACCESS_TOKEN'), 0, 20) . '...'
            ]);

            $client = new PreferenceClient();
            
            try {
                $preference_result = $client->create($preference_data);
                Log::info('Preferencia creada exitosamente', [
                    'preference_id' => $preference_result->id ?? 'N/A'
                ]);
            } catch (\Exception $api_error) {
                Log::error('Error específico de API MercadoPago', [
                    'api_error' => $api_error->getMessage(),
                    'preference_data' => $preference_data
                ]);
                throw $api_error;
            }

            Log::info('MercadoPago Preference creada', [
                'preference_id' => $preference_result->id,
                'purchase_id' => $purchase_id,
                'total' => $total,
                'shop_id' => $shop_id
            ]);

            return response()->json([
                'status' => 200,
                'preference_id' => $preference_result->id,
                'init_point' => $preference_result->init_point,
                'sandbox_init_point' => $preference_result->sandbox_init_point,
                'purchase_id' => $purchase_id
            ]);

        } catch (\Exception $e) {
            // Log detallado del error
            $error_details = [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'purchase_id' => $purchase_id ?? null,
                'cart_items' => count($cart ?? []),
                'total' => $total ?? null,
                'shop_id' => $shop_id ?? null
            ];

            // Si es un error específico de MercadoPago, obtener más detalles
            if (method_exists($e, 'getApiResponse')) {
                $error_details['api_response'] = $e->getApiResponse();
            }

            Log::error('Error creando preferencia MercadoPago', $error_details);

            return response()->json([
                'status' => 500,
                'error' => 'Error procesando pago: ' . $e->getMessage(),
                'debug' => [
                    'file' => basename($e->getFile()),
                    'line' => $e->getLine(),
                    'purchase_id' => $purchase_id ?? null
                ]
            ]);
        }
    }

    /**
     * Procesar éxito de pago (compatible con legacy)
     */
    public function success(Request $request)
    {
        $purchase_id = $request->session()->has('purchase_id') 
            ? $request->session()->get('purchase_id') 
            : 0;
            
        $purchase = Purchase::find($purchase_id);
        $purchase->status = 3; // Pagado
        $purchase->save();
        
        $token = $request->token;
        Cart::destroy();
        Session::forget('session_discount_code');
        Session::forget('session_type_discount');
        Session::forget('session_discount');
        
        Session::flash('alert', 'Pago procesado correctamente!');
        Session::flash('alert-class', 'alert-success');
        
        return redirect('/shopping-cart/payment-success');
    }

    /**
     * Procesar pago pendiente (compatible con legacy)
     */
    public function ending(Request $request)
    {
        $purchase_id = $request->session()->has('purchase_id') 
            ? $request->session()->get('purchase_id') 
            : 0;
            
        $purchase = Purchase::find($purchase_id);
        $purchase->status = 2; // Pendiente
        $purchase->save();
        
        Cart::destroy();
        Session::forget('session_discount_code');
        Session::forget('session_type_discount');
        Session::forget('session_discount');
        
        Session::flash('alert', 'Listo, quedamos en espera del pago!');
        Session::flash('alert-class', 'alert-success');
        
        return redirect('/shopping-cart/payment-success');
    }

    /**
     * Procesar fallo de pago (compatible con legacy)
     */
    public function failure(Request $request)
    {
        $purchase_id = $request->session()->has('purchase_id') 
            ? $request->session()->get('purchase_id') 
            : 0;
            
        $purchase = Purchase::find($purchase_id);
        $purchase->status = 4; // Fallido
        $purchase->save();
        
        Session::flash('alert', 'Proceso de pago no finalizado.');
        Session::flash('alert-class', 'alert-danger');
        
        return redirect('/shopping-cart');
    }

    /**
     * Procesar notificación/webhook de MercadoPago
     */
    public function webhook(Request $request)
    {
        try {
            Log::info('MercadoPago Webhook recibido', $request->all());
            
            $type = $request->input('type');
            $data_id = $request->input('data.id');
            
            if ($type === 'payment') {
                // Procesar actualización de pago
                // TODO: Implementar lógica de actualización de estado
                Log::info('Webhook payment procesado', ['payment_id' => $data_id]);
            }
            
            return response()->json(['status' => 'ok']);
            
        } catch (\Exception $e) {
            Log::error('Error procesando webhook MercadoPago', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return response()->json(['error' => 'Webhook error'], 500);
        }
    }
}