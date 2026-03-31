/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    400: '#5eead4',
                    500: '#14b8a6',
                    600: '#0d9488',
                },
            },
            boxShadow: {
                soft: '0 10px 30px rgba(15, 23, 42, 0.35)',
            },
        },
    },
    plugins: [],
};
