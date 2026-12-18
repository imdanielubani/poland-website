/**
 * Prints a local HTML file to PDF with the system's Chrome/Edge (headless).
 * Set CHROME_PATH to override browser discovery.
 */
import puppeteer from 'puppeteer-core';
import { existsSync } from 'node:fs';
import { pathToFileURL } from 'node:url';

const CANDIDATES = [
    process.env.CHROME_PATH,
    'C:/Program Files/Google/Chrome/Application/chrome.exe',
    'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
    '/usr/bin/google-chrome',
    '/usr/bin/chromium',
    '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
].filter(Boolean);

export async function htmlToPdf(htmlFile, pdfFile, { landscape = false } = {}) {
    const executablePath = CANDIDATES.find((p) => existsSync(p));
    if (!executablePath) throw new Error('No Chrome/Edge found. Set CHROME_PATH.');
    const browser = await puppeteer.launch({ executablePath, headless: true, args: ['--no-sandbox'] });
    try {
        const page = await browser.newPage();
        await page.goto(pathToFileURL(htmlFile).href, { waitUntil: 'networkidle0' });
        await page.evaluateHandle('document.fonts.ready');
        await page.pdf({ path: pdfFile, format: 'A4', landscape, printBackground: true, preferCSSPageSize: true });
    } finally {
        await browser.close();
    }
}

export async function htmlToPng(htmlFile, pngFile, { width = 794, height = 1123, scale = 2, media = 'print', omitBackground = false } = {}) {
    const executablePath = CANDIDATES.find((p) => existsSync(p));
    const browser = await puppeteer.launch({ executablePath, headless: true, args: ['--no-sandbox'] });
    try {
        const page = await browser.newPage();
        await page.setViewport({ width, height, deviceScaleFactor: scale });
        await page.emulateMediaType(media);
        await page.goto(pathToFileURL(htmlFile).href, { waitUntil: 'networkidle0' });
        await page.evaluateHandle('document.fonts.ready');
        await page.screenshot({ path: pngFile, fullPage: false, omitBackground });
    } finally {
        await browser.close();
    }
}
