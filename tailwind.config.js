/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      // Couleurs du moodboard Blues
      colors: {
        // Bleus du moodboard
        'blues': {
          'bright': '#016ad2',
          'royal': '#2a1aa6',
          'indigo': '#412f95',
          'dark': '#22004b',
          'steel': '#4060b4',
          'deep-indigo': '#2818a3',
          'lavender': '#626ab9',
          'soft': '#8192d0',
          'pale': '#b2c0e0',
          'whitish': '#e1e7f0',
          'grayish': '#3f4a8b',
        },
        // Accents orange/jaune
        'accent': {
          'yellow': '#e2c000',
          'orange-burnt': '#e9930c',
          'orange': '#f96600',
          'orange-light': '#ff8c5a',
          'orange-bright': '#ffab85',
        },
        // Neutres
        'neutral': {
          'cream': '#f3fcfc',
          'light': '#e7e8e0',
          'very-light': '#ffeede',
          'light-gray': '#e2e2e2',
        },
        // Thème sombre
        'dark': {
          'bg': '#030712',
          'surface': '#0a1628',
          'elevated': '#0f2744',
          'border': '#1e3a5f',
        },
      },
      // Polices du moodboard
      fontFamily: {
        'display': ['Oswald', 'sans-serif'],
        'serif': ['Old Standard TT', 'serif'],
        'elegant': ['Playfair Display', 'serif'],
        'condensed': ['Archivo Narrow', 'sans-serif'],
        'classic': ['Libre Baskerville', 'serif'],
        'roboto-condensed': ['Roboto Condensed', 'sans-serif'],
        'crimson': ['Crimson Pro', 'serif'],
        'body': ['Crimson Pro', 'Old Standard TT', 'Georgia', 'serif'],
      },
      // Espacements personnalisés
      spacing: {
        'xs': '0.25rem',
        'sm': '0.5rem',
        'md': '1rem',
        'lg': '1.5rem',
        'xl': '2rem',
        '2xl': '3rem',
        '3xl': '4rem',
      },
      // Rayons de bordure
      borderRadius: {
        'sm': '6px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
      },
      // Ombres personnalisées
      boxShadow: {
        'glow': '0 0 40px rgba(249, 102, 0, 0.15)',
        'soft': '0 8px 32px rgba(0, 0, 0, 0.3)',
        'card': '0 4px 24px rgba(0, 0, 0, 0.2)',
        'blues-glow': '0 0 30px rgba(1, 106, 210, 0.3)',
        'orange-glow': '0 0 30px rgba(249, 102, 0, 0.4)',
      },
      // Transitions personnalisées
      transitionTimingFunction: {
        'bounce': 'cubic-bezier(0.68, -0.55, 0.265, 1.55)',
      },
      // Animations personnalisées
      animation: {
        'bg-pulse': 'bgPulse 25s ease-in-out infinite',
        'shimmer': 'shimmer 3s ease-in-out infinite',
        'float': 'float 6s ease-in-out infinite',
        'slide-up': 'slideUp 0.6s ease-out',
        'fade-in': 'fadeIn 0.8s ease-out',
      },
      keyframes: {
        bgPulse: {
          '0%, 100%': { opacity: '1' },
          '50%': { opacity: '0.7' },
        },
        shimmer: {
          '0%, 100%': { backgroundPosition: '0% 50%' },
          '50%': { backgroundPosition: '100% 50%' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0) rotate(0deg)' },
          '50%': { transform: 'translateY(-20px) rotate(5deg)' },
        },
        slideUp: {
          'from': { opacity: '0', transform: 'translateY(30px)' },
          'to': { opacity: '1', transform: 'translateY(0)' },
        },
        fadeIn: {
          'from': { opacity: '0', transform: 'scale(0.98)' },
          'to': { opacity: '1', transform: 'scale(1)' },
        },
      },
    },
  },
  plugins: [],
}
