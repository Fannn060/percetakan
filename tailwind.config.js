import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Your original palette
                primary: "#1A3D63",
                secondary: "#4A7FA7",
                accent: "#B3CFE5",
                dark: "#0A1931",
                light: "#F6FAFD",

                // Modern dark theme
                "dark-bg": "#0A0F1C",
                "dark-card": "#111827",
                "dark-hover": "#1F2937",
                "border-dark": "#1F2937",
            },
            backgroundImage: {
                "gradient-radial": "radial-gradient(var(--tw-gradient-stops))",
                "hero-gradient":
                    "linear-gradient(180deg, rgba(10,15,28,0) 0%, #0A0F1C 100%)",
            },
        },
    },

    plugins: [forms],
};
