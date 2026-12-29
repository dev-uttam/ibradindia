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
define( 'DB_NAME', 'ibradindia' );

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
define( 'AUTH_KEY',         '5o{ybmQ{ZIfOH<@Vc/aSdZa%WG)oPNxr;?[ C>V z[+7VJC--hr V~)mSV8z7vKS' );
define( 'SECURE_AUTH_KEY',  'd;O<B(nIbCnPGy`~@jPycPRWboga0-WKg9v0?^$Y02$P*@GIK k=UaaYxGUP m1*' );
define( 'LOGGED_IN_KEY',    'sdT0mQ<T^&W2KC+c.Ku5|)0g#BNG(.Esbwen5:(/tQ9<CAw[s*6ADjp=Q{4zN.o<' );
define( 'NONCE_KEY',        '`~ltM2c[xz5+dW3eaJ[MY0AGqfj{Ko#_~=VZ[nlE:-Q`c|UaXCkS]Y4L!bZ]vi8g' );
define( 'AUTH_SALT',        '(V6+HhJUIoprN1->F`9(PmGm)S_K|!fJj77%p520LNL_7:cXWxWTlAx*XQ:p<%M1' );
define( 'SECURE_AUTH_SALT', '9gj)n|>OZn:j/KI_<7c#H:7RP]}ct7[u)k)nX,p r/-Zo aDOq|7^5rbs-DVTsLP' );
define( 'LOGGED_IN_SALT',   'K}9E%X`DauP<iRop]1@9s|H! fI3NkcDZW9+U?9m3dHu8LN7[Jp}[3H9sfA_B*5+' );
define( 'NONCE_SALT',       'wOge_M]<6|.a5{<2q9h!Ej>#G9?Hd?BbXgnndDt_<@E2T7u]$$LFwF<C7;cJc|0`' );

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
$table_prefix = 'ibi_';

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
