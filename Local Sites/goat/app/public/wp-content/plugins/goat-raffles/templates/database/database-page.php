<div class="wrap goat-raffles-wrap">
    <?php if (current_user_can('manage_options') || current_user_can('edit_pages')) : ?>
        <h1><?php esc_html_e('Goat Database:'); ?></h1>
        <?php 
            $paged = isset($_GET['paged']) ? absint($_GET['paged']) : 1;
            $raffle_id = isset($_GET['raffle']) ? absint($_GET['raffle']) : null;
            $user_id = isset($_GET['user-id']) ? absint($_GET['user-id']) : null;
            $raffles =  isset($_GET['raffles']) ? $_GET['raffles'] : false;
            $users =  isset($_GET['users']) ? $_GET['users'] : false;

            // Query for paginated raffles
            $args = [
                'post_type' => 'goat_raffles',
                'posts_per_page' => 10,
                'paged' => $paged,
            ];
            $query = new WP_Query($args);

            // Total raffles count
            $total_raf_args = [
                'post_type' => 'goat_raffles',
                'posts_per_page' => -1,
            ];
            $total_query = new WP_Query($total_raf_args);
        ?>

        <?php if(!$users && !$raffles && !$user_id && !$raffle_id) : ?>
            <ul class="database-menu">
                <li>
                    <a href="admin.php?page=goat_database_settings&users=true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="9" r="3" stroke="#fff" stroke-width="1.5"/>
                            <circle cx="12" cy="12" r="10" stroke="#fff" stroke-width="1.5"/>
                            <path d="M17.9696 20C17.8105 17.1085 16.9252 15 12.0004 15C7.0757 15 6.1904 17.1085 6.03125 20" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>

                        <?php _e('Users') ?>
                    </a>
                </li>
                <li>
                    <a href="admin.php?page=goat_database_settings&raffles=true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.5777 3.38197L17.5777 4.43152C19.7294 5.56066 20.8052 6.12523 21.4026 7.13974C22 8.15425 22 9.41667 22 11.9415V12.0585C22 14.5833 22 15.8458 21.4026 16.8603C20.8052 17.8748 19.7294 18.4393 17.5777 19.5685L15.5777 20.618C13.8221 21.5393 12.9443 22 12 22C11.0557 22 10.1779 21.5393 8.42229 20.618L6.42229 19.5685C4.27063 18.4393 3.19479 17.8748 2.5974 16.8603C2 15.8458 2 14.5833 2 12.0585V11.9415C2 9.41667 2 8.15425 2.5974 7.13974C3.19479 6.12523 4.27063 5.56066 6.42229 4.43152L8.42229 3.38197C10.1779 2.46066 11.0557 2 12 2C12.9443 2 13.8221 2.46066 15.5777 3.38197Z" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M21 7.5L12 12M12 12L3 7.5M12 12V21.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>

                        <?php _e('Raffles') ?>
                    </a>
                </li>
            </ul>
        <?php endif ?>

        <?php if($users) : ?>
            <?php 
                // Users data
                $users = get_users(['fields' => 'all_with_meta', 'meta_query' => [
                    [
                        'key' => '_tier_id',
                        'compare' => '>',
                        'value' => 0
                    ],
                ]]);
                // print_r($users);
                extract(['users' => $users]);
                include realpath(dirname(__FILE__) . '/database-users.php'); 
            ?>
        <?php endif ?>

        <?php if (!$raffle_id && !$user_id && $raffles) : ?>
            <div class="goat-raffles-wrap__raffles">
                <div class="goat-raffles-wrap__controls">
                    <a href="admin.php?page=goat_database_settings"><?php esc_html_e('Go back'); ?></a>
                    <button onclick="exportTableToCSV('raffles.csv', '#raffles-table')"><?php esc_html_e('To CSV'); ?></button>
                </div>
                <table class="goat-raffles-wrap__table" id="raffles-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Image:'); ?></th>
                            <th><?php esc_html_e('Name:'); ?></th>
                            <th><?php esc_html_e('Countdown:'); ?></th>
                            <th><?php esc_html_e('Status:'); ?></th>
                            <th><?php esc_html_e('Is public?'); ?></th>
                            <th><?php esc_html_e('Entries:'); ?></th>
                            <th><?php esc_html_e('Actions:'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($query->have_posts()) : ?>
                        <?php while ($query->have_posts()) : $query->the_post(); ?>
                            <?php 
                            extract(['raffleId' => get_the_ID()]);
                            include realpath(dirname(__FILE__) . '/database-raffle.php') ?>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php
                echo render_pagination($paged, $total_query->found_posts, 10, admin_url('admin.php'), [
                    'page' => 'goat_database_settings',
                ]);
            ?>
        <?php elseif ($raffle_id) : ?>
            <?php 
                // Users data
                $users = get_users(['fields' => 'all_with_meta']);
                extract(['raffleId' => $_GET['raffle'], 'users' => $users]);
                include realpath(dirname(__FILE__) . '/database-users.php'); 
            ?>
        <?php elseif ($user_id) : ?>
            <?php 
                $user = get_user_by('id', $user_id);
                extract(['user' => $user]);
                include realpath(dirname(__FILE__) . '/database-customer.php');
            ?>
        <?php endif; ?>
    <?php else : ?>
        <p><?php esc_html_e('You are restricted from accessing this page. Your user role should be administrator or editor.'); ?></p>
    <?php endif; ?>
</div>


<style>
    .database-menu {
        margin-top: 100px;
        display: flex;
        justify-content: center;
        gap: 20px;
    }
    .database-menu li {
        padding: 15px;
        border: 1px solid  #222;
        border-radius: 15px;
        min-width: 250px;
        text-align: center;
    }
    .database-menu li a {
        display: block;
        color: #fff;
        text-decoration: none;
    }

    .database-menu li svg {
        display: block;
        width: 40px;
        height: auto;
        margin: 0 auto;
        margin-bottom: 10px;
    }
    .notice {
        display: none;
    }

    #wpbody-content {
        padding-top: 40px;
    }

    body {
        background: #121012;
    }

    h1 {
        text-align: center;
        color: #fff;
        margin-bottom: -75px !important;
        padding: 0 !important;
        text-transform: uppercase;
    }
    .goat-raffles-wrap__table{
        border-radius: 15px;
        margin-top: 20px;
        width: 100%;
        border-spacing: 10px;
        max-width: 1440px;
        margin-left: auto;
        margin-right: auto;
    }
    .goat-raffles-wrap__table thead {

        background: #222;
    }
    .goat-raffles-wrap__table thead tr {

    }
    .goat-raffles-wrap__table thead th{
        border-radius: 15px;
       padding: 15px;
        color: #fff;
        text-align: left;
        border: none;
        background: #222;
    }
   
    .goat-raffles-wrap__table td{
        padding: 15px;
        border: 1px solid  #222;
        border-radius: 15px;
        color: #fff;
    }

    .goat-raffles-wrap__table td h3 {
        margin: 0;
        color: #fff;
    }

    .database-raffle-item__selected td{
        /* background:#bfabc8; */
    }

    .goat-raffles-wrap__table img{
        display: block;
        width: 45px;
        height: 45px;
        object-fit: cover;
    }

    .goat-raffles-wrap__controls {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;

        max-width: 1390px;
        margin-left: auto;
        margin-right: auto;

        padding: 15px;
        border: 1px solid  #222;
        border-radius: 15px;
    }

    .goat-raffles-wrap__controls button, .goat-raffles-wrap__controls a{
        cursor: pointer;
        border-radius: 12px;
        border: none;
        background: linear-gradient(90deg, #DEFF31 0%, #AFCA1F 100%);
        box-shadow: 4px 4px 15px 0px rgba(0, 0, 0, .1), 1px 1px 10px -1px #fff inset;
        padding: 15px 25px;
        color: #121012;
        line-height: 1;
        font-weight: 500;
        border: none;
        text-decoration: none;
        /* min-width: 115px; */
        /* text-align: center; */
    }

    .goat-raffles-wrap__table button, .goat-raffles-wrap__table a:not(.default-link) {
        cursor: pointer;
        border-radius: 12px;
        border: none;
        background: linear-gradient(90deg, #DEFF31 0%, #AFCA1F 100%);
        box-shadow: 4px 4px 15px 0px rgba(0, 0, 0, .1), 1px 1px 10px -1px #fff inset;
        padding: 15px 25px;
        color: #121012;
        line-height: 1;
        font-weight: 500;
        border: none;
        text-decoration: none;
        text-align: center;
        /* display: block; */
        display: inline-block;
        padding: 10px;
        margin-right: 10px;
    }
    .goat-raffles-wrap__table .default-link {
        /* color: #3c434a; */
        text-decoration: none;
    }
    .goat-raffles-wrap__table button.disabled{
        pointer-events: none;
    }

    .pagination {
    text-align: center;
    margin: 20px 0;
    position: fixed;
    bottom: -20px;
    z-index: 100;
    left: 0;
    width: 100%;
    background: #121012;
    padding: 20px;
}

.pagination a {
    display: inline-block;
    padding: 5px 10px;
    margin: 0 2px;
    border: 1px solid #222;
    color: #000;
    background: linear-gradient(90deg, #DEFF31 0%, #AFCA1F 100%);
    box-shadow: 4px 4px 15px 0px rgba(0, 0, 0, .1), 1px 1px 10px -1px #fff inset;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
}

.pagination a.current {
 background: #f80;
}

.pagination a:hover {
    background-color: #f3f3f3;
}

.goat-raffles-wrap__table .loader {
  width: 50px;
  --b: 8px; 
  aspect-ratio: 1;
  border-radius: 50%;
  padding: 1px;
  background: conic-gradient(#0000 10%,#AFCA1F) content-box;
  -webkit-mask:
    repeating-conic-gradient(#0000 0deg,#000 1deg 20deg,#0000 21deg 36deg),
    radial-gradient(farthest-side,#0000 calc(100% - var(--b) - 1px),#000 calc(100% - var(--b)));
  -webkit-mask-composite: destination-in;
          mask-composite: intersect;
  animation:l4 1s infinite steps(10);
}
@keyframes l4 {to{transform: rotate(1turn)}}

</style>

<script>
    const rafflesWrap = document.querySelector('.goat-raffles-wrap__raffles')
    const userBtns = document.querySelectorAll('.database-raffle-button')
    const allUsers = document.querySelectorAll('.goat-raffles-wrap__users')

    const allCustomers = document.querySelectorAll('.goat-raffles-wrap__customers')
    const customersBtns = document.querySelectorAll('.database-user-button')

    // customersBtns.forEach(customerBtn => {
    //     customerBtn.addEventListener('click', (e) => {
    //         e.preventDefault()

    //         allUsers.forEach(allUser => {
    //             allUser.style.display = 'none'
    //         })
    //         allCustomers.forEach(allCustomer => {
    //             const style = (allCustomer.dataset.user === customerBtn.dataset.user ? 'block' : 'none')
    //             allCustomer.style.display = style
    //         })
    //         rafflesWrap.style.display = 'none'
    //     })
    // })

    // userBtns.forEach(userBtn => {
    //     userBtn.addEventListener('click', (e) => {
    //         e.preventDefault()

    //         allCustomers.forEach(allCustomer => {
    //             allCustomer.style.display = 'none'
    //         })
    //         allUsers.forEach(allUser => {
    //             const style = (allUser.dataset.raffle === userBtn.dataset.raffle ? 'block' : 'none')
    //             allUser.style.display = style
    //         })
    //         rafflesWrap.style.display = 'none'
    //     })
    // })

        function downloadCSV(csv, filename) {
            let csvFile;
            let downloadLink;

            // CSV file
            csvFile = new Blob([csv], { type: "text/csv" });

            // Download link
            downloadLink = document.createElement("a");

            // File name
            downloadLink.download = filename;

            // Create a link to the file
            downloadLink.href = window.URL.createObjectURL(csvFile);

            // Hide the download link
            downloadLink.style.display = "none";

            // Add the link to the DOM
            document.body.appendChild(downloadLink);

            // Click the link
            downloadLink.click();
        }

        function exportTableToCSV(filename, selector) {
            let csv = [];
            let rows = document.querySelectorAll(selector + " tr");
            for (let i = 0; i < rows.length; i++) {
                let row = [], cols = rows[i].querySelectorAll("td, th");

                for (let j = 0; j < cols.length; j++) {
                    // Clean innertext to remove multiple spaces and jumpline (break csv)
                    let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, '').replace(/(\s\s)/gm, ' ')
                    row.push(data);
                }

                csv.push(row.join(","));        
            }

            // Download CSV file
            downloadCSV(csv.join("\n"), filename);
        }

        // const backBtns = document.querySelectorAll('.goat-raffles-wrap__back')
        // backBtns.forEach(backBtn => {
        //     backBtn.addEventListener('click', (e) => {
        //         e.preventDefault()
        //         rafflesWrap.style.display = 'block'

        //         allUsers.forEach(allUser => {
        //             allUser.style.display = 'none'
        //         })
        //             allCustomers.forEach(allCustomer => {
        //             allCustomer.style.display = 'none'
        //         })
        //     })
        // })
</script>