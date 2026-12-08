import { test, expect } from '@playwright/test';

test.describe('Smoke Test Fase Scaffold — CodeBugs Student Edition', () => {
    test('halaman beranda dan dashboard awal dapat diakses tanpa console error serta memuat Bootstrap 5', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') {
                consoleErrors.push(msg.text());
            }
        });
        page.on('pageerror', (err) => {
            consoleErrors.push(err.message);
        });

        // 1. Buka halaman beranda
        const response = await page.goto('/');
        expect(response?.status()).toBe(200);
        await expect(page.locator('h1')).toContainText('Fondasi Proyek Laravel Siap Digunakan');

        // 2. Pastikan CSS Bootstrap 5 benar-benar terterapkan (mis. warna tombol .btn-primary tidak transparan)
        const buttonBg = await page.locator('a.btn.btn-primary').evaluate((el) => getComputedStyle(el).backgroundColor);
        expect(buttonBg).not.toBe('rgba(0, 0, 0, 0)');

        // 3. Navigasi ke Dashboard Awal
        await page.click('a.btn.btn-primary');
        await expect(page).toHaveURL(/\/dashboard$/);
        await expect(page.locator('h1')).toContainText('Dashboard Awal');

        // 4. Pastikan tidak ada error pada console browser
        expect(consoleErrors).toEqual([]);
    });

    test('phpMyAdmin dapat diakses melalui Docker pada port 8080 dan menampilkan database codebugs_student', async ({ page }) => {
        const consoleErrors = [];
        page.on('console', (msg) => {
            if (msg.type() === 'error') {
                consoleErrors.push(msg.text());
            }
        });
        page.on('pageerror', (err) => {
            consoleErrors.push(err.message);
        });

        const pmaUrl = process.env.PMA_URL || 'http://127.0.0.1:8080';
        const response = await page.goto(`${pmaUrl}/index.php?route=/database/structure&db=codebugs_student`);
        expect(response?.status()).toBe(200);
        await expect(page).toHaveTitle(/codebugs_student \| phpMyAdmin/);
        await expect(page.locator('#page_content')).toContainText('migrations');
        await expect(page.locator('#page_content')).toContainText('users');
        expect(consoleErrors).toEqual([]);
    });
});
