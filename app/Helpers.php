<?php

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\ViewWeb;
use App\Models\ViewsProduct;
use App\Models\ViewsCategory;
use App\Models\Shop;
use App\Models\Category;
use App\Models\ProductQuestions;
use App\Models\CustomerNotification;
use App\Models\Message;
use App\Models\MessagesContact;
use App\Models\DollarPrice;
use App\Models\DollarPriceCurrent;
use App\Models\WebContentBannerLoop;
use App\Models\AbbasterInformation;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;

if (!function_exists('setActive')) {
    function setActive($route)
    {
        return request()->routeIs($route) ? 'active page-active' : '';
    }
}

if (!function_exists('contVisita')) {
    function contVisita()
    {
        $result = '';
        $ip = request()->ip();
        $day = Carbon::now();
        $day = $day->format('Y-m-d');
        $visitas = ViewWeb::where('ip', $ip)->where('day', $day)->get();
        if (!$visitas->count()) {
            $view = new ViewWeb;
            $view->ip = $ip;
            $view->day = $day;
            $view->views += 1;
            $view->save();
        }
    }
}

if (!function_exists('contVisitaProducto')) {
    function contVisitaProducto($product_id)
    {
        $result = '';
        $ip = request()->ip();
        $day = Carbon::now();
        $day = $day->format('Y-m-d');
        $visitas = ViewsProduct::where('ip', $ip)->where('day', $day)->where('product_id', $product_id)->get();
        if (!$visitas->count()) {
            $view = new ViewsProduct;
            $view->product_id = $product_id;
            $view->ip = $ip;
            $view->day = $day;
            $view->views += 1;
            $view->save();
        }
    }
}

if (!function_exists('contVisitaCategoria')) {
    function contVisitaCategoria($category_id)
    {
        $result = '';
        $ip = request()->ip();
        $day = Carbon::now();
        $day = $day->format('Y-m-d');
        $visitas = ViewsCategory::where('ip', $ip)->where('day', $day)->where('category_id', $category_id)->get();
        if (!$visitas->count()) {
            $view = new ViewsCategory;
            $view->category_id = $category_id;
            $view->ip = $ip;
            $view->day = $day;
            $view->views += 1;
            $view->save();
        }
    }
}

if (!function_exists('getNotificaciones')) {
    function getNotificaciones()
    {
        $notifications = ProductQuestions::where('status', 0)->get();
        $count = $notifications ? $notifications->count() : 0;
        return $count;
    }
}

if (!function_exists('getCustomersNotificaciones')) {
    function getCustomersNotificaciones()
    {
        $notifications = CustomerNotification::where('read', 0)->get();
        $count = $notifications ? $notifications->count() : 0;
        return $count;
    }
}

if (!function_exists('getNotificacionesMessagesCustomer')) {
    function getNotificacionesMessagesCustomer()
    {
        $notifications = Message::where('status', 0)->get();
        $count = $notifications ? $notifications->count() : 0;
        return $count;
    }
}

if (!function_exists('getNotificacionesMessagesFormContact')) {
    function getNotificacionesMessagesFormContact()
    {
        $notifications = MessagesContact::where('read', 0)->get();
        $count = $notifications ? $notifications->count() : 0;
        return $count;
    }
}

if (!function_exists('existeShoppingCart')) {
    function existeShoppingCart()
    {
        $cart = Cart::content();
        return $cart;
    }
}

if (!function_exists('getCategorias')) {
    function getCategorias()
    {
        $categories = Category::where('status', 0)->get();
        return $categories;
    }
}

if (!function_exists('getPriceDollar')) {
    function getPriceDollar($retail)
    {
        $dollar = DollarPrice::find(1);
        $price = $retail / $dollar->price;
        return number_format($price, 2);
    }
}

if (!function_exists('getTipoCambio')) {
    function getTipoCambio()
    {
        $dollar = DollarPrice::find(1);
        return $dollar->price;
    }
}

if (!function_exists('getTipoCambioActual')) {
    function getTipoCambioActual()
    {
        $dollar = DollarPriceCurrent::find(1);
        return $dollar->price;
    }
}

if (!function_exists('getPrice')) {
    function getPrice($retail)
    {
        $currency = (Session::has('currency')) ? Session::get('currency') : 'MXN';
        if ($currency == 'MXN') {
            return number_format($retail, 2);
        } else {
            $dollar = DollarPrice::find(1);
            $price = $retail / $dollar->price;
            return number_format($price, 2);
        }
    }
}

if (!function_exists('getShops')) {
    function getShops()
    {
        $shops = Shop::where('status', 0)->get();
        return $shops;
    }
}

if (!function_exists('getShop')) {
    function getShop($id)
    {
        $shop = Shop::find($id);
        return $shop;
    }
}

if (!function_exists('getAbbasterInformation')) {
    function getAbbasterInformation()
    {
        $abbaster_info = AbbasterInformation::find(1);
        return $abbaster_info;
    }
}

if (!function_exists('getBannerLoop')) {
    function getBannerLoop()
    {
        $section = WebContentBannerLoop::where('shop_id', 0)->first();
        return $section;
    }
}