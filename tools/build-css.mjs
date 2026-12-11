/**
 * Minifica assets/css/src/{critical,main}.css → assets/css/{critical.min,main}.css
 * y falla si main.css llega a 8 KB (8.000 bytes; requisito WPO del proyecto).
 * Uso: cd tools && npm install && npm run css
 */
import { transform } from 'lightningcss';
import { readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const root = resolve( dirname( fileURLToPath( import.meta.url ) ), '..' );
const targets = { chrome: 100 << 16, firefox: 100 << 16, safari: ( 15 << 16 ) | ( 4 << 8 ) };
const jobs = [
	[ 'assets/css/src/critical.css', 'assets/css/critical.min.css', Infinity ],
	[ 'assets/css/src/main.css', 'assets/css/main.css', 8000 ],
];
let failed = false;
for ( const [ src, out, limit ] of jobs ) {
	const { code } = transform( { filename: src, code: readFileSync( resolve( root, src ) ), minify: true, targets } );
	writeFileSync( resolve( root, out ), code );
	const ok = code.length < limit;
	failed ||= ! ok;
	console.log( `${ ok ? '✔' : '✘' } ${ out }: ${ code.length } bytes${ limit !== Infinity ? ` (límite ${ limit })` : '' }` );
}
process.exit( failed ? 1 : 0 );
