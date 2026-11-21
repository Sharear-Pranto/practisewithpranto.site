import katex from 'katex';
import { mml2omml } from 'mathml2omml';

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
    if (!match) {
        process.exit(1);
    }

    const mathml = match[0]
        .replace(/<annotation[\s\S]*?<\/annotation>/g, '')
        .replace(/<\/?semantics>/g, '');

    process.stdout.write(mml2omml(mathml));
});