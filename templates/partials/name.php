<?php
/**
 * Reviewer name only (no photo), used by the "Name → Rating → Review" card layout.
 *
 * @package Elephanta\ReviewSlider
 *
 * @var array $elrs_settings Settings.
 * @var array $elrs_review   Current review.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$elrs_name_only = true;

include ELRS_DIR . 'templates/partials/profile.php';

unset( $elrs_name_only );
