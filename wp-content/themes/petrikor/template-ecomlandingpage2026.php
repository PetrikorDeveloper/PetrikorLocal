<?php
/*
 * THEME SUPPORT
 * @PACKAGE petrikor
 *
 * TABLE OF CONTENT:
 * ----------------
 */
/* * ***************************************************************************
 * ***************  -- Template Name: Ecom Landing Page 2026 Template
 * ************************************************************************** */
get_header();
?>

<style>
    /* ============================================================
   Ecom Landing Page 2026 — Section 1 & Partnerships Bar
   To access this template: 
   - go to dashboard > pages > Shopify Ecommerce Marketing Agency > change the template to "Ecom Landing Page 2026 Template"

   !!Keep the new css in here !! 

   Some Sections are not dynamic, so to edit the content of those sections, you need to edit the code in this template file directly.
   
   For Section 1 (dynamic):
   - <p style="text-align: center; color: #00677e!important;">We help perfume, beauty & FMCG eCommerce brands scale revenue with SEO, Google Ads & CRO</p> !! this as the title !!
   - <p style="text-align: center; color: #424241; text-transform: capitalize;font-size:20px">Improve visibility, lower wasted spend, and turn more traffic into sales.</p>
<p style="text-align: center;"><a class="cta-btn red-btn has-scroll aos-init aos-animate" href="#contact-page" data-aos="zoom-in-up">Get Started Now</a> <a class="cta-btn green-btn has-scroll aos-init aos-animate" href="#our-packages" data-aos="zoom-in-up">Learn More</a></p> !! this as the content !! 
    - image from the design (the metafield (Background))
   ============================================================ */

    /* ---- Desktop banner ---- */
    .ecom2026-hero.desktop-banner {
        display: block;
    }

    .ecom2026-hero .header-img {
        aspect-ratio: 1.70;
        max-width: 100%;
        min-height: 750px;
        background-color: transparent !important;
        background-size: cover;
        background-position: center;
    }

    .ecom2026-hero .edited-width {
        top: 20% !important;
        max-width: 100% !important;

    }

    .ecom2026-hero .title-case-studies-23 {
        color: #00677e !important;
        font-size: 40px !important;
    }

    /* ---- Mobile banner ---- */
    .ecom2026-hero.mobile-banner {
        display: none;
    }

    .ecom2026-hero .edited-header-img-mobile {
        aspect-ratio: 1.5;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 2rem;
        background-size: cover;
        background-position: center;
    }

    .ecom2026-hero .edited-header-img-mobile .title-case-studies-23 {
        text-align: center !important;
        color: #00677e !important;
    }

    @media (max-width: 768px) {
        .ecom2026-hero.desktop-banner {
            display: none;
        }

        .ecom2026-hero.mobile-banner {
            display: block;
        }
    }

    /* Partnerships bar */
    .ecom2026-partnerships-bar {
        background: #fff;
        padding: 30px 40px 40px;
    }

    /* Logos row */
    .ecom2026-logos {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        /* flex-wrap: wrap; */
        gap: 16px;
        margin-bottom: 28px;
    }

    .ecom2026-logos a {
        display: flex;
        align-items: center;
    }

    .ecom2026-logos img {
        width: auto;
        height: 70px;
        object-fit: contain;
    }

    /* Trust heading & text */
    /* .ecom2026-trust {
        max-width: 860px;
    } */


    .ecom2026-trust-title {
        font-family: 'Nexa-Bold', sans-serif !important;
        font-size: 35px;
        color: #00677E;
        margin-bottom: 12px;
    }

    .ecom2026-trust-content {
        font-size: 22px;
        color: #262424;
        line-height: 1.7;
        margin: 0;
        font-family: 'Nexa-Bold', sans-serif !important;
    }

    @media (max-width: 767px) {
        .ecom2026-partnerships-bar {
            padding: 20px 16px 30px;
        }

        .ecom2026-logos {
            gap: 10px;
            padding: 12px;
        }

        .ecom2026-logos img {
            height: 44px;
        }

        .ecom2026-trust-title {
            font-size: 1.2rem;
        }
    }
</style>

