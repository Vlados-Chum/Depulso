<?php
	$this_id='gt_b14_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b14" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <div id="tierList"></div>
    <div class="container gt_b14__container">
            <?php 
                // title
                get_template_part('template_part/flexible/flexible', 'title', [
                    'tag' => get_sub_field('title_tag'),
                    'title' => get_sub_field('title'),
                    'class' => 'gt_b14__title h2'
                ]);
            ?>
        <div class="gt_b14__text text">
            <?php the_sub_field('membership_text') ?>
        </div>
        <div class="goat-yearly__subscription">
            <p class="goat-yearly__subscription-text"><?php _e('Monthly') ?></p>
            <?php 
                // title
                get_template_part('template_part/functional/functional', 'switcher', [
                    'class' => 'gt_b14__switcher',
                    'monthly_id' => 'gt-b14-monthly',
                    'yearly_id' => 'gt-b14-yearly',
                ]);
            ?>
            <p class="goat-yearly__subscription-text">
                <?php _e('Yearly') ?>
                <span><?php _e('save up to 20%') ?></span>
            </p>
        </div>
        <?php echo do_shortcode('[goat_products_shortcode class="gt_b14__list" mode="sign-up" monthly_id="gt-b14-monthly" yearly_id="gt-b14-yearly"]') ?>
    </div>
</section>

<section class="entry-calculator">
    <div class="container">
        <h2 class="entry-calculator__title">
            <?php _e('Entry Calculator') ?>
        </h2>
        <p class="entry-calculator__description">
            <?php _e('Calculate your entries by subscription duration.') ?>
        </p>
        <div class="entry-calculator__warning">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <g clip-path="url(#clip0_4139_70537)">
                    <circle cx="10.0003" cy="9.99984" r="8.33333" stroke="#DEFF31" stroke-width="1.5"/>
                    <path d="M10 14.1667V9.16675" stroke="#DEFF31" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="0.833333" cy="0.833333" r="0.833333" transform="matrix(1 0 0 -1 9.16699 7.5)" fill="#DEFF31"/>
                </g>
                <defs>
                    <clipPath id="clip0_4139_70537">
                    <rect width="20" height="20" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
            <p>Entries continue to increase after <span>24 months</span>.</p>
        </div>
        <div id="monthly_calculator_mobile" class="entry-calculator__box active">
            <div class="range">
                <div class="value"><?php _e('12 mo') ?></div>
                <div class="range-slider">
                    <input
                    type="range"
                    min="0"
                    max="24"
                    value="12"
                    class="range-input"
                    step="3"
                    />
                    <div class="sliderticks">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span class="active"></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    </div>
                </div>
            </div>
            <ul class="entry-calculator__list">
                <?php 
                    $products = new WP_Query([
                        'post_type' => 'product',
                        'posts_per_page' => -1,
                        'meta_key'       => '_price',
                        'orderby'        => 'meta_value_num',
                        'order'          => 'ASC',
                        'meta_query'     => array(
                            array(
                                'key'     => '_raffles_interval',
                                'compare' => 'EQUALS',
                                'value' => 'month'
                            ),
                        ),
                    ]);

                    if($products->have_posts()):
                ?>
                <?php while ($products->have_posts()) : $products->the_post();
                    $product = wc_get_product(get_the_ID());
                    if($product->get_type() === 'goat_subscription') : 
                 ?>
                    <li class="entry-calculator__item">
                        <h3 class="entry-calculator__item-title"><?php echo $product->get_name(); ?></h3>
                        <div class="entry-calculator__item-info">
                            <span class="entry-calculator__item-number" data-inital="<?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0]; ?>">
                                <?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0] * 12; ?>
                            </span>
                            <p class="entry-calculator__item-text"><?php _e('entries per draw')?></p>
                        </div>
                    </li>
                    <?php endif; ?>
                <?php endwhile; wp_reset_postdata() ?>
                <?php endif; ?>
            </ul>
        </div>
        <div id="yearly_calculator_mobile" class="entry-calculator__box" style="display: none;">
            <div class="range">
                <div class="value"><?php _e('1 year') ?></div>
                <div class="range-slider">
                    <input type="range" min="1" max="3" value="1" class="range-input"
                    step="1"
                    />
                    <div class="sliderticks">
                    <span class="active"></span>
                    <span></span>
                    <span></span>
                    </div>
                </div>
            </div>
            <ul class="entry-calculator__list">
                <?php 
                    $products = new WP_Query([
                        'post_type' => 'product',
                        'posts_per_page' => -1,
                        'meta_key'       => '_price',
                        'orderby'        => 'meta_value_num',
                        'order'          => 'ASC',
                        'meta_query'     => array(
                            array(
                                'key'     => '_raffles_interval',
                                'compare' => 'EQUALS',
                                'value' => 'year'
                            ),
                        ),
                    ]);

                    if($products->have_posts()):
                ?>
                <?php while ($products->have_posts()) : $products->the_post();
                    $product = wc_get_product(get_the_ID());
                    if($product->get_type() === 'goat_subscription') : 
                 ?>
                    <li class="entry-calculator__item">
                        <h3 class="entry-calculator__item-title"><?php echo $product->get_name(); ?></h3>
                        <div class="entry-calculator__item-info">
                            <span class="entry-calculator__item-number" data-inital="<?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0]; ?>">
                                <?php echo get_post_meta(get_the_ID(), '_goat_entries_table', true)[0]; ?>
                            </span>
                            <p class="entry-calculator__item-text"><?php _e('entries per draw')?></p>
                        </div>
                    </li>
                    <?php endif; ?>
                <?php endwhile; wp_reset_postdata() ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</section>

