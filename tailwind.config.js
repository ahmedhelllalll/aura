/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                'display': ['"Playfair Display"', 'serif'],
                'sans': ['"Inter"', 'sans-serif'],
            },
            colors: {
                aura: {
                    gold: '#C5A059',
                    goldLight: '#D4B87C',
                    dark: '#0F0F0F',
                    soft: '#FBFBFB',
                    onyx: '#1A1A1A',
                    gray: '#E5E5E5'
                }
            },
            boxShadow: {
                'luxury': '0 20px 40px -15px rgba(0,0,0,0.05)',
                'luxury-hover': '0 30px 60px -15px rgba(0,0,0,0.1)',
            }
        },
    },
    plugins: [],
}