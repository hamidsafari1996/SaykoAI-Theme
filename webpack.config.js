/**
 * Webpack configuration for SaykoAI Theme
 */

const fs = require('fs');
const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const { CleanWebpackPlugin } = require('clean-webpack-plugin');
const TerserPlugin = require('terser-webpack-plugin');

const sassLoaderOptions = {
    api: 'modern',
    sassOptions: {
        loadPaths: [path.resolve(__dirname, 'assets/scss')],
    },
};

// JS Directory path
const BUILD_DIR = path.resolve(__dirname, 'inc/build');

const entry = {
    'main': './assets/js/main.js',
    'slider-control': './assets/js/slider-control.js',
    'navigation': './assets/js/navigation.js',
    'customizer-controls': './inc/src/customizer/controls/index.js',
    'customizer-preview': './inc/src/customizer/preview/preview.js',
    'customizer-settings': './inc/src/customizer/settings/settings.js',
    'customizer-styles': './assets/scss/customizer-styles.scss',
    'customizer-front': './assets/css/customizer-front.scss',
    'editor-template-settings': './inc/src/editor/template-settings-sidebar.js',
    'editor-template-settings-styles': './assets/scss/editor-template-settings.scss',
};

const output = {
    path: BUILD_DIR,
    filename: 'js/[name].js',
};

/**
 * MiniCssExtractPlugin emits empty JS files for CSS-only entries. Delete them.
 */
class SaykoAIRemoveCssEntryJsPlugin {
    apply(compiler) {
        compiler.hooks.afterEmit.tap('SaykoAIRemoveCssEntryJsPlugin', () => {
            const stubs = [
                'customizer-front.js',
                'customizer-styles.js',
                'editor-template-settings-styles.js',
            ];
            stubs.forEach((name) => {
                const filePath = path.join(BUILD_DIR, 'js', name);
                if (fs.existsSync(filePath)) {
                    fs.unlinkSync(filePath);
                }
            });
        });
    }
}

const plugins = [
    new CleanWebpackPlugin({
        cleanStaleWebpackAssets: false
    }),
    new MiniCssExtractPlugin({
        filename: 'css/[name].css',
    }),
    new SaykoAIRemoveCssEntryJsPlugin(),
];

const rules = [
    {
        test: /\.(js|jsx)$/,
        exclude: /node_modules/,
        use: {
            loader: 'babel-loader',
            options: {
                presets: [
                    '@babel/preset-env',
                    ['@babel/preset-react', { 'runtime': 'automatic' }]
                ]
            }
        }
    },
    {
        test: /\.css$/,
        use: [
            MiniCssExtractPlugin.loader,
            'css-loader',
            'postcss-loader',
        ]
    },
    {
        test: /index\.jsx$/,
        type: 'javascript/auto',
    },
    {
        test: /\.scss$/,
        use: [
            MiniCssExtractPlugin.loader,
            'css-loader',
            'postcss-loader',
            {
                loader: 'sass-loader',
                options: sassLoaderOptions,
            },
        ]
    },
    {
        test: /\.(png|jpg|svg|jpeg|gif|ico)$/,
        type: 'asset/resource',
        generator: {
            filename: 'images/[name][ext]',
        }
    },
    {
        test: /\.(ttf|otf|eot|svg|woff(2)?)(\?[a-z0-9]+)?$/,
        exclude: /images/,
        type: 'asset/resource',
        generator: {
            filename: 'fonts/[name][ext]',
        }
    }
];

module.exports = (env, argv) => {
    const isDevelopment = argv.mode === 'development';
    
    // Handle scss-only flag
    if (env && env['scss-only']) {
        return {
            entry: {
                'customizer-styles': './assets/scss/customizer-styles.scss',
                'customizer-front': './assets/css/customizer-front.scss',
            },
            output: output,
            devtool: isDevelopment ? 'source-map' : false,
            module: {
                rules: rules,
            },
            optimization: {
                minimize: false,
            },
            plugins: [
                new MiniCssExtractPlugin({
                    filename: 'css/[name].css',
                }),
                new SaykoAIRemoveCssEntryJsPlugin(),
            ],
        };
    }

    return {
        entry: entry,
        output: output,
        devtool: isDevelopment ? 'source-map' : false,
        module: {
            rules: rules,
        },
        optimization: {
            minimizer: [
                new TerserPlugin({
                    extractComments: false,
                }),
            ],
        },
        plugins: plugins,
        stats: {
            children: true,
        },
        // Third-party and WordPress scripts must not be combined; they are externalized
        // so they are enqueued individually (wp_enqueue_script with proper dependencies).
        externals: {
            'react': 'wp.element',
            'react-dom': 'wp.element',
            'react/jsx-runtime': 'ReactJSXRuntime',
            '@wordpress/element': 'wp.element',
            '@wordpress/components': 'wp.components',
            '@wordpress/api-fetch': 'wp.apiFetch',
            '@wordpress/i18n': 'wp.i18n',
            '@wordpress/plugins': 'wp.plugins',
            '@wordpress/edit-post': 'wp.editPost',
            '@wordpress/editor': 'wp.editor',
            '@wordpress/data': 'wp.data',
            '@wordpress/dom-ready': 'wp.domReady',
        },
    };
}; 