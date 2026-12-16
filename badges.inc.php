<?php
/* Copyright (C) 2024-2025	MDW						<mdeweerd@users.noreply.github.com>
 * Copyright (C) 2025       Frédéric France         <frederic.france@free.fr>
 */
if (!defined('ISLOADEDBYSTEELSHEET')) {
	die('Must be called by steelsheet');
}

// From theme_vars.inc, must be included by steelsheet
/**
 * @var string $badgePrimary
 * @var string $badgeSecondary
 * @var string $badgeSuccess
 * @var string $badgeDanger
 * @var string $badgeWarning
 * @var string $badgeInfo
 * @var string $badgeLight
 * @var string $badgeDark
 * @var string $colorblind_deuteranopes_badgeWarning
 */
'
@phan-var-force string $badgePrimary
@phan-var-force string $badgeSecondary
@phan-var-force string $badgeSuccess
@phan-var-force string $badgeDanger
@phan-var-force string $badgeWarning
@phan-var-force string $badgeInfo
@phan-var-force string $badgeLight
@phan-var-force string $badgeDark
@phan-var-force string $colorblind_deuteranopes_badgeWarning
';
?>

/* IDE Hack <style type="text/css"> */

/* Badge style is based on bootstrap framework */

.badge {
	display: inline-block;
	padding: .1em .35em;
	font-size: 80%;
	font-weight: 700 !important;
	line-height: 1;
	text-align: center;
	white-space: nowrap;
	vertical-align: baseline;
	border-radius: .25rem;
	transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
	border-width: 2px;
	border-style: solid;
	border-color: rgba(255,255,255,0);
	box-sizing: border-box;
}

.badge-text {
	padding: 3px;
	padding-left: 5px;
	padding-right: 5px;
	border-radius: 5px;
}

.badge-status {
	font-size: 1em;
	padding: .19em .35em;			/* more than 0.19 generate a change into height of lines */
}
.tabBar .arearef .statusref .badge-status, .tabBar .arearefnobottom .statusref .badge-status {
	font-size: 1.1em;
	padding: .4em .4em;
}
/* Force values for small screen 767 */
@media only screen and (max-width: 767px)
{
	.tabBar .arearef .statusref .badge-status, .tabBar .arearefnobottom .statusref .badge-status {
		font-size: 0.95em;
		padding: .3em .2em;
	}
}

.badge-pill, .tabs .badge {
	padding-right: .5em;
	padding-left: .5em;
	border-radius: 0.25rem;
}

.badge-dot {
	padding: 0;
	border-radius: 50%;
	padding: 0.45em;
	vertical-align: unset;
}

a.badge:focus, a.badge:hover {
	text-decoration: none;
}

.liste_titre .badge:not(.nochangebackground) {
	background-color: var(--m-badge-secondary);
	color: #fff;
}

span.badgeneutral {
	padding: 2px 7px 2px 7px;
	background-color: #e4e4e4;
	color: #666;
	border-radius: 10px;
	white-space: nowrap;
}
span.badgeliketopmenu {
	padding: 2px 7px 2px 7px;
	background-color: var(--colorbackhmenu1);
	color: var(--colorbackvmenu1);
	border-radius: 10px;
	white-space: nowrap;
}

/* PRIMARY */
.badge-primary{
	color: #fff !important;
	background-color: var(--m-badge-primary);
}
a.badge-primary.focus, a.badge-primary:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem color-mix(in srgb, var(--m-badge-primary) 50%, transparent);
}
a.badge-primary:focus, a.badge-primary:hover {
	color: #fff !important;
	background-color: color-mix(in srgb, var(--m-badge-primary) 90%, black);
}

/* SECONDARY */
.badge-secondary, .tabs .badge {
	color: #fff !important;
	background-color: var(--m-badge-secondary);
}
a.badge-secondary.focus, a.badge-secondary:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem color-mix(in srgb, var(--m-badge-secondary) 50%, transparent);
}
a.badge-secondary:focus, a.badge-secondary:hover {
	color: #fff !important;
	background-color: color-mix(in srgb, var(--m-badge-secondary) 90%, black);
}

