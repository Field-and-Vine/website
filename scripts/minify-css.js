/*
 * Writes the theme's minified stylesheet, style.min.css, from style.css, which
 * stays the file to edit. Pages load the minified copy; the editor and
 * WordPress's theme details read style.css.
 *
 *   npm ci && npm run build:css    writes style.min.css after style.css changes
 *   npm run check:css              fails if style.min.css doesn't match style.css
 *
 * clean-css runs at level 1 only: it removes comments and spaces and shortens
 * values, but never merges or reorders rules, so the cascade stays as written.
 */
'use strict';

const fs = require( 'fs' );
const path = require( 'path' );
const CleanCSS = require( 'clean-css' );

const theme = path.join( __dirname, '..', 'wp-content', 'themes', 'field-and-vine' );
const source = path.join( theme, 'style.css' );
const target = path.join( theme, 'style.min.css' );
const banner = '/* Made from style.css by scripts/minify-css.js. Edit style.css, then run npm run build:css. */\n';

const result = new CleanCSS( { level: 1 } ).minify( fs.readFileSync( source, 'utf8' ) );
if ( result.errors.length || result.warnings.length ) {
	console.error( [ ...result.errors, ...result.warnings ].join( '\n' ) );
	process.exit( 1 );
}
const minified = banner + result.styles + '\n';

if ( process.argv.includes( '--check' ) ) {
	const current = fs.existsSync( target ) ? fs.readFileSync( target, 'utf8' ) : '';
	if ( current !== minified ) {
		console.error( 'style.min.css does not match style.css. Run npm ci && npm run build:css and commit the result.' );
		process.exit( 1 );
	}
	console.log( 'style.min.css matches style.css.' );
} else {
	fs.writeFileSync( target, minified );
	console.log( `Wrote style.min.css: ${ minified.length } bytes from ${ fs.statSync( source ).size }.` );
}
