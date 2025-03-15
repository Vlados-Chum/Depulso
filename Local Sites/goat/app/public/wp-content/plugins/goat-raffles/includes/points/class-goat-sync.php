<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_sync') ) :
    class Goat_sync {
        public function __construct() {
        
        }

        public function custom_rest_create_user($user_data) {
            // URL of the remote WordPress site's REST API endpoint for creating users
            $url = 'https://thegoat-shop.onyxer.agency/wp-json/wp/v2/users';
        
            // Authentication credentials (use an application password or other authentication method)
            $username = 'goat-admin';
            $password = 'v8bg rvWu EIhl ndrT 0DXv qE6P';
            $auth = base64_encode("$username:$password");
        
            // Prepare the request
            $response = wp_remote_post($url, array(
                'method'    => 'POST',
                'body'      => json_encode($user_data),
                'headers'   => array(
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Basic ' . $auth,
                ),
            ));
        
              // Handle the response
              if (is_wp_error($response)) {
                goat_raffles_log_error($response->get_error_message());
                return ['error' => $response->get_error_message()];
            }
        
            $response_body = wp_remote_retrieve_body($response);
            $result = json_decode($response_body, true);
        
            if ($result['id']) {
                return ['id' => $result['id']];
            } else {
                goat_raffles_log_error('Error using REST api to sync users:' . print_r($result, true));
                return ['error' => $response_body];
            }
        } 

        public function custom_rest_update_user($user_data) {
            // URL of the remote WordPress site's REST API endpoint for creating users
            $url = 'https://thegoat-shop.onyxer.agency/wp-json/wp/v2/users/' . $user_data['id'];
        
            // Authentication credentials (use an application password or other authentication method)
            $username = 'goat-admin';
            $password = 'v8bg rvWu EIhl ndrT 0DXv qE6P';
            $auth = base64_encode("$username:$password");
            // goat_raffles_log_error(print_r($user_data, true));
            // goat_raffles_log_error(print_r($url, true));
        
        
            // Prepare the request
            $body = json_encode(
                    ['meta' => [
                        'points' => (string) $user_data['points'],
                        'tier' => '',
                    ]
                ]
            );

            if($user_data['tier']) {
                $body = json_encode(
                    [
                        'meta' => [
                            'points' => (string) $user_data['points'],
                            'tier' => (string) $user_data['tier'],
                        ]
                    ]
                );
            }
            $response = wp_remote_post($url, array(
                'method'    => 'POST',
                'body'      => $body,
                'headers'   => array(
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Basic ' . $auth,
                ),
            ));
        
            // Handle the response
            if (is_wp_error($response)) {
                goat_raffles_log_error($response->get_error_message());
                return ['error' => $response->get_error_message()];
            }
        
            $response_body = wp_remote_retrieve_body($response);
            
            $result = json_decode($response_body, true);
            // goat_raffles_log_error(print_r($response_body, true));
            // goat_raffles_log_error(print_r($result, true));

            
        
            if ($result['id']) {
                return ['id' => $result['id']];
            } else {
                goat_raffles_log_error('Error using REST api to update points:' . print_r($result, true));

                return ['error' => $response_body];
            }
        } 
    }
endif;