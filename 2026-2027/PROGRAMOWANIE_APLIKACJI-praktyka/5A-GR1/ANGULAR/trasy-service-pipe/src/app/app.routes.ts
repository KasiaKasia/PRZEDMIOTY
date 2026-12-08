import { Routes } from '@angular/router';

export const routes: Routes = [
    {
        path: '',
        redirectTo: 'home',
        pathMatch: 'full'
    },
    {
        path: 'home',
        loadComponent: () =>
            import('./home/home')
                .then(m => m.Home)
    },
    {
        path: 'kontakt',
        loadComponent: () =>
            import('./kontakt/kontakt')
                .then(m => m.Kontakt)
    },
    {
        path: '**',
        loadComponent: () =>
            import('./not-found/not-found')
                .then(m => m.NotFound)
    }
];