<div class="migration-status">
    <h3>Migration Status:</h3>
    <div id="status-message">No migration started yet.</div>
</div>

<div class="migration-btns">
    <a href="?page=goat_migration_tool&start-migration=users&index=1" class="migration-btn" data-type="users">Start Users Migration</a>
    <a href="?page=goat_migration_tool&start-migration=feedback&index=1" class="migration-btn" data-type="feedback">Start Feedback Migration</a>
    <!-- <a href="?page=goat_migration_tool&start-migration=entries&index=1" class="migration-btn" data-type="entries">Start Raffles Migration</a> -->
    <a href="?page=goat_migration_tool&start-migration=winners&index=1" class="migration-btn" data-type="winners">Start Winners Migration</a>
    <a href="?page=goat_migration_tool&start-migration=stripe&index=1" class="migration-btn" data-type="stripe">Start Stripe Migration</a>
</div>


<?php
if (isset($_GET['start-migration'])) {
    $type = $_GET['start-migration'];
    $index = $_GET['index'] ?? 1;
    
    wp_schedule_single_event(time(), 'goat_migration_batch', [$type, $index]);
    echo "<script>
            document.getElementById('status-message').innerText = 'Migration started for {$type}, batch {$index}. Please wait...';
            document.getElementById('status-message').classList.add('loading');
          </script>";
}
?>

<style>
    .migration-status {
        margin-bottom: 20px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #f9f9f9;
        font-family: Arial, sans-serif;
    }

    .migration-status h3 {
        margin: 10px 0 10px;
    }

    #status-message {
        font-size: 16px;
        color: #555;
    }

    #status-message.loading {
        color: #007bff;
        font-weight: bold;
    }

    #status-message.completed {
        color: #28a745;
        font-weight: bold;
    }

    .migration-btns {
        margin-top: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .migration-btn {
        cursor: pointer;
        background:#ad00ff;
        padding: 10px 20px;
        color: #fff !important;
        font-weight: 500;
        border: none;
        text-decoration: none;
    }

    .migration-btn:disabled {
        background-color: #6c757d;
        cursor: not-allowed;
    }
</style>