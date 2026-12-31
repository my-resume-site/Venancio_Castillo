module.exports = {
  content: [
    './source/**/*.blade.php',
    './source/**/*.html',
    './source/**/*.md',
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        brand: {
          500: '#F0461A',
          600: '#D9360B'
        }
      }
    }
  },
  plugins: []
}