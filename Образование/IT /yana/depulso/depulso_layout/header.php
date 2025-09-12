<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Depulso</title>
  <?php wp_head(); ?>
  <?php the_css_blocks(); ?>

</head>
<body <?php body_class() ?> id="top">
  <div class="wrapper">
    <header id="top" class="header">
      <div class="header__container">
        <div class="header__logo">
          <?php echo the_custom_logo(); ?>
        </div>
        <button class="header__burger">
          <span></span>
        </button>
        <div class="header__box">
          <?php wp_nav_menu(
            [
              'theme_location' => 'headerMenu',
              'container' => 'nav',
              'container_class' => 'header__menu',
              'menu_class' => 'menu__list',
            ]
          );
          ?>
        </div>
      </div>
    </header>
    <main>
        
        
    
