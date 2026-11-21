import katex from 'katex';
import { mml2omml } from 'mathml2omml';

let input = '';
process.stdin.setEncoding('utf8');
process.stdin.on('data', (chunk) => { input += chunk; });
process.stdin.on('end', () => {
    const items = JSON.parse(input);
    const out = items.map((latex) => {
        try {
            const html = katex.renderToString(String(latex).trim(), {
                output: 'mathml',
                throwOnError: true,
                displayMode: false,
            });
            const match = html.match(/<math[\s\S]*<\/math>/);
            if (!match) { return null; }
            const mathml = match[0]
                .replace(/<annotation[\s\S]*?<\/annotation>/g, '')
                .replace(/<\/?semantics>/g, '');
            return mml2omml(mathml);
        } catch (e) {
            return null;
        }
    });
    process.stdout.write(JSON.stringify(out));
});