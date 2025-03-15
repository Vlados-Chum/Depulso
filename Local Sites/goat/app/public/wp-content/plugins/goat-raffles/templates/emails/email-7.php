<?php
    ob_start();
?>
<div class="btn-wrap" style="text-align: center; margin: 40px 0 20px;">
    <table role="presentation" border="0" cellspacing="0" cellpadding="0" align="center">
        <tr>
            <td align="center" bgcolor="#AFCA1F" style="border-radius: 12px;">
                <a class="btn" href="<?php echo get_home_url() ?>/myaccount"
                   style="display: inline-block; padding: 10px 22px; border-radius: 12px; font-size: 16px; font-weight: 600; text-decoration: none; color: #121012 !important; background: linear-gradient(90deg, #DEFF31 0%, #AFCA1F 100%); box-shadow: 4px 4px 15px 0px rgba(0, 0, 0, 0.10), 1px 1px 10px -1px #FFF inset;">
                    <span class="text" style="vertical-align: middle">
                        <?php _e('Log In to Your Account') ?>
                    </span>
                    <img class="icon" src="<?php echo get_template_directory_uri() ?>/assets/img/btn-icon2.png" width="22"
                         height="22"  style="display: inline-block; margin-left: 8px; width: 22px; height: 22px;margin-bottom: 6px; vertical-align: middle" />
                </a>
            </td>
        </tr>
    </table>
</div>
<?php 
    $buttonHTML = ob_get_clean();
    $text = str_replace('[button]', $buttonHTML, $text);
    echo $text;
?>

<div class="content__last" style="margin-top: 150px; font-size: 18px; line-height: 1.2; color: #fff;">
    <p style="margin: 0"><?php _e('Give us a shout if you need a hand.') ?></p>
    <p style="margin: 15px 0 0 0"><?php _e('As always, GLHF') ?></p>
    <p style="margin: 15px 0 0 0 "><?php _e('Goat Team') ?></p>
</div>