<?php
$petrikor_options = get_option('petrikor_options');

$facebook = (is_array($petrikor_options) && array_key_exists("facebook", $petrikor_options)) ? $petrikor_options['facebook'] : "";
$linkedin = (is_array($petrikor_options) && array_key_exists("linkedin", $petrikor_options)) ? $petrikor_options['linkedin'] : "";
$be = (is_array($petrikor_options) && array_key_exists("be", $petrikor_options)) ? $petrikor_options['be'] : "";
$instagram = (is_array($petrikor_options) && array_key_exists("instagram", $petrikor_options)) ? $petrikor_options['instagram'] : "";
$twitter = (is_array($petrikor_options) && array_key_exists("twitter", $petrikor_options)) ? $petrikor_options['twitter'] : "";
$pinterest = (is_array($petrikor_options) && array_key_exists("pinterest", $petrikor_options)) ? $petrikor_options['pinterest'] : "";
$youtube = (is_array($petrikor_options) && array_key_exists("youtube", $petrikor_options)) ? $petrikor_options['youtube'] : "";
$tiktok = 'https://www.tiktok.com/@petrikor.solutions';

?>
</main>


<footer class="w-full text-[#F5F2DB] bg-[#00677E]  ">



    <div class="page-width">
        <div class="flex flex-col md:flex-row md:justify-between md:gap-4 gap-2">
            <!-- Column 1: Sitemap -->
            <div class="w-full text-left">
                <section>
                    <h6 class=" mb-[8px] font-retroking text-[#F1E4B2] text-[20px]">Sitemap</h6>

                    <div class="menu-footer-column-1-container font-roboto">
                        <nav class=" !text-left
                        [&_ul]:list-none
                        [&_ul]:text-left
                         [&_ul]:text-[15px]
                         [&_ul]:p-0
                        [&_ul]:m-0
                        [&_ul]:justify-start
                         [&_a]:text-[#F5F2DB]
                         [&_a]:no-underline">
                            <?php
                            wp_nav_menu([
                                'theme_location' => 'footer_sitemap',
                                'language'        => 'en',
                                'container'      => false,
                                'fallback_cb'    => false,
                            ]);
                            ?>
                        </nav>
                    </div>
                </section>
            </div>

            <!-- Column 2: Pages -->
            <div class="w-full  text-left">
                <section>
                    <h6 class=" mb-[8px]  font-retroking text-[#F1E4B2] text-[20px]">Pages</h6>
                    <div class="menu-footer-column-2-container font-roboto">
                        <nav class=" 
                        [&_ul]:list-none
                        [&_ul]:text-left
                        [&_ul]:text-[15px]
                            [&_ul]:p-0
                            [&_ul]:m-0
                        [&_ul]:justify-start
                         [&_a]:text-[#F5F2DB]
                         [&_a]:no-underline
                         
                         ">
                            <?php
                            wp_nav_menu([
                                'theme_location' => 'footer_pages',
                                'language'        => 'en',
                                'container'      => false,
                                'fallback_cb'    => false,

                            ]);
                            ?>
                        </nav>
                    </div>
                </section>
            </div>

            <!-- Column 3: Find Us -->
            <div class="w-full text-left">
                <section>
                    <h6 class=" mb-[8px] font-retroking text-[#F1E4B2] text-[20px]">Find Us</h6>
                    <!-- click UAE OR LEBANON -->
                    <span class="text-[#F5F2DB]  text-[15px]">
                        <a href="#" id="uaeTabBtn" data-target="tab1" class="findus-tab"><b>UAE</b></a>
                    </span>
                    <span> &nbsp;&nbsp;&nbsp;&nbsp;</span>
                    <span class=" text-[#F5F2DB] text-[15px]">
                        <a href="#" id="lebanonTabBtn" data-target="tab2" class="findus-tab"><b>LEBANON</b></a>
                    </span>


                    <!-- When tab UAE -->
                    <div id="tab1" style="justify-content: normal; display:block;" class="font-roboto">

                        <div class="text-[15px]">UAE, Abu Dhabi, Taweelah</div>
                        <div class="text-[15px]">+971 58 10 11 504</div>
                        <a href="mailto:info@petrikorsolutions.com" class="text-[#F5F2DB] text-[15px] no-underline">info@petrikorsolutions.com</a>

                    </div>

                    <!-- When tab Lebanon -->
                    <div id="tab2" style="justify-content: normal; display: none;" class="font-roboto">
                        <div class="text-[15px]">Tripoli, Bechara El Khoury Street Above Abed Tahan Al-Ghanem Center Block B Floor 1</div>
                        <div class="text-[15px]">+961 81 63 63 01</div>
                        <a href="mailto:info@petrikorsolutions.com" class="text-[#F5F2DB] text-[15px] no-underline">info@petrikorsolutions.com</a>
                    </div>
                </section>
            </div>

            <div class="relative w-full bottom-[-59px] flex justify-left">


                <div class="relative z-10  flex items-center justify-center bottom-inherit"
                    style="background-image: url('<?= get_template_directory_uri(); ?>/assets/torn-paper-3.png'); background-size: countain; background-repeat: no-repeat;
                background-position: center;">



                    <div class="  inline-grid grid-cols-4 place-items-center fit-content " style="margin: auto 1rem; gap: 1rem;">

                        <a href="<?= $linkedin; ?>" target="_blank" rel="noopener noreferrer">
                            <img src=" <?php echo get_template_directory_uri(); ?>/assets/linkedIn.svg" class="w-6 h-6">
                        </a>

                        <a href="<?= $instagram; ?>" target="_blank" rel="noopener noreferrer">
                            <img src=" <?php echo get_template_directory_uri(); ?>/assets/INSTA.svg" class="w-6 h-6">
                        </a>

                        <a href="<?= $tiktok; ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/tiktok.svg" class="w-6 h-6">
                        </a>

                        <a href="<?= $facebook; ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/FB.svg" class="w-6 h-6">
                        </a>

                        <a href="<?= $twitter; ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/twitter.svg" class="w-6 h-6">
                        </a>

                        <a href="<?= $youtube; ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/youtube.svg" class="w-6 h-6">
                        </a>

                        <a href="<?= $pinterest; ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/pintrest.svg" class="w-6 h-6">
                        </a>

                        <a href="<?= $be; ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/Behance.svg" class="w-6 h-6">
                        </a>

                    </div>
                </div>



            </div>
            <div class="absolute right-[0px] bottom-[0px] z-20 pointer-events-none">
                <img
                    src="<?php echo get_template_directory_uri(); ?>/assets/right-paper-line.png"
                    alt="Right torn paper" class="max-w-[530px]" />
            </div>



        </div>

    </div>



    <!-- Copyright -->
    <div>
        <div class="page-width mt-[16px] mb-[16px]">
            <p class="text-[10px] font-roboto text-[#E8C583]">
                © Copyright © <?php echo date('Y'); ?> Petrikor Digital Solutions Ltd All rights reserved
            </p>
        </div>


    </div>




    <?php wp_footer(); ?>
</footer>
</body>

</html>