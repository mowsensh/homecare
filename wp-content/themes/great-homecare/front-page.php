<?php
/**
 * Home page -- reference implementation.
 *
 * THIS IS THE WORKED EXAMPLE. Copy this pattern when building the remaining
 * pages: a page template is a list of ghc_section() calls and nothing else.
 * No markup, no queries, no styling decisions at this level.
 *
 * If a page needs something the sections cannot express, the fix is a new
 * section in template-parts/sections/ built from existing components -- not
 * bespoke markup here.
 *
 * Section order follows the brief's Home page specification: hero, trust
 * strip, services overview, differentiator, service area, how it works,
 * testimonials, careers teaser, final CTA.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

get_header();

ghc_section( 'hero-home' );

ghc_section( 'trust-strip' );

ghc_section( 'services-overview' );

ghc_section( 'differentiator' );

ghc_section( 'service-area' );

ghc_section( 'how-it-works' );

/*
 * The brief's slot 7 is testimonials. The client has supplied none, and
 * inventing them is explicitly forbidden, so the approved care-philosophy
 * fallback runs here instead. See the section file for what to do when real,
 * consented testimonials arrive.
 */
ghc_section( 'care-philosophy' );

ghc_section( 'careers-teaser' );

ghc_section( 'cta-final' );

get_footer();
