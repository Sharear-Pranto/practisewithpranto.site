const katex = require('katex');

let input = '';
process.stdin.setEncoding('utf8');
process.stdin.on('data', (chunk) => { input += chunk; });
process.stdin.on('end', () => {
    const items = JSON.parse(input);
    const out = items.map((item) => {
        try {
            return katex.renderToString(item.latex, {
                output: 'html',
                throwOnError: true,
                displayMode: !!item.display,
            });
        } catch (e) {
            return null;
        }
    });
    process.stdout.write(JSON.stringify(out));
});