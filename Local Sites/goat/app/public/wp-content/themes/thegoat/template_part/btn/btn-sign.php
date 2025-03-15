<?php 
    extract($args); 
    if(empty($text)) { return; }
    if(empty($class)) { $class = ''; }
?>

<a data-anim-size="163" class="btn-sign anim-btn <?php echo $class ?>" href="<?php echo $link ?>">
    <span class="text-span">
        <?php echo $text ?>
    </span>
    <span class="icon">
        <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10.125 8.25L12.875 11L10.125 13.75" stroke="#121012" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M2.33325 11C2.33325 6.67877 2.33325 4.51817 3.67568 3.17574C5.01811 1.83331 7.17871 1.83331 11.4999 1.83331C15.8211 1.83331 17.9817 1.83331 19.3242 3.17574C20.6666 4.51817 20.6666 6.67877 20.6666 11C20.6666 15.3212 20.6666 17.4818 19.3242 18.8242C17.9817 20.1666 15.8211 20.1666 11.4999 20.1666C7.17871 20.1666 5.01811 20.1666 3.67568 18.8242C2.33325 17.4818 2.33325 15.3212 2.33325 11Z" stroke="#121012" stroke-width="1.5"/>
        </svg>
    </span>
</a>