/* SUCCESS */
.badge-success {
	color: #fff !important;
	background-color: var(--m-badge-success);
}
a.badge-success.focus, a.badge-success:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem color-mix(in srgb, var(--m-badge-success) 50%, transparent);
}
a.badge-success:focus, a.badge-success:hover {
	color: #fff !important;
	background-color: color-mix(in srgb, var(--m-badge-success) 90%, black);
}

/* DANGER */
.badge-danger {
	color: #fff !important;
	background-color: var(--m-badge-danger);
}
a.badge-danger.focus, a.badge-danger:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem color-mix(in srgb, var(--m-badge-danger) 50%, transparent);
}
a.badge-danger:focus, a.badge-danger:hover {
	color: #fff !important;
	background-color: color-mix(in srgb, var(--m-badge-danger) 90%, black);
}

/* WARNING */
.badge-warning {
	color: #fff !important;
	background-color: var(--m-badge-warning);
}
a.badge-warning.focus, a.badge-warning:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem color-mix(in srgb, var(--m-badge-warning) 50%, transparent);
}
a.badge-warning:focus, a.badge-warning:hover {
	color: #212529 !important;
	background-color: color-mix(in srgb, var(--m-badge-warning) 90%, black);
}

/* WARNING colorblind */
body[class*="colorblind-"] .badge-warning {
	  background-color: <?php print $colorblind_deuteranopes_badgeWarning; ?>;
  }
body[class*="colorblind-"] a.badge-warning.focus,body[class^="colorblind-"] a.badge-warning:focus {
	box-shadow: 0 0 0 0.2rem <?php print colorHexToRgb($colorblind_deuteranopes_badgeWarning, 0.5); ?>;
}
body[class*="colorblind-"] a.badge-warning:focus, a.badge-warning:hover {
	background-color: <?php print colorDarker($colorblind_deuteranopes_badgeWarning, 10); ?>;
}

/* INFO */
.badge-info {
	color: #fff !important;
	background-color: var(--m-badge-info);
}
a.badge-info.focus, a.badge-info:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem color-mix(in srgb, var(--m-badge-info) 50%, transparent);
}
a.badge-info:focus, a.badge-info:hover {
	color: #fff !important;
	background-color: color-mix(in srgb, var(--m-badge-info) 90%, black);
}

/* LIGHT */
.badge-light {
	color: #212529 !important;
	background-color: var(--m-badge-light);
}
a.badge-light.focus, a.badge-light:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem color-mix(in srgb, var(--m-badge-light) 50%, transparent);
}
a.badge-light:focus, a.badge-light:hover {
	color: #212529 !important;
	background-color: color-mix(in srgb, var(--m-badge-light) 90%, black);
}

/* DARK */
.badge-dark {
	color: #fff !important;
	background-color: var(--m-badge-dark);
}
a.badge-dark.focus, a.badge-dark:focus {
	outline: 0;
	box-shadow: 0 0 0 0.2rem color-mix(in srgb, var(--m-badge-dark) 50%, transparent);
}
a.badge-dark:focus, a.badge-dark:hover {
	color: #fff !important;
	background-color: color-mix(in srgb, var(--m-badge-dark) 90%, black);
}


@media only screen and (max-width: 570px)
{
	span.badge.badge-status {
		overflow: hidden;
		max-width: 130px;
		text-overflow: ellipsis;
	}
}


/* STATUS BADGES */
<?php
for ($i = 0; $i <= 10; $i++) {
	/* Default Status */
	_createStatusBadgeCss((string) $i, '', "STATUS".$i);

	// create status for accessibility
	_createStatusBadgeCss((string) $i, 'colorblind_deuteranopes_', "COLORBLIND STATUS".$i, 'body[class*="colorblind-"] ');
}

_createStatusBadgeCss('1b', '', "STATUS1b");
_createStatusBadgeCss('4b', '', "STATUS4b");

