// vue/eslint.config.js
import js from "@eslint/js";
import globals from "globals";
import pluginVue from "eslint-plugin-vue";
import pluginUnused from "eslint-plugin-unused-imports";
import { defineConfig } from "eslint/config";

export default defineConfig([
    // 1) Base JS
    {
        files: ["**/*.{js,mjs,cjs,vue}"],
        plugins: { js },
        extends: ["js/recommended"],
    },

    // 2) Browser globals
    {
        files: ["**/*.{js,mjs,cjs,vue}"],
        languageOptions: { globals: globals.browser },
    },

    // 3) Vue essentials
    pluginVue.configs["flat/essential"],

    // 4) Unused-imports plugin rules (you must specify the rules yourself)
    {
        files: ["**/*.{js,mjs,cjs,vue}"],
        plugins: {
            // the key here is the rule‐prefix:
            "unused-imports": pluginUnused
        },
        rules: {
            // auto-remove dead imports:
            "unused-imports/no-unused-imports": "error",
            // warn on unused vars, but allow _unused ones:
            "unused-imports/no-unused-vars": [
                "warn",
                {
                    vars: "all",
                    varsIgnorePattern: "^_",
                    args: "after-used",
                    argsIgnorePattern: "^_"
                }
            ]
        }
    }
]);
