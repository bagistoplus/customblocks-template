import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        tailwindcss(),
        laravel({
            input: ["resources/assets/css/index.css"],
            refresh: ["resources/views/**/*.blade.php", "src/Blocks/**/*.php"],
            publicDirectory: "../../../public",
            buildDirectory: "vendor/customblocks",
            hotFile: "../../../public/vendor/customblocks/customblocks.hot",
        }),
    ],
});
