/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#5B9BDE',    // Soft Blue
          light: '#A9D5F5',      // Light Blue
          lighter: '#F3F8FE',    // Very Light Blue (background)
          dark: '#3B7BB5',       // Darker shade for hover
        },
        accent: '#75C8F0',       // Sky Blue
        surface: '#FFFFFF',      // White
        text: {
          primary: '#243B53',    // Dark Navy
          secondary: '#64748B',  // Slate Gray
          muted: '#94A3B8',      // Light Gray
        },
        success: '#10B981',
        warning: '#F59E0B',
        danger: '#EF4444',
        info: '#3B82F6',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        mono: ['JetBrains Mono', 'monospace'],
      },
      boxShadow: {
        'soft': '0 4px 6px -1px rgba(91, 155, 222, 0.1), 0 2px 4px -1px rgba(91, 155, 222, 0.06)',
        'medium': '0 10px 15px -3px rgba(91, 155, 222, 0.1), 0 4px 6px -2px rgba(91, 155, 222, 0.05)',
        'glass': '0 8px 32px rgba(91, 155, 222, 0.1)',
      },
      borderRadius: {
        'xl': '1rem',
        '2xl': '1.5rem',
      },
      animation: {
        'fade-in': 'fadeIn 0.3s ease-in-out',
        'slide-up': 'slideUp 0.3s ease-out',
        'slide-down': 'slideDown 0.3s ease-out',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(10px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
        slideDown: {
          '0%': { transform: 'translateY(-10px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
  ],
}