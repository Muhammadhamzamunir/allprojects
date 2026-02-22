import { useEffect } from 'react';
import Navbar from '../components/layout/navbar';
import Footer from '../components/layout/footer';
import { Outlet, useLocation } from 'react-router-dom';

export default function Layout() {
  const location = useLocation();
  const currentPathname = location.pathname;

  useEffect(() => {
    requestAnimationFrame(() => {
      window.scrollTo({
        top: 0,
        left: 0,
        behavior: 'instant',
      });

      setTimeout(() => {
        window.dispatchEvent(new Event('resize'));
      }, 10);
    });
  }, [location.pathname]);
  const matchRoute = (pathname, routes) =>
    routes.some(route => {
      if (typeof route === 'string') return route === pathname;
      if (route instanceof RegExp) return route.test(pathname);
      return false;
    });

  const pagesWithDarkFooter = [
    '/login',
    '/signup',
    '/registeration-verification',
    '/about-us',
    '/pamperpro-banter',
    '/forgot-password',
    '/forgot-password/verify',
    '/forgot-password/reset',
    '/forgot-password/success',
    '/privacy-policy',
    '/faqs',
    '/upload-front',
    '/upload-back',
    '/waiting-approval',
    /^\/verify-otp(\/.*)?$/,
  ];

  const pagesWithoutTransparentNavbar = [
    '/login',
    '/signup',
    '/forgot-password',
    '/forgot-password/verify',
    '/reset-password',
    '/forgot-password/success',
    '/registeration-verification',
    '/upload-front',
    '/upload-back',
    '/waiting-approval',
    /^\/verify-otp(\/.*)?$/,
  ];

  const pagesWithDarkNavbar = ['/faqs', '/privacy-policy'];
  const isDarkFooter = matchRoute(currentPathname, pagesWithDarkFooter);
  const isWithoutTransparentNavbar = matchRoute(currentPathname, pagesWithoutTransparentNavbar);
  const isDarkNavbar = matchRoute(currentPathname, pagesWithDarkNavbar);
  return (
    <div className="min-h-screen bg-white text-gray-900 transition-colors">
      <header>
        <Navbar
          theme={isWithoutTransparentNavbar ? 'light' : isDarkNavbar ? 'dark' : 'transparent'}
        />
      </header>

      <main className="flex-1">
        <div className="max-w-full mx-auto">
          <Outlet />
        </div>
      </main>

      <footer>
        <Footer theme={isDarkFooter ? 'dark' : 'light'} />
      </footer>
    </div>
  );
}
