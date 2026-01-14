module.exports = {
  prefix: 'tw-',
  content: [
    './resources/views/**/*.blade.php',  // Blade templates
    './public/**/*.html',                 // Jika ada HTML statis
    './public/**/*.js'                    // Jika ada JS langsung pakai class
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
