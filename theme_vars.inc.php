<?php
/* Copyright (C) 2004      Rodolphe Quiedeville <rodolphe@quiedeville.org>
 * Copyright (C) 2004-2012 Laurent Destailleur  <eldy@users.sourceforge.net>
 * Copyright (C) 2021-2023 Anthony Berton       <anthony.berton@bb2a.fr>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 *	\file       htdocs/theme/modern/theme_vars.inc.php
 *	\brief      File to declare variables of CSS style sheet
 *  \ingroup    core
 *
 *  To include file, do this:
 *              $var_file = DOL_DOCUMENT_ROOT.'/theme/'.$conf->theme.'/theme_vars.inc.php';
 *              if (is_readable($var_file)) include $var_file;
 */

global $theme_bordercolor, $theme_datacolor, $theme_bgcolor, $theme_bgcoloronglet;
$theme_bordercolor = array(235, 235, 224);
$theme_datacolor = array(array(137, 86, 161), array(60, 147, 183), array(250, 190, 80), array(191, 75, 57), array(80, 166, 90), array(140, 140, 220), array(190, 120, 120), array(190, 190, 100), array(115, 125, 150), array(100, 170, 20), array(150, 135, 125), array(85, 135, 150), array(150, 135, 80), array(150, 80, 150));
if (!defined('ISLOADEDBYSTEELSHEET')) {	// File is run after an include of a php page, not by the style sheet, if the constant is not defined.
	if (getDolGlobalString('MAIN_OPTIMIZEFORCOLORBLIND')) { // user is loaded by dolgraph.class.php
		if (getDolGlobalString('MAIN_OPTIMIZEFORCOLORBLIND') == 'flashy') {
			$theme_datacolor = array(array(157, 56, 191), array(0, 147, 183), array(250, 190, 30), array(221, 75, 57), array(0, 166, 90), array(140, 140, 220), array(190, 120, 120), array(190, 190, 100), array(115, 125, 150), array(100, 170, 20), array(150, 135, 125), array(85, 135, 150), array(150, 135, 80), array(150, 80, 150));
		} else {
			// for now we use the same configuration for all types of color blind
			$theme_datacolor = array(array(248, 220, 1), array(9, 85, 187), array(42, 208, 255), array(0, 0, 0), array(169, 169, 169), array(253, 102, 136), array(120, 154, 190), array(146, 146, 55), array(0, 52, 251), array(196, 226, 161), array(222, 160, 41), array(85, 135, 150), array(150, 135, 80), array(150, 80, 150));
		}
	}
}
$theme_bgcolor = array(hexdec('F4'), hexdec('F4'), hexdec('F4'));
$theme_bgcoloronglet = array(hexdec('DE'), hexdec('E7'), hexdec('EC'));


// Colors
$colorbackhmenu1 = '15,23,42'; // topmenu (slate 900)
$colorbackvmenu1 = '255,255,255'; // vmenu
$colortopbordertitle1 = '226,232,240'; // top border of tables-lists title
$colorbacktitle1 = '249,250,251'; // title of tables-lists
$colorbacktabcard1 = '255,255,255'; // card
$colorbacktabactive = '238,242,255';
$colorbacklineimpair1 = '255,255,255'; // line impair
$colorbacklineimpair2 = '255,255,255'; // line impair
$colorbacklinepair1 = '255,255,255';
$colorbacklinepair2 = '255,255,255';
$colorbacklinepairhover = '245,247,255';
$colorbacklinepairchecked = '238,242,255';
$colorbacklinebreak = '250,246,251';
$colorbackbody = '245,246,248';
$colortexttitlenotab = '17,24,39';
$colortexttitlenotab2 = '79,70,229';
$colortexttitle = '17,24,39';
$colortexttitlelink = '79,70,229';
$colortext = '31,41,55';
$colortextlink = '67,56,202';
$fontsize = '0.95em';
$fontsizesmaller = '0.75em';
$topMenuFontSize = '1.1em';
$toolTipBgColor = 'rgba(255, 255, 255, 0.96)';
$toolTipFontColor = '#333';
$butactionbg = '79,70,229'; // accent as r,g,b (admin: Setup > Display > Theme)
$textbutaction = '255,255,255';

// Text and badge colors. They follow the semantic palette of modern.inc.css.php (--m-success, --m-warning, --m-danger, --m-info),
// which prints these values as CSS variables. Each one reaches at least 4.5:1 on white, and with white text on it.
// text color
$textSuccess   = '#15803d';
$colorblind_deuteranopes_textSuccess = '#37de5d';
$textWarning   = '#b45309'; // See $badgeWarning
$textDanger    = '#b91c1c'; // See $badgeDanger
$colorblind_deuteranopes_textWarning = $textWarning; // currently not tested with a color blind people so use default color

// Badges colors
$badgePrimary   = '#4f46e5'; // default accent; the badge itself follows the accent set by the admin (--m-primary)
$badgeSecondary = '#64748b';
$badgeInfo      = '#0369a1';
$badgeSuccess   = '#15803d';
$badgeWarning   = '#b45309'; // See $textWarning
$badgeDanger    = '#b91c1c'; // See $textDanger
$badgeDark      = '#334155';
$badgeLight     = '#f1f5f9';

// badge color adjustment for color blind
$colorblind_deuteranopes_badgeSuccess   = '#37de5d'; //! text color black
$colorblind_deuteranopes_badgeSuccess_textColor7 = '#000';
$colorblind_deuteranopes_badgeWarning   = '#e4e411';
$colorblind_deuteranopes_badgeDanger    = $badgeDanger; // currently not tested with a color blind people so use default color

/* default color for status : After a quick check, somme status can have opposite function according to objects
*  So this badges status uses default value according to theme eldy status img
*  TODO: use color definition vars above for define badges color status X -> example $badgeStatusValidate, $badgeStatusClosed, $badgeStatusActive ....
*/
$badgeStatus0 = '#cbd5e1'; // draft (border only)
$badgeStatus1 = '#b45309'; // validated, in progress (warning)
$badgeStatus1b = '#b45309'; // validated (border only)
$badgeStatus2 = '#e2e8f0'; // approved
$badgeStatus3 = '#b45309'; // (border only)
$badgeStatus4 = '#15803d'; // Color ok (success)
$badgeStatus4b = '#15803d'; // Color ok (border only)
$badgeStatus5 = '#cbd5e1'; // canceled (border only)
$badgeStatus6 = '#cbd5e1'; // closed
$badgeStatus7 = '#15803d'; // (border only)
$badgeStatus8 = '#b91c1c'; // refused, error (danger)
$badgeStatus9 = '#e2e8f0';
$badgeStatus10 = '#b91c1c'; // (border only)
$badgeStatus11 = '#15803d'; // success

// status color adjustment for color blind
$colorblind_deuteranopes_badgeStatus4 = $colorblind_deuteranopes_badgeStatus7 = $colorblind_deuteranopes_badgeSuccess; //! text color black
$colorblind_deuteranopes_badgeStatus_textColor4 = $colorblind_deuteranopes_badgeStatus_textColor7 = '#000';
$colorblind_deuteranopes_badgeStatus1 = $colorblind_deuteranopes_badgeWarning;
$colorblind_deuteranopes_badgeStatus_textColor1 = '#000';
