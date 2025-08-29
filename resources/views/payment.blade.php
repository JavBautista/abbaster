@extends('layouts.app_abbaster')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>🛒 Finalizar Compra - MercadoPago</h4>
                </div>
                <div class="card-body">
                    <!-- Información de la compra -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>📦 Resumen de compra</h5>
                            <p><strong>Cliente:</strong> {{ $purchase->customer->name ?? 'Cliente' }}</p>
                            <p><strong>ID Compra:</strong> #{{ $purchase->id }}</p>
                            <p><strong>Total productos:</strong> {{ $purchase->purchaseDetails->count() }} items</p>
                        </div>
                        <div class="col-md-6">
                            <h5>💰 Totales</h5>
                            <p><strong>Subtotal:</strong> ${{ number_format($purchase->subtotal, 2) }} MXN</p>
                            @if($purchase->shipping > 0)
                            <p><strong>Envío:</strong> ${{ number_format($purchase->shipping, 2) }} MXN</p>
                            @endif
                            @if($purchase->discount > 0)
                            <p><strong>Descuento:</strong> -${{ number_format($purchase->discount, 2) }} MXN</p>
                            @endif
                            <hr>
                            <h4><strong>Total:</strong> ${{ number_format($purchase->total, 2) }} MXN</h4>
                        </div>
                    </div>

                    <!-- Productos en la compra -->
                    <div class="mb-4">
                        <h5>🛍️ Productos a pagar</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio Unit.</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchase->purchaseDetails as $detail)
                                    <tr>
                                        <td>{{ $detail->name }}</td>
                                        <td>{{ $detail->qty }}</td>
                                        <td>${{ number_format($detail->price, 2) }}</td>
                                        <td>${{ number_format($detail->price * $detail->qty, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Botones de pago -->
                    <div class="text-center">
                        <div class="row">
                            <div class="col-md-6">
                                <button id="mp-pay-btn" class="btn btn-primary btn-lg btn-block mb-3">
                                    <i class="fas fa-credit-card"></i> Pagar con MercadoPago
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button id="paypal-pay-btn" class="btn btn-warning btn-lg btn-block mb-3">
                                    <i class="fab fa-paypal"></i> Pagar con PayPal
                                </button>
                            </div>
                        </div>
                        
                        <!-- Loading states -->
                        <div id="mp-loading" class="mt-3" style="display:none;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Procesando...</span>
                            </div>
                            <p class="mt-2">Preparando pago con MercadoPago...</p>
                        </div>
                        
                        <div id="paypal-loading" class="mt-3" style="display:none;">
                            <div class="spinner-border text-warning" role="status">
                                <span class="sr-only">Procesando...</span>
                            </div>
                            <p class="mt-2">Preparando pago con PayPal...</p>
                        </div>
                    </div>

                    <!-- Información adicional -->
                    <div class="mt-4 text-muted">
                        <small>
                            <i class="fas fa-shield-alt"></i> 
                            Pago seguro procesado por MercadoPago. 
                            Aceptamos tarjetas de crédito, débito y otros métodos de pago.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- MercadoPago SDK v2 -->
<script src="https://sdk.mercadopago.com/js/v2"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Script de MercadoPago cargado');
    
    // Inicializar MercadoPago con public key
    const mp = new MercadoPago('{{ env("MP_PUBLIC_KEY") }}', {
        locale: 'es-MX'
    });
    console.log('✅ MercadoPago SDK inicializado');

    const payBtn = document.getElementById('mp-pay-btn');
    const loading = document.getElementById('mp-loading');
    const paypalBtn = document.getElementById('paypal-pay-btn');
    const paypalLoading = document.getElementById('paypal-loading');
    
    console.log('🔍 Botón MercadoPago:', payBtn);
    console.log('🔍 Loading MercadoPago:', loading);
    console.log('🔍 Botón PayPal:', paypalBtn);
    console.log('🔍 Loading PayPal:', paypalLoading);
    
    if (!payBtn) {
        console.error('❌ ERROR: No se encontró el botón #mp-pay-btn');
        return;
    }
    
    if (!paypalBtn) {
        console.error('❌ ERROR: No se encontró el botón #paypal-pay-btn');
        return;
    }
    
    payBtn.addEventListener('click', function() {
        console.log('🔥 CLICK detectado en botón MercadoPago');
        // Mostrar loading
        payBtn.style.display = 'none';
        loading.style.display = 'block';
        
        // Obtener datos del formulario
        const formData = new FormData();
        formData.append('cart_title', '{{ request()->get("cart_title", "abbaster") }}');
        formData.append('_token', '{{ csrf_token() }}');
        
        console.log('📝 Datos del formulario preparados');
        console.log('🎯 URL destino:', '{{ route("mercadopago.payment") }}');

        // Crear preferencia via AJAX
        fetch('{{ route("mercadopago.payment") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            console.log('📡 Respuesta recibida:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('📊 Datos recibidos:', data);
            
            if (data.status === 200) {
                // Redirigir a MercadoPago
                console.log('✅ Éxito! Redirigiendo a MercadoPago:', data);
                
                // Usar sandbox o production según configuración
                const initPoint = data.sandbox_init_point || data.init_point;
                console.log('🔗 URL de redirección:', initPoint);
                
                if (initPoint) {
                    window.location.href = initPoint;
                } else {
                    alert('Error: No se pudo obtener la URL de pago de MercadoPago');
                }
                
            } else {
                // Error
                console.error('❌ Error en la respuesta:', data);
                alert('Error procesando pago: ' + (data.error || 'Error desconocido'));
                payBtn.style.display = 'block';
                loading.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('💥 Error de fetch:', error);
            alert('Error de conexión. Por favor intenta nuevamente.');
            payBtn.style.display = 'block';
            loading.style.display = 'none';
        });
    });
    
    // PayPal Button Handler
    paypalBtn.addEventListener('click', function() {
        console.log('🔥 CLICK detectado en botón PayPal');
        
        // Mostrar loading
        paypalBtn.style.display = 'none';
        payBtn.style.display = 'none'; // Ocultar el otro botón también
        paypalLoading.style.display = 'block';
        
        // Crear formulario para PayPal (usando el controlador existente)
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/payment/paypal/generate';
        
        // CSRF Token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        // Datos del carrito (compatibles con controlador legacy)
        const tiendaInput = document.createElement('input');
        tiendaInput.type = 'hidden';
        tiendaInput.name = 'tienda';
        tiendaInput.value = '{{ request()->get("cart_title", "abbaster") }}';
        form.appendChild(tiendaInput);
        
        const customerInput = document.createElement('input');
        customerInput.type = 'hidden';
        customerInput.name = 'customer_id';
        customerInput.value = '{{ $purchase->customer_id ?? 0 }}';
        form.appendChild(customerInput);
        
        console.log('📝 Enviando formulario PayPal');
        document.body.appendChild(form);
        form.submit();
    });
});
</script>
@endsection