/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        'playfair': ['Playfair Display', 'serif'],
        'raleway': ['Raleway', 'sans-serif'],
      },
      colors: {
        'vintage': {
          'bg': '#F8F5F2',
          'border': '#D3C5B7',
          'accent': '#5D5249',
          'table-header': '#F0EBE5',
          'table-row': '#F9F7F5',
        }
      }
    },
  },
  plugins: [],
}
