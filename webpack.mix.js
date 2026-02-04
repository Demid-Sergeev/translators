const mix = require('laravel-mix');

mix.js('backend/views/js/app.js', 'js/app.js')
    .setPublicPath('backend/web')
    .vue();

mix.js('backend/views/js/test.js', 'js/test.js')
    .setPublicPath('backend/web');
