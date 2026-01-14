const mix = require('laravel-mix');

/*

 |--------------------------------------------------------------------------

 | Mix Asset Management

 |--------------------------------------------------------------------------

 |

 | Mix provides a clean, fluent API for defining some Webpack build steps

 | for your Laravel applications. By default, we are compiling the CSS

 | file for the application as well as bundling up all the JS files.

 |

 */



mix.js('resources/js/app.js', 'public/js')
    .vue({
        version: 3,
        options: {
            compilerOptions: {
                isCustomElement: tag => tag.startsWith('swiper-')
            }
        }
    })
    .webpackConfig({
        plugins: [
            new (require('webpack').DefinePlugin)({
                __VUE_OPTIONS_API__: true,
                __VUE_PROD_DEVTOOLS__: false,
                __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: false
            })
        ]
    })
    .postCss('resources/css/app.css', 'public/css', [require("tailwindcss")])

