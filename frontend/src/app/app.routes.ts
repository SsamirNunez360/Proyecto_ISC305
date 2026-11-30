import { Routes } from '@angular/router';
import { authGuard } from './core/guards/auth.guard';

export const routes: Routes = [
  {
    path: '',
    loadComponent: () =>
      import('./features/home/home').then((m) => m.Home),
  },
  {
    path: 'login',
    loadComponent: () =>
      import('./features/login/login').then((m) => m.Login),
  },
  // Rutas protegidas (se irán agregando)
  // {
  //   path: 'admin',
  //   canActivate: [authGuard],
  //   loadComponent: () => import('./features/admin/admin').then((m) => m.Admin),
  // },
  {
    path: '**',
    redirectTo: '',
  },
];
