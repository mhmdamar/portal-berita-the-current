import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/portal.css',
                'resources/css/auth.css',
                'resources/css/dashboard.css',
                'resources/css/articles.css',
                'resources/css/profile.css',
                'resources/css/categories.css',
                'resources/css/moderation.css',
                'resources/js/app.js',
                'resources/css/newsroom/home.css',
                'resources/css/newsroom/home.css',
                'resources/css/newsroom/public.css',
                'resources/css/newsroom/article.css',
                'resources/css/newsroom/workspace.css',
                'resources/css/category-form.css',
                'resources/css/article-editor.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});