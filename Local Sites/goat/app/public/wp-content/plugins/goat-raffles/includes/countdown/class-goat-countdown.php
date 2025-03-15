<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_countdown') ) :
    class Goat_countdown {
        private $startDate;
        private $endDate;
        private $raffleId;
        private $isSingle;

        public function __construct($startDate, $endDate, $raffleId, $isSingle = false) {
            $this->startDate = $startDate;
            $this->endDate = $endDate;
            $this->raffleId = $raffleId;
            $this->isSingle = $isSingle;
        }

        public function init() {
            $status = $this->checkStatus($this->startDate, $this->endDate);
          
            extract([
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
                'raffleId' => $this->raffleId,
                'isSingle' => $this->isSingle
            ]);

            ob_start();
            if($status) {
                include realpath(dirname(__FILE__) . '/../../templates/countdown/goat-countdown.php');
            }

            if($status) {
                $this->assignScripts([
                    'startDate' => $this->startDate,
                    'endDate' => $this->endDate,
                    'raffleId' => $this->raffleId,
                    'isSingle' => $this->isSingle
                ]);
            }   

            return [
                'status' => $status,
                'content' => ob_get_clean()
            ];
        }

        public function checkStatus($startDate, $endDate) {
            // TODO
            return true;
        }

        public function assignScripts($info) {
            ?>
            <script id="goat-countdown-script-single-<?php echo $info['raffleId'] ?>">
                const timer<?php echo $info['raffleId'] ?> = new RealTimeTimer('#goat-countdown-<?php echo $info['raffleId'] ?>', '<?php echo $info['startDate'] ?>', '<?php echo $info['endDate'] ?>', <?php echo $info['raffleId'] ?>, '<?php echo wp_create_nonce('get_winner') ?>', <?php echo $info['isSingle'] ?>)
            </script>
            <?php
        }   
    }
endif;