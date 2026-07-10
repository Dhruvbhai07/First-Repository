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
define( 'DB_NAME', 'Dhruv' );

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
define( 'AUTH_KEY',         'leEN=w*PsyG(#:>hiHHqZW,0 (nr[e^p>x4CZG~2#aBEb~},j#p`Ii7/;6Xj&_5]' );
define( 'SECURE_AUTH_KEY',  '*/gwl~KsbPv71L:Pxeo8G=<gyd,CkxxMA!jV/(kKNREd9[ N[!_TBy+k;T5Y!eqc' );
define( 'LOGGED_IN_KEY',    '{|vq@xBKH ~y|M|gngh2z@Af?-4u%tJ2zQm>rcnU)+$+#.o?4hjd>DWSU7h^oWup' );
define( 'NONCE_KEY',        '!OHGW3JO7)-HACe2s!}gh]kO1l2E&]m77B^+ryV}E+`|5_gl Jx.~D8woMF-sy4=' );
define( 'AUTH_SALT',        '3pF]B*2>TxD6su30u7Pi$`|}w7:vd:WD>F6U`p0%jt31VVr7*<puQ[Z.tMlb[<@{' );
define( 'SECURE_AUTH_SALT', '9Y%@g8[9#yvS2PUNY^PsbL@~=%ztK|=3q35>PcdvHl_ggD3OcYD7u?BK&+q/.},u' );
define( 'LOGGED_IN_SALT',   'f)-7tbPc$YEb4=[>J{){07OpqfW`SNk2KyA)49LT?~SMsj_xWnf60i@~9u6kqq i' );
define( 'NONCE_SALT',       'q<]Ig$XgVm&/M#ymmUWIIl<IFr.Qa_@eEX:9CC&cxw=sLOBCJR8:~F<JbQ7{l^$#' );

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
