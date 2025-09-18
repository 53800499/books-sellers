/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue"
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          500: "#3D8591",
          600: "#33717B" // nuance plus sombre pour hover
        }
      }
    }
  },
  plugins: []
};
