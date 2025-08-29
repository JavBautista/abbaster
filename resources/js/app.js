/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import { createApp } from 'vue';
require('./bootstrap');

// Importar los componentes manualmente
import AdminCategories from './components/AdminCategories.vue';
import AdminCourses from './components/AdminCourses.vue';
import AdminCourseVideos from './components/AdminCourseVideos.vue';
import AdminMessagesCustomer from './components/AdminMessagesCustomer.vue';
import AdminMessagesFormContact from './components/AdminMessagesFormContact.vue';
import AdminProducts from './components/AdminProducts.vue';
import AdminProjects from './components/AdminProjects.vue';
import AdminPurchaseOrderProducts from './components/AdminPurchaseOrderProducts.vue';
import AdminPurchaseOrderProductsSurtir from './components/AdminPurchaseOrderProductsSurtir.vue';
import AdminSaleChat from './components/AdminSaleChat.vue';
import AdminServices from './components/AdminServices.vue';
import AdminTestimonios from './components/AdminTestimonios.vue';
import AdminUsers from './components/AdminUsers.vue';
import CedisOperationRecepcion from './components/CedisOperationRecepcion.vue';
import ConfirmPayment from './components/ConfirmPayment.vue';
import ContactForm from './components/ContactForm.vue';
import CustomerCourseVideos from './components/CustomerCourseVideos.vue';
import CustomerInformation from './components/CustomerInformation.vue';
import CustomerMessages from './components/CustomerMessages.vue';
import CustomerRegister from './components/CustomerRegister.vue';
import DestacadosAbbaster from './components/DestacadosAbbaster.vue';
import DirectorioClientes from './components/DirectorioClientes.vue';
import DirectorioClientesShop from './components/DirectorioClientesShop.vue';
import DollarPrice from './components/DollarPrice.vue';
import ExampleCharts from './components/ExampleCharts.vue';
import ExampleComponent from './components/ExampleComponent.vue';
import MetricasCharts from './components/MetricasCharts.vue';
import MetricasVisitasCategorias from './components/MetricasVisitasCategorias.vue';
import MetricasVisitasProductos from './components/MetricasVisitasProductos.vue'; // Migrado a Vue 3
import MetricasVisitasWeb from './components/MetricasVisitasWeb.vue'; // Migrado a Vue 3
// import MetricasVisitasWebMes from './components/MetricasVisitasWebMes.vue';
import MetricasVisitasWebRange from './components/MetricasVisitasWebRange.vue'; // Migrado a Vue 3
import Payment from './components/Payment.vue';
// import PaymentOLD from './components/PaymentOLD.vue'; // Deprecated
import ProductComentarios from './components/ProductComentarios.vue';
import QuestionsProducts from './components/QuestionsProducts.vue';
import SectionPriceCripto from './components/SectionPriceCripto.vue';
import ShoppingCart from './components/ShoppingCart.vue';
import TestVideoComponent from './components/TestVideoComponent.vue';
import Warehouse from './components/Warehouse.vue';
import Datepicker from 'vue3-datepicker';

// Create the Vue application
const app = createApp({});

// Register components (33 componentes activos de 39 totales)
app.component('admin-categories', AdminCategories);
app.component('admin-courses', AdminCourses);
app.component('admin-course-videos', AdminCourseVideos);
app.component('admin-messages-customer', AdminMessagesCustomer);
app.component('admin-messages-form-contact', AdminMessagesFormContact);
app.component('admin-products', AdminProducts);
app.component('admin-projects', AdminProjects);
app.component('admin-po-products', AdminPurchaseOrderProducts);
app.component('admin-po-products-surtir', AdminPurchaseOrderProductsSurtir);
app.component('admin-sale-chat', AdminSaleChat);
app.component('admin-services', AdminServices);
app.component('admin-testimonios', AdminTestimonios);
app.component('admin-users', AdminUsers);
app.component('operation-recepcion', CedisOperationRecepcion);
app.component('confirm-payment', ConfirmPayment);
app.component('contact-form', ContactForm);
app.component('customer-course-video', CustomerCourseVideos);
app.component('customer-information', CustomerInformation);
app.component('customer-messages', CustomerMessages);
app.component('customer-register', CustomerRegister);
app.component('destacados-abbaster', DestacadosAbbaster);
app.component('directorio-clientes', DirectorioClientes);
app.component('directorio-clientes-shop', DirectorioClientesShop);
app.component('dollar-price', DollarPrice);
app.component('example-charts', ExampleCharts);
app.component('example-component', ExampleComponent);
app.component('charts', MetricasCharts);
app.component('visitas-categorias', MetricasVisitasCategorias);
app.component('visitas-productos', MetricasVisitasProductos); // Migrado a Vue 3
app.component('visitas-web', MetricasVisitasWeb); // Migrado a Vue 3
// app.component('visitas-web-mes', MetricasVisitasWebMes);
app.component('visitas-web-range', MetricasVisitasWebRange); // Migrado a Vue 3
app.component('payment', Payment);
app.component('product-comentarios', ProductComentarios);
app.component('questions-products', QuestionsProducts);
app.component('section-price-cripto', SectionPriceCripto);
app.component('shopping-cart', ShoppingCart);
app.component('testvideo-component', TestVideoComponent);
app.component('warehouse-component', Warehouse);
app.component('Datepicker', Datepicker);

// Mount the app
app.mount('#app');

// jQuery initialization
import $ from 'jquery';
window.$ = window.jQuery = $;
import 'jquery-ui/ui/widgets/datepicker.js';

// Summernote initialization
import 'summernote';

$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
    $('.datepicker').datepicker({
        altFormat: "YYYY-MM-DD"
    });
    
    // Initialize Summernote editor
    $('#summernote').summernote({
        height: 300,
        focus: true,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });
});

// MercadoPago function
window.mercadoPago = function (cart_id, url_redirect, cart_title) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    var url = '/payment/mercadopago/preorder';
    axios.post(url, { cart_id: cart_id, cart_title: cart_title })
        .then(function (response) {
            var status = response.data.status;
            console.log(url_redirect);

            if (status == 200) {
                window.location = url_redirect;
            }
        })
        .catch(function (error) {
            console.error('Error MercadoPago:', error);
        });
}