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
          500: '#F0441A',
          600: '#D9300C',
          accent: '#FF4316'
        }
      }
    }
  },
  plugins: []
}