/**
 * Create status badge
 *
 * @param string $statusName name of status
 * @param string $statusVarNamePrefix a prefix for var ${$statusVarNamePrefix.'badgeStatus'.$statusName}
 * @param string $commentLabel a comment label
 * @param string $cssPrefix a css prefix
 * @return void
 *
 * @phan-suppress PhanRedefineFunction
 */
function _createStatusBadgeCss($statusName, $statusVarNamePrefix = '', $commentLabel = '', $cssPrefix = '')
{
	global ${$statusVarNamePrefix.'badgeStatus'.$statusName}, ${$statusVarNamePrefix.'badgeStatus_textColor'.$statusName};

	if (!empty(${$statusVarNamePrefix.'badgeStatus'.$statusName})) {
		print "\n/* ".strtoupper($commentLabel)." - ".$statusName." */\n";

		$varname = $statusVarNamePrefix.'badgeStatus'.$statusName;
		// Default statuses use the CSS variable printed by modern.inc.css.php (--m-status-X), so they can be
		// changed in one place and follow dark mode. The color blind set keeps its own hex values.
		$thisStatusColor = ($statusVarNamePrefix === '') ? 'var(--m-status-'.$statusName.')' : ${$varname};
		$thisBadgeBackgroundColor = $thisBadgeBorderColor = $thisStatusColor;

		$TBadgeBorderOnly = array('0', '1b', '3', '4b', '5', '7', '10');
		$thisBadgeTextColor = colorIsLight(${$varname}) ? '#212529' : '#ffffff';

		if (!empty(${$statusVarNamePrefix.'badgeStatus_textColor'.$statusName})) {
			$varname = $statusVarNamePrefix.'badgeStatus_textColor'.$statusName;
			$thisBadgeTextColor = ${$varname};
		}

		// Border only badges: page background, text in the semantic color of the status
		if (in_array((string) $statusName, $TBadgeBorderOnly)) {
			$thisBadgeTextColor = 'var(--m-warning)';
			$thisBadgeBackgroundColor = 'var(--m-surface)';
		}

		if (in_array((string) $statusName, array('4b', '7'))) {
			$thisBadgeTextColor = 'var(--m-success)';
		}
		if (in_array((string) $statusName, array('0', '5', '10'))) {
			$thisBadgeTextColor = 'var(--m-muted)';
		}
		// Light grey background in both modes, so a fixed dark text (a variable would turn light in dark mode)
		if (in_array((string) $statusName, array('6', '9'))) {
			$thisBadgeTextColor = '#334155';
		}

		// badge-statusX
		print $cssPrefix.".badge-status".$statusName." {\n";
		print "        color: ".$thisBadgeTextColor." !important;\n";
		if (in_array((string) $statusName, $TBadgeBorderOnly)) {
			print "        border-color: ".$thisBadgeBorderColor." !important;\n";
		}
		if ($thisBadgeBackgroundColor != '') {
			print "        background-color: ".$thisBadgeBackgroundColor." !important;\n";
		}
		print "}\n";

		// font-statusX: the status color as text (border only badges used to print their white background here)
		print $cssPrefix.".font-status".$statusName." {\n";
		print "        color: ".$thisStatusColor." !important;\n";
		print "}\n";

		// badge-statusX:focus

		print $cssPrefix.".badge-status".$statusName.".focus, ".$cssPrefix.".badge-status".$statusName.":focus {\n";
		print "    outline: 0;\n";
		print "    box-shadow: 0 0 0 0.2rem color-mix(in srgb, ".$thisStatusColor." 50%, transparent) !important;\n";
		print "}\n";

		print $cssPrefix.".badge-status".$statusName.":focus, ".$cssPrefix.".badge-status".$statusName.":hover {\n";
		print "    color: ".$thisBadgeTextColor." !important;\n";
		if (in_array((string) $statusName, $TBadgeBorderOnly)) {
			print "        border-color: color-mix(in srgb, ".$thisBadgeBorderColor." 90%, black) !important;\n";
		}
		print "}\n";
	}
}
