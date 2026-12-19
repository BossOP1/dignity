/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./*.php', './*/index.php', './includes/**/*.php', './includes/legal/*.html', './assets/js/**/*.js'],
  theme: {
    extend: {
      colors: {
        // Official palette from Dignity-BrandGuide.pdf
        brand: {
          950: '#1A0066', // deepest (derived) for footer / dark sections
          900: '#260099',
          800: '#4400D9',
          700: '#5A00EC', // in-between (derived)
          600: '#6F00FF', // vibrant violet: primary CTA
          500: '#9A40FF',
          300: '#CE88FF',
          200: '#DEA6FF', // in-between (derived)
          100: '#EDC5FF',
          50:  '#F7F0FF', // lightest tint (derived) for section backgrounds
        },
        mist: '#E2E4EF',
        ink:  '#1D1733',
      },
      fontFamily: {
        // Brand guide: Montserrat
        sans:    ['"Montserrat Variable"', 'Montserrat', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        display: ['"Montserrat Variable"', 'Montserrat', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        serif:   ['Georgia', 'Cambria', '"Times New Roman"', 'serif'],
      },
      boxShadow: {
        card: '0 1px 2px rgba(38,0,153,.04), 0 8px 24px -12px rgba(38,0,153,.12)',
        soft: '0 24px 60px -24px rgba(38,0,153,.28)',
        cta:  '0 10px 28px -8px rgba(111,0,255,.55)',
      },
    },
  },
  plugins: [],
};
