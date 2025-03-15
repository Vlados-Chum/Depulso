<?php

// Include the JWT library
require_once realpath(dirname(__FILE__) . '/../../libs/firebase/jwt/src/JWT.php');
// require_once realpath(dirname(__FILE__) . '/../../libs/firebase/jwt/src/ExpiredException.php');
// require_once realpath(dirname(__FILE__) . '/../../libs/firebase/jwt/src/src/BeforeValidException.php');
// require_once realpath(dirname(__FILE__) . '/../../libs/firebase/jwt/src/SignatureInvalidException.php');
require_once realpath(dirname(__FILE__) . '/../../libs/firebase/jwt/src/Key.php');

// Use the Firebase JWT namespace
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

function get_total_entries_by_raffle_id($raffle_id) {
    $separate_db = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);

    // Define the table name
    $table_name = $separate_db->prefix . 'raffle_entries';
    // Query to count the total number of entries for the given raffle ID
    $total_entries = $separate_db->get_var(
        $separate_db->prepare(
            "SELECT SUM(entries) FROM $table_name WHERE raffle_id = %d",
            $raffle_id
        )
    );

    // Return the total entries (ensure a numeric value is returned)
    return $total_entries ? (int) $total_entries : 0;
}

class Goat_API {
    // Define a secret key for encoding/decoding JWT tokens
    private static $secret_key = '73037534fe7635c1f6f341f431476726a6f3d49caa21ddd42655eceadcb888fa';  // Replace with your own secret key

    // Token expiration time (1 hour)
    private static $token_expiration = 240;

    /**
     * Register the REST API routes
     */
    public static function register_routes() {
        // Generate JWT Token
        register_rest_route('raffles/v2', '/get-token', [
            'methods' => 'POST',
            'callback' => [self::class, 'generate_jwt_token'],
            'permission_callback' => '__return_true',
        ]);

        // A secure API endpoint that requires a valid JWT token
        register_rest_route('raffles/v2', '/get-raffles', [
            'methods' => 'GET',
            'callback' => [self::class, 'get_raffles'],
            'permission_callback' => [self::class, 'validate_jwt_token'],
        ]);

            register_rest_route('raffles/v2', '/get-raffle', [
            'methods' => 'GET',
            'callback' => [self::class, 'get_raffle'],
            'permission_callback' => [self::class, 'validate_jwt_token'],
        ]);

        register_rest_route('raffles/v2', '/set-winner', [
            'methods' => 'POST',
            'callback' => [self::class, 'set_winner'],
            'permission_callback' => [self::class, 'validate_jwt_token'],
        ]);


    register_rest_route('raffles/v2', '/get-raffle-users', [
        'methods' => 'GET',
        'callback' => [self::class, 'get_raffle_users'],
        'permission_callback' => [self::class, 'validate_jwt_token'],
    ]);

          // A secure API endpoint that requires a valid JWT token
        // register_rest_route('raffles/v2', '/get-entries', [
        //     'methods' => 'GET',
        //     'callback' => [self::class, 'get_raffles_entries'],
        //     'permission_callback' => [self::class, 'validate_jwt_token'],
        // ]);

        // A secure API endpoint that requires a valid JWT token
        // register_rest_route('raffles/v2', '/get-raffles', [
        //     'methods' => 'GET',
        //     'callback' => [self::class, 'get_raffles'],
        //     'permission_callback' => [self::class, 'validate_jwt_token'],
        // ]);
    }

    /**
     * Generate JWT token based on user credentials
     */
    public static function generate_jwt_token(WP_REST_Request $request) {
        $username = sanitize_text_field($request->get_param('username'));
        $password = sanitize_text_field($request->get_param('password'));

        // Authenticate user
        $user = wp_authenticate($username, $password);
        if (is_wp_error($user)) {
            return new WP_Error('invalid_credentials', 'Invalid username or password.', ['status' => 403]);
        }

        // Generate JWT token
        $issued_at = time();
        $expiration_time = $issued_at + self::$token_expiration;

        $payload = [
            'iss' => get_bloginfo('url'),  // Issuer
            'iat' => $issued_at,           // Issued at
            'exp' => $expiration_time,     // Expiration time
            'data' => [
                'user_id' => $user->ID,
                'username' => $user->user_login,
            ]
        ];

        $token = JWT::encode($payload, self::$secret_key, 'HS256');

        return [
            'token' => $token,
            'expires_in' => self::$token_expiration,
        ];
    }

