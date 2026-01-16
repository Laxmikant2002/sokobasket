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
        ],
        module: {
            rules: [
                {
                    test: /\.(png|jpe?g|gif|svg|webp)$/i,
                    use: [
                        {
                            loader: 'file-loader',
                            options: {
                                name: 'images/[name].[hash].[ext]',
                                publicPath: '/'
                            }
                        },
                        {
                            loader: 'image-webpack-loader',
                            options: {
                                mozjpeg: {
                                    progressive: true,
                                    quality: 75
                                },
                                optipng: {
                                    enabled: false,
                                },
                                pngquant: {
                                    quality: [0.65, 0.90],
                                    speed: 4
                                },
                                gifsicle: {
                                    interlaced: false,
                                },
                                webp: {
                                    quality: 75
                                }
                            }
                        }
                    ]
                }
            ]
        }
    })
    .postCss('resources/css/app.css', 'public/css', [require("tailwindcss")])
    .options({
        processCssUrls: false,
        postCss: [
            require('postcss-preset-env')({
                stage: 0,
                autoprefixer: { grid: true }
            })
        ]
    })
    .version()
    .sourceMaps(false);
