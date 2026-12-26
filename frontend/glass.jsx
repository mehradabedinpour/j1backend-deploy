import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import {
  Button, Glass, Input, Sidebar, SidebarContent, SidebarGroup,
  SidebarGroupContent, SidebarMenu, SidebarMenuButton, SidebarMenuItem, SidebarProvider, TabBar,
} from 'glisse';

function iconFrom(element) {
  const icon = element.querySelector('svg');
  if (!icon) return undefined;
  return <svg viewBox={icon.getAttribute('viewBox')} fill="none" stroke="currentColor"
    strokeWidth="1.55" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"
    dangerouslySetInnerHTML={{ __html: icon.innerHTML }} />;
}

for (const surface of document.querySelectorAll('[data-glass]')) {
  const layer = document.createElement('span');
  layer.className = 'glass-layer';
  layer.setAttribute('aria-hidden', 'true');
  surface.prepend(layer);
  const interactive = surface.hasAttribute('data-glass-action');
  const tint = surface.matches('.action-gold, .action-dark') ? 'var(--action-glass-tint)' : undefined;
  createRoot(layer).render(<Glass variant={surface.dataset.glass} interactive={interactive} tint={tint} />);
  surface.classList.add('glass-active');
}

for (const mount of document.querySelectorAll('[data-glisse-button]')) {
  const button = mount.querySelector('button');
  const child = button.querySelector('span');
  createRoot(mount).render(
    <Button size="lg" type={button.type} icon={iconFrom(button)} variant="glass"
      tint={mount.dataset.glisseButton === 'gold' ? 'var(--gold-dark)' : undefined}>
      {child.textContent}
    </Button>,
  );
}

for (const mount of document.querySelectorAll('[data-glisse-input]')) {
  const input = mount.querySelector('input');
  createRoot(mount).render(
    <Input size="lg" id={input.id} name={input.name} type={input.type}
      defaultValue={input.value} required={input.required}
      dir={input.getAttribute('dir') ?? undefined} min={input.min || undefined} max={input.max || undefined}
      minLength={input.minLength >= 0 ? input.minLength : undefined} maxLength={input.maxLength >= 0 ? input.maxLength : undefined}
      autoComplete={input.autocomplete || undefined} aria-describedby={input.getAttribute('aria-describedby') ?? undefined} />,
  );
}

function ThemeButton({ sun, moon }) {
  const root = document.documentElement;
  const [theme, setTheme] = useState(root.dataset.theme);
  const dark = theme === 'dark';

  useEffect(() => {
    function syncTheme() {
      setTheme(root.dataset.theme);
    }
    window.addEventListener('artan-theme-change', syncTheme);
    return () => window.removeEventListener('artan-theme-change', syncTheme);
  }, [root]);

  return <Button size="md" type="button" className="theme-toggle" aria-label="حالت شب" aria-pressed={dark}
    title={dark ? 'رفتن به حالت روز' : 'رفتن به حالت شب'} icon={dark ? sun : moon}
    onClick={() => {
      const next = dark ? 'light' : 'dark';
      window.dispatchEvent(new CustomEvent('artan-theme-set', { detail: next }));
    }} />;
}

const themeMount = document.querySelector('[data-theme-control]');
if (themeMount) {
  const sun = iconFrom(themeMount.querySelector('[data-sun]').content);
  const moon = iconFrom(themeMount.querySelector('[data-moon]').content);
  createRoot(themeMount).render(<ThemeButton sun={sun} moon={moon} />);
}

function SectionTabs({ items, initial, label }) {
  const [active, setActive] = useState(initial);
  useEffect(() => {
    if (!document.body.classList.contains('page-home')) return;
    function selectHash() {
      const section = window.location.hash.slice(1);
      setActive(items.some((item) => item.value === section) ? section : initial);
    }
    selectHash();
    window.addEventListener('hashchange', selectHash);
    return () => window.removeEventListener('hashchange', selectHash);
  }, [items, initial]);

  return <TabBar dir="ltr" aria-label={label} items={items} value={active} onValueChange={setActive} />;
}

for (const mount of document.querySelectorAll('[data-glisse-tabs]')) {
  const links = Array.from(mount.querySelectorAll('a'));
  const active = links.find((link) => link.hasAttribute('aria-current'));
  const items = links.map((link) => ({
    value: link.hash.slice(1),
    label: <bdi dir="rtl">{link.textContent}</bdi>,
    href: link.getAttribute('href'),
    icon: iconFrom(link),
  })).reverse(); // Glisse positions its lens from the left. The first Persian item belongs on the right.
  createRoot(mount).render(<SectionTabs items={items} initial={active?.hash.slice(1) ?? null} label={mount.dataset.label} />);
}

const sidebar = document.querySelector('[data-glisse-sidebar]');
if (sidebar) {
  const links = Array.from(sidebar.querySelectorAll('a'), (link) => ({
    href: link.href, icon: iconFrom(link), label: link.textContent,
    current: link.getAttribute('aria-current') === 'page',
  }));
  const mount = document.createElement('nav');
  mount.className = 'desktop-admin-nav';
  mount.setAttribute('aria-label', sidebar.getAttribute('aria-label'));
  sidebar.after(mount);
  createRoot(mount).render(
    <SidebarProvider shortcut={false} breakpoint={0}>
      <Sidebar collapsible="none">
        <SidebarContent>
          <SidebarGroup>
            <SidebarGroupContent>
              <SidebarMenu>
                {links.map(({ href, label, icon, current }) => (
                  <SidebarMenuItem key={href}>
                    <SidebarMenuButton isActive={current} render={<a href={href} aria-current={current ? 'page' : undefined} />}>
                      {icon}<span>{label}</span>
                    </SidebarMenuButton>
                  </SidebarMenuItem>
                ))}
              </SidebarMenu>
            </SidebarGroupContent>
          </SidebarGroup>
        </SidebarContent>
      </Sidebar>
    </SidebarProvider>,
  );
  sidebar.classList.add('has-desktop-nav');
}

const menu = document.querySelector('.mobile-nav');
if (menu) {
  menu.addEventListener('click', (event) => {
    if (event.target.closest('a')) menu.open = false;
  });
  menu.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.open) {
      menu.open = false;
      menu.querySelector('summary').focus();
    }
  });
  document.addEventListener('click', (event) => {
    if (menu.open && !menu.contains(event.target)) menu.open = false;
  });
}
