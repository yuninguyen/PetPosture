<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'petposturewp' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'D=9&NDpNB5psSzpp!S@B 9FM]20T/,}|KhOG0C6$bKvXx;(]npV$<gsSi?>I0yfA' );
define( 'SECURE_AUTH_KEY',   'l^UJ<_d|wLpIj_RvSs_XE2&:SDpIH>R}p7lmT%o(Tl1V#`1|XL?R6g@_:eR3Z`,H' );
define( 'LOGGED_IN_KEY',     'u[Lqq[<$7[ lL^#Hgc#T(?71ua8<9Efwq(?FIUlC2&jv+R[tN$s|%t`EB@pN+k?o' );
define( 'NONCE_KEY',         '#900HqYlaa9f`f5F6d/QU5r*,MCM+n*j^V}JLU9={/xg7.l*@0$i53bE?2w:|Bdl' );
define( 'AUTH_SALT',         'Y1I.W2(%aMRP_W.cJ* 07O-RXj_/+reIU@%!CyP(x9`,Ra5GTB2xcBj(g!HgE{E9' );
define( 'SECURE_AUTH_SALT',  '`}0pov4AtXeYaM9;Tz T&+ZqZ)Tv}SiX4 |)5fY4Okz-J&DDdc1Q{vaq|-Z]t(L3' );
define( 'LOGGED_IN_SALT',    '];(aC_omeob|g@7.F(43t/nA[iI|yxm!^3/,Lb86;$S%~e$c}+ex;:-N8P1G<#$B' );
define( 'NONCE_SALT',        'R.ogt^Km#652MR%@ ;F;WeW}?&=]-gm&<f:$It~Dx.f6/$2.H!K5g@p`Ed%%AKD4' );
define( 'WP_CACHE_KEY_SALT', 'k:zq9uiTo(d#w:hj!5>EJ@Chj<ELM^5*Ar=2~EBSn;-$wiAo_%BZ~oN`)I+`kC^Y' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '28ad3a450953077a2b7831f992468a91' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
