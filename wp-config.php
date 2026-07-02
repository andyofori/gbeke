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
define( 'DB_NAME', 'gbeke_local' );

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
define( 'AUTH_KEY',         'udX.OzjO/RjEJOS ,|w^h@[_1+Lxd-nwsfmAU ;;Q(twuE<D63F}NUXK$R;0/gSK' );
define( 'SECURE_AUTH_KEY',  'Uo+zJa.&;@59AA0~.pMRB^Q##6TsqLrXDF%[g#1IE2mY+NbA1k^9YXY{xur[e8hw' );
define( 'LOGGED_IN_KEY',    'KI$+t7]ZF81}(T:A0-m!98af!@u;k$65[V.q>=s#TDyu<w, 1,o?Loz=>$2g_Lu:' );
define( 'NONCE_KEY',        '[3m$-(BM,hAV!J~Bip9-LgU]`2NIGq^:s~2FEwc639Bi<K9{YW[r`am+w[N!R5k8' );
define( 'AUTH_SALT',        'gBCD_IZNfI^(uC$-n]gd}oX/ZBEN$s+z8~@]G&hk&=I|,?=2+q<4h+oxRWFZhzRg' );
define( 'SECURE_AUTH_SALT', '.SrI7HZvLtM~z]})w)o7h}vb[J|{ jXN5hzT&</3=~4:x{sT/R[ eEe?B~Hr=AM;' );
define( 'LOGGED_IN_SALT',   'q#K4u>h*SA,{+_%$OV}:Ul)t,ii7ph$1s~/#Oojsu7be,C$pvxOex+_ymfDX_0i]' );
define( 'NONCE_SALT',       'cDl*sW]A{ya7O+[O]}fMU+KJ/v^lJ6NnhRvG5ZZE]`eE&/.^e QA18FiGbuT9EV|' );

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
