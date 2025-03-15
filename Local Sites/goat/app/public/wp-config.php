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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'defaultdb' );

/** Database username */
define( 'DB_USER', 'doadmin' );

/** Database password */
define( 'DB_PASSWORD', 'AVNS_rG2ohd9SmmgUh0so9VG' );

/** Database hostname */
define( 'DB_HOST', 'dbaas-db-1840254-do-user-16760627-0.j.db.ondigitalocean.com:25060' );


define('DB_ENTRIES_NAME', 'defaultdb_entries');
define('DB_ENTRIES_USER', 'doadmin');
define('DB_ENTRIES_PASSWORD', 'AVNS_rG2ohd9SmmgUh0so9VG');
define('DB_ENTRIES_HOST', 'dbaas-db-1840254-do-user-16760627-0.j.db.ondigitalocean.com:25060');

// define('DB_MIGRATION_NAME', 'defaultdb_live');
// define('DB_MIGRATION_USER', 'doadmin');
// define('DB_MIGRATION_PASSWORD', 'AVNS_rG2ohd9SmmgUh0so9VG');
// define('DB_MIGRATION_HOST', 'dbaas-db-1840254-do-user-16760627-0.j.db.ondigitalocean.com:25060');

define('DB_MIGRATION_NAME', 'bqjzqahctb');
define('DB_MIGRATION_USER', 'bqjzqahctb');
define('DB_MIGRATION_PASSWORD', 'C5Za4ucReq');
define('DB_MIGRATION_HOST', '167.71.200.240');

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
$autourl = 'http://'.$_SERVER['HTTP_HOST'].'/';
define( 'WP_HOME',  $autourl);
define( 'WP_SITEURL', $autourl );
define( 'AUTH_KEY',         '6:eKGejs_@#p*+>ao2=?~f`SQI?-L|5r}X*e|$TPxRGbqYEw5o `6l`EV.#4AdhE' );
define( 'SECURE_AUTH_KEY',  'emL,#*_PHZYubTOjiY#t$Gg`GW)9+NReX~Engf*Zpl,7/d6$koyvFTo,Bjm[zb|G' );
define( 'LOGGED_IN_KEY',    '`U#X{8k(vUgCcya&@}-hT#mS)B{A^0k;0f&=m9)*T?]y +%=t>wjda<^CuBnX#N;' );
define( 'NONCE_KEY',        'NX1/Y)e>qQ+D8X(bI]0(dg4/GpI3&lyQyk^P sxJ)wdNk#6k5be*#N?X&(4sXu7a' );
define( 'AUTH_SALT',        '+y_$$%s(W!`*CK~#r6IR8M~;#1@Nc,^zJ%wV.,`*2+#E<ck$A:<aU@lr!T/Sx`z!' );
define( 'SECURE_AUTH_SALT', '9 9!X`kdEa!*I[sr@aDP0yLRz>4P; L/wYSw7|*G}WTXT) Q$@gZ]jesjC2*r@<;' );
define( 'LOGGED_IN_SALT',   '8_QpHkH}uQD|1Sl_{8(7wlu*oSl=1W<>Q^bW%qwe)E!9(==N}1D/DgqOCMeYaUSM' );
define( 'NONCE_SALT',       'djp>.c|dIcjDk0(0l/cH(tOedUM,X*hfa,{cH!^5|QmT0jZnr-z7zkRI2h+@ZmRf' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false);
define( 'WP_DEBUG_LOG', false);
define( 'WP_DEBUG_DISPLAY', false);
// define('WP_HOME','https://staging-main.goatclub.gg/');
// define('WP_SITEURL','https://staging-main.goatclub.gg/');
/* Add any custom values between this line and the "stop editing" line. */

// define( 'WP_ENVIRONMENT_TYPE', 'local' );
// define( 'WP_ALLOW_MULTISITE', true );

define( 'WP_MAX_MEMORY_LIMIT' , '2048M' );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
/** Connect to MySQL cluster over SSL **/
define( 'MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL );
