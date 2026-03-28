module.exports = {
  content: [
    "./public/*.php",
    "./views/**/*.php",   // 🔥 ESTA LÍNEA ES LA CLAVE
    "./app/**/*.php",     // 🔥 opcional pero recomendado
    "./assets/js/**/*.js"
  ],
  theme: {
    extend: {
      fontFamily: {
        caslon: ['"Libre Caslon Text"', 'serif'],
      },
    },
  },
  plugins: [],
}