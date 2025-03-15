<?php
	$this_id='gt_b17_'.$args['wmns_flax_counter'];
    $ptm = get_sub_field('pt_m');
    $pbm = get_sub_field('pb_m');
    $pt = get_sub_field('pt');
    $pb = get_sub_field('pb');
    $mStyle = 'style="padding-top:'.$ptm.'px;padding-bottom:'.$pbm.'px;"';
    $dStyle = 'style="padding-top:'.$pt.'px;padding-bottom:'.$pb.'px;"';
?>

<section id="<?php echo $this_id ?>" class="gt_b17" <?php echo wp_is_mobile() ? $mStyle : $dStyle; ?>>
    <!-- <div class="gt_b17__decor gt_b17__decor--1"></div>
    <div class="gt_b17__decor gt_b17__decor--2"></div>
    <div class="gt_b17__decor gt_b17__decor--3"></div>
    <div class="gt_b17__decor gt_b17__decor--4"></div>
    <div class="gt_b17__decor gt_b17__decor--5"></div> -->

    <?php 
        // $image1 = get_sub_field('image_1');
        // $image2 = get_sub_field('image_2');

        // echo wp_get_attachment_image($image1, 'full', false, ['class' => 'gt_b17__img gt_b17__img_1']);
        // echo wp_get_attachment_image($image2, 'full', false, ['class' => 'gt_b17__img gt_b17__img_2']);
    ?>

    <div class="container gt_b17__container">
        <?php 
            // title
            get_template_part('template_part/flexible/flexible', 'title', [
                'tag' => get_sub_field('title_tag'),
                'title' => get_sub_field('title'),
                'class' => 'gt_b17__title h1'
            ]);
        ?>
        <div class="gt_b17__text">
            <?php the_sub_field('text') ?>
        </div>
        <?php
            $shortcode = get_sub_field('shortcode');
            if (!empty($shortcode)) {
                echo do_shortcode($shortcode);
            }
        ?>
    </div>
</section>

<div class="gt_b17__modal">
    <div class="gt_b17__modal-body">
        <button class="gt_b17__modal-close">
        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_3742_22507)">
<path d="M1 16C1 8.92893 1 5.3934 3.1967 3.1967C5.3934 1 8.92893 1 16 1C23.0711 1 26.6066 1 28.8033 3.1967C31 5.3934 31 8.92893 31 16C31 23.0711 31 26.6066 28.8033 28.8033C26.6066 31 23.0711 31 16 31C8.92893 31 5.3934 31 3.1967 28.8033C1 26.6066 1 23.0711 1 16Z" stroke="url(#paint0_linear_3742_22507)" stroke-width="1.2"/>
<path d="M11 21L16 16L21 11M21 21L11 11" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="paint0_linear_3742_22507" x1="1" y1="1" x2="16.1617" y2="37.2126" gradientUnits="userSpaceOnUse">
<stop stop-color="#3B393B"/>
<stop offset="1" stop-color="#3B393B" stop-opacity="0"/>
</linearGradient>
<clipPath id="clip0_3742_22507">
<rect width="32" height="32" fill="white"/>
</clipPath>
</defs>
</svg>

        </button>
        <h2><?php _e('Your results') ?></h2>
        <h3>
            <span class="icon">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="1" y="1" width="12" height="12" rx="6" stroke="#DEFF31" stroke-width="0.763636"/>
                    <path d="M5 7.4L6.14286 9L9 5" stroke="#DEFF31" stroke-width="0.763636" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <?php _e('Your entry was included in the draw') ?>
        </h3>
        <div class="gt_b17__modal-text text">
            <?php _e('Please compare the below result with the hashed entry result in your entry dashboard to confirm it matches.') ?>
        </div>

        <h4><?php _e('Your hashed entry result:') ?></h4>
        <p class="gt_b17__modal-result"></p>
    </div>
</div>

