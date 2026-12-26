{
  const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
  let preference;
  try {
    preference = localStorage.getItem('artan-theme');
  } catch {
    // The theme can still be changed for the current page.
  }

  function applyTheme() {
    const theme = preference === 'dark' || preference === 'light'
      ? preference
      : (systemTheme.matches ? 'dark' : 'light');
    document.documentElement.dataset.theme = theme;
    document.querySelector('meta[name="theme-color"]').content = theme === 'dark' ? '#171c23' : '#f8f6f1';
    window.dispatchEvent(new Event('artan-theme-change'));
  }

  applyTheme();
  systemTheme.addEventListener('change', applyTheme);
  window.addEventListener('artan-theme-set', ({ detail }) => {
    if (detail !== 'dark' && detail !== 'light') return;
    preference = detail;
    try {
      localStorage.setItem('artan-theme', detail);
    } catch {
      // The current page still uses the selected theme.
    }
    applyTheme();
  });
  window.addEventListener('storage', (event) => {
    if (event.key !== 'artan-theme' && event.key !== null) return;
    preference = event.newValue;
    applyTheme();
  });
}
