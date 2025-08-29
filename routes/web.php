<?php

use App\Http\Controllers\store;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controllers imports for Laravel 12 compatibility
use App\Http\Controllers\AbbasterPagesController;
use App\Http\Controllers\AfiliadosController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MyLoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CedisController;
use App\Http\Controllers\CedisOperationController;
use App\Http\Controllers\ConfigurationsStoreController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseVideoController;
use App\Http\Controllers\CustomerAdminPagesController;
use App\Http\Controllers\CustomerCourseController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\DiscountCodesController;
use App\Http\Controllers\EagletekPagesController;
use App\Http\Controllers\EudermPagesController;
use App\Http\Controllers\GlobalConfigurationsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoriesProductController;
use App\Http\Controllers\MPWebhooksController;
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MessagesContactController;
use App\Http\Controllers\MetricasController;
use App\Http\Controllers\OtrasPagesController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\ProductQuestionsController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProveedoresController;
use App\Http\Controllers\PurchaseOrderDetailController;
use App\Http\Controllers\PurchaseOrdersController;
use App\Http\Controllers\RohoPagesController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ScriptsController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ShoppingCartController;
use App\Http\Controllers\ShopsController;
use App\Http\Controllers\ShopsWebPagesController;
use App\Http\Controllers\SolartekPagesController;
use App\Http\Controllers\TestImageController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WebContentController;
use App\Http\Controllers\WebProductsController;
use App\Http\Controllers\ZiotrobotikPagesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::get('/test/posts', [TestImageController::class, 'index'])->name('posts.index');
Route::post('/test/posts', [TestImageController::class, 'store'])->name('posts.store');
Route::delete('/test/posts/{id}', [TestImageController::class, 'destroy'])->name('posts.destroy');
#----------------------------------
Route::get('/test', function(){
	return view('test');
});
Route::get('/test-plantilla', function(){
	return view('testplantilla');
});
Route::get('/test-plantilla-contenido', function(){
	return view('testplantillacontenido');
});

Route::get('/euderm', [AbbasterPagesController::class, 'eudermIndex']);
Route::get('/roho-seguros', [AbbasterPagesController::class, 'rohoIndex']);

#LINKS DE ABBASTER
Route::get('/', [AbbasterPagesController::class, 'index']);
Route::get('/search', [AbbasterPagesController::class, 'search'])->name('ababster.search');

Route::get('/como-comprar/', [AbbasterPagesController::class, 'comoComprar']);
Route::get('/crece/', [AbbasterPagesController::class, 'crece']);

Route::get('/proyectos/', [AbbasterPagesController::class, 'proyectos'])->name('projects');
Route::get('/proyectos/detalle/{slug}', [AbbasterPagesController::class, 'proyecto'])->name('project.detail');

Route::get('/ecommerce/', [AbbasterPagesController::class, 'ecommerce']);
Route::get('/terminos-y-condiciones/', [AbbasterPagesController::class, 'terminosyCondiciones']);
Route::get('/politica-de-privacidad/', [AbbasterPagesController::class, 'politicaDePrivacidad']);
Route::get('/access/', [AbbasterPagesController::class, 'access']);
Route::post('/customer/register', [CustomersController::class, 'registerCustomer']);

Route::post('/form-contact/store', [MessagesContactController::class, 'store'])->name('form_contact.store');



#NEW ROUTES FOR COMPONENTES VUE
Route::get('/web/product/comentarios/get/{product_id}', [WebProductsController::class, 'getComentarios']);
Route::post('/web/product/comentarios/store', [WebProductsController::class, 'storeComentario']);

Route::get('/select-currency',[AbbasterPagesController::class, 'selectCurrency']);


Route::get('/shopping-cart', [AbbasterPagesController::class, 'shoppingCart']);
Route::get('/confirm-payment', [AbbasterPagesController::class, 'confirmPayment']);

/*----------------------------------------------------------------------------------------- */
/*----------------------------------------------------------------------------------------- */
Route::get('/payment', [AbbasterPagesController::class, 'payment'])->name('payment.payment');
Route::get('/payment/show', [AbbasterPagesController::class, 'paymentShow'])->name('payment.show');

Route::get('/payment/pay', [AbbasterPagesController::class, 'pay'])->name('mp.pay');

Route::post('/mpwebhooks', [MPWebhooksController::class]);
/*----------------------------------------------------------------------------------------- */
/*----------------------------------------------------------------------------------------- */

Route::post('/confirm-payment/store-address', [ShoppingCartController::class, 'guardarDireccionEnvioCliente']);

Route::post('/login-customer', [MyLoginController::class, 'loginCustomer']);


//NUEVOS METODOS PARA SHOPPING CART GNERAL, AXIOS VUE
#Shopping Cart New
Route::get('/shopping-cart/get', [ShoppingCartController::class, 'getShoppingCart']);
Route::get('/shopping-cart/get-states', [ShoppingCartController::class, 'getStates']);
Route::get('/shopping-cart/get-cities/{state_id}', [ShoppingCartController::class, 'getCities']);
Route::post('/shopping-cart/save-purchase', [ShoppingCartController::class, 'savePurchase']);
Route::get('/shopping-cart/clear', [ShoppingCartController::class, 'clearShoppingCart']);
Route::get('/shopping-cart/discount-code/search/{code}', [ShoppingCartController::class, 'searchDiscountCode']);
Route::get('/shopping-cart/discount-code/clear/', [ShoppingCartController::class, 'clearDiscountCode']);
Route::put('/shopping-cart/updateQty', [ShoppingCartController::class, 'updateCartQty']);
Route::put('/shopping-cart/delete-item', [ShoppingCartController::class, 'deleteItem']);
Route::get('/payment/check-loggedin-customer', [ShoppingCartController::class, 'checkLoggedInCustomer']);
#Payment
Route::get('/payment/get-purchase', [PaymentController::class, 'getPurchase']);
Route::get('/payment/get-prefrence-mercado-pago', [PaymentController::class, 'getPrefrenceMercadoPago']);

#--------------------------------------------------------------------------------------------------------------------
#LINKS PAYPAL
// Post payment details for store/process API request

# RUTAS PAYPAL (Reactivadas)
Route::post('/payment/paypal', [PaypalController::class, 'store']);
Route::post('/payment/paypal/generate', [PaypalController::class, 'paymentPayPal']);
Route::get('/payment/paypal/status', [PaypalController::class, 'getPaymentStatus']);
Route::get('/shopping-cart/payment-success', [ShoppingCartController::class, 'paymentSuccessGral'])->name('payment.success');
Route::get('/shopping-cart/payment-finish', [ShoppingCartController::class, 'paymentFinishGral']);

#--------------------------------------------------------------------------------------------------------------------
#LINKS MERCADO PAGO
Route::post('/payment/mercadopago/preorder', [MercadoPagoController::class, 'payment']);
Route::post('/payment/mercadopago/payment', [MercadoPagoController::class, 'payment'])->name('mercadopago.payment');
Route::get('/payment/mercadopago/success/{token}', [MercadoPagoController::class, 'success']);
Route::get('/payment/mercadopago/failure/{token}', [MercadoPagoController::class, 'failure']);
Route::get('/payment/mercadopago/ending/{token}', [MercadoPagoController::class, 'ending']);


