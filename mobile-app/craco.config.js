const path = require('path');
const webpack = require('webpack');
const { getLoader, loaderByName } = require('@craco/craco');

const pak = require('./package.json');

module.exports = {
    webpack: {
        configure: (webpackConfig, { env, paths }) => {
            // 1. Add Babel rule for react-native-vector-icons (and potentially other RN modules)
            const { isFound, match } = getLoader(
                webpackConfig,
                loaderByName('babel-loader')
            );

            if (isFound) {
                const include = Array.isArray(match.loader.include)
                    ? match.loader.include
                    : [match.loader.include];

                match.loader.include = include.concat(
                    path.resolve(__dirname, 'node_modules/react-native-vector-icons')
                );
            }

            // 2. Add fallback for modules (if any weird node polyfill issues, though CRA 5 handles some)
            // Actually, define __DEV__ global variable which RN libraries often expect
            webpackConfig.plugins.push(
                new webpack.DefinePlugin({
                    __DEV__: env === 'development',
                })
            );

            // 3. Alias react-native to react-native-web is handled by react-scripts mostly, 
            // but explicitly adding it ensures consistency if needed.
            // CRA with react-native-web template does this automatically.
            // But vector icons needs specific font setup. We handled that via CSS in index.html.

            return webpackConfig;
        },
        // Also need to allow importing from outside src if we had monorepo, 
        // but we moved everything to src, so this is fine.
    },
    babel: {
        presets: ['@babel/preset-react'],
        // Make sure we carry over existing presets if any
    },
};
