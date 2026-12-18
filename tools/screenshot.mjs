/** QA helper: node tools/screenshot.mjs <url> <out.png> [width] [height] [fullPage 0|1] */
import puppeteer from 'puppeteer-core';
const [,, url, out, w='794', h='1123', full='0'] = process.argv;
const b = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
const p = await b.newPage(); await p.setViewport({ width:+w, height:+h, deviceScaleFactor: 1 });
await p.goto(url, { waitUntil: 'networkidle0' }); await new Promise(r=>setTimeout(r,800));
await p.screenshot({ path: out, fullPage: full==='1' }); await b.close();
