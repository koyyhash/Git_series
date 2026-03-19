(function() {
  // Get the toggle button (ensure your header/footer has a button with id="dark-toggle")
  const toggleButton = document.getElementById('dark-toggle');
  
  // Check for saved user preference, then system preference, default to light
  const getPreferredTheme = () => {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
      return savedTheme;
    }
    // Check system preference
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  };

  // Apply theme to <html> element (Tailwind uses the 'dark' class on html)
  const applyTheme = (theme) => {
    if (theme === 'dark') {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  };

  // Initial theme setup
  const currentTheme = getPreferredTheme();
  applyTheme(currentTheme);

  // Toggle theme when button is clicked
  if (toggleButton) {
    toggleButton.addEventListener('click', () => {
      const isDark = document.documentElement.classList.contains('dark');
      const newTheme = isDark ? 'light' : 'dark';
      applyTheme(newTheme);
      localStorage.setItem('theme', newTheme);
    });
  }

  // Optional: listen for system theme changes if no manual override
  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    const savedTheme = localStorage.getItem('theme');
    if (!savedTheme) {  // only follow system if user hasn't manually set a preference
      applyTheme(e.matches ? 'dark' : 'light');
    }
  });
})();