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
define( 'DB_NAME', 'u299637074_qryoX' );

/** Database username */
define( 'DB_USER', 'u299637074_ZQrE9' );

/** Database password */
define( 'DB_PASSWORD', '2MveVJFfmd' );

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
define( 'AUTH_KEY',          'm1<i+e1[%Ja&8GL.K0PL-I2j&YA?fy:*q;]eaBXVPf:E$oEVtH!B}J^3>91Fv]P8' );
define( 'SECURE_AUTH_KEY',   'E$Hvm_a2-,w1HEvmpq0KsCS~IC%CgM/)jK#2PN`tbF{tKM/?]Y2>a?`2ojY1E`/!' );
define( 'LOGGED_IN_KEY',     'waFC;.$5|kaI!V|P++,@]::?$mY%$p10HH:1:<v6Y#[(`NgFE<+oSFmQ;/_s:s+f' );
define( 'NONCE_KEY',         ':|6KeuOgrzgZp)qv>+A4B=0+([7vrLLssZiOalc`![#2g+rbDxy#(t7vU4Tf40sa' );
define( 'AUTH_SALT',         '<e5?uE/K$2sU9dA2,}/Lb@_Sf*IgqR T>Y/OB2z;7H,3&xO$J|8xB{cS!!4(Kdy5' );
define( 'SECURE_AUTH_SALT',  'gd1Yu V}qH (P2d043&XC2eskijJGIF^$j{KVsg H1L/VVqyaG|ZBv82, Sc8a5?' );
define( 'LOGGED_IN_SALT',    'gr-Si$:STm;;${qxYUo{|3I)Afl@(![&Sj5[$(ddx4&Kgld[gV<[=V3)~8GvxL:v' );
define( 'NONCE_SALT',        '8~FI/C_hnY4;J=8gfnC+`IdO}NY*4RBMZqpG}d#(ncMhEJ7b%?)dWhCkmbl4MPc|' );
define( 'WP_CACHE_KEY_SALT', 'nB3guxEh4:BuDK6z;p*rc5=ra$v^u`xD|>MYnXL!{egWS49]Gy3}AM-WPM~)K&Xp' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';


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
define( 'WP_AUTO_UPDATE_CORE', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
