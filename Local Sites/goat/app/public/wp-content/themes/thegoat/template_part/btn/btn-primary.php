<?php 
    extract($args); 
    if(empty($text)) { return; }
    if(empty($class)) { $class = ''; }
?>

<a data-anim-size="163" class="btn-primary anim-btn <?php echo $class ?>" href="<?php echo $link ?>">
    <span class="text-span">
        <?php echo $text ?>
    </span>
</a>