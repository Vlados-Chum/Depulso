<?php 
    extract($args);
    $inputId = uniqid();
?>

<div class="<?php echo $class ?> switcher" data-monthly="<?php echo $monthly_id ?>" data-yearly="<?php echo $yearly_id ?>">
    <input type="checkbox" id="switcherInput-<?php echo $inputId ?>" <?php echo ($is_yearly === 'year') ? 'checked' : ''; ?>>
    <label for="switcherInput-<?php echo $inputId ?>" class="switcher__label">
    </label>
</div>