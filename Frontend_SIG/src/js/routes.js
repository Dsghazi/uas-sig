import HomePage from '../pages/home.f7';
import NotFoundPage from '../pages/404.f7';

export default [
  {
    path: '/',
    component: HomePage,
  },
  {
    path: '(.*)',
    component: NotFoundPage,
  },
];
