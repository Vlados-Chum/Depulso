
<div class="migration-btns" style="margin-bottom: 20px;">
    <?php
        $disabled = [false, true, true, true, true];
        $parametrs = ['start-users-migration', 'start-feedback-migration', 'start-entries-migration', 'start-winners-migration', 'stripe-migration'];
        
        foreach($parametrs as $i => $param) {
            if(isset($_GET[$param])) {
                foreach($disabled as $index => $item) {
                    $disabled[$index] = $index !== $i + 1;
                }
            }
        }
    ?>

    <a <?php echo ($disabled[0] ? 'disabled' : '') ?> href="?page=goat_migration_tool&start-users-migration=true&index=1">Start users migration</a>
    <a <?php echo ($disabled[1] ? 'disabled' : '') ?> href="?page=goat_migration_tool&start-feedback-migration=true&index=1">Start feedback migration</a>
    <a <?php echo ($disabled[2] ? 'disabled' : '') ?> href="?page=goat_migration_tool&start-entries-migration=true&index=1">Start raffles migration</a>
    <a <?php echo ($disabled[3] ? 'disabled' : '') ?> href="?page=goat_migration_tool&start-winners-migration=true&index=1">Start winners migration</a>
    <a <?php echo ($disabled[4] ? 'disabled' : '') ?> href="?page=goat_migration_tool&stripe-migration=true&index=1">Stripe migration</a>
    
    <?php echo $_GET['index'] ?>
</div>
<span style="display: none; float: left; margin-top: 20px; visibility: visible" class="spinner"></span> <!-- Add this spinner class where you want it to appear-->
<script>
    const btns = document.querySelectorAll('.migrations-btns a')
    btns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            document.querySelector('.spinner').style.display = 'block'
        })
    })
</script>
<?php
    set_time_limit(10000);
    global $wpdb;
    
    // DATABASE 1 CONFIG
    $db1_config = [
        'servername' => DB_HOST,
        'username' => "chf8fee70e_goat_shitttttt",
        'password' => "xyY3YtmOKn",
        'dbname' => "chf8fee70e_goat_shitttttt"
    ];

    // DATABASE 2 CONFIG
    $db2_config = [
        'servername' => DB_HOST,
        'username' => DB_USER,
        'password' => DB_PASSWORD,
        'dbname' => DB_NAME
    ];

    // USER META FIELDS FOR MIGRATION
    $fields = [
        "nickname" => "nickname",
        "first_name" => "first_name",
        "last_name" => "last_name",
        "phone" => "phone",
        "address" => "address",
        "city" => "city",
        "state_id" => "state_id",
        "country_id" => "country_id",
        "postcode" => "postcode",
        "customer_id" => "_stripe_customer_id",
        "subscription_id" => "_goat_subscription_active",
        "is_subscribed" => "is_subscribed",
        "start_date" => "start_date",
        "renewal_date" => "renewal_date",
        "invoice_id" => "invoice_id",
        "SERVMASK_PREFIX_capabilities" => $wpdb->prefix . "capabilities",
        "SERVMASK_PREFIX_user_level" => $wpdb->prefix . "user_level",
    ];

    // Initialize and execute the migration
    include realpath(dirname(__FILE__) . '/../../includes/utils/class-goat-migration-tool.php');
    $migration = new Goat_User_migration($db1_config, $db2_config, $fields, 'skkey');
    
    // DO NOT LAUNCH!!!! NOT FINISIHED 
    // ===============================
    $values = [
       'start-users-migration', 
       'start-feedback-migration', 
       'start-entries-migration', 
       'start-winners-migration', 
       'stripe-migration', 
    ];
    $iteration = $_GET['index'];

    foreach($values as $value) {
        if(isset($_GET[$value])) {
            $migration->execute($value, $iteration);
        }
    }
    // ===============================
    // DO NOT LAUNCH!!!! NOT FINISIHED
?>

<!-- styles -->
<style>
    .migration-btns a {
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #000;
        text-decoration: none;
        margin: 5px;
        color: #000
    }
    .migration-btns {
        margin-top: 20px;
    }
    .migration-btns a[disabled] {
        opacity: 0.4;
        pointer-events: none;
    }
</style>