<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'project' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'js0^dT#zv]V+FZ;cZvzQ}l]hQqAB;fU%22%dcB[nhvz!Q)_WpbYoz|blMRslJ}df' );
define( 'SECURE_AUTH_KEY',  '`26MM@nR Lb8Droprn%zNdBz)IEZX5+vK}`iv0T7K^XWsCz}Q,kCZ:l<=pFaq)i4' );
define( 'LOGGED_IN_KEY',    'nnJFOWU|>kgO0Surfkoi3pyN3?M3PIxg.QNRMnOtdi{XnAkMAv@L<6Y9l&8w|.^h' );
define( 'NONCE_KEY',        'f>iHV5={CK7NH3Ly#-}@h&WI!q<eI=tP?^]d^rYEiyMcHVg[p?-z%4ftPY{wgcvw' );
define( 'AUTH_SALT',        'SH{@n)yK4:$a=tHY7jWy&yW8va`aO%gy+z`6sAhWoj!AtpSrvzD1hfk&`[LyN1 `' );
define( 'SECURE_AUTH_SALT', '<bbzIS?$H!6EorKS0(R;VV4j~qhk95;e-IR*3Hb?2(tB%b?[G-sK@YjT&=wwI<c9' );
define( 'LOGGED_IN_SALT',   'Nq0o(ZGZ{`RJ*I|%VFCVeZLtK_(OH*#!0HN/G/l5pa-U@06gJ|t@R7/eO0IEEv(&' );
define( 'NONCE_SALT',       '01B%]w{ {]kT*NnX&Xv^y$ajjO+:+@-`f|`4-K7]$1V^ft,ztF(o2_,KFNBGIygU' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
