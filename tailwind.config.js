/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './admin/**/*.php',
    './inc/**/*.php',
    './inc/src/customizer/controls/components/**/*.{js,jsx,ts,tsx}',
    './assets/js/**/*.js'
  ],
  darkMode: ['class', '.saykoai-dark'],
  theme: {
    extend: {
      colors: {
        'saykoai-green': '#66c71c',
        'saykoai-dark-green': '#10c272',
        'saykoai-dark-gray': '#4d4e51',
        'saykoai-dark-gray-2': '#2e2f31',
        'saykoai-dark-gray-3': '#7e7f82',
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
  ],
}

