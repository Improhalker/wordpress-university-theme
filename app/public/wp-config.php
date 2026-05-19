<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'p[q|wT6.0Zyk6?4!A(,z#q}+A;>K&ON<$H|{K|I{UA9^y|U6A|j:|qR+a>Ze/9}1' );
define( 'SECURE_AUTH_KEY',   'E{UyJ#ODQdVK3YPQ}%<,0YaE*`}DaYp(*)Mt>?P<4fLO,@&Y$3oQT?Gn}TSM?7@G' );
define( 'LOGGED_IN_KEY',     's38SzyJF#y*[qaD+hZbt|u^6_07; 8?H_9g68lN`N.}syHesf_ZXw-0l?qyd%59J' );
define( 'NONCE_KEY',         '+$zWRSJ6EKgxBk#yWMJyfLB+zpbPUrsI}^q`xQ)y?t/pJkhdj1>Ewce#8,Y^f,8$' );
define( 'AUTH_SALT',         'KW3G;7Cu2t5D0w1=*-s2]8Xw*SQO=a)<ja*j]lZqblTpV;0(Ya#?r~PG^[@=0|?v' );
define( 'SECURE_AUTH_SALT',  't0^a$F!U+M1NO(e9)?|OT[gpCtKk(,)sRlfa33~Men.(r2<H13~*=<4xqPK:UuZ=' );
define( 'LOGGED_IN_SALT',    'YiNSF],avQizlxK&lh`gH0NM 4;.y_nB7:Q&OW#=5Ci7Hzaq%uC$C^whK}msB}_w' );
define( 'NONCE_SALT',        'AHmu_z)_!P_NBQQ?7QRKgnV;&KR]2L 1Y:HhjwGQ]My>LAW9[&<WlY*ffX:P!amk' );
define( 'WP_CACHE_KEY_SALT', 'Nw  ^6rJsY}e/^w)oRdD&J|^58){l7Fyv8Kc%x@p^~ywlu^YK*k3(a#PGma__v`B' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