<script>
    const monthlyCalculator = document.getElementById("monthly_calculator_mobile");
    const yearlyCalculator = document.getElementById("yearly_calculator_mobile");
    const switcher = document.querySelector(".gt_b14__switcher input");

    function updateSliderValues(calculatorBox) {
        const numbers = calculatorBox.querySelectorAll('.entry-calculator__item-number');
        const range = calculatorBox.querySelector('.range');
        const value = range.querySelector('.value');
        const slider = range.querySelector('input');
        const ticks = range.querySelectorAll('.sliderticks span');

        function updateEntries(tempSliderValue) {
            if (tempSliderValue == 0) tempSliderValue = 1;

            if (calculatorBox === yearlyCalculator) {
                value.textContent = tempSliderValue + ' year';
                // Yearly gradient: 1 year (0%), 2 years (50%), 3 years (100%)
                let progress = ((tempSliderValue - 1) / 2) * 100;
                slider.style.background = `linear-gradient(to right, #753BFD ${progress}%, transparent ${progress}%)`;
            } else {
                value.textContent = tempSliderValue + ' mo';
                // Monthly gradient: standard linear scale
                let maxValue = parseInt(slider.max, 10);
                let progress = (tempSliderValue / maxValue) * 100;
                slider.style.background = `linear-gradient(to right, #753BFD ${progress}%, transparent ${progress}%)`;
            }

            numbers.forEach(number => {
                number.textContent = number.dataset.inital * tempSliderValue;
            });

            ticks.forEach((tick, i) => {
                tick.classList.toggle('active', i === tempSliderValue / slider.step);
            });
        }

        updateEntries(slider.value);

        slider.addEventListener("input", (event) => {
            updateEntries(event.target.value);
        });
    }

    function toggleCalculator() {
        if (switcher.checked) {
            monthlyCalculator.style.display = "none";
            yearlyCalculator.style.display = "block";
            updateSliderValues(yearlyCalculator);
            document.querySelector(".entry-calculator__warning p span").textContent = "3 years";
        } else {
            monthlyCalculator.style.display = "block";
            yearlyCalculator.style.display = "none";
            updateSliderValues(monthlyCalculator);
            document.querySelector(".entry-calculator__warning p span").textContent = "24 months";
        }
    }

    switcher.addEventListener("change", toggleCalculator);

    // Ensure values are set correctly on page load
    toggleCalculator();
</script>