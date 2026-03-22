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
define( 'AUTH_KEY',          '3!QSu{S{|xKho:H1SWD`j6({CgI9) 08F@`x 3y}3gp !wHnxZzE(4]y>#OD<eY1' );
define( 'SECURE_AUTH_KEY',   '}*T}ZkW#;*f?QJ9A!s]L~R>Ow:5f2l0fO@)(9ckVa?2L}@F<M}n<K esDG]c=,iO' );
define( 'LOGGED_IN_KEY',     'gCA9?82V@_`p@YSs4O^9Ul$],1P#&(){<9}?X=IR#;KuP=5]~Z@Ep.&NcV|Dh0.c' );
define( 'NONCE_KEY',         'ZX5TEF,532R#uQ-hyalm^}e&DO_Ta^pT#N `eZdEy$lvF:-x?VaI[L!gE):LizXX' );
define( 'AUTH_SALT',         'RTv(F}bEc<ZV,zDMp 7q2AJ0DPY+$,X7n<oUO[QvpN<.l+EDku/a.T;$A+iwygfY' );
define( 'SECURE_AUTH_SALT',  'vm0z^JV-`m`l2oX9&k=Gtw@Q<62a.0UsG6Sp7a{sp)S+GvbDT:i2l~Er$R(aR$%6' );
define( 'LOGGED_IN_SALT',    'IOzu56Q#l_Xf1yruXcUJkdpgao][K^-Ppg)#LcbyCuLo)&:ox2%X{kmrG,!(Iwdv' );
define( 'NONCE_SALT',        'L]tnENG8!jQ,X}/|3*.%oqU/yD8^{N-%d}Q0L~z;zB!)R9aTKf3{i/p=?3q3xIQh' );
define( 'WP_CACHE_KEY_SALT', ')Rz4`&/ttsMm9T0j::l<O;ffptt:$~Iq_eb/Ie2@@aGyk*(X]xs(W$KUNaOq~;jE' );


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
	define( 'WP_DEBUG', true );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
