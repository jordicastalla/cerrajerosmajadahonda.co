/**
 * Renderiza tools/art/svg/*.svg a PNG (tools/art/png/) con Chromium (Playwright),
 * con las fuentes del tema cargadas para los textos de la imagen OG.
 * Uso: python3 tools/art/generate.py && node tools/render-art.cjs && python3 tools/optimize-images.py --brand
 */
const { chromium } = require( 'playwright' );
const fs = require( 'fs' );
const path = require( 'path' );

const root = path.resolve( __dirname, '..' );
const src = path.join( __dirname, 'art', 'svg' );
const out = path.join( __dirname, 'art', 'png' );
fs.mkdirSync( out, { recursive: true } );
const font = ( f ) => 'file://' + path.join( root, 'assets', 'fonts', f );

( async () => {
	const browser = await chromium.launch();
	const page = await browser.newPage( { deviceScaleFactor: 1 } );
	for ( const file of fs.readdirSync( src ).filter( ( f ) => f.endsWith( '.svg' ) ) ) {
		const svg = fs.readFileSync( path.join( src, file ), 'utf8' );
		const [ , w, h ] = svg.match( /width="(\d+)" height="(\d+)"/ );
		await page.setViewportSize( { width: +w, height: +h } );
		await page.setContent( `<!doctype html><style>
@font-face{font-family:Fraunces;src:url(${ font( 'fraunces-600-700.woff2' ) });font-weight:600 700}
@font-face{font-family:"Atkinson Hyperlegible";src:url(${ font( 'atkinson-hyperlegible-400.woff2' ) })}
html,body{margin:0}svg{display:block}</style>${ svg }` );
		await page.evaluate( () => document.fonts.ready );
		await page.screenshot( { path: path.join( out, file.replace( '.svg', '.png' ) ), clip: { x: 0, y: 0, width: +w, height: +h } } );
		console.log( '✔', file );
	}
	await browser.close();
} )();
