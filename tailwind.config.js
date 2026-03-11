/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./rebeka/views/**/*.php",
    "./rebeka/widgets/**/*.php",
    "./common/**/*.php",
  ],
  corePlugins: {
    preflight: false,
  },
  theme: {
    extend: {},
  },
  plugins: [require("daisyui")],
};