<div id="primary" class="content-area">
    <section class="landing-page landing-page1 ecom-landing page-main-content">

        <?php $landing_page_section_1 = get_field('section_1'); ?>
        <?php if ($landing_page_section_1['display'] == 'true') : ?>

            <!-- Desktop Banner -->
            <header class="page-top-section has-clouds desktop-banner ecom2026-hero">
                <section class="header-img edited-header-img" style="background-image: url(<?= $landing_page_section_1['background']; ?>);" data-aos="fade-down">
                    <div class="container">
                        <div class="page-title edited-width" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200" data-aos-easing="ease-in-sine">
                            <h1 class="title-case-studies-23"><?= $landing_page_section_1['title']; ?></h1>
                            <div class="content" data-aos="fade-up">
                                <?= $landing_page_section_1['content']; ?>
                            </div>
                        </div>
                    </div>
                </section>
                <?php if ($landing_page_section_1['has_clouds'] == 'true') : ?>
                    <?php get_template_part('template-parts/content', 'clouds'); ?>
                <?php endif; ?>
            </header>

            <!-- Mobile Banner -->
            <header class="page-top-section has-clouds mobile-banner ecom2026-hero">
                <section class="edited-header-img-mobile" style="background-image: url(<?= $landing_page_section_1['background']; ?>);" data-aos="fade-down">
                    <div class="container">
                        <div class="page-title" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200" data-aos-easing="ease-in-sine">
                            <p class="title-case-studies-23"><?= $landing_page_section_1['title']; ?></p>
                        </div>
                    </div>
                </section>
                <div class="container mobile-buttons">
                    <div class="content">
                        <?= $landing_page_section_1['content']; ?>
                    </div>
                </div>
                <?php if ($landing_page_section_1['has_clouds'] == 'true') : ?>
                    <?php get_template_part('template-parts/content', 'clouds'); ?>
                <?php endif; ?>
            </header>

            <!-- Partnerships Bar -->
            <div class="ecom2026-partnerships-bar container">
                <div class="ecom2026-logos">
                    <a href="https://certification-searchads.apple.com/certificate/I1Jqd1alNh/Saleem-El-Deek" target="_blank">
                        <img src="<?= BASE_URL; ?>images/apple01.svg">
                    </a>
                    <a href="https://www.google.com/partners/agency?id=7117290179" target="_blank">
                        <img src="<?= BASE_URL; ?>images/google.svg">
                    </a>
                    <a href="https://www.semrush.com/agencies/petrikor-solutions/" rel="noreferrer noopener" target="_blank">
                        <img src="<?= BASE_URL; ?>images/semrush-badge.svg">
                    </a>
                    <a href="https://www.credly.com/badges/b19447ac-1321-421b-8816-8379186785bf/public_url" target="_blank">
                        <img src="<?= BASE_URL; ?>images/meta-certified-media-planning-professional.png">
                    </a>
                    <a href="https://www.credly.com/badges/d9c5d314-5e2c-4e53-810c-65d68d551e7f/public_url" target="_blank">
                        <img src="<?= BASE_URL; ?>images/meta-certified-creative-strategy-professional.png">
                    </a>
                    <a href="https://www.credly.com/badges/5022b150-1ae7-4e80-87d8-51ff73832fe3/public_url" target="_blank">
                        <img src="<?= BASE_URL; ?>images/meta-certified-digital-marketing-associate.png">
                    </a>
                    <a href="https://www.credly.com/badges/366b87db-0ac2-4b05-9650-06ab8272a22b/public_url" target="_blank">
                        <img src="<?= BASE_URL; ?>images/meta-certified-media-buying-professional.png">
                    </a>
                    <a href="https://www.designrush.com/agency/profile/petrikor-solutions" target="_blank">
                        <img src="<?= BASE_URL; ?>images/designrush-2023.png">
                    </a>
                    <a>
                        <img src="<?= BASE_URL; ?>images/shopify-partner.svg">
                    </a>
                </div>
                <div class="ecom2026-trust">
                    <h2 class="ecom2026-trust-title">Trusted by eCommerce brands using Google, Meta &amp; Shopify</h2>
                    <p class="ecom2026-trust-content">Petrikor is an eCommerce growth agency specializing in SEO, paid advertising, and conversion rate optimization. We help Shopify and eCommerce brands increase online revenue through integrated digital growth strategies across Google, Meta, and on-site UX improvements.</p>
                </div>
            </div>

        <?php endif; ?>



        <?php $landing_page_section_2 = get_field('section_2'); ?>
        <?php if ($landing_page_section_2['display'] == 'true') : ?>
            <div class="section-in-page section_2 bg-image has-clouds" style="background-image: url(<?= $landing_page_section_2['background']; ?>);">
                <div class="container">
                    <h2 class="title" data-aos="fade-down"><?= $landing_page_section_2['title']; ?></h2>
                    <div class="content desktop-section" data-aos="fade-up">
                        <div class="row row-seo-sem-smm">
                            <div class="col-sm-4">
                                <div class="seo_icon icons">
                                    <img src="<?= $landing_page_section_2['seo_image'] ?>">
                                    <p>
                                        <?= $landing_page_section_2['seo_title']; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="sem_icon icons">
                                    <img src="<?= $landing_page_section_2['sem_image'] ?>">
                                    <p>
                                        <?= $landing_page_section_2['sem_title']; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="smm_icon icons">
                                    <img src="<?= $landing_page_section_2['smm_image'] ?>">
                                    <p>
                                        <?= $landing_page_section_2['smm_title']; ?>
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="row desktop-section">
                        <div class="col-sm-7 description-seo">
                            <h2 class="title" data-aos="fade-down"><?= $landing_page_section_2['seo_title']; ?></h2>
                            <p class="aos-init aos-animate" data-aos="fade-down"><?= $landing_page_section_2['seo_content'] ?></p>
                        </div>
                        <div class="col-sm-7 description-sem" style="display: none">
                            <h2 class="title" data-aos="fade-down"><?= $landing_page_section_2['sem_title']; ?></h2>
                            <p class="aos-init aos-animate" data-aos="fade-down"><?= $landing_page_section_2['sem_content'] ?></p>
                        </div>
                        <div class="col-sm-7 description-smm" style="display: none">
                            <h2 class="title" data-aos="fade-down"><?= $landing_page_section_2['smm_title']; ?></h2>
                            <p class="aos-init aos-animate" data-aos="fade-down"><?= $landing_page_section_2['smm_content'] ?></p>
                        </div>
                    </div>

                    <!-- 							mobile-version -->
                    <div class="content mobile-section" data-aos="fade-up">
                        <div class="row row-seo-sem-smm">
                            <div class="col-sm-4 column-1">
                                <div class="seo_icon icons">
                                    <img src="<?= $landing_page_section_2['seo_image'] ?>">
                                    <p>
                                        <?= $landing_page_section_2['seo_title']; ?>
                                    </p>
                                </div>
                                <div class="description-seo">
                                    <h2 class="title" data-aos="fade-down"><?= $landing_page_section_2['seo_title']; ?></h2>
                                    <p class="aos-init aos-animate" data-aos="fade-down"><?= $landing_page_section_2['seo_content'] ?></p>
                                </div>
                            </div>

                            <div class="col-sm-4 column-2">
                                <div class="sem_icon icons">
                                    <img src="<?= $landing_page_section_2['sem_image'] ?>">
                                    <p>
                                        <?= $landing_page_section_2['sem_title']; ?>
                                    </p>
                                </div>
                                <div class="description-sem" style="display: none">
                                    <h2 class="title" data-aos="fade-down"><?= $landing_page_section_2['sem_title']; ?></h2>
                                    <p class="aos-init aos-animate" data-aos="fade-down"><?= $landing_page_section_2['sem_content'] ?></p>
                                </div>
                            </div>

                            <div class="col-sm-4 column-3">
                                <div class="smm_icon icons">
                                    <img src="<?= $landing_page_section_2['smm_image'] ?>">
                                    <p>
                                        <?= $landing_page_section_2['smm_title']; ?>
                                    </p>
                                </div>
                                <div class="description-smm" style="display: none">
                                    <h2 class="title" data-aos="fade-down"><?= $landing_page_section_2['smm_title']; ?></h2>
                                    <p class="aos-init aos-animate" data-aos="fade-down"><?= $landing_page_section_2['smm_content'] ?></p>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- 							mobile-version -->
                    <div class="row disp-flexcenter monthly-newsletter">
                        <div class="col-sm-3 column-1">
                            <p>Subscribe to Our Newsletter</p>
                        </div>
                        <div class="col-sm-5 column-2">
                            <?php echo do_shortcode('[newsletter_form button_label="Hit it!"]
                                [newsletter_field name="email" placeholder="Your best email"]
                                [/newsletter_form]'); ?>
                            <div class="notification_message">
                                <small class="popup_msg"> </small>
                            </div>
                        </div>

                    </div>

                </div>


                <?php if ($landing_page_section_2['has_clouds'] == 'true') : ?>
                    <?php get_template_part('template-parts/content', 'clouds'); ?>
                <?php endif; ?>
                <div class="right_backimg">
                    <img src="<?= $landing_page_section_2['background_right_image']; ?>">
                </div>
            </div>

        <?php endif; ?>


        <!--Contact-->
        <?php
        global $petrikor_options;

        $lang = get_bloginfo("language");

        $facebook = array_key_exists("facebook", $petrikor_options) ? $petrikor_options['facebook'] : "";
        $gplus = array_key_exists("gplus", $petrikor_options) ? $petrikor_options['gplus'] : "";
        $linkedin = array_key_exists("linkedin", $petrikor_options) ? $petrikor_options['linkedin'] : "";
        $be = array_key_exists("be", $petrikor_options) ? $petrikor_options['be'] : "";
        $instagram = array_key_exists("instagram", $petrikor_options) ? $petrikor_options['instagram'] : "";
        $twitter = array_key_exists("twitter", $petrikor_options) ? $petrikor_options['twitter'] : "";
        $pinterest = array_key_exists("pinterest", $petrikor_options) ? $petrikor_options['pinterest'] : "";
        $youtube = array_key_exists("youtube", $petrikor_options) ? $petrikor_options['youtube'] : "";
        $tiktok = 'https://www.tiktok.com/@petrikor.solutions';
        ?>
        <div class="contact-form section-in-page section_contact">
            <div class="container">
                <h2 class="title aos-init aos-animate" data-aos="fade-down">
                    <p style="text-align: center; color: #00677e !important;">Check the Service(s) You're Interested to Get</p>
                </h2>

                <div class="row contact-row">
                    <div class="col-sm-12 col-md-6 col-lg-6 column-1 services" data-aos="fade-left">
                        <div class="row">
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/seo.svg" />
                                <span>SEO</span>

                            </div>
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/ppc.svg" />
                                <span>Pay-Per-Click Campaign Management</span>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/cro.svg" />
                                <span>Conversion Rate Optimization</span>
                            </div>
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/ppe.svg" />
                                <span>Product Page Enhancements</span>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6 column-2" data-aos="fade-left">
                        <div class="form-sec">
                            <?php
                            echo do_shortcode('[contact-form-7 id="6f2c3ee" title="Ecom Landing Page Contact 2024"]');
                            ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!--Our Packages-->
        <?php $landing_page_section_3 = get_field('section_3'); ?>
        <?php if ($landing_page_section_3['display'] == 'true') : ?>
            <div id="our-packages" class="section-in-page section_3 bg-image has-clouds" style="background-image: url(<?= $landing_page_section_3['background']; ?>);">
                <div class="container">
                    <h2 class="title" data-aos="fade-down"><?= $landing_page_section_3['title']; ?></h2>
                    <div class="content" data-aos="fade-up">
                        <?php
                        if ($landing_page_section_3['content'] == '') {
                            $bronze = '<ul class="packages-list"><li>Website Audit</li><li>On-Page Optimization</li><li>Keyword research and selection <strong>(10 keywords)</strong></li><li>Technical SEO optimization</li><li>Local SEO</li><li>Reporting</li><li>PPC Setup <strong>(campaign budget up to 2000$)</strong></li></ul><p class="packages-btn"><a class="cta-btn green-btn has-scroll aos-init aos-animate" href="#contact-page" data-aos="zoom-in-up">Get in Touch</a></p>';
                            $silver = '<p class="packages-prev">Everything in the Bronze Shopify Booster, plus the below:</p><ul class="packages-list"><li>Competitor Analysis</li><li>Design Adjustments</li><li>Expanded keyword research and selection <strong>(20 keywords)</strong></li><li>On-Page Optimization <strong>(Content here, whether categories or blog content: up to 10)</strong></li><li>Advance Technical SEO</li><li>Off-page optimization</li><li>PPC Management <strong>(campaigns budget up to 5000$)</strong></li><li>Deep Monitoring</li><li>Advanced Quarter Reporting</li><li>Silver Conversion Rate Optimization</li></ul><p class="packages-btn"><a class="cta-btn green-btn has-scroll aos-init aos-animate" href="#contact-page" data-aos="zoom-in-up">Get in Touch</a></p>';

                            $gold = '<p class="packages-prev">Everything in the Silver Shopify Enhancer, plus the below:</p><ul class="packages-list"><li>Sophisticated technical SEO optimization</li><li>Custom UX/UI Design Recommendations</li><li>Customized SEO strategy development</li><li>On-Page and Off-Page Optimization</li><li>Design Implementation</li><li>Ongoing Performance Monitoring</li><li>Analysis and Reporting</li><li>Advanced PPC Management <strong>(for all budgets)</strong></li><li>Deep monitoring included for all platforms</li><li>Advanced Analytics and Reporting</li><li>Gold Conversion Optimization</li><li>Dedicated Account Manager</li><li>Creative assets analysis &amp; recommendations</li></ul><p class="packages-btn"><a class="cta-btn green-btn has-scroll aos-init aos-animate" href="#contact-page" data-aos="zoom-in-up">Get in Touch</a></p>';
                        ?>

                            <!--desktop-->
                            <div class="row packages-desktop">
                                <div class="col-4 col-sm-4 col-md-4 col-lg-4 packages-content bronze">
                                    <p class="packages-title">Bronze Shopify Booster</p>
                                    <?php echo $bronze; ?>
                                </div>
                                <div class="col-4 col-sm-4 col-md-4 col-lg-4 packages-content silver">
                                    <p class="packages-title">Silver Shopify Enhancer</p>
                                    <?php echo $silver; ?>
                                </div>
                                <div class="col-4 col-sm-4 col-md-4 col-lg-4 packages-content gold">
                                    <p class="packages-title">Gold Shopify Optimizer</p>
                                    <?php echo $gold; ?>
                                </div>
                            </div>

                            <!--mobile -->
                            <div class="packages-mobile">
                                <div class="row">
                                    <div class="col-4 tablink" onclick="openPage('bronze-mobile', this, 'bronze')">Bronze Shopify Booster</div>
                                    <div class="col-4 tablink" onclick="openPage('silver-mobile', this, 'silver')">Silver Shopify Enhancer</div>
                                    <div class="col-4 tablink" id="defaultOpen" onclick="openPage('gold-mobile', this, 'gold')">Gold Shopify Optimizer</div>
                                </div>

                                <div id="bronze-mobile" class="tabcontent bronze">
                                    <p style="text-align:center;"><img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/bronze-coin.png" /></p>
                                    <?php echo $bronze; ?>
                                </div>

                                <div id="silver-mobile" class="tabcontent silver">
                                    <p style="text-align:center;"><img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/silver-coin.png" /></p>
                                    <?php echo $silver; ?>
                                </div>

                                <div id="gold-mobile" class="tabcontent gold">
                                    <p style="text-align:center;"><img src="https://petrikorsolutions.com/wp-content/uploads/2024/05/gold-coin.png" /></p>
                                    <?php echo $gold; ?>
                                </div>


                            </div>

                            <p class="packages-text-below">These packages are designed to cater to different levels of needs and investment, providing scalable solutions for your e-commerce business looking to enhance your online presence and sales through targeted SEO and PPC strategies.</p>
                            <p style="text-align: center; margin-top: 15px;"><a class="cta-btn red-btn has-scroll aos-init aos-animate" href="#contact-page" data-aos="zoom-in-up">Get Started Now</a></p>






                        <?php
                        } else {
                            echo $landing_page_section_3['content'];
                        }
                        ?>
                    </div>
                </div>
                <?php if ($landing_page_section_3['has_clouds'] == 'true') : ?>
                    <?php get_template_part('template-parts/content', 'clouds'); ?>
                <?php endif; ?>
            </div>

        <?php endif; ?>


    </section>
</div>


<!--Our Promises-->
<?php $landing_page_section_4 = get_field('section_4'); ?>
<?php if ($landing_page_section_4['display'] == 'true') : ?>
    <div class="section-in-page section-promises section_4 bg-image has-clouds"
        style="background-image: url(<?= $landing_page_section_4['background']; ?>);">
        <div class="container">
            <h2 class="title" data-aos="fade-down"><?= $landing_page_section_4['title']; ?></h2>
            <?= $landing_page_section_4['subtitle']; ?>
            <div class="content" data-aos="fade-up">
                <?= $landing_page_section_4['content']; ?>
            </div>
        </div>
        <?php if ($landing_page_section_4['has_clouds'] == 'true') : ?>
            <?php get_template_part('template-parts/content', 'clouds'); ?>
        <?php endif; ?>
    </div>


<?php endif; ?>

<!--Our Promises-->
<?php $landing_page_section_5 = get_field('section_5'); ?>
<?php if ($landing_page_section_5['display'] == 'true') : ?>
    <div class="section-in-page section_5 bg-image has-clouds" style="background-image: url(<?= $landing_page_section_4['background']; ?>);">
        <div class="container">
            <h2 class="title" data-aos="fade-down"><?= $landing_page_section_5['title']; ?></h2>
            <p class="sub-title" data-aos="fade-down"><?= $landing_page_section_5['subtitle']; ?></p>
            <div class="content" data-aos="fade-up">
                <?= $landing_page_section_5['content']; ?>
            </div>
        </div>
        <?php if ($landing_page_section_4['has_clouds'] == 'true') : ?>
            <?php get_template_part('template-parts/content', 'clouds'); ?>
        <?php endif; ?>
    </div>


<?php endif; ?>

</section>
</div>
<?php
get_footer();
