/**
 * QA helper: loads a page, scrolls through it like a visitor, then reports
 * console errors and any [data-reveal] element that is still hidden.
 * Usage: node tools/qa-motion.mjs <url> [screenshot.png] [width] [reducedMotion 0|1]
 */
import puppeteer from 'puppeteer-core';

const [, , url, shot, width = '1440', reduced = '0'] = process.argv;
const browser = await puppeteer.launch({ executablePath: process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
const page = await browser.newPage();
const errors = [];
page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
page.on('pageerror', (e) => errors.push(e.message));
await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: reduced === '1' ? 'reduce' : 'no-preference' }]);
await page.setViewport({ width: +width, height: 900 });
await page.goto(url, { waitUntil: 'networkidle0' });
await new Promise((r) => setTimeout(r, 1200));
const height = await page.evaluate(() => document.documentElement.scrollHeight);
for (let y = 0; y < height; y += 400) {
    await page.evaluate((v) => window.scrollTo(0, v), y);
    await new Promise((r) => setTimeout(r, 120));
}
await new Promise((r) => setTimeout(r, 1500));
const hidden = await page.evaluate(() =>
    [...document.querySelectorAll('[data-reveal],[data-hero-item],[data-hero-title]')]
        .filter((el) => getComputedStyle(el).visibility === 'hidden' || +getComputedStyle(el).opacity < 0.05)
        .map((el) => `${el.tagName.toLowerCase()}[data-reveal=${el.dataset.reveal ?? 'hero'}] ${el.textContent.trim().slice(0, 40)}`),
);
const motion = await page.evaluate(() => ({ ready: !!window.__motionReady, cls: document.documentElement.className }));
if (shot) {
    await page.evaluate(() => window.scrollTo(0, 0));
    await new Promise((r) => setTimeout(r, 800));
    await page.screenshot({ path: shot });
}
console.log(JSON.stringify({ url, motion, errors, hiddenCount: hidden.length, hidden: hidden.slice(0, 10) }, null, 1));
await browser.close();
