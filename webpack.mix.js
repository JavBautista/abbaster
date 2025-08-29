const mix = require('laravel-mix');
const webpack = require('webpack');

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    // CoreUI styles and scripts como el proyecto original
    .styles([
        'resources/coreui/css/font-awesome.min.css',
        'resources/coreui/css/simple-line-icons.min.css',
        'resources/coreui/css/style.css'
    ],'public/css/coreui.css')
    .scripts([
        'resources/coreui/js/pace.min.js',
        'resources/coreui/js/Chart.min.js',
        'resources/coreui/js/template.js',
        'resources/coreui/js/sweetalert2.all.js'
    ],'public/js/coreui.js')
    .scripts([
        'resources/coreui/js/sweetalert2.all.js'
    ],'public/js/sweetalert2.js')
    .vue()
    .version();

mix.webpackConfig({
    plugins: [
        new webpack.DefinePlugin({
            __VUE_OPTIONS_API__: true,
            __VUE_PROD_DEVTOOLS__: false
        })
    ]
});