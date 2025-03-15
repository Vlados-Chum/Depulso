<?php 
    extract($args); 
    if(empty($text)) { return; }
    if(empty($class)) { $class = ''; }
?>

<a data-anim-size="108" class="btn-register anim-btn <?php echo $class ?>" href="<?php echo $link ?>">
    <span>
        <?php echo $text ?>
    </span>
</a>