    /**
     * Validate the JWT token from the Authorization header
     */
    public static function validate_jwt_token(WP_REST_Request $request) {
        $auth_header = $request->get_header('Authorization');

        if (!$auth_header) {
            return new WP_Error('missing_token', 'Authorization header not found.', ['status' => 403]);
        }

        // Extract the token from the Authorization header
        list($token) = sscanf($auth_header, 'Bearer %s');

        if (!$token) {
            return new WP_Error('missing_token', 'Token not found.', ['status' => 403]);
        }

        try {
            JWT::decode($token, new Key(self::$secret_key, 'HS256'));
            return true; // Token is valid
        } catch (Exception $e) {
            return new WP_Error('c', 'Invalid token.', ['status' => 403]);
        }
    }

    /**
     * A secure API endpoint that requires a valid JWT token
     */

    // public static function get_raffles_entries(WP_REST_Request $request) {

        
    //     // The request has already been validated, so you can now access the endpoint securely
    //     return new WP_REST_Response([
    //         'entries' => [],
    //     ], 200);
    // }
     
    // public static function get_raffles(WP_REST_Request $request) {
    //     $raffles = [];

    //     $args = [
    //         'post_type' => 'goat_raffles',
    //         'posts_per_page' => -1,  
    //         'meta_query'     => array(
    //             array(
    //                 'key'     => '_goat_is_winner_selected',
    //                 'compare' => 'NOT EXISTS',
    //             ),
    //         ),
    //     ];

    //     $query = new WP_Query($args);
    //     if($query->have_posts()) {
    //         while($query->have_posts()) {
    //             $query->the_post();

    //             $raffles[get_the_ID()] = [
    //                 'name' => get_the_title(),
    //                 'meta' => get_post_meta(get_the_ID()),
    //                 'entries' => get_post_meta(get_the_ID(), '_goat_raffle_users', true)
    //             ];
    //         }
    //         wp_reset_postdata();
    //     }

    //     if(empty($raffles)) {
    //         return new WP_REST_Response([
    //             'error' => 'No raffles found.',
    //         ], 500);
    //     }


    //     // The request has already been validated, so you can now access the endpoint securely
    //     return new WP_REST_Response([
    //         'raffles' => $raffles,
    //     ], 200);
    // }

