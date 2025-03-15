<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_Sms') ) :
    class Goat_Sms {
        public function __construct() {

        }

        public function send_message($sms_type, $to, $data) {
            $accountSid = get_option('accountSid'); // Twilio Account SID
            $authToken = get_option('auth_token'); // Twilio Auth Token
            $from = '+12346010947'; // Twilio phone number
            $url = "https://api.twilio.com/2010-04-01/Accounts/$accountSid/Messages.json";
        
            // $message = get_option("custom_email_{$sms_type}_content");
            // $message = $this->replace_placeholders($message, $data);
            $message = 'test message';
        
            $postData = [
                'To' => $to,
                'From' => $from,
                'Body' => $message,
            ];
        
            $ch = curl_init();
        
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERPWD, "$accountSid:$authToken");
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Ignore SSL issues (for testing)
        
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Get HTTP response code
            $curlError = curl_error($ch);
        
            curl_close($ch);
        
            // 📝 Log the request and response for debugging
            error_log("🚀 Twilio API Request: " . print_r($postData, true));
            error_log("🔗 API URL: " . $url);
            error_log("📨 Twilio API Response: " . $response);
            error_log("✅ HTTP Status Code: " . $httpCode);
        
            if (!empty($curlError)) {
                error_log("❌ cURL Error: " . $curlError);
                return "cURL Error: $curlError";
            }
        
            return json_decode($response, true);
        }
        
        private function replace_placeholders($content, $data) {
            foreach ($data as $key => $value) {
                $content = str_replace("{" . strtoupper($key) . "}", $value, $content);
            }

            return $content;
        }
    }
endif;