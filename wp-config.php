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
define( 'DB_NAME', 'webutn_nuevo' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'OL@K<Xfr~k9=nTjZJ)3*N[[{cmoXB#aci`OO<p9uz{o(>`Wx?avp[~/m,}3`hx$t' );
define( 'SECURE_AUTH_KEY',  'cL<8niNa~i^^$3pdOo!CJfw{cn/P`+$5*K7F&xZe4qb-Omn&1EF*)@!2ziow/DqV' );
define( 'LOGGED_IN_KEY',    '_p4nK]&wtjCZ!zaSZm}A]N5d)Lu9&t9xWt&@0:Py&EaL2iiLnjKi&Y 6tZ9.>t@e' );
define( 'NONCE_KEY',        'T|dH/htMpgvG]NDo-0{C<{{KZL>R9y0DI>AUj`kzsi-C-HYK49}|21oh=U6;+q%t' );
define( 'AUTH_SALT',        'W&go5VrWPkckd5U[iIq]?SIH<n;41#J),,>IsFoaB9lSKBD$3lJlv5IG?Z2p*!$j' );
define( 'SECURE_AUTH_SALT', '<`-8Gs!:Bs-teIHYk}p@xKy@6G0Y2=[r&*{.tTGg5q6UQ~.[nnb-C!d+2ngXLkqf' );
define( 'LOGGED_IN_SALT',   'r2]lL5{@D^@}]69u^YP>s^zaG[Fj}q2yO%n4!FH?5`|,FCn,B`gpnVNfC|);zG3a' );
define( 'NONCE_SALT',       '2z+0c]3h~xU6N?Gw[aPI}CEn:0RToy(7[A.L~`s^13*86Vi8ml}b?guZ>1k)wg@)' );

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
