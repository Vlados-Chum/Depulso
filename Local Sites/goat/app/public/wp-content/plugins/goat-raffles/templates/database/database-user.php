<tr>
    <td><?php echo $user->data->display_name ?></td>
    <td><?php echo $user->data->user_email ?></td>
    <td><?php echo get_user_meta($user->ID, 'billing_phone', true) ?></td>
    <td><?php _e('Tier') ?></td>
    <td>
        <button class="database-user-button" data-user="<?php echo $user->ID ?>"><?php _e('View') ?></a>
    </td>
</tr>