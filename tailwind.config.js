/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.jsx',
    './resources/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        base:        '#F7EBE3',
        'base-deep': '#EDD9CE',
        'base-light':'#FBF4EF',
        accent1:     '#C9A99A',
        accent2:     '#A67C6E',
        accent3:     '#7A4F42',
        dark:        '#2E1A14',
      },
      fontFamily: {
        serif: ['Cormorant Garamond', 'Georgia', 'serif'],
        sans:  ['Jost', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
