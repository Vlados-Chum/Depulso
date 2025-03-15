<!-- <h2>
    <?php 
        $ifStarted = $startDate > date('Y-m-d H:i:s');
        echo ($ifStarted ? 'Draw starts in:' : 'Draw closes in:');
    ?>
</h2> -->
<?php 
    date_default_timezone_set('Australia/Sydney');
    $now = new DateTime("now", new DateTimeZone('Australia/Sydney')); 
?>
<div class="goat-countdown" id="goat-countdown-<?php echo $raffleId ?>">
        <?php if($endDate < $now->format('Y-m-d\TH:i')) : ?>
            <?php
                if($isSingle) {
                    echo '<div><div class="num"><span>0</span></div> Days</div> <div><div class="num"><span>0</span></div> Hours</div> <div><div class="num"><span>0</span></div> Mins</div> <div><div class="num"><span>0</span></div> Sec</div>';
                } else {
                    echo '0d : 0h : 0m : 0s';
                }    
            ?>
        <?php else : 
        // date_default_timezone_set('Australia/Sydney');
        $end = strtotime($endDate);
        $time = new DateTime("now", new DateTimeZone('Australia/Sydney'));
        $secondsLeft = $end - strtotime($time->format('d.m.Y, H:i:s'));
        $days = floor($secondsLeft / (60*60*24)); // here the brackets
        $hours = floor(($secondsLeft - ($days*60*60*24)) / (60*60)); // and here too
        $minutes = floor(($secondsLeft - ($days * 60 * 60 * 24) - ($hours * 60 * 60)) / 60); // Calculate the number of minutes
        $seconds = $secondsLeft - ($days * 60 * 60 * 24) - ($hours * 60 * 60) - ($minutes * 60); // Calculate the number of seconds

        if($isSingle) {
            echo '<div><div class="num"><span>' . $days . '</span></div> Days</div> <div><div class="num"><span>' . $hours . '</span></div> Hours</div> <div><div class="num"><span>' . $minutes . '</span></div> Mins</div> <div><div class="num"><span>' . $seconds . '</span></div> Sec</div>';
        } else {
            echo $days .'d : ' . $hours . 'h : ' . $minutes . "m : " . $seconds . "s";
        }

        endif ?>
</div>