<script>
    const form = document.querySelector('.goat-verify__form')
    form.addEventListener('submit', (e) => {
        e.preventDefault()

            const data = { 
                entry_seed: document.querySelector('[name="entry_seed"]').value,
                server_seed: document.querySelector('[name="server_seed"]').value,
                nonce: document.querySelector('[name="nonce"]').value
            }

            const response = fetch('<?php echo admin_url('admin-ajax.php') ?>' + '?action=verify_winner', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            }).then(response => response.json())
            .then(response => {
                const rows = document.querySelectorAll('.goat-verify__row')
                rows.forEach(row => {
                    row.classList.remove('error')
                })
            
                if(response.success) {
                    document.querySelectorAll('.goat-verify__row').forEach(element => {
                        element.classList.add('success')
                    })
                    
                    document.querySelector('.gt_b17__modal').classList.add('active')
                    document.querySelector('.gt_b17__modal-result').textContent = response.data.hashedSeed

                } else {
                    document.querySelectorAll('.goat-verify__row').forEach(element => {
                        element.classList.add('success')
                    })
                    response.data.errors.forEach(error => {
                        document.querySelector('[name="' + error + '"]').closest('.goat-verify__row').classList.add('error')
                        document.querySelector('[name="' + error + '"]').closest('.goat-verify__row').classList.remove('success')
                    })
                }
            })
    })

    const modal = document.querySelector('.gt_b17__modal')
    const modalClose = document.querySelector('.gt_b17__modal-close')
    
    modal.addEventListener('click', (e) => {
        if(e.target === e.currentTarget) {
            modal.classList.remove('active')
        }
    })

    modalClose.addEventListener('click', (e) => {
        modal.classList.remove('active')
    })

    const pasteBtns = document.querySelectorAll('.goat-verify__paste')
    pasteBtns.forEach(pasteBtn => {
        pasteBtn.addEventListener('click', (e) => {
            e.preventDefault()

            pasteBtn.style.display = 'none'
            try {
                // Check if clipboard API is supported
                if (!navigator.clipboard) {
                    alert('Clipboard is not supported in your browser.')
                    return;
                }

                navigator.clipboard
                .readText()
                .then((clipText) => ( pasteBtn.closest('.goat-verify__input').querySelector('input').value = clipText))
            } catch (error) {
                console.error('Failed to read clipboard contents:', error)
            }
        })
    })

    document.addEventListener("DOMContentLoaded", () => {
    const raffleSecSeeds = document.querySelectorAll(".raffle-sec__seed");

    raffleSecSeeds.forEach((raffleSecSeed) => {
        const icon2 = raffleSecSeed.querySelector(".icon-2");
        const hovered = raffleSecSeed.querySelector(".hovered");

        if (icon2 && hovered) {
            let timer;

            const addActiveClass = () => {
                hovered.classList.add("active");
                clearTimeout(timer);
            };

            const removeActiveClass = () => {
                timer = setTimeout(() => {
                    hovered.classList.remove("active");
                }, 500);
            };

            // События мыши
            icon2.addEventListener("mouseenter", addActiveClass);
            icon2.addEventListener("mouseleave", removeActiveClass);
            hovered.addEventListener("mouseenter", addActiveClass);
            hovered.addEventListener("mouseleave", removeActiveClass);

            // События для сенсорных экранов
            icon2.addEventListener("touchstart", addActiveClass);
            hovered.addEventListener("touchstart", addActiveClass);
            icon2.addEventListener("touchend", removeActiveClass);
            hovered.addEventListener("touchend", removeActiveClass);
        }
    });
});


document.addEventListener("DOMContentLoaded", () => {
    const raffleSecSeeds = document.querySelectorAll(".goat-verify__question");

    raffleSecSeeds.forEach((raffleSecSeed) => {
        const icon2 = raffleSecSeed.querySelector(".icon");
        const hovered = raffleSecSeed.querySelector(".hovered");

        if (icon2 && hovered) {
            let timer;

            const addActiveClass = () => {
                hovered.classList.add("active");
                clearTimeout(timer);
            };

            const removeActiveClass = () => {
                timer = setTimeout(() => {
                    hovered.classList.remove("active");
                }, 500);
            };

            // События мыши
            icon2.addEventListener("mouseenter", addActiveClass);
            icon2.addEventListener("mouseleave", removeActiveClass);
            hovered.addEventListener("mouseenter", addActiveClass);
            hovered.addEventListener("mouseleave", removeActiveClass);

            // События для сенсорных экранов
            icon2.addEventListener("touchstart", addActiveClass);
            hovered.addEventListener("touchstart", addActiveClass);
            icon2.addEventListener("touchend", removeActiveClass);
            hovered.addEventListener("touchend", removeActiveClass);
        }
    });
});

</script>