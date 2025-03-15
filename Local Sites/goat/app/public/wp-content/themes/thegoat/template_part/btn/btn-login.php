<?php 
    extract($args); 
    if(empty($text)) { return; }
    if(empty($class)) { $class = ''; }
?>

<a class="btn-login <?php echo $class ?>" href="<?php echo $link ?>">
    <span>
        <?php echo $text ?>
    </span>
</a>