/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./includes/**/*.php",
    "./yonetim/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        // Logodaki pembe (#EC008C). Metinde 700 ve üzeri kullanın (WCAG AA).
        berry: {
          50: '#fdf2f8', 100: '#fce7f3', 200: '#fbcfe8', 300: '#f9a8d4', 400: '#f45bb4',
          500: '#ec008c', 600: '#d1007c', 700: '#b0006a', 800: '#8a0053', 900: '#6b0041',
        },
      },
      fontFamily: {
        sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'system-ui', 'sans-serif'],
        serif: ['Lora', 'Georgia', 'serif'],
      },
    },
  },
  plugins: [require('@tailwindcss/typography')],
}
