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
define( 'DB_NAME', 'web2' );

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
define( 'AUTH_KEY',         '~f*_O7zZv`YWc9 6,Li*XtUU|T_Tk]&N;PuHJyu(}1Ir[uD]KQPRc]0c/>THJ*SN' );
define( 'SECURE_AUTH_KEY',  'efITMg:_.DFqUS81@Nh *Jva%op>QeK.O<RH!pz0Bvei(:%+#=d2 AGoqu_U5m<t' );
define( 'LOGGED_IN_KEY',    '%uQ*Q#wl%|^fuV1bjoHGx`B!c:aZ0Y-,]JC8Qr]V27%R/-/^H_0X/6^NArmmc3qj' );
define( 'NONCE_KEY',        'vY%/{tO*JwEo.L)|)S_i+D}L8}#LY#,pR5,RAs>L?;D`x1Jj*K+(eAjh%%ompQP[' );
define( 'AUTH_SALT',        '!vARX@p0q~9%>RsY#(;cJ3J!nL_>;{R.#C+e$foZL.%`9rO7frC>Sw_Z)x}Q*mWw' );
define( 'SECURE_AUTH_SALT', 'y=^*S{sEGa7~^p_S@hK*k~Hnh--%=Do</d~#PNro~CrI0B<uWAN0I/K?y%f:.xsS' );
define( 'LOGGED_IN_SALT',   'ZEQ)#B3%1^9qORG@$Ao];& }W|hF+5TV[zu2lg3/egje!bNLp%=!MDarZ0#X71}q' );
define( 'NONCE_SALT',       'rX4AC:qtP!`{>(FE/$qQ:o+v,B}D<$u82c&R5!jOjt6I03UEq0i+3Bj$2C)oQyMt' );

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
