<div class="goat-raffles-wrap__customers" data-user="<?php echo $user->ID ?>">
    <div class="goat-raffles-wrap__controls">
        <a href="?page=goat_database_settings" class="goat-raffles-wrap__back"><?php _e('Go back')?></a>
        <button onclick="exportTableToCSV('customers.csv', '#raffles-customers-table-<?php echo $user->ID ?>')"><?php _e('To csv') ?></button>
    </div>
    <table class="goat-raffles-wrap__customers-table goat-raffles-wrap__table" id="raffles-customers-table-<?php echo $user->ID ?>">
        <thead>
            <tr>
                <th><?php _e('User')?></th>
                <th><?php _e('Email')?></th>
                <th><?php _e('Phone') ?></th>
                <th><?php _e('Tier') ?></th>
                <th><?php _e('Entries') ?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <?php echo ($user->data->display_name) ?>
                </td>
                <td>
                    <?php _e('Email:') ?></strong> <?php echo $user->data->user_email ?>
                </td>
                <td>
                    <?php _e('Phone:') ?></strong> <?php echo get_user_meta($user->ID, 'billing_phone', true) ?>
                </td>
                <td><?php echo get_the_title(get_user_meta($user->ID, '_tier_id', true)) ?></td>
                <td><?php echo get_user_meta($user->ID, '_raffles_entries', true) ?></td>
            </tr>
        </tbody>
    </table>
</div>

<?php

try {
    if (class_exists('WC_Payment_Gateway')) {
        require_once realpath(dirname(__FILE__) . '/../../includes/checkout/class-goat-payments.php');
        $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
    } else {
        goat_raffles_log_error("Couldn't retreive stripe credentials");
    }

    $stripe = new \Stripe\StripeClient($Goat_Stripe_Gateway->secret_key_live);
    $customer_id =get_user_meta($user->ID, '_stripe_customer_id', true); 

    // Fetch all subscriptions for the customer
    $subscriptions = $stripe->subscriptions->all([
        'customer' => $customer_id,
        'status' => 'all',
        'limit' => 100, // Adjust limit as needed
    ]);

    ?>
        <style>
            .status-paid {
                color: #DEFF31 !important;
                font-weight: bold;
            }
            .status-retrying, .status-failed {
                color: red !important;
                font-weight: bold;
            }
            .status-open {
                color: orange !important;
                font-weight: bold;
            }
            .intro {
                color: #fff;
                padding: 15px;
                border: 1px solid #222;
                border-radius: 15px;
                margin: 0 auto;
                max-width: 500px;
                text-align: center;
                margin-top: 20px;
            }
            .intro h2 {
                color: #fff !important;
            }
        </style>
        <?php if (!empty($subscriptions->data)) : ?>
            <?php foreach ($subscriptions->data as $subscription) : ?>
                <div class="intro">
                    <h2>Subscription: <?= htmlspecialchars($subscription->id) ?></h2>
                    <p><strong>Status:</strong> <?= htmlspecialchars($subscription->status) ?></p>
                    <p><strong>Frequency:</strong> <?= htmlspecialchars(ucfirst($subscription->plan->interval)) ?></p>
                    <p><strong>Amount:</strong> <?= number_format($subscription->plan->amount / 100, 2) ?> <?= strtoupper($subscription->plan->currency) ?></p>
                </div>

                <?php
                // Fetch invoices for this subscription
                $invoices = $stripe->invoices->all([
                    'subscription' => $subscription->id,
                    'limit' => 100,
                ]);
                ?>
                <?php if (!empty($invoices->data)) : ?>
                    <table class="goat-raffles-wrap__table">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Frequency</th>
                                <th>Invoice Number</th>
                                <th>Created</th>
                                <th>Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invoices->data as $invoice) : ?>
                                <tr>
                                    <td><?= number_format($invoice->total / 100, 2) ?> <?= strtoupper($invoice->currency) ?></td>
                                    <td class="status-<?= htmlspecialchars($invoice->status) ?>"><?= htmlspecialchars(ucfirst($invoice->status)) ?></td>
                                    <td><?= htmlspecialchars(ucfirst($subscription->plan->interval)) ?></td>
                                    <td><?= htmlspecialchars($invoice->number) ?></td>
                                    <td><?= date('M j, g:i A', $invoice->created) ?></td>
                                    <td><?= isset($invoice->due_date) ? date('M j, g:i A', $invoice->due_date) : '—' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p>No invoices found for this subscription.</p>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else : ?>
            <p>No subscriptions found for this customer.</p>
        <?php endif; ?>
    <?php
} catch (\Exception $e) {
    die('Error: ' . $e->getMessage());
}
?>