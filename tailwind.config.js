// tailwind.config.js
module.exports = {
  // Beritahu Tailwind untuk "mengintip" semua file PHP di folder components dan pages
  content: [
    "./components/**/*.php",
    "./pages/**/*.php"
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}