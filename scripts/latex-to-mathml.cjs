const katex = require('katex');

let input = '';
process.stdin.setEncoding('utf8');
process.stdin.on('data', (chunk) => { input += chunk; });
process.stdin.on('end', () => {
    const html = katex.renderToString(input.trim(), {
        output: 'mathml',
        throwOnError: true,
        displayMode: false,
    });
    const match = html.match(/<math[\s\S]*<\/math>/);
    process.stdout.write(match ? match[0] : '');
});