/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.{html,php,js}",
    "./admin/**/*.{html,php,js}",
    "./mobile/**/*.{html,php,js}",
    "./src/**/*.{html,php,js}",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Poppins', 'ui-sans-serif', 'system-ui'],
      },
      colors: {
        primary: '#2563eb',
        secondary: '#1e40af',
      },
      boxShadow: {
        soft: '0 4px 8px rgba(0,0,0,0.05)',
      },
    },
  },
  plugins: [],
};
