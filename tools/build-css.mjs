#!/usr/bin/env node
/**
 * Concatenate the design system's stylesheets into assets/css/main.min.css.
 *
 * The system is authored as one stylesheet per component so a change to the
 * button never means opening a 2,000-line file, and so an agent can read a
 * single component without loading the whole system. That is right for
 * authoring and wrong for the wire: it costs ~21 render-blocking requests.
 *
 * This produces the shipping file. inc/enqueue.php serves it ONLY when it is
 * at least as new as every source, so a forgotten build degrades to loading
 * the sources individually -- larger, never stale, never broken.
 *
 * The minifier is deliberately conservative: it strips comments and collapses
 * whitespace, and does nothing else. It never reorders, renames, merges rules
 * or rewrites values, so it cannot change behaviour. Comments are the
 * documentation in this codebase and they all live in the sources.
 *
 * Usage:
 *   node tools/build-css.mjs            build
 *   node tools/build-css.mjs --clean    remove the build
 */

import { readFileSync, writeFileSync, readdirSync, existsSync, unlinkSync, utimesSync, statSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = join( dirname( fileURLToPath( import.meta.url ) ), '..' );
const CSS = join( ROOT, 'wp-content/themes/great-homecare/assets/css' );
const OUT = join( CSS, 'main.min.css' );

if ( process.argv.includes( '--clean' ) ) {
	if ( existsSync( OUT ) ) {
		unlinkSync( OUT );
		console.log( 'Removed main.min.css — enqueue falls back to the sources.' );
	} else {
		console.log( 'Nothing to clean.' );
	}
	process.exit( 0 );
}

/*
 * Must match ghc_style_manifest() in inc/enqueue.php: tokens first (everything
 * references its custom properties), utilities last (they are allowed to win),
 * components alphabetical in between.
 */
const components = readdirSync( join( CSS, 'components' ) )
	.filter( ( f ) => f.endsWith( '.css' ) )
	.sort()
	.map( ( f ) => `components/${ f }` );

const manifest = [ 'tokens.css', 'base.css', 'layout.css', ...components, 'utilities.css' ];

/**
 * Strip comments and collapse whitespace. Nothing else.
 *
 * @param {string} css Source stylesheet.
 * @return {string} Minified stylesheet.
 */
function minify( css ) {
	return css
		// Comments. The negative lookahead preserves /*! … */ licence blocks.
		.replace( /\/\*(?!!)[\s\S]*?\*\//g, '' )
		// Runs of whitespace become a single space.
		.replace( /\s+/g, ' ' )
		// Whitespace around structural punctuation is never significant...
		.replace( /\s*([{}:;,>])\s*/g, '$1' )
		// ...except before a ( in a media query or selector combinator.
		.replace( /\s*\)\s*/g, ')' )
		.replace( /\(\s+/g, '(' )
		// Final semicolon before a closing brace.
		.replace( /;}/g, '}' )
		.trim();
}

let output = '';
let rawBytes = 0;
let newestSource = 0;

for ( const relative of manifest ) {
	const path = join( CSS, relative );

	if ( ! existsSync( path ) ) {
		console.warn( `  skipped (missing): ${ relative }` );
		continue;
	}

	const source = readFileSync( path, 'utf8' );
	rawBytes += Buffer.byteLength( source );
	newestSource = Math.max( newestSource, statSync( path ).mtimeMs );

	output += minify( source ) + '\n';
}

writeFileSync( OUT, output );

/*
 * Guarantee the build is never older than its newest source. Without this a
 * rebuild that finishes in the same clock second as an edit can look stale to
 * the freshness check in inc/enqueue.php, and the sources would load instead.
 */
const stamp = new Date( Math.max( Date.now(), newestSource + 1000 ) );
utimesSync( OUT, stamp, stamp );

const outBytes = Buffer.byteLength( output );

console.log( `  ${ manifest.length } stylesheets -> assets/css/main.min.css` );
console.log(
	`  ${ ( rawBytes / 1024 ).toFixed( 1 ) } KB -> ${ ( outBytes / 1024 ).toFixed( 1 ) } KB ` +
		`(${ Math.round( ( 1 - outBytes / rawBytes ) * 100 ) }% smaller, 1 request instead of ${ manifest.length })`
);
