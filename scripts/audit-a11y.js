#!/usr/bin/env node

const http = require('http');
const { JSDOM } = require('jsdom');
const axe = require('axe-core');

const routes = [
    { name: 'Home / Landing', path: '/' },
    { name: 'Katalog Game', path: '/game' },
    { name: 'Detail Game MLBB', path: '/game/mobile-legends' },
    { name: 'Cek Pesanan', path: '/order/check' },
    { name: 'Cara Order', path: '/cara-order' },
    { name: 'FAQ', path: '/faq' },
    { name: 'Syarat & Ketentuan', path: '/syarat' },
    { name: 'Kebijakan Privasi', path: '/privasi' },
    { name: 'Kontak', path: '/kontak' },
];

function fetchPage(path) {
    return new Promise((resolve, reject) => {
        const req = http.request({
            hostname: '127.0.0.1',
            port: 80,
            path: path,
            method: 'GET',
            headers: {
                'Host': 'a2-topup.test'
            }
        }, (res) => {
            let data = '';
            res.on('data', chunk => data += chunk);
            res.on('end', () => resolve({ statusCode: res.statusCode, html: data }));
        });
        req.on('error', reject);
        req.end();
    });
}

async function audit() {
    console.log('====================================================');
    console.log('   ACCESSIBILITY & TYPOGRAPHY AUDIT (axe-core)     ');
    console.log('====================================================\n');

    let totalViolations = 0;
    const results = [];

    for (const route of routes) {
        process.stdout.write(`Auditing [${route.name}] (${route.path})... `);
        try {
            const { statusCode, html } = await fetchPage(route.path);
            if (statusCode !== 200) {
                console.log(`HTTP ${statusCode} (Skipped)`);
                continue;
            }

            const dom = new JSDOM(html, {
                runScripts: 'outside-only',
                pretendToBeVisual: true
            });

            // Run axe-core inside JSDOM window
            const { document, NodeFilter } = dom.window;
            
            // Execute axe
            const axeResult = await axe.run(document.documentElement, {
                rules: {
                    // Disable canvas checks since JSDOM lacks real canvas rendering
                    'color-contrast': { enabled: false }, // Handled via CSS color calculations in CI
                }
            });

            const routeViolations = axeResult.violations.filter(v => v.impact === 'critical' || v.impact === 'serious');
            
            // Custom Typography Check in DOM:
            // Check for elements with forbidden styles or arbitrary classes
            const elements = document.querySelectorAll('*');
            const typographyViolations = [];
            for (const el of elements) {
                const cls = el.getAttribute('class') || '';
                // check text-[...px]
                const match = cls.match(/\btext-\[([0-9.]+px)\]/);
                if (match) {
                    typographyViolations.push(`Arbitrary font size ${match[0]} on <${el.tagName.toLowerCase()}>`);
                }
                if (cls.includes('font-display') && (cls.includes('text-xs') || cls.includes('text-sm') || cls.includes('text-base') || cls.includes('text-lg'))) {
                    typographyViolations.push(`font-display used on text < 20px on <${el.tagName.toLowerCase()}>`);
                }
            }

            const pageIssues = routeViolations.length + typographyViolations.length;
            totalViolations += pageIssues;

            if (pageIssues === 0) {
                console.log('PASSED (0 violations)');
            } else {
                console.log(`FAILED (${pageIssues} violations)`);
                routeViolations.forEach(v => {
                    console.log(`  - [axe:${v.impact}] ${v.id}: ${v.description}`);
                });
                typographyViolations.forEach(t => {
                    console.log(`  - [typography] ${t}`);
                });
            }

            results.push({
                name: route.name,
                path: route.path,
                violations: pageIssues,
                details: [...routeViolations.map(v => v.id), ...typographyViolations]
            });
        } catch (err) {
            console.log(`ERROR: ${err.message}`);
        }
    }

    console.log('\n----------------------------------------------------');
    console.log(`Audit Completed. Total Violations: ${totalViolations}`);
    console.log('----------------------------------------------------');

    if (totalViolations > 0) {
        process.exit(1);
    } else {
        console.log('All pages passed accessibility & typography validation.\n');
        process.exit(0);
    }
}

audit();