// Authentication Routes
Route::get('login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Password Reset Routes
Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

// Email Verification Routes
Route::get('email/verify', [App\Http\Controllers\Auth\VerificationController::class, 'show'])->name('verification.notice');
Route::get('email/verify/{id}/{hash}', [App\Http\Controllers\Auth\VerificationController::class, 'verify'])->name('verification.verify');
Route::post('email/resend', [App\Http\Controllers\Auth\VerificationController::class, 'resend'])->name('verification.resend');
#--------------------------------------------------------------------------------------------------------------------
#Pages Web Public Tiendas Dinamiccas
	Route::get('/shop/{shop_slug}', [ShopsWebPagesController::class, 'index'])->name('shops.index');
	Route::get('/shop/{shop_slug}/store', [ShopsWebPagesController::class, 'store'])->name('shops.store');
	Route::get('/shop/{shop_slug}/about', [ShopsWebPagesController::class, 'about'])->name('shops.about');
	Route::get('/shop/{shop_slug}/services', [ShopsWebPagesController::class, 'services'])->name('shops.services');
	Route::get('/shop/{shop_slug}/service/{service_slug}',[ShopsWebPagesController::class, 'service'])->name('shops.store.service');
	Route::get('/shop/{shop_slug}/downloads', [ShopsWebPagesController::class, 'downloads'])->name('shops.downloads');

	//Tenemos una ruta para buscar por ID y otra por SLug
	Route::get('/shop/{shop_slug}/category/{category_id}',    [ShopsWebPagesController::class, 'category'])->name('shops.store.category.id');
	Route::get('/shop/{shop_slug}/categoria/{category_slug}', [ShopsWebPagesController::class, 'categorySlug'])->name('shops.store.category.slug');

	//Tenemos una ruta para buscar por ID y otra por SLug
	Route::get('/shop/{shop_slug}/product/{product_id}',    [ShopsWebPagesController::class, 'product'])->name('shops.store.product.id');
	Route::get('/shop/{shop_slug}/producto/{product_slug}', [ShopsWebPagesController::class, 'productSlug'])->name('shops.store.product.slug');

#--------------------------------------------------------------------------------------------------------------------

#--------------------------------------------------------------------------------------------------------------------
#Pages Web Public EagleTek
	#Paginas de infomacion general de la pagina
	Route::get('/eagletekmexico/', [EagletekPagesController::class, 'index'])->name('eagletek.index');
	Route::get('/eagletekmexico/about', [EagletekPagesController::class, 'about'])->name('eagletek.about');
	Route::get('/eagletekmexico/services', [EagletekPagesController::class, 'services'])->name('eagletek.services');
	Route::get('/eagletekmexico/service/{slug}',[EagletekPagesController::class, 'service'])->name('eagletekmexico.store.service');
	Route::get('/eagletekmexico/support', [EagletekPagesController::class, 'support'])->name('eagletek.support');
	Route::get('/eagletekmexico/search', [EagletekPagesController::class, 'search'])->name('eagletek.search');
	Route::get('/eagletekmexico/descargas', [EagletekPagesController::class, 'descargas'])->name('eagletek.descargas');
	Route::get('/eagletekmexico/descargas/{file}', [EagletekPagesController::class, 'downloadFile'])->name('eagletek.descargas.download.file');

	#---------------------------------------------------------------------------------------------
	#Paginas de store
	Route::get('/eagletekmexico/store', [EagletekPagesController::class, 'store'])->name('eagletekmexico.store');

	Route::get('/eagletekmexico/category/{category_id}', [EagletekPagesController::class, 'category'])->name('eagletekmexico.store.category');
	Route::get('/eagletekmexico/categoria/{slug}', [EagletekPagesController::class, 'categorySlug'])->name('eagletekmexico.store.category.slug');

	Route::get('/eagletekmexico/category/{category_id}/product/{product_id}', [EagletekPagesController::class, 'product'])->name('eagletekmexico.store.category.product');
	Route::get('/eagletekmexico/producto/{slug}', [EagletekPagesController::class, 'productSlug'])->name('eagletekmexico.store.product.slug');


	#./Paginas de store
	#---------------------------------------------------------------------------------------------

	#Shoppingcart Eagletek
	Route::get('/eagletekmexico/shopping-cart', [ShoppingCartController::class, 'indexEagletek'])->name('eagletek.shopping.cart');
	Route::get('/eagletekmexico/shopping-cart/clear', [ShoppingCartController::class, 'clearEagletek']);
	Route::get('/eagletekmexico/shopping-cart/confirm-payment', [ShoppingCartController::class, 'confirmPaymentEagletek']);
	Route::get('/eagletekmexico/shopping-cart/payment', [ShoppingCartController::class, 'paymentEagletek']);
	Route::get('/eagletekmexico/shopping-cart/payment-success', [ShoppingCartController::class, 'paymentSuccessEagletek']);
	Route::get('/eagletekmexico/shopping-cart/payment-finish', [ShoppingCartController::class, 'paymentFinishEagletek']);




#-/Pages Web Public EagleTek
#--------------------------------------------------------------------------------------------------------------------
#Pages Web Public Ziotrobotic
	Route::get('/ziotrobotik/', [ZiotrobotikPagesController::class, 'index'])->name('ziotrobotik.index');
	Route::get('/ziotrobotik/store', [ZiotrobotikPagesController::class, 'store'])->name('ziotrobotik.store');
	Route::get('/ziotrobotik/category/{category_id}', [ZiotrobotikPagesController::class, 'category'])->name('ziotrobotik.store.category');
	Route::get('/ziotrobotik/category/{category_id}/product/{product_id}', [ZiotrobotikPagesController::class, 'product'])->name('ziotrobotik.store.category.product');
	Route::get('/ziotrobotik/categoria/{slug}', [ZiotrobotikPagesController::class, 'categorySlug'])->name('ziotrobotik.store.category.slug');
	Route::get('/ziotrobotik/producto/{slug}', [ZiotrobotikPagesController::class, 'productSlug'])->name('ziotrobotik.store.product.slug');

	Route::get('/ziotrobotik/about', [ZiotrobotikPagesController::class, 'about'])->name('ziotrobotik.about');
	Route::get('/ziotrobotik/services', [ZiotrobotikPagesController::class, 'services'])->name('ziotrobotik.services');
	Route::get('/ziotrobotik/service/{slug}',[ZiotrobotikPagesController::class, 'service'])->name('ziotrobotik.store.service');
	Route::get('/ziotrobotik/support', [ZiotrobotikPagesController::class, 'support'])->name('ziotrobotik.support');
	Route::get('/ziotrobotik/descargas', [ZiotrobotikPagesController::class, 'descargas'])->name('ziotrobotik.descargas');
	Route::get('/ziotrobotik/descargas/{file}', [ZiotrobotikPagesController::class, 'downloadFile'])->name('ziotrobotik.descargas.download.file');

	Route::get('/ziotrobotik/search', [ZiotrobotikPagesController::class, 'search'])->name('ziotrobotik.search');

	#Shoppingcart ZiotRobotik
	Route::get('/ziotrobotik/shopping-cart', [ShoppingCartController::class, 'indexZiotrobotik'])->name('ziotrobotik.shopping.cart');
	Route::get('/ziotrobotik/shopping-cart/clear', [ShoppingCartController::class, 'clearZiotrobotik']);
	Route::get('/ziotrobotik/shopping-cart/confirm-payment', [ShoppingCartController::class, 'confirmPaymentZiotrobotik']);
	Route::get('/ziotrobotik/shopping-cart/payment', [ShoppingCartController::class, 'paymentZiotrobotik']);

	Route::get('/ziotrobotik/shopping-cart/payment-success', [ShoppingCartController::class, 'paymentSuccessZiotrobotik']);
	Route::get('/ziotrobotik/shopping-cart/payment-finish', [ShoppingCartController::class, 'paymentFinishZiotrobotik']);
#-/Pages Web Public Ziotrobotic
#--------------------------------------------------------------------------------------------------------------------

#--------------------------------------------------------------------------------------------------------------------
#Pages Web Public Euderm
	Route::get('/euderm/', [EudermPagesController::class, 'index'])->name('euderm.index');
	Route::get('/euderm/store', [EudermPagesController::class, 'store'])->name('euderm.store');
	Route::get('/euderm/category/{category_id}', [EudermPagesController::class, 'category'])->name('euderm.store.category');
	Route::get('/euderm/category/{category_id}/product/{product_id}', [EudermPagesController::class, 'product'])->name('euderm.store.category.product');
	Route::get('/euderm/categoria/{slug}', [EudermPagesController::class, 'categorySlug'])->name('euderm.store.category.slug');
	Route::get('/euderm/producto/{slug}', [EudermPagesController::class, 'productSlug'])->name('euderm.store.product.slug');

	Route::get('/euderm/about', [EudermPagesController::class, 'about'])->name('euderm.about');
	Route::get('/euderm/services', [EudermPagesController::class, 'services'])->name('euderm.services');
	Route::get('/euderm/service/{slug}',[EudermPagesController::class, 'service'])->name('euderm.store.service');
	Route::get('/euderm/support', [EudermPagesController::class, 'support'])->name('euderm.support');
	Route::get('/euderm/descargas', [EudermPagesController::class, 'descargas'])->name('euderm.descargas');
	Route::get('/euderm/descargas/{file}', [EudermPagesController::class, 'downloadFile'])->name('euderm.descargas.download.file');

	Route::get('/euderm/search', [EudermPagesController::class, 'search'])->name('euderm.search');

	#Shoppingcart Euderm
	/* #LIGAS SHOPING CART
	Route::get('/euderm/shopping-cart', [ShoppingCartController::class, 'indexZiotrobotik'])->name('euderm.shopping.cart');
	Route::get('/euderm/shopping-cart/clear', [ShoppingCartController::class, 'clearZiotrobotik']);
	Route::get('/euderm/shopping-cart/confirm-payment', [ShoppingCartController::class, 'confirmPaymentZiotrobotik']);
	Route::get('/euderm/shopping-cart/payment', [ShoppingCartController::class, 'paymentZiotrobotik']);

	Route::get('/euderm/shopping-cart/payment-success', [ShoppingCartController::class, 'paymentSuccessZiotrobotik']);
	Route::get('/euderm/shopping-cart/payment-finish', [ShoppingCartController::class, 'paymentFinishZiotrobotik']);
	*/
#-/Pages Web Public Euderm
#--------------------------------------------------------------------------------------------------------------------

#--------------------------------------------------------------------------------------------------------------------
#Pages Web Public Roho
	Route::get('/roho/', [RohoPagesController::class, 'index'])->name('roho.index');
	Route::get('/roho/store', [RohoPagesController::class, 'store'])->name('roho.store');
	Route::get('/roho/category/{category_id}', [RohoPagesController::class, 'category'])->name('roho.store.category');
	Route::get('/roho/category/{category_id}/product/{product_id}', [RohoPagesController::class, 'product'])->name('roho.store.category.product');
	Route::get('/roho/categoria/{slug}', [RohoPagesController::class, 'categorySlug'])->name('roho.store.category.slug');
	Route::get('/roho/producto/{slug}', [RohoPagesController::class, 'productSlug'])->name('roho.store.product.slug');

	Route::get('/roho/about', [RohoPagesController::class, 'about'])->name('roho.about');
	Route::get('/roho/services', [RohoPagesController::class, 'services'])->name('roho.services');
	Route::get('/roho/support', [RohoPagesController::class, 'support'])->name('roho.support');
	Route::get('/roho/descargas', [RohoPagesController::class, 'descargas'])->name('roho.descargas');
	Route::get('/roho/descargas/{file}', [RohoPagesController::class, 'downloadFile'])->name('roho.descargas.download.file');

	Route::get('/roho/search', [RohoPagesController::class, 'search'])->name('roho.search');

	#Shoppingcart Roho
	/* #LIGAS SHOPING CART
	Route::get('/roho/shopping-cart', [ShoppingCartController::class, 'indexZiotrobotik'])->name('euderm.shopping.cart');
	Route::get('/roho/shopping-cart/clear', [ShoppingCartController::class, 'clearZiotrobotik']);
	Route::get('/roho/shopping-cart/confirm-payment', [ShoppingCartController::class, 'confirmPaymentZiotrobotik']);
	Route::get('/roho/shopping-cart/payment', [ShoppingCartController::class, 'paymentZiotrobotik']);

	Route::get('/roho/shopping-cart/payment-success', [ShoppingCartController::class, 'paymentSuccessZiotrobotik']);
	Route::get('/roho/shopping-cart/payment-finish', [ShoppingCartController::class, 'paymentFinishZiotrobotik']);
	*/
#-/Pages Web Public Roho
#--------------------------------------------------------------------------------------------------------------------

#--------------------------------------------------------------------------------------------------------------------
#Pages Web Public Otras
	Route::get('/otras/', [OtrasPagesController::class, 'index'])->name('otras.index');
	Route::get('/otras/store', [OtrasPagesController::class, 'store'])->name('otras.store');
	Route::get('/otras/category/{category_id}', [OtrasPagesController::class, 'category'])->name('otras.store.category');
	Route::get('/otras/category/{category_id}/product/{product_id}', [OtrasPagesController::class, 'product'])->name('otras.store.category.product');
	Route::get('/otras/categoria/{slug}', [OtrasPagesController::class, 'categorySlug'])->name('otras.store.category.slug');
	Route::get('/otras/producto/{slug}', [OtrasPagesController::class, 'productSlug'])->name('otras.store.product.slug');

	Route::get('/otras/about', [OtrasPagesController::class, 'about'])->name('otras.about');
	Route::get('/otras/services', [OtrasPagesController::class, 'services'])->name('otras.services');
	Route::get('/otras/support', [OtrasPagesController::class, 'support'])->name('otras.support');
	Route::get('/otras/descargas', [OtrasPagesController::class, 'descargas'])->name('otras.descargas');
	Route::get('/otras/descargas/{file}', [OtrasPagesController::class, 'downloadFile'])->name('otras.descargas.download.file');

	Route::get('/otras/search', [OtrasPagesController::class, 'search'])->name('otras.search');

	#Shoppingcart Otras
	/* #LIGAS SHOPING CART
	Route::get('/otras/shopping-cart', [ShoppingCartController::class, 'indexZiotrobotik'])->name('euderm.shopping.cart');
	Route::get('/otras/shopping-cart/clear', [ShoppingCartController::class, 'clearZiotrobotik']);
	Route::get('/otras/shopping-cart/confirm-payment', [ShoppingCartController::class, 'confirmPaymentZiotrobotik']);
	Route::get('/otras/shopping-cart/payment', [ShoppingCartController::class, 'paymentZiotrobotik']);

	Route::get('/otras/shopping-cart/payment-success', [ShoppingCartController::class, 'paymentSuccessZiotrobotik']);
	Route::get('/otras/shopping-cart/payment-finish', [ShoppingCartController::class, 'paymentFinishZiotrobotik']);
	*/
#-/Pages Web Public Otras
#--------------------------------------------------------------------------------------------------------------------



#Pages Web Public EagleTek
	#Paginas de infomacion general de la pagina
	Route::get('/solartekmexico/', [SolartekPagesController::class, 'index'])->name('solartek.index');
	Route::get('/solartekmexico/about', [SolartekPagesController::class, 'about'])->name('solartek.about');
	Route::get('/solartekmexico/services', [SolartekPagesController::class, 'services'])->name('solartek.services');
	Route::get('/solartekmexico/support', [SolartekPagesController::class, 'support'])->name('solartek.support');
	Route::get('/solartekmexico/search', [SolartekPagesController::class, 'search'])->name('solartek.search');
	Route::get('/solartekmexico/descargas', [SolartekPagesController::class, 'descargas'])->name('solartek.descargas');
	Route::get('/solartekmexico/descargas/{file}', [SolartekPagesController::class, 'downloadFile'])->name('solartek.descargas.download.file');

	#Paginas de store
	Route::get('/solartekmexico/store', [SolartekPagesController::class, 'store'])->name('solartek.store');

	Route::get('/solartekmexico/category/{category_id}', [SolartekPagesController::class, 'category'])->name('solartek.store.category');
	Route::get('/solartekmexico/categoria/{slug}', [SolartekPagesController::class, 'categorySlug'])->name('solartek.store.category.slug');

	Route::get('/solartekmexico/category/{category_id}/product/{product_id}', [SolartekPagesController::class, 'product'])->name('solartek.store.category.product');
	Route::get('/solartekmexico/producto/{slug}', [SolartekPagesController::class, 'productSlug'])->name('solartek.store.product.slug');


	#Shoppingcart Eagletek
	Route::get('/solartekmexico/shopping-cart', [ShoppingCartController::class, 'indexSolartek'])->name('solartek.shopping.cart');
	Route::get('/solartekmexico/shopping-cart/clear', [ShoppingCartController::class, 'clearEagletek']);
	Route::get('/solartekmexico/shopping-cart/confirm-payment', [ShoppingCartController::class, 'confirmPaymentEagletek']);
	Route::get('/solartekmexico/shopping-cart/payment', [ShoppingCartController::class, 'paymentEagletek']);
	Route::get('/solartekmexico/shopping-cart/payment-success', [ShoppingCartController::class, 'paymentSuccessEagletek']);
	Route::get('/solartekmexico/shopping-cart/payment-finish', [ShoppingCartController::class, 'paymentFinishEagletek']);
#-/Pages Web Public EagleTek
#--------------------------------------------------------------------------------------------------------------------
#ShoppingCart POSTS
	Route::post('/shopping-cart/addToCart', [ShoppingCartController::class, 'addToCart']);
	Route::post('/shopping-cart/new-add-to-cart', [ShoppingCartController::class, 'newAddToCart']);
	Route::post('/shopping-cart/change-show-tax', [ShoppingCartController::class, 'changeShowTax']);
	Route::post('/shopping-cart/get-discount-code', [ShoppingCartController::class, 'getDiscountCode']);
	Route::post('/shopping-cart/save-datos-comprador', [ShoppingCartController::class, 'saveDatosComprador']);
	Route::post('/shopping-cart/save-compra', [ShoppingCartController::class, 'saveCompra']);

	Route::post('/eagletekmexico/updateQtyCart', [ShoppingCartController::class, 'updateCartQtyEagletek']);
	Route::post('/eagletekmexico/deleteToCart', [ShoppingCartController::class, 'deleteToCartEagletek']);

	Route::post('/ziotrobotik/updateQtyCart', [ShoppingCartController::class, 'updateCartQtyZiotrobotik']);
	Route::post('/ziotrobotik/deleteToCart', [ShoppingCartController::class, 'deleteToCartZiotrobotik']);

#--------------------------------------------------------------------------------------------------------------------

Route::post('/product/questions/create', [ProductQuestionsController::class, 'store']);


#--------------------------------------------------------------------------------------------------------------------
Route::group(['middleware' => 'auth'], function () {
	//Se supone que para entrar a esta ruta hay una session activa
	Route::get('/shopping-cart/check-customer-information/{name_shop}', [ShoppingCartController::class, 'checkAuthCustomer'])->name('shoppincart.check.customer');

	Route::get('/customer/',[CustomerAdminPagesController::class, 'index']);


	Route::get('/customer/messages/',[CustomerAdminPagesController::class, 'messages']);

	Route::get('/customer/messages/get/{user_id}',[MessageController::class, 'getUserMessages']);
	Route::post('/customer/message/add',[MessageController::class, 'store']);

	//--------------------------------------------------------------------------------------------------
	//DASHBOARD DEL CUSTOMER
	Route::get('/customer/my-contact-information/',[CustomerAdminPagesController::class, 'contactInformation']);
	Route::get('/customer/my-contact-information/get',[CustomerAdminPagesController::class, 'contactInformationGet']);

	Route::put('/customer/my-contact-information/update', [CustomersController::class, 'updateCustomerInfo']);
	Route::put('/customer/my-contact-information/update-password', [CustomersController::class, 'updateCustomerPassword']);
	//--------------------------------------------------------------------------------------------------

	Route::get('/customer/courses',[CustomerAdminPagesController::class, 'courses']);
	Route::get('/customer/courses/course/{course_id}',[CustomerAdminPagesController::class, 'course'])->name('customer.course');

	Route::get('/customer/purchases',[CustomerAdminPagesController::class, 'purchases']);
	Route::get('/customer/purchases/view/{purchase_id}',[CustomerAdminPagesController::class, 'purchaseView'])->name('customer.purchase.view');

	Route::get('/customer/purchases/reload-shopping-cart/{purchase_id}',[CustomerAdminPagesController::class, 'purchasesReloadShoppingCart'])->name('customer.reload.shoppincart');



	Route::get('dashboard/users/scripts', [ScriptsController::class, 'usersIndex']);
	Route::get('dashboard/users/scripts/show/{script_id}', [ScriptsController::class, 'usersShowScript'])->name('users.scripts.show');

	#Panel Administracion
	Route::get('/dashboard', [HomeController::class, 'index'])->name('home');

	#PANEL VENDEDORES
	Route::get('/vendedores/tabla-porcentajes', [SellerController::class, 'showTablaProcentajes']);
	Route::get('/vendedores/ventas', [SellerController::class, 'ventas']);


	#--------------------------------------------------------------------------------------------------------------
	#AFILIADOS
	Route::get('/dashboard/afiliados', [AfiliadosController::class, 'index']);

	Route::get('/dashboard/afiliados/porcentajes-comisiones/', [AfiliadosController::class, 'indexPorcentajesComisiones']);

	//sellers
	Route::get('/dashboard/afiliados/sellers/', [SellerController::class, 'index']);
	Route::get('/dashboard/afiliados/sellers/add', [SellerController::class, 'add'])->name('seller.add');
	Route::get('/dashboard/afiliados/sellers/view/{seller_id}', [SellerController::class, 'view'])->name('seller.view');
	Route::get('/dashboard/afiliados/sellers/edit/{seller_id}', [SellerController::class, 'edit'])->name('seller.edit');
	Route::get('/dashboard/afiliados/sellers/edit/status/{seller_id}', [SellerController::class, 'editStatus'])->name('seller.edit.status');
	Route::get('/dashboard/afiliados/sellers/user/{seller_id}', [SellerController::class, 'sysUser'])->name('seller.sysuser');

	Route::post('/seller/user/create', [SellerController::class, 'createUser'])->middleware('auth');
	Route::post('/seller/create', [SellerController::class, 'create'])->middleware('auth');
	Route::post('/seller/update', [SellerController::class, 'update'])->middleware('auth');
	Route::post('/seller/update/status', [SellerController::class, 'updateStatus'])->middleware('auth');

	//codigos de decuento
	Route::get('/dashboard/afiliados/discount-codes/', [DiscountCodesController::class, 'index']);
	Route::get('/dashboard/afiliados/discount-codes/add', [DiscountCodesController::class, 'add']);
	Route::get('/dashboard/afiliados/discount-codes/remove/{code_id}', [DiscountCodesController::class, 'remove'])->name('discoount_code.remove');
	Route::get('/dashboard/afiliados/discount-codes/edit/estatus/{code_id}', [DiscountCodesController::class, 'editEstatus'])->name('discoount_code.edit.status');

	Route::post('/discount-code/create', [DiscountCodesController::class, 'create'])->middleware('auth');
	Route::post('/discount-code/delete', [DiscountCodesController::class, 'delete'])->middleware('auth');
	Route::post('/discount-code/update/status', [DiscountCodesController::class, 'updateStatus'])->middleware('auth');

	#--------------------------------------------------------------------------------------------------------------
	#QUESTIONS
	Route::get('/dashboard/questions', [ProductQuestionsController::class, 'indexQuestions'])->name('ntf.questions');
	Route::get('/questions/get', [ProductQuestionsController::class, 'getQuestions']);

	Route::post('/questions/answer/add', [ProductQuestionsController::class, 'storeAnswer']);
	Route::put('/questions/answer/delete', [ProductQuestionsController::class, 'deleteQuestionNew']);

	#MSGS CUSTOMER
	Route::get('/dashboard/messages-customer', [MessageController::class, 'indexAdminMessagesCustomer'])->name('ntf.messages.customer');

	#CUSTOMERS NEW VUE AXIOS
	Route::get('/dashboard/customers', [CustomersController::class, 'indexCustomers'])->name('ntf.customers');
	Route::get('/customers/get', [CustomersController::class, 'getCustomers']);


	#------------------------------
	//MESSAGES FORM CONTACT
	Route::get('/dashboard/messages-form-contact', [MessagesContactController::class, 'index'])->name('dashboard.messages-form-contact');
	Route::get('/messages-form-contact/get', [MessagesContactController::class, 'get']);

	Route::put('/messages-form-contact/update-read', [MessagesContactController::class, 'updateRead']);
	Route::put('/messages-form-contact/delete', [MessagesContactController::class, 'delete']);

	#--------------------------------------------------------------------------------------------------------------
	#SCRIPTS
	Route::get('/dashboard/scripts', [ScriptsController::class, 'index']);
	Route::get('/dashboard/scripts/add', [ScriptsController::class, 'add'])->name('scripts.add');
	Route::get('/dashboard/scripts/view/{script_id}', [ScriptsController::class, 'view'])->name('scripts.view');
	Route::get('/dashboard/scripts/edit/{script_id}', [ScriptsController::class, 'edit'])->name('scripts.edit');
	Route::get('/dashboard/scripts/remove/{script_id}', [ScriptsController::class, 'remove'])->name('scripts.remove');

	Route::post('/scripts/create', [ScriptsController::class, 'create'])->middleware('auth');
	Route::post('/scripts/update', [ScriptsController::class, 'update'])->middleware('auth');
	Route::post('/scripts/delete', [ScriptsController::class, 'delete'])->middleware('auth');

	#--------------------------------------------------------------------------------------------------------------

	Route::get('/admin/stores/add', [ShopsController::class, 'add'])->name('stores.add');
	Route::post('/admin/stores/create', [ShopsController::class, 'create'])->middleware('auth');


	#LINKS ADMIN
	Route::get('/dashboard/store/{id}', [ShopsController::class, 'index'])->name('store.index');

	#----------------------------------------------------------------------------------------------------------
	#lINKS PROVEEDORES
	Route::get('/dashboard/store/{shop_id}/proveedores', [ProveedoresController::class, 'index'] )->name('dashboard.store.proveedores.index');
	Route::get('/dashboard/store/{shop_id}/proveedores/view/{proveedor_id}', [ProveedoresController::class, 'view'])->name('proveedores.view');
	Route::get('/dashboard/store/{shop_id}/proveedores/edit/{proveedor_id}', [ProveedoresController::class, 'edit'])->name('proveedores.edit');
	Route::get('/dashboard/store/{shop_id}/proveedores/edit/estatus/{proveedor_id}', [ProveedoresController::class, 'editStatus'])->name('proveedores.edit.status');
	Route::get('/dashboard/store/{shop_id}/proveedores/add', [ProveedoresController::class, 'add'])->name('proveedores.add');
	Route::get('/dashboard/store/{shop_id}/proveedores/remove/{proveedor_id}', [ProveedoresController::class, 'remove'])->name('proveedores.remove');

	#POSTS PROVEEDORES
	Route::post('/proveedores/create', [ProveedoresController::class, 'create'])->middleware('auth');
	Route::post('/proveedores/update', [ProveedoresController::class, 'update'])->middleware('auth');
	Route::post('/proveedores/update/status', [ProveedoresController::class, 'updateStatus'])->middleware('auth');
	Route::post('/proveedores/delete', [ProveedoresController::class, 'delete'])->middleware('auth');

	#----------------------------------------------------------------------------------------------------------
	#LINKS CATEGORIAS
	Route::get('/dashboard/store/{shop_id}/categories', [CategoriesController::class, 'index'] )->name('dashboard.store.categories.index');
	Route::get('/dashboard/categories/add/{shop_id}', [CategoriesController::class, 'add'])->name('categories.add');
	Route::get('/dashboard/categories/slugs/{shop_id}', [CategoriesController::class, 'adminSlugs'])->name('categories.slugs');
	Route::get('/dashboard/categories/view/{category_id}', [CategoriesController::class, 'view'])->name('categories.view');
	Route::get('/dashboard/categories/edit/{category_id}', [CategoriesController::class, 'edit'])->name('categories.edit');
	Route::get('/dashboard/categories/image/{category_id}', [CategoriesController::class, 'image'])->name('categories.image');
	Route::get('/dashboard/categories/edit/estatus/{category_id}', [CategoriesController::class, 'editStatus'])->name('categories.edit.status');
	Route::get('/dashboard/categories/remove/{category_id}', [CategoriesController::class, 'remove'])->name('categories.remove');
	Route::get('/dashboard/categories/order-by/{shop_id}', [CategoriesController::class, 'adminOrderBy'])->name('categories.order_by');


	#POSTS CATEGORIAS
	Route::post('/categories/create/{shop_id}', [CategoriesController::class, 'create'])->name('categories.create')->middleware('auth');
	Route::post('/categories/update', [CategoriesController::class, 'update'])->name('categories.update')->middleware('auth');
	Route::post('/categories/update/status', [CategoriesController::class, 'updateStatus'])->name('categories.update.status')->middleware('auth');
	Route::post('/categories/delete', [CategoriesController::class, 'delete'])->name('categories.delete')->middleware('auth');
	Route::post('/categories/update/main_image', [CategoriesController::class, 'updateMainImage'])->middleware('auth');

	Route::post('/categories/slug/update', [CategoriesController::class, 'updateSlug'])->middleware('auth');
	Route::post('/categories/order-by/update', [CategoriesController::class, 'updateOrderBy'])->middleware('auth');

	#----------------------------------------------------------------------------------------------------------
	#LINKS SERVICES
	Route::get('/dashboard/store/{shop_id}/services', [ServiceController::class, 'index'] )->name('dashboard.store.services.index');
	//BEGIN LINKS COMPONENT VUE
	Route::get('/admin/shop/services-get/{shop_id}', [ServiceController::class, 'getShopServices'] );
	Route::post('/admin/service/store', [ServiceController::class, 'store']);
	Route::put('/admin/service/update', [ServiceController::class, 'update']);
	Route::put('/admin/service/active', [ServiceController::class, 'active']);
	Route::put('/admin/service/deactive', [ServiceController::class, 'deactive']);
	Route::put('/admin/service/delete', [ServiceController::class, 'delete']);
	Route::post('/admin/service/update-main-image',[ServiceController::class, 'updateMainImage']);
	Route::post('/admin/service/upload-other-image',[ServiceController::class, 'uploadOtherImage']);
	Route::put('/admin/service/delete-other-image',[ServiceController::class, 'deleteOtherImage']);

	Route::post('/admin/service/store-video',[ServiceController::class, 'storeVideo']);
	Route::put('/admin/service/delete-video',[ServiceController::class, 'deleteVideo']);
	Route::get('/admin/service/video/get-url/{service_id}', [ServiceController::class, 'getUrlVideo'] );

	#----------------------------------------------------------------------------------------------------------
	#LINKS CURSOS
	Route::get('/dashboard/store/{shop_id}/courses', [CourseController::class, 'index'] )->name('dashboard.store.courses.index');

	//BEGIN LINKS COMPONENT VUE
	Route::get('/admin/shop/courses-get/{shop_id}', [CourseController::class, 'getShopCourses'] );
	Route::post('/admin/course/store', [CourseController::class, 'store']);
	Route::put('/admin/course/update', [CourseController::class, 'update']);
	Route::put('/admin/course/active', [CourseController::class, 'active']);
	Route::put('/admin/course/deactive', [CourseController::class, 'deactive']);
	Route::put('/admin/course/delete', [CourseController::class, 'delete']);

	Route::get('/admin/shop/course/videos-get/{course_id}', [CourseVideoController::class, 'getCourseVideos'] );

	Route::get('/admin/course/video/get-url/{video_id}', [CourseVideoController::class, 'getUrlVideo'] );

	Route::post('/admin/course/video/store', [CourseVideoController::class, 'store']);
	Route::put('/admin/course/video/update-info', [CourseVideoController::class, 'updateInfo']);
	Route::put('/admin/course/video/active', [CourseVideoController::class, 'active']);
	Route::put('/admin/course/video/deactive', [CourseVideoController::class, 'deactive']);
	Route::put('/admin/course/video/delete', [CourseVideoController::class, 'delete']);
	Route::put('/admin/course/video/update-order', [CourseVideoController::class, 'updateOrder']);

	//.END LINKS COMPONENT VUE

	Route::get('/dashboard/store/{shop_id}/course/{course_id}', [CourseController::class, 'adminCourse'] )->name('dashboard.store.course.admin');
	Route::post('/dashboard/store/course/video', [CourseController::class, 'storeVideo'] )->name('dashboard.store.course.store_video');
	Route::delete('/dashboard/store/course/video/delete', [CourseController::class, 'destroyVideo'])->name('dashboard.store.course.destroy_video');

	Route::post('/dashboard/customer-course/store', [CustomerCourseController::class, 'store'] )->name('customer.course.store');

	#----------------------------------------------------------------------------------------------------------
	#LINKS PRODUCTS
	Route::get('/products/get-products/{category_id}/', [ProductsController::class, 'getProducts']);
	Route::get('/products/get-categories-shop/{shop_id}/', [ProductsController::class, 'getCategoriesShop']);
	Route::get('/products/get-courses-shop/{shop_id}/', [ProductsController::class, 'getCoursesShop']);
	Route::get('/products/get-datos-shop/{shop_id}/', [ProductsController::class, 'getDatosShop']);

	Route::get('/dashboard/store/{shop_id}/products', [ProductsController::class, 'index'] )->name('dashboard.store.products.index');
	Route::get('/dashboard/store/{shop_id}/products/view/{product_id}', [ProductsController::class, 'view'])->name('products.view');
	Route::get('/dashboard/store/{shop_id}/products/add', [ProductsController::class, 'add'])->name('products.add');
	Route::get('/dashboard/store/{shop_id}/products/slugs', [ProductsController::class, 'adminSlugs'])->name('products.slugs');
	Route::get('/dashboard/store/{shop_id}/products/order-by', [ProductsController::class, 'adminOrderBy'])->name('products.order_by');
	Route::get('/dashboard/store/{shop_id}/products/barcodes', [ProductsController::class, 'adminBarcodes'])->name('products.barcodes');
	Route::get('/dashboard/store/{shop_id}/products/images/{product_id}', [ProductsController::class, 'images'])->name('products.images');
	Route::get('/dashboard/store/{shop_id}/products/edit/{product_id}', [ProductsController::class, 'edit'])->name('products.edit');
	Route::get('/dashboard/store/{shop_id}/products/edit/estatus/{product_id}', [ProductsController::class, 'editStatus'])->name('products.edit.status');
	Route::get('/dashboard/store/{shop_id}/products/edit/limit-web/{product_id}', [ProductsController::class, 'editLimitWeb'])->name('products.edit.limit-web');
	Route::get('/dashboard/store/{shop_id}/products/remove/{product_id}', [ProductsController::class, 'remove'])->name('products.remove');
	Route::get('/dashboard/store/products/search', [ProductsController::class, 'search'])->name('products.search');
	Route::get('/dashboard/store/{shop_id}/products/search/clear', [ProductsController::class, 'searchClear'])->name('products.search.clear');

	#ROUTES VUE/AXIOS
	Route::get('/admin/products/get/{product_id}', [ProductsController::class, 'getDataProduct']);

	Route::post('/admin/products/get/slug-to-product', [ProductsController::class, 'getGenerateSlugToProduct']);

	Route::put('/admin/products/update-code-fact', [ProductsController::class, 'updateCodeFactProduct']);
	Route::put('/admin/products/update-qty-sold', [ProductsController::class, 'updateQtySoldProduct']);
	Route::put('/admin/products/update-category', [ProductsController::class, 'updateCategoryProduct']);
	Route::put('/admin/products/update-course', [ProductsController::class, 'updateCourseProduct']);
	Route::put('/admin/products/update-datos', [ProductsController::class, 'updateDatosProduct']);
	Route::put('/admin/products/update-costos', [ProductsController::class, 'updateCostosProduct']);
	Route::put('/admin/products/update-slug', [ProductsController::class, 'updateSlugProduct']);
	Route::put('/admin/products/update-barcode', [ProductsController::class, 'updateBarcodeProduct']);
	Route::put('/admin/products/update-stars', [ProductsController::class, 'updateStarsProduct']);
	Route::put('/admin/products/desactivar', [ProductsController::class, 'updateDesactivarProducto']);
	Route::put('/admin/products/activar', [ProductsController::class, 'updateActivarProducto']);
	Route::put('/admin/products/eliminar', [ProductsController::class, 'updateEliminarProducto']);

	Route::put('/admin/products/destacar', [ProductsController::class, 'updateDestacarProducto']);
	Route::put('/admin/products/nodestacar', [ProductsController::class, 'updateNoDestacarProducto']);

	Route::post('/admin/products/update-main-images', [ProductsController::class, 'updateMainImageAxios']);



	#POSTS PRODUCTS
	Route::post('/products/create', [ProductsController::class, 'create'])->middleware('auth');
	Route::post('/products/update/main_image', [ProductsController::class, 'updateMainImage'])->middleware('auth');
	Route::post('/products/add/image', [ProductsController::class, 'addImageProduct'])->middleware('auth');
	Route::post('/products/delete/image', [ProductsController::class, 'deleteImageProduct'])->middleware('auth');
	Route::post('/products/select_category',[ProductsController::class, 'select_category']);
	Route::post('/products/update',[ProductsController::class, 'update']);

	Route::post('/products/update/stars',[ProductsController::class, 'updateStars']);
	Route::post('/products/update/status', [ProductsController::class, 'updateStatus'])->name('products.update.status')->middleware('auth');
	Route::post('/products/update/sales-limit-web', [ProductsController::class, 'updateSalesLimitWeb'])->name('products.update.sales-limit-web')->middleware('auth');

	Route::post('/products/delete', [ProductsController::class, 'delete'])->name('products.delete')->middleware('auth');
	Route::post('/products/slug/update', [ProductsController::class, 'updateSlug'])->middleware('auth');
	Route::post('/products/barcode/update', [ProductsController::class, 'updateBarcode'])->middleware('auth');
	Route::post('/products/order-by/update', [ProductsController::class, 'updateOrderBy'])->middleware('auth');
	#----------------------------------------------------------------------------------------------------------
	#LINKS INVENTORIES PRODUCTS
	Route::get('/dashboard/store/{shop_id}/products/inventories/{product_id}', [InventoriesProductController::class, 'index'])->name('products.inventories.index');
	Route::get('/dashboard/store/{shop_id}/products/inventories/{product_id}/add', [InventoriesProductController::class, 'add'])->name('products.inventories.add');
	Route::get('/dashboard/store/{shop_id}/products/inventories/{product_id}/edit/{inventory_id}', [InventoriesProductController::class, 'edit'])->name('products.inventories.edit');

	#POSTS INVENTORIES PRODUCTS
	Route::post('/products/inventories/create', [InventoriesProductController::class, 'store'])->middleware('auth');
	Route::post('/products/inventories/update', [InventoriesProductController::class, 'update'])->middleware('auth');

	#LINKS AXIOS

	Route::get('/inventories/get/{product_id}', [InventoriesProductController::class, 'getInventoryProduct']);
	Route::post('/inventories/store-exhibition', [InventoriesProductController::class, 'storeExhibition']);
	Route::put('/inventories/update-exhibition', [InventoriesProductController::class, 'updateExhibition']);

	#----------------------------------------------------------------------------------------------------------
	#LINKS SALES
	Route::get('/dashboard/store/{shop_id}/sales', [SalesController::class, 'index'] )->name('dashboard.store.sales.index');
	Route::get('/dashboard/store/{shop_id}/sales/view/{sale_id}', [SalesController::class, 'view_sale'] )->name('dashboard.store.sales.view');
	Route::get('/dashboard/store/{shop_id}/sales/chat/{sale_id}', [SalesController::class, 'chat'] )->name('dashboard.store.sales.chat');
	Route::get('/dashboard/store/{shop_id}/sales/edit/tracking/{sale_id}', [SalesController::class, 'editTracking'] )->name('dashboard.store.sales.edit.tracking');
	Route::get('/dashboard/store/{shop_id}/sales/edit/status/{sale_id}', [SalesController::class, 'editStatus'] )->name('dashboard.store.sales.edit.status');
	Route::get('/dashboard/store/{shop_id}/sales/edit/{sale_id}', [SalesController::class, 'editSale'] )->name('dashboard.store.sales.edit');

	Route::post('/sales/update/status', [SalesController::class, 'updateStatus'])->middleware('auth');
	Route::post('/sales/update/tracking', [SalesController::class, 'updateTracking'])->middleware('auth');

	Route::post('/sales/remove/shipping', [SalesController::class, 'removeShipping'])->middleware('auth');
	Route::post('/sales/restore/shipping', [SalesController::class, 'restoreShipping'])->middleware('auth');

	Route::post('/sales/update/total', [SalesController::class, 'updateTotalSale'])->middleware('auth');


	Route::post('/sales/select-filter-status', [SalesController::class, 'selectFilterStatus']);
	Route::post('/sales/select-filter-search', [SalesController::class, 'selectFilterSearch']);


	#----------------------------------------------------------------------------------------------------------

	#----------------------------------------------------------------------------------------------------------
	#CONFIGS

	Route::get('/dashboard/store/{shop_id}/configurations/information', [ConfigurationsStoreController::class, 'editInformation'] )->name('dashboard.store.configurations.information');

	Route::get('/dashboard/store/{shop_id}/configurations/actualizar', [ConfigurationsStoreController::class, 'editShipping'] )->name('dashboard.store.configurations.shipping');

	Route::post('/configurations/update', [ConfigurationsStoreController::class, 'updateShipping'])->middleware('auth');
	Route::post('/configurations/shop-information/update', [ConfigurationsStoreController::class, 'updateShopInformation'])->middleware('auth');

	#----------------------------------------------------------------------------------------------------------
	#PREGUNTAS
	Route::get('/dashboard/store/{shop_id}/preguntas', [ProductQuestionsController::class, 'index'] )->name('dashboard.store.preguntas.index');

	Route::get('/preguntas/delete/{id}', [ProductQuestionsController::class, 'deleteQuestion'])->name('questions.delete');
	Route::post('/preguntas/answers/add', [ProductQuestionsController::class, 'addAnswer']);

	#----------------------------------------------------------------------------------------------------------
	#CONTENIDO WEB TIENDA

	//Descargas GET
	Route::get('/dashboard/store/{shop_id}/web/descargas/status/{file_id}', [WebContentController::class, 'updateStatus'] )->name('dashboard.store.web.descargas.status');
	Route::get('/dashboard/store/{shop_id}/web/descargas/remove/{file_id}', [WebContentController::class, 'remove'] )->name('dashboard.store.web.descargas.remove');
	Route::get('/download/web-descargas/{file}', [WebContentController::class, 'download'])->name('descargas.download_file');
	//Descragas POST
	Route::post('/web_content/upload', [WebContentController::class, 'upload'])->middleware('auth');
	Route::post('/web_content/delete-file', [WebContentController::class, 'deleteFile'])->middleware('auth');

	//Content WEB - wysiwyg GET
	Route::get('/dashboard/store/{shop_id}/web/descargas', [WebContentController::class, 'descargas'] )->name('dashboard.store.web.descargas');
	Route::get('/dashboard/store/{shop_id}/web/ubout-us', [WebContentController::class, 'aboutUs'] )->name('dashboard.store.web.about_us');
	Route::get('/dashboard/store/{shop_id}/web/services', [WebContentController::class, 'services'] )->name('dashboard.store.web.services');
	//Content WEB - wysiwyg POST
	Route::post('/web_content/update-about-us', [WebContentController::class, 'updateAboutUs'])->middleware('auth');
	Route::post('/web_content/update-services', [WebContentController::class, 'updateServices'])->middleware('auth');

	//Images Carousel GET
	Route::get('/dashboard/store/{shop_id}/web/images-carousel', [WebContentController::class, 'imagesCarouselIndex'] )->name('dashboard.store.web.images_carousel');
	Route::get('/dashboard/store/{shop_id}/web/images-carousel/add', [WebContentController::class, 'imagesCarouselAdd'] )->name('dashboard.store.web.images_carousel.add');
	Route::get('/dashboard/store/{shop_id}/web/images-carousel/edit/{item_id}', [WebContentController::class, 'imagesCarouselEdit'] )->name('dashboard.store.web.images_carousel.edit');
	Route::get('/dashboard/store/{shop_id}/web/images-carousel/remove/{item_id}', [WebContentController::class, 'imagesCarouselRemove'] )->name('dashboard.store.web.images_carousel.remove');


	//Images Carousel POST

	Route::post('/web_content/images-carousel-create', [WebContentController::class, 'createImageCarousel'])->middleware('auth');
	Route::post('/web_content/images-carousel-update', [WebContentController::class, 'updateImageCarousel'])->middleware('auth');
	Route::post('/web_content/images-carousel-delete', [WebContentController::class, 'deleteImageCarousel'])->middleware('auth');

	Route::get('/dashboard/store/{shop_id}/web/promotional-banner', [WebContentController::class, 'imagePromotionalBanner'] )->name('dashboard.store.web.promotional-banner');

	Route::post('/web_content/images-carousel/update-order', [WebContentController::class, 'updateOrderImageCarousel'])->name('images-carousel.update-order');


	Route::post('/web_content/upload-banner-promotional', [WebContentController::class, 'uploadBannerPromotional'])->name('shop.web_content.upload_banner_promotional')->middleware('auth');

	Route::post('/web_content/delete-banner-promotional', [WebContentController::class, 'deleteBannerPromotional'])->name('shop.web_content.delete_banner_promotional')->middleware('auth');

	Route::get('/dashboard/store/{shop_id}/web/seccion-descripcion', [WebContentController::class, 'seccionDescripcion'] )->name('dashboard.store.web.seccion-descripcion');
	Route::get('/dashboard/store/{shop_id}/web/productos-destacados', [WebContentController::class, 'productosDestacados'] )->name('dashboard.store.web.productos-destacados');
	Route::get('/dashboard/store/{shop_id}/web/productos-nuevos', [WebContentController::class, 'productosNuevos'] )->name('dashboard.store.web.productos-nuevos');

	Route::post('/web_content/update-seccion-descripcion', [WebContentController::class, 'updateSeccionDescripcion'])->name('shop.web_content.update-seccion-descripcion')->middleware('auth');
	Route::post('/web_content/update-productos-destacados', [WebContentController::class, 'updateProductosDestacados'])->name('shop.web_content.update-productos-destacados')->middleware('auth');
	Route::post('/web_content/update-productos-nuevos', [WebContentController::class, 'updateProductosNuevos'])->name('shop.web_content.update-productos-nuevos')->middleware('auth');

	#----------------------------------------------------------------------------------------------------------
	#lINKS CUSTOMERS

	Route::get('/dashboard/store/{shop_id}/customers', [CustomersController::class, 'index'] )->name('dashboard.store.customers.index');


	Route::get('/dashboard/store/{shop_id}/customers/{customer_id}/purchases', [CustomersController::class, 'purchases'] )->name('dashboard.store.customers.purchases');

	//Este update era el 1o y poddia venir de Admin o de Custumer
	Route::post('/customers/update', [CustomersController::class, 'update'])->name('customers.update');

	Route::put('/admin/customers/update', [CustomersController::class, 'updateAdminCustomer']);
	Route::put('/admin/customers/delete', [CustomersController::class, 'delete']);
	Route::put('/admin/customers/read-ntf', [CustomersController::class, 'readNtf']);

	#links routes axios vue
	Route::get('/get/shop-customers/{shop_id}', [CustomersController::class, 'getShopCustomers']);


	#----------------------------------------------------------------------------------------------------------
	#lINKS CONFIGURATIONS
	Route::get('/dashboard/global-configurations', [GlobalConfigurationsController::class, 'index'] )->name('global-configurations.index');

	#--------Statuses PO
	Route::get('/dashboard/global-configurations/statuses-purchase-order', [GlobalConfigurationsController::class, 'statusesPurchaseOrder'] )->name('global-configurations.statuses_po');
	Route::get('/dashboard/global-configurations/statuses-purchase-order/create', [GlobalConfigurationsController::class, 'statusesPurchaseOrderCreate'] )->name('global-configurations.statuses_po.create');

	Route::post('/statuses_po/store',[GlobalConfigurationsController::class, 'statusesPurchaseOrderStore'] );

	#---------Dollar Price
	Route::get('/dashboard/global-configurations/dollar-price', [GlobalConfigurationsController::class, 'dollarPrice'] )->name('global-configurations.dollar_price');

	Route::get('/dollar-price/get-data', [GlobalConfigurationsController::class, 'getDataConfigDollar']);

	Route::put('/dollar-price/update-dollar-price', [GlobalConfigurationsController::class, 'updateDollarPrice']);

	Route::put('/dollar-price/update-product-retail', [GlobalConfigurationsController::class, 'updateProductRetail']);

	Route::put('/products-cost-usd/update', [GlobalConfigurationsController::class, 'updateProductsCostUSD']);

	#---------ADMIN PROJECTS
	Route::get('/dashboard/projects', [ProjectController::class, 'index'] )->name('admin.projects');
	Route::get('/dashboard/projects/get',[ProjectController::class, 'getProjects'] );
	Route::post('/admin/projects/store',[ProjectController::class, 'store'] );
	Route::put('/admin/projects/update',[ProjectController::class, 'update'] );
	Route::put('/admin/projects/active',[ProjectController::class, 'active']);
	Route::put('/admin/projects/deactive',[ProjectController::class, 'deactive']);
	Route::put('/admin/projects/show-home',[ProjectController::class, 'showHome']);
	Route::put('/admin/projects/hide-home',[ProjectController::class, 'hideHome']);
	Route::put('/admin/projects/delete',[ProjectController::class, 'delete']);
	Route::post('/admin/projects/update-main-image',[ProjectController::class, 'updateMainImage']);
	Route::post('/admin/projects/upload-other-image',[ProjectController::class, 'uploadOtherImage']);
	Route::put('/admin/projects/delete-other-image',[ProjectController::class, 'deleteOtherImage']);

	Route::post('/admin/projects/store-video',[ProjectController::class, 'storeVideo']);
	Route::put('/admin/projects/delete-video',[ProjectController::class, 'deleteVideo']);
	Route::get('/admin/projects/video/get-url/{project_id}', [ProjectController::class, 'getUrlVideo'] );


	#---------Shops
	Route::get('/dashboard/global-configurations/shops', [GlobalConfigurationsController::class, 'shopsIndex'] )->name('global-configurations.shops');

	Route::get('/dashboard/global-configurations/shops/{shop_id}/edit-status', [GlobalConfigurationsController::class, 'shopsEditStatus'] )->name('global-configurations.shops.edit.status');

	Route::get('/dashboard/global-configurations/shops/{shop_id}/edit-datos', [GlobalConfigurationsController::class, 'shopsEditDatos'] )->name('global-configurations.shops.edit.datos');

	Route::get('/dashboard/global-configurations/shops/{shop_id}/edit-tipo', [GlobalConfigurationsController::class, 'shopsEditTipo'] )->name('global-configurations.shops.edit.tipo');

	Route::get('/dashboard/global-configurations/shops/{shop_id}/logo', [GlobalConfigurationsController::class, 'shopsLogo'] )->name('global-configurations.shops.logo');

	Route::post('/global/shop/upload-logo',[GlobalConfigurationsController::class, 'shopUploadLogo'])->name('global.shop.upload.logo');
	Route::post('/global/shop/delete-logo',[GlobalConfigurationsController::class, 'shopDeleteLogo'])->name('global.shop.delete.logo');

	Route::post('/global/shop/update-status',[GlobalConfigurationsController::class, 'shopUpdateStatus'])->name('global.shop.update.status');
	Route::post('/global/shop/update-datos',[GlobalConfigurationsController::class, 'shopUpdateDatos'])->name('global.shop.update.datos');

	Route::post('/global/shop/update-tipo',[GlobalConfigurationsController::class, 'shopUpdateTipo'])->name('global.shop.update.tipo');

	#---------Config Abbaster Information
	Route::get('/dashboard/global-configurations/abbaster-information', [GlobalConfigurationsController::class, 'abbasterInfo'] )->name('global-configurations.abbaster_info');
	Route::post('/dashboard/global-configurations/abbaster-information/update', [GlobalConfigurationsController::class, 'updateAbbasterInfo'] );

	#---------Web Content
	Route::get('/dashboard/global-configurations/web-content', [GlobalConfigurationsController::class, 'webContentIndex'] )->name('global-configurations.web_content');



	#---------Web Content-Metodos Pagos
	Route::get('/dashboard/global-configurations/web-content/metodos-pagos', [GlobalConfigurationsController::class, 'webContentMetodosPagos'] )->name('global-configurations.web_content.metodos_pagos');

	Route::post('/admin/metodos-pagos/update-datos', [GlobalConfigurationsController::class, 'updateDatosMetodosPagos'] );
	Route::post('/admin/metodos-pagos/update-image', [GlobalConfigurationsController::class, 'updateImageMetodosPagos'] );

	#---------Web Content- Acceso Tiendas NAV
	Route::get('/dashboard/global-configurations/web-content/nav-acceso-tiendas', [GlobalConfigurationsController::class, 'webContentNavAccesoTiendas'] )->name('global-configurations.web_content.nav_acceso_tiendas');

	Route::post('/admin/nav-acceso-tiendas/update', [GlobalConfigurationsController::class, 'updateNavAccesoTiendas'] );

	#---------Web Content- Banner Loop
	Route::get('/dashboard/global-configurations/web-content/banner-loop', [GlobalConfigurationsController::class, 'webContentBannerLoop'] )->name('global-configurations.web_content.banner_loop');

	Route::post('/admin/banner-loop/update-datos', [GlobalConfigurationsController::class, 'updateBannerLoopDatos']);
	Route::post('/admin/banner-loop/update-image', [GlobalConfigurationsController::class, 'updateBannerLoopImage']);

	#---------Web Content- Acceso Tiendas
	Route::get('/dashboard/global-configurations/web-content/acceso-tiendas', [GlobalConfigurationsController::class, 'webContentAccesoTiendas'] )->name('global-configurations.web_content.acceso_tiendas');
	Route::post('/admin/acceso-tiendas/update', [GlobalConfigurationsController::class, 'updateAccesoTiendas'] );

	#---------Web Content- Logos Tiendas
	Route::get('/dashboard/global-configurations/web-content/logos-tiendas', [GlobalConfigurationsController::class, 'webContentLogosTiendas'] )->name('global-configurations.web_content.logos_tiendas');
	Route::post('/admin/logos-tiendas/update', [GlobalConfigurationsController::class, 'updateLogosTiendas'] );

	#---------Web Content- Destacados
	Route::get('/dashboard/global-configurations/web-content/destacados', [GlobalConfigurationsController::class, 'webContentDestacados'] )->name('global-configurations.web_content.destacados');
	Route::post('/admin/destacados/update', [GlobalConfigurationsController::class, 'updateDestacados'] );

	#---------Web Content- Testimonios
	Route::get('/dashboard/global-configurations/web-content/testimonios', [GlobalConfigurationsController::class, 'webContentTestimonios'] )->name('global-configurations.web_content.testimonios');

	Route::get('/dashboard/global-configurations/web-content/testimonios/edit-image/{testimonio_id}', [GlobalConfigurationsController::class, 'webContentTestimoniosEditImage']);

	Route::post('/testimonios/delete-image', [GlobalConfigurationsController::class, 'deleteImageTestimonio'])->name('global.testimonio.delete.image');
	Route::post('/testimonios/upload-image', [GlobalConfigurationsController::class, 'uploadImageTestimonio'])->name('global.testimonio.upload.image');



	Route::get('/admin/testimonios/get', [GlobalConfigurationsController::class, 'getTestimonios'] );
	Route::post('/admin/testimonios/add', [GlobalConfigurationsController::class, 'storeTestimonio'] );
	Route::put('/admin/testimonios/edit', [GlobalConfigurationsController::class, 'updateTestimonio'] );
	Route::put('/admin/testimonios/activar', [GlobalConfigurationsController::class, 'activarTestimonio'] );
	Route::put('/admin/testimonios/desactivar', [GlobalConfigurationsController::class, 'desactivarTestimonio']);

	Route::put('/admin/testimonios/eliminar', [GlobalConfigurationsController::class, 'eliminarTestimonio'] );

	Route::post('/admin/testimonios/update-datos-seccion', [GlobalConfigurationsController::class, 'updateDatosSeccion'] );

	#---------Web Content- Seccion
	Route::get('/dashboard/global-configurations/web-content/crece', [GlobalConfigurationsController::class, 'webContentCrece'] )->name('global-configurations.web_content.section.crece');

	Route::get('/dashboard/global-configurations/web-content/como-comprar', [GlobalConfigurationsController::class, 'webContentComoComprar'] )->name('global-configurations.web_content.section.como-comprar');

	Route::post('/web-sections/update/crece',[GlobalConfigurationsController::class, 'updateWebSectionCrece']);
	Route::post('/web-sections/update/como-comprar',[GlobalConfigurationsController::class, 'updateWebSectionComoComprar']);

	#---------Web Content-Carousel
	Route::get('/dashboard/global-configurations/web-content/carousel', [GlobalConfigurationsController::class, 'webContentCarousel'] )->name('global-configurations.web_content.carousel');



	Route::get('/dashboard/global-configurations/web-content/carousel/add', [GlobalConfigurationsController::class, 'webContentCarouselAdd'] )->name('global-configurations.web_content.carousel.add');

	Route::get('/dashboard/global-configurations/web-content/carousel/edit/{img_id}', [GlobalConfigurationsController::class, 'webContentCarouselEdit'] )->name('global-configurations.web_content.carousel.edit');

	Route::get('/dashboard/global-configurations/web-content/carousel/remove/{img_id}', [GlobalConfigurationsController::class, 'webContentCarouselRemove'] )->name('global-configurations.web_content.carousel.remove');

	Route::post('/global/web/carousel/store',[GlobalConfigurationsController::class, 'webContentCarouselStore'])->name('global.web.carousel.store');
	Route::post('/global/web/carousel/update',[GlobalConfigurationsController::class, 'webContentCarouselUpdate'])->name('global.web.carousel.update');
	Route::post('/global/web/carousel/delete',[GlobalConfigurationsController::class, 'webContentCarouselDelete'])->name('global.web.carousel.delete');
	Route::post('/global/web/carousel/update-order',[GlobalConfigurationsController::class, 'webContentCarouselUpdateOrder'])->name('global.web.carousel.update-order');

	Route::post('/global/web/carousel/update-datos',[GlobalConfigurationsController::class, 'webContentCarouselUpdateDatos']);

	#----------------------------------------------------------------------------------------------------------
	#lINKS PURCHASE ORDERS
	Route::get('/dashboard/purchase-orders', [PurchaseOrdersController::class, 'index'] )->name('purchase-orders.index');
	Route::get('/dashboard/purchase-orders/create', [PurchaseOrdersController::class, 'create'] )->name('purchase-orders.create');
	Route::get('/dashboard/purchase-orders/{purchase_order_id}/show', [PurchaseOrdersController::class, 'show'] )->name('purchase-orders.show');
	Route::get('/dashboard/purchase-orders/{purchase_order_id}/edit-status', [PurchaseOrdersController::class, 'editStatus'] )->name('purchase-orders.edit.status');
	Route::get('/dashboard/purchase-orders/{purchase_order_id}/edit-fecha-entrega-real', [PurchaseOrdersController::class, 'editFechaReal'] )->name('purchase-orders.edit.fecha-entrega-real');

	Route::get('/dashboard/purchase-orders/{purchase_order_id}/edit', [PurchaseOrdersController::class, 'edit'] )->name('purchase-orders.edit');

	Route::post('/purchase-orders/store',[PurchaseOrdersController::class, 'store'])->name('purchase-orders.store');


	Route::post('/purchase-orders/update-fecha-entrega-real',[PurchaseOrdersController::class, 'updateFechaEntregaReal'])->name('purchase-orders.update-fecha-entrega-real');

	Route::get('/admin/purchase-orders/{purchase_order_id}', [PurchaseOrdersController::class, 'show']);

	Route::get('/dashboard/purchase-orders/{purchase_order_id}/surtir', [PurchaseOrdersController::class, 'surtir'] )->name('purchase-orders.surtir');

	#-->OJO Route::post('/purchase-orders/update-status',[PurchaseOrdersController::class, 'updateStatus'])->name('purchase-orders.update-status');
	Route::put('/purchase-orders/update-status', [PurchaseOrdersController::class, 'updateStatus']);


	Route::post('/admin/purchase-order-detail/store/inventory', [PurchaseOrdersController::class, 'storeInventory']);



	#----------------------------------------------------------------------------------------------------------
	#lINKS PURCHASE ORDERS DETAIL API
	Route::get('/admin/purchase-order-detail/get-shops', [PurchaseOrderDetailController::class, 'getShops']);
	Route::get('/admin/purchase-order-detail/get-categories/{shop_id}', [PurchaseOrderDetailController::class, 'getCategories']);
	Route::get('/admin/purchase-order-detail/get-products/{_id}', [PurchaseOrderDetailController::class, 'getProducts']);

	Route::get('/admin/purchase-order-detail/info/{po_id}', [PurchaseOrderDetailController::class, 'infoPO']);

	Route::get('/admin/purchase-order-detail/{po_id}', [PurchaseOrderDetailController::class, 'index']);
	Route::get('/admin/purchase-order-detail/inventories/{po_id}', [PurchaseOrderDetailController::class, 'getProductsAndInventories']);

	//Route::post('/admin/purchase-order-detail/agregar', [PurchaseOrderDetailController::class, 'store']);
	Route::post('/admin/purchase-order-detail/store', [PurchaseOrderDetailController::class, 'store']);

	Route::put('/admin/purchase-order-detail/update-info-po', [PurchaseOrderDetailController::class, 'updateInfoPO']);

	Route::put('/admin/purchase-order-detail/update-qty', [PurchaseOrderDetailController::class, 'updateQty']);
	Route::put('/admin/purchase-order-detail/update-cost', [PurchaseOrderDetailController::class, 'updateCost']);

	Route::post('/admin/purchase-order-detail/delete-product-po', [PurchaseOrderDetailController::class, 'deleteProductPo']);

	Route::put('/admin/purchase-order-detail/actualizar', [PurchaseOrderDetailController::class, 'update']);

	Route::get('/admin/purchase-order-detail/warehouses/get', [WarehouseController::class, 'index']);

	//-------------------------------------------------------------------------------------------
	// ROUTES CEDIS
	//-------------------------------------------------------------------------------------------
	
	Route::get('/admin/cedis', [CedisController::class, 'index'])->name('cedis');
	Route::get('/admin/cedis/warehouse', [WarehouseController::class, 'index'])->name('cedis.warehouse');
	Route::get('/admin/cedis/warehouse/create', [WarehouseController::class, 'create'])->name('cedis.warehouse.create');

	Route::get('/admin/cedis/operation', [CedisOperationController::class, 'index'])->name('cedis.operation');

		//ROUTES AXIOS
	Route::get('/cedis/operation/get-oc/{oc_id}', [CedisOperationController::class, 'getOC']);

	Route::get('/admin/cedis/operation/recepcion', [CedisOperationController::class, 'recepcionIndex'])->name('cedis.operation.recepcion');
	//-------------------------------------------------------------------------------------------

	Route::post('warehouse/store', [WarehouseController::class, 'store'])->name('warehouse.store');

	Route::get('/warehouse/get/{warehouse_id}', [WarehouseController::class, 'getWarehouse']);

	Route::get('/admin/cedis/warehouse/image/{warehouse_id}', [WarehouseController::class, 'imageWarehouse']);

	Route::post('/warehouse/image/delete', [WarehouseController::class, 'deleteImage'])->name('warehouse.delete.image');
	Route::post('/warehouse/image/upload', [WarehouseController::class, 'uploadImage'])->name('warehouse.upload.image');

	Route::put('/warehouse/activar', [WarehouseController::class, 'updateActivar']);
	Route::put('/warehouse/desactivar', [WarehouseController::class, 'updateDesactivar']);



	//Route::put('/admin/purchase-order-detail/update/inventory', [PurchaseOrderDetailController::class, 'update']);

	//-------------------------------------------------------------------------------------------
	// ROUTES CEDIS
	//-------------------------------------------------------------------------------------------
	Route::get('/admin/metricas', [MetricasController::class, 'index'])->name('metricas');

	Route::get('/admin/metricas/visitas/web', [MetricasController::class, 'visitasWeb'])->name('metricas.visitas.web');
	Route::get('/admin/metricas/visitas/web/range', [MetricasController::class, 'visitasWebRange'])->name('metricas.visitas.web.range');
	Route::get('/admin/metricas/visitas/web/mes', [MetricasController::class, 'visitasWebMes'])->name('metricas.visitas.web.mes');

	Route::get('/admin/metricas/visitas/product', [MetricasController::class, 'visitasProducts'])->name('metricas.visitas.products');
	Route::get('/admin/metricas/visitas/category', [MetricasController::class, 'visitasCategories'])->name('metricas.visitas.categories');
	Route::get('/admin/metricas/visitas/charts', [MetricasController::class, 'charts'])->name('metricas.charts');

	Route::get('/get/visitas-web', [MetricasController::class, 'getVisitasWeb']);
	Route::get('/get/visitas-web-range', [MetricasController::class, 'getVisitasWebRange']);
	Route::get('/get/visitas-web-mes', [MetricasController::class, 'getVisitasWebMes']);
	Route::get('/get/visitas-productos', [MetricasController::class, 'getVisitasProductos']);
	Route::get('/get/visitas-categorias', [MetricasController::class, 'getVisitasCategorias']);


	Route::get('/products-destacados/get', [GlobalConfigurationsController::class, 'getProductsDestacados']);

	Route::put('/products-destacados/update-destacar', [GlobalConfigurationsController::class, 'updateDestacarProductoGral']);
	Route::put('/products-destacados/update-no-destacar', [GlobalConfigurationsController::class, 'updateNoDestacarProductoGral']);
	Route::put('/products-destacados/update-order', [GlobalConfigurationsController::class, 'updateDestacadosOrder']);

	#ADMIN USUARIOS
	Route::get('/admin/users', [UsersController::class, 'index'])->name('users.index');
	Route::get('/admin/users/get', [UsersController::class, 'getUsers']);

	Route::post('/admin/users/store', [UsersController::class, 'storeUser']);

	Route::put('/admin/users/update-info', [UsersController::class, 'updateUserInfo']);
	Route::put('/admin/users/update-password', [UsersController::class, 'updateUserPassword']);
	Route::put('/admin/users/activar', [UsersController::class, 'updateUserActivar']);
	Route::put('/admin/users/desactivar', [UsersController::class, 'updateUserDesactivar']);
	Route::put('/admin/users/eliminar', [UsersController::class, 'deleteUser']);

	Route::get('/admin/users/register', [UsersController::class, 'register'])->name('users.register');


	#------------------------------------------------------------------------------------
	# ADMIN MESSAGES CUSTOMER
	Route::get('/admin/messages/get-users', [MessageController::class, 'getUsersMessages']);

	Route::get('/admin/messages/get-messages/{user_id}', [MessageController::class, 'getMessagesCustomer']);




});#./Route::group(['middleware' => 'auth']...