    public static function get_raffles(WP_REST_Request $request) {
        $raffles = [];
    
        $args = [
            'post_type' => 'goat_raffles',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'     => '_goat_is_winner_selected',
                    'compare' => 'NOT EXISTS',
                ),
            ),
        ];
    
        $query = new WP_Query($args);
        if($query->have_posts()) {
            while($query->have_posts()) {
                $query->the_post();
    
                $raffles[get_the_ID()] = [
                    'name' => get_the_title(),
                    'meta' => [
                        '_server_seed' => get_post_meta(get_the_ID(), '_server_seed', true),
                        '_nonce' => get_post_meta(get_the_ID(), '_nonce', true),
                        '_goat_type' => get_post_meta(get_the_ID(), '_goat_type', true),
                        '_goat_raffle_end_date' => get_post_meta(get_the_ID(), '_goat_raffle_end_date', true),
                    ],
                    // 'entries_count' => get_total_entries_by_raffle_id(get_the_ID()),
                ];
            }
            wp_reset_postdata();
        }
    
        if(empty($raffles)) {
            return new WP_REST_Response(['error' => 'No raffles found.'], 500);
        }
    
        return new WP_REST_Response(['raffles' => $raffles], 200);
    }

    public static function get_raffle(WP_REST_Request $request) {
        $raffle = [];
        $raffleId = $request->get_param('id');
    
        $raffle = [
            'id' => $request->get_param('id'),
            'name' => get_the_title($raffleId),
            'meta' => [
                '_server_seed' => get_post_meta($raffleId, '_server_seed', true),
                '_nonce' => get_post_meta($raffleId, '_nonce', true),
                '_goat_type' => get_post_meta($raffleId, '_goat_type', true),
                '_goat_raffle_end_date' => get_post_meta($raffleId, '_goat_raffle_end_date', true),
            ],
            'entries_count' => get_total_entries_by_raffle_id($raffleId),
        ];
    
        if(empty($raffle)) {
            return new WP_REST_Response(['error' => 'No raffles found.'], 500);
        }
    
        return new WP_REST_Response(['raffle' => $raffle], 200);
    }
    

    public static function set_winner(WP_REST_Request $request) {
        $raffleId = $request->get_param('raffle_id');
        $entry = $request->get_param('entry');

        update_post_meta($raffleId, '_goat_is_winner_selected', true);

        // global $wpdb;
        // $table_name = $wpdb->prefix . 'raffle_entries';
    
        // $entries = $wpdb->get_results(
        //     $wpdb->prepare(
        //         "SELECT * FROM (
        //             SELECT *, ROW_NUMBER() OVER (PARTITION BY raffle_id ORDER BY id) - 1 AS local_id
        //             FROM $table_name
        //         ) AS subquery
        //         WHERE raffle_id = %d AND local_id = %d",
        //         $raffleId,
        //         $entry
        //     ),
        // );

        $separate_db = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);

        // Define the table name
        $table_name = $separate_db->prefix . 'raffle_entries';

        // SQL for MySQL 5.6 workaround
        $sql = "
            SELECT * FROM (
                SELECT 
                    t.*, 
                    @row_number := IF(@current_raffle = t.raffle_id, @row_number + 1, 0) AS local_id,
                    @current_raffle := t.raffle_id
                FROM $table_name t
                CROSS JOIN (SELECT @row_number := -1, @current_raffle := NULL) vars
                WHERE t.raffle_id = %d
                ORDER BY t.id
            ) AS subquery
            WHERE local_id = %d;
        ";

        // Prepare and execute query
        $entries = $separate_db->get_results(
            $separate_db->prepare($sql, $raffleId, $entry) // Pass raffle ID and local entry ID
        );
        // $entries = $wpdb->get_results(
        //     $wpdb->prepare(
        //         "SELECT * FROM $table_name WHERE raffle_id = %d AND local_id = %d",
        //         $raffleId,
        //         $entry
        //     ),
        // );

        // $entries = $wpdb->get_row($wpdb->prepare(
        //     "SELECT main.*
        //      FROM (
        //          SELECT *, 
        //          (SELECT COUNT(*)
        //           FROM $table_name AS sub
        //           WHERE sub.raffle_id = main.raffle_id AND sub.id <= main.id
        //          ) - 1 AS local_id
        //          FROM $table_name AS main
        //          WHERE raffle_id = %d
        //      ) AS subquery
        //      WHERE subquery.local_id = %d",
        //     $raffleId,
        //     $entry
        // ), ARRAY_A);

        // goat_raffles_log_error('API WINNER raffle: ' . $raffleId);
        // goat_raffles_log_error('API WINNER entry: ' . $entry);
        // goat_raffles_log_error('API WINNER entries: ' . print_r($entries[0], true));

        $u = get_user_by('id', $entries[0]->user_id);

        $cls = $entries[0]->client_seed;
        $ses = get_post_meta($raffleId, '_server_seed', true);
        $nonce = get_post_meta($raffleId, '_nonce', true);
        $combinedSeed = $ses . $cls . $nonce;
        $hashedSeed = hash('sha256', $combinedSeed);

        $new_winner_post_id = wp_insert_post([
            'post_type' => 'previous_winners',  // Custom Post Type for winners
            'post_title' => 'Winner: ' . $u->display_name,
            'post_status' => 'publish',
            'meta_input' => [
                '_raffle_id' => $raffleId,   // Reference to the original raffle
                '_winner_name' => $u->first_name . ' ' . $u->last_name,
                '_winner_id' => $entries[0]->user_id,
                '_entry_number' => $entries[0]->entry_code,
                '_combined_seed' => $hashedSeed
            ],
        ]);

        include realpath(dirname(__FILE__) . '/../emails/class-goat-emails.php');
        include realpath(dirname(__FILE__) . '/../emails/class-goat-sms.php');
        $Goat_Email_Sender = new Goat_Email_Sender();
        $Goat_Email_Sender->send_email('minor_prize_won', 'vladarduino@gmail.com', [
            'first_name' => $u->first_name,
            'prize_name' => get_the_title($raffleId),
            'subject' => "You're A Goat Club Winner, Congratulations!"
        ]);

        $Goat_Sms = new Goat_Sms();
        $response = $Goat_Sms->send_message('minor_prize_won', '+18777804236', [
            'first_name' => $u->first_name,
            'prize_name' => get_the_title($raffleId),
        ]);

        $start_time = strtotime('+1 day'); // Start one day after today
        wp_schedule_event($start_time, 'weekly', 'send_weekly_email_reminder', [$u->first_name, uniqid('reminder_', true), 'vladarduino@gmail.com', '+18777804236', $raffleId, $new_winner_post_id]);


        return new WP_REST_Response([
            'winner_name' => $u->display_name,
            'entry_number' => $entries[0]->entry_code,
            'combined_seed' => $hashedSeed
        ], 200);
    }
    
    public static function get_raffle_users(WP_REST_Request $request) {
        $raffle_id = $request->get_param('raffle_id');
        $page = (int) $request->get_param('page') ?: 1;
        $per_page = (int) $request->get_param('per_page') ?: 100; // Adjust batch size as needed
    
        $users = get_post_meta($raffle_id, '_goat_raffle_users', true) ?: [];
        $total_users = count($users);
        $users = array_slice($users, ($page - 1) * $per_page, $per_page);
    
        return new WP_REST_Response([
            'users' => $users,
            'total_users' => $total_users,
            'page' => $page,
            'per_page' => $per_page,
        ], 200);
    }
    
}

// Hook into REST API initialization
add_action('rest_api_init', ['Goat_API', 'register_routes']);
