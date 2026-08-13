#!/usr/bin/env node
/**
 * WCAG contrast checker for the Great Homecare Services palette.
 *
 * The design system pins specific hex values and specific foreground/background
 * pairings. This asserts those pairings still pass the level they claim. Run it
 * after any change to assets/css/tokens.css.
 *
 * Usage: node tools/check-contrast.mjs
 * Exits non-zero if any pairing fails the level it claims.
 */

const PALETTE = {
	'navy-900': '#0A1F38',
	'navy-800': '#0F2A47',
	'navy-700': '#1B3D63',
	'navy-600': '#2C5480',
	'navy-100': '#E3EAF2',
	'gold-700': '#805F13',
	'gold-500': '#C9A227',
	'gold-200': '#F0E2B8',
	'cream-50': '#FDFBF6',
	'cream-100': '#F8F2E7',
	'cream-200': '#EFE6D6',
	'warm-500': '#8C8378',
	'success-600': '#2F6B45',
	'error-600': '#B3261E',
	ink: '#2E2A25',
	white: '#FFFFFF',
};

/*
 * Each row is a pairing the design system actually ships, and the bar it must
 * clear. "text" = 4.5:1 (AA body), "large" = 3:1 (AA 24px+ or 18.66px bold),
 * "ui" = 3:1 (AA non-text contrast: borders, focus rings, icons carrying
 * meaning), "decorative" = no requirement, listed so the numbers stay visible.
 */
const PAIRS = [
	// Light surfaces.
	['ink', 'cream-50', 'text', 'body copy on page background'],
	['ink', 'cream-100', 'text', 'body copy on soft section'],
	['navy-800', 'cream-50', 'text', 'headings on page background'],
	['navy-800', 'cream-100', 'text', 'headings on soft section'],
	['navy-700', 'cream-50', 'text', 'links on page background'],
	['gold-700', 'cream-50', 'text', 'accessible gold text/icon on light'],
	['gold-700', 'cream-100', 'text', 'accessible gold on soft section'],
	['navy-600', 'cream-50', 'text', 'muted text on page background'],

	// Buttons.
	['navy-800', 'gold-500', 'text', 'primary button label on gold'],
	['cream-50', 'navy-800', 'text', 'inverse button label on navy'],

	// Dark surfaces.
	['cream-50', 'navy-800', 'text', 'body copy on navy band'],
	['gold-500', 'navy-800', 'text', 'gold accent text on navy band'],
	['navy-100', 'navy-800', 'text', 'muted text on navy band'],

	// Non-text UI. Form field borders delineate the control, so WCAG 1.4.11
	// applies to them — a decorative hairline is not legal here.
	['navy-800', 'cream-50', 'ui', 'focus ring on light surfaces'],
	['gold-500', 'navy-800', 'ui', 'focus ring on navy surfaces'],
	['warm-500', 'cream-50', 'ui', 'form field border on page background'],
	['warm-500', 'cream-100', 'ui', 'form field border on soft section'],
	['gold-500', 'navy-800', 'ui', 'gold divider on navy band'],
	['cream-200', 'cream-50', 'decorative', 'hairline card border on page bg'],

	// Status. Error text must be readable, and an error border must be
	// perceivable on its own -- colour is never the only error signal, but it
	// still has to clear the bar.
	['error-600', 'cream-50', 'text', 'form error message on page background'],
	['error-600', 'cream-100', 'text', 'form error message on soft section'],
	['success-600', 'cream-50', 'text', 'form success message on page background'],
	['success-600', 'cream-100', 'text', 'form success message on soft section'],

	// The known trap, asserted as decorative so it can never be promoted silently.
	['gold-500', 'cream-50', 'decorative', 'accent gold on light — DECORATIVE ONLY'],
];

const THRESHOLD = { text: 4.5, large: 3, ui: 3, decorative: 0 };

function channel( value ) {
	const c = value / 255;
	return c <= 0.03928 ? c / 12.92 : Math.pow( ( c + 0.055 ) / 1.055, 2.4 );
}

function luminance( hex ) {
	const n = parseInt( hex.slice( 1 ), 16 );
	return (
		0.2126 * channel( ( n >> 16 ) & 255 ) +
		0.7152 * channel( ( n >> 8 ) & 255 ) +
		0.0722 * channel( n & 255 )
	);
}

function contrast( a, b ) {
	const [ hi, lo ] = [ luminance( a ), luminance( b ) ].sort( ( x, y ) => y - x );
	return ( hi + 0.05 ) / ( lo + 0.05 );
}

let failed = 0;
const rows = [];

for ( const [ fg, bg, level, note ] of PAIRS ) {
	if ( ! PALETTE[ fg ] || ! PALETTE[ bg ] ) {
		console.error( `Unknown colour in pairing: ${ fg } on ${ bg }` );
		failed++;
		continue;
	}

	const ratio = contrast( PALETTE[ fg ], PALETTE[ bg ] );
	const needs = THRESHOLD[ level ];
	const pass = ratio >= needs;

	if ( ! pass ) {
		failed++;
	}

	rows.push( {
		pairing: `${ fg } on ${ bg }`,
		ratio: `${ ratio.toFixed( 2 ) }:1`,
		requires: needs ? `${ needs }:1 (${ level })` : level,
		result: pass ? 'PASS' : 'FAIL',
		note,
	} );
}

const width = {
	pairing: Math.max( ...rows.map( ( r ) => r.pairing.length ), 7 ),
	ratio: Math.max( ...rows.map( ( r ) => r.ratio.length ), 5 ),
	requires: Math.max( ...rows.map( ( r ) => r.requires.length ), 8 ),
};

console.log( '\nGreat Homecare Services — palette contrast\n' );
for ( const r of rows ) {
	console.log(
		`  ${ r.result === 'PASS' ? '✓' : '✗' } ` +
			`${ r.pairing.padEnd( width.pairing ) }  ` +
			`${ r.ratio.padStart( width.ratio ) }  ` +
			`needs ${ r.requires.padEnd( width.requires ) }  ` +
			r.note
	);
}

if ( failed ) {
	console.error( `\n${ failed } pairing(s) failed.\n` );
	process.exit( 1 );
}

console.log( `\nAll ${ rows.length } pairings pass.\n` );
