import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/js/charts/main.js",
                "resources/images/logo_pj.jpg",
                "resources/images/pj_icono-05.png",
            ],
            refresh: true,
        }),
    ],
});
