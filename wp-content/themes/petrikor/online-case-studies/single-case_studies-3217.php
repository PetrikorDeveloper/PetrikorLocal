<?php
/* Template for a single Case Study (ID 3120) */

get_header();

if (have_posts()) :
  while (have_posts()) : the_post();

    $post_id = get_the_ID();

    // 🔹 Header fields
    $header_image         = get_field('header_image', $post_id);
    $smal_header_image    = get_field('smal_header_image', $post_id);
    $display_header_image = get_field('display_header_image', $post_id);
    $has_clouds           = get_field('has_clouds', $post_id);
    $header_title         = get_field('header_title', $post_id);
    $bottom_banner        = get_field('bottom_banner', $post_id);

    $title     = $header_title ?: get_the_title();
    $style     = $smal_header_image ? "height: 300px" : "";
    $image_url = $header_image ?: '';

    // 🔹 Analytics group
    $analytics_group     = get_field('analytics', $post_id);
    $first_label_text    = $analytics_group['first_label_text'] ?? '';
    $first_label_value   = $analytics_group['first_label_value'] ?? '';
    $second_label_text   = $analytics_group['second_label_text'] ?? '';
    $second_label_value  = $analytics_group['second_label_value'] ?? '';
    $third_label_text    = $analytics_group['third_label_text'] ?? '';
    $third_label_value   = $analytics_group['third_label_value'] ?? '';
    $fourth_label_text   = $analytics_group['fourth_label_text'] ?? '';
    $fourth_label_value  = $analytics_group['fourth_label_value'] ?? '';

    // 🔹 Company description
    $company_description = get_field('company_description', $post_id);

    // 🔹 Sections repeater
    $sections            = get_field('section', $post_id);

    // 🔹 Last section group
    $last_section_group  = get_field('last_section', $post_id);
    $left_title          = $last_section_group['left_title'] ?? '';
    $center_title_image  = $last_section_group['center_title_image'] ?? '';
    $center_description  = $last_section_group['center_description'] ?? '';
    $center_small_image  = $last_section_group['center_small_image'] ?? '';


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

    $email = array_key_exists("email", $petrikor_options) ? $petrikor_options['email'] : "";
    $phone = array_key_exists("phone", $petrikor_options) ? $petrikor_options['phone'] : "";
    $copyright = array_key_exists("copyright", $petrikor_options) ? $petrikor_options['copyright'] : "";
    $copyright_bg = array_key_exists("copyright-bg", $petrikor_options) ? $petrikor_options['copyright-bg']['color'] : "";
    $logo = array_key_exists("logo", $petrikor_options) ? $petrikor_options['logo']['url'] : "";
    $footer_logo = array_key_exists("footer_logo", $petrikor_options) ? $petrikor_options['footer_logo']['url'] : "";
    $address = array_key_exists("address", $petrikor_options) ? $petrikor_options['address'] : "";
    $site_description = array_key_exists("site_description", $petrikor_options) ? $petrikor_options['site_description'] : "";
?>



    <div class="case-study paid-growth" id="<?php the_title(); ?>">

      <?php if ($display_header_image == 'true') : ?>
        <header class="page-top-section has-clouds desktop-banner">
          <section class="header-img edited-header-img" style="<?= esc_attr($style); ?>" data-aos="fade-down">
            <div class="container h-md-100">
              <div class="page-title edited-width" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200"
                data-aos-easing="ease-in-sine">
                <h1 class="title-case-studies-23" style="color: #00677e !important;"> <?= esc_html(wp_strip_all_tags($title)); ?></h1>
                <p class="desc-desc">This Luxury Retail Digital Transformation Case Study with ROAS growth shows how Petrikor delivered an SEO & PPC transformation case study across a luxury retail group in the GCC, fixing tracking, governance, and performance foundations to lift ROAS from 2.5 to 3.3 within 180 days.</p>
                <div class="flex-riv-row-ch2 justify-content-start ">
                  <a href="#contact-" class="w-auto redBtn">Book a 30min Growth Conversation</a>
                </div>
              </div>

            </div>
          </section>

          <?php if (!empty($bottom_banner)) : ?>
            <section class="bottom_banner">
              <?= wp_kses_post($bottom_banner); ?>
            </section>
          <?php endif; ?>

          <?php if ($has_clouds == 'true') :
            get_template_part('template-parts/content', 'clouds');
          endif; ?>
        </header>

        <style>
          .header-img {
            background-image: url(<?= esc_url($image_url); ?>);
          }

          .edited-header-img {
            min-height: 650px;
            background-color: transparent !important;
          }
        </style>
      <?php endif; ?>



      <?php if ($display_header_image == 'true') : ?>
        <header class="page-top-section has-clouds mobile-banner">
          <section class=" edited-header-img-mobile" style="<?= esc_attr($style); ?>;background-image:url(https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-173-1.png)" data-aos="fade-down">
            <div class="container">
              <div class="page-title edited-width">
                <p class="title-case-studies-23" style="color: #00677e !important;"><?= esc_html(wp_strip_all_tags($title)); ?></p>
              </div>
            </div>
          </section>
          <div class="container mobile-buttons">
            <p class="text-center color-black"> This Luxury Retail Digital Transformation Case Study with ROAS growth shows how Petrikor delivered an SEO & PPC transformation case study across a luxury retail group in the GCC, fixing tracking, governance, and performance foundations to lift ROAS from 2.5 to 3.3 within 180 days.</p>
            <div class="flex-riv-row-ch2 justify-content-center ">
              <a href="#contact-" class="w-auto redBtn">Book a 30min Growth Conversation</a>
            </div>
          </div>

          <?php if (!empty($bottom_banner)) : ?>
            <section class="bottom_banner">
              <?= wp_kses_post($bottom_banner); ?>
            </section>
          <?php endif; ?>
          <?php if ($has_clouds == 'true') :
            get_template_part('template-parts/content', 'clouds');
          endif; ?>
        </header>



        <style>
          .page-top-section .edited-header-img-mobile .container {
            /* min-height: 600px;*/
            display: flex;
            justify-content: center;
            align-items: end;

          }

          .edited-header-img-mobile {
            aspect-ratio: 1.5;
            display: flex;
            align-items: end;
            justify-content: center;
            padding-bottom: 2rem;
            min-height: unset !important;
          }

          .edited-header-img-mobile .title-case-studies-23 {
            text-align: center !important;
          }

          .mobile-buttons .edited-buttons a {
            font-size: 0.8rem !important;
          }

          .mobile-buttons .flex-riv-row-ch2 a {
            padding: 20px 17px !important;
          }

          @media (max-width:479px) {
            .mobile-buttons .flex-riv-row-ch2 a:nth-of-type(2) {
              padding: 20px 17px !important;
            }

          }

          @media (min-width:1200px) {

            .header-img {
              aspect-ratio: 2.37;
              max-width: 100%;
            }
          }

          .edited-header-img-mobile {
            min-height: 650px;
            background-color: transparent !important;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;

            background-attachment: scroll;
          }

          .bg-size-contain {
            background-size: contain;
          }

          .cloud-bg-centered {
            background-image: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-2-1.png');
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain;
          }

          .bg-custom-yellow {
            background-color: #e8c5834d;
            position: relative;
          }

          .bg-custom-blue {
            background-color: #00677eb3;
            position: relative;
          }

          .bg-custom-blue1 {
            background-color: #004758e6;
            position: relative;
          }

          .bg-custom-orange .container::after {
            content: '';
            display: block;
            background: #a91800b3;
            position: relative;
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 0;
            inset: 0;
          }

          .z-index-1 {
            z-index: 1;
            position: relative;
          }

          .divider-1-bottom:after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: auto;
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-3.svg') no-repeat center top;
            aspect-ratio: 23.8;
            background-size: 100% !important;
            transform: translateY(100%);
            height: 180px;
            aspect-ratio: unset !important;
          }

          .bg-custom-orange.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-5-5.svg') no-repeat center top;
            aspect-ratio: 13.8;
          }

          .line-top:before,
          .line-bottom:after {
            content: "";
            position: absolute;
            left: 0;
            width: 100%;
            aspect-ratio: 84 / 1;
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Vector-1.svg') no-repeat center bottom;
            background-size: cover;
            z-index: 1;
            transform: translateY(-50%);
            top: 0;
          }

          .line-bottom:after {
            z-index: 2;
            transform: translateY(50%);
            bottom: 0;
            top: unset;
          }

          .phase2-section {
            background-position: right bottom;
            background-size: 30%;
          }

          .bg-position-top {
            background-position: right top;
          }

          .half-yellow-divider {
            width: 100%;
            position: absolute;
            z-index: 111;
          }

          .paid-growth .half-pyramid .challenge-card {
            max-width: 100%;
            height: -webkit-fill-available;
          }

          .blue-text {
            color: #00677e;
          }

          .challenge-title {
            font-family: Retroking;
          }

          .challenge-card p {
            color: #00677e;
            font-weight: 400;
          }

          .paid-growth .challenge-card {
            padding: 30px 40px;
          }

          .paid-growth .challenge-card {
            background-image: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-10.svg');
          }

          .aboutSection .challenge-card {
            background-image: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Vector-2.svg');
            padding-bottom: 5rem;
          }

          .WhySection .challenge-card {
            background-image: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/bgPaper.webp');
            background-size: 100% 100%;
          }

          .performanceSection .challenge-card {
            background-image: url('https://petrikorsolutions.com/wp-content/uploads/2025/10/Vector-8.svg');
          }

          .performanceSection h3 {
            font-family: 'Nexa-bold' !important;
          }

          .WhySection p {
            font-size: 18px;
            line-height: 105% !important;
          }


          .bg-custom-blue1.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-5-4.svg') no-repeat center top;
            aspect-ratio: 13.8;
          }

          .playbookSection .border-img {
            filter: brightness(0) saturate(100%) invert(20%) sepia(35%) saturate(7424%) hue-rotate(177deg) brightness(87%) contrast(101%);
          }

          .bookBox {
            color: white;
            z-index: 1;
            position: absolute;
            inset: 0;
            display: flex;
            align-items: start;
            justify-content: center;
            flex-direction: column;
            padding: 1rem;
          }

          .bookBox h6 {
            font-family: 'Nexa-Bold';
            font-size: 18px;
            font-weight: 900;
            text-transform: uppercase;
          }

          .bookBox p {
            color: #FFF;
            font-family: Nexa;
            font-size: 15px !important;
            font-weight: 400;
            line-height: 110%;
          }

          .clippedImg {
            width: fit-content;
            position: relative;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            width: 100%;
            height: calc(100% + 30px);
          }

          .clippedImg.bgBlue {
            background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0NTkiIGhlaWdodD0iMTc3IiB2aWV3Qm94PSIwIDAgNDU5IDE3NyIgZmlsbD0iIzAwNjc3RSI+CiAgICAgICAgICAgICAgICAgIDxwYXRoIGQ9Ik0zMjIuOTgyIDE1OC44NDRDMzU1LjE0MiAxODQuMzEzIDQzNC43MyAxNzAuNTg4IDQ0Ni45MjYgMTc2LjVDNDQ5LjgzMSAxNzYuNSA0NTIuNzM2IDE3Ni41IDQ1NS42NDEgMTc2LjVDNDU1LjY0MSAxNTUuMDkgNDU1Ljg3MyAxMzMuODE5IDQ1Ni40NTQgMTEyLjU0N0M0NTYuMjIyIDEwMy4wMTYgNDU1Ljk4OSA5My42MjM0IDQ1NS44NzMgODMuOTU0NUM0NTUuNDA4IDU2Ljg4MTQgNDU1LjI5MiAyOS41MzIxIDQ1Ny41IDIuNDU5MTFDNDI3Ljg3IDIuMzIwOTkgMzk4LjI0IDAuMjQ5MDcgMzY4LjcyNiAwLjUyNTMyNkMzNTEuNDEzIDAuNjYzNDUzIDMzNC4xIDEuMzU0MDkgMzE2LjkwMiAyLjE4Mjg2QzMwNi45MSAyLjg3MzUgMjk2LjkxNyAzLjU2NDEzIDI4Ni45MjQgMy44NDAzOUMyODEuNTc5IDQuMTE2NjUgMjc2LjM1IDQuMzkyOSAyNzEuMDA1IDQuNjY5MTZDMjM4LjU4NiA2LjE4ODU2IDIwNi4wNTEgOC45NTExMSAxNzMuNjMyIDguNjc0ODZDMTQxLjc5NSA4LjM5ODYgMTEwLjE4OSA0LjUzMTAzIDc4LjM1MTUgMy4yODc4OEM2MS4xNTQ1IDIuNTk3MjQgNDMuODQxMiAyLjczNTM3IDI2LjY0NDIgMi4zMjA5OUMyNS4xMzM2IDIuMzIwOTkgMjMuNzM5MiAyLjE4Mjg2IDIyLjIyODcgMi4xODI4NkMyMS45OTYzIDMuNTY0MTMgMjEuNzYzOSA0LjgwNzI4IDIxLjg4MDEgNi40NjQ4MkMxOS45MDQ4IDUuMDgzNTQgMTcuODEzMiAzLjcwMjI2IDE1LjgzNzkgMi4zMjA5OUMxMi4zNTIgMi4xODI4NiA4Ljk4MjMyIDIuMDQ0NzMgNS40OTY0MyAyLjMyMDk5QzQuMTAyMDcgMi4zMjA5OSAyLjcwNzY4IDIuNDU5MTEgMS4zMTMzMiAyLjU5NzI0QzEuNjYxOTEgNy41Njk4NCAwLjUgMTMuNTA5MyAwLjUgMTguMzQzOEMwLjUgMjYuMzU1MiAwLjUwMDAxNSAzNC4zNjY2IDAuNjE2MjExIDQyLjM3OEMwLjg0ODYwNCA1OC4yNjI3IDEuMzEzMzMgNzQuMDA5MyAwLjg0ODU0MSA4OS44OTM5QzAuOTY0NzM4IDkzLjA3MDkgMS4wODA5NSA5Ni4zODU5IDEuMTk3MTQgOTkuNTYyOUMxLjc3ODEyIDExNS4xNzEgMi40NzUzMiAxMzEuMzMyIDEuMDgwOTYgMTQ2LjgwM0MwLjk2NDc2NyAxNDYuOTQxIDAuOTY0NzUyIDE0Ny4yMTcgMC45NjQ3NTIgMTQ3LjM1NUMxLjg5NDMyIDE1NS41MDUgMi45NDAwOCAxNjMuNzkyIDIuNTkxNDkgMTcxLjk0MkMyMi40NjExIDE3Mi4zNTYgNDIuMzMwNiAxNzEuNTI3IDYyLjIwMDIgMTcxLjI1MUM2MS45Njc4IDE2OS41OTQgNTMuMDE5NiAxNjAuNjg4IDUyLjY3MTEgMTU5LjMwN0M1Mi42NzExIDE1OC44OTIgNDEuMTIxMiAxNDUuMDQzIDYxLjI3MDYgMTY1LjU4OEM2My40Nzg0IDE2Ny4zODQgNjUuNTY5OSAxNjkuMzE3IDY3LjY2MTUgMTcxLjExM0M3My45MzYxIDE3MS4xMTMgODAuMjEwNiAxNzEuMTEzIDg2LjQ4NTIgMTcxLjI1MUMxOTYuNDk3IDE3NC40NTQgMTI1LjYyMyAxNjguOTAzIDI2Ny44NjggMTY4LjkwM0MyODkuNzc1IDE2OC45MDMgMjM5LjgxOSAxMzMuODEgMjk1Ljg3MSAxNjkuNTk0QzMxNi4wODkgMTcwLjQyMiAzMzYuNDIzIDE3Mi4zNTYgMzU2LjY0MiAxNzQuNDI4QzM2Ny43OTYgMTc1LjUzMyAzNzkuMDY4IDE3Ni4yMjQgMzkwLjIyMiAxNzYuNSIgc3Ryb2tlPSIjMDA2NzdFIj48L3BhdGg+CiAgICAgICAgICAgICAgICA8L3N2Zz4=);
          }

          .clippedImg.bgOrange {
            background-image: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0NTkiIGhlaWdodD0iMTc3IiB2aWV3Qm94PSIwIDAgNDU5IDE3NyIgZmlsbD0iI0NDNTU0MSI+CiAgICAgICAgICAgICAgICAgIDxwYXRoIGQ9Ik0zMjIuOTgyIDE1OC44NDRDMzU1LjE0MiAxODQuMzEzIDQzNC43MyAxNzAuNTg4IDQ0Ni45MjYgMTc2LjVDNDQ5LjgzMSAxNzYuNSA0NTIuNzM2IDE3Ni41IDQ1NS42NDEgMTc2LjVDNDU1LjY0MSAxNTUuMDkgNDU1Ljg3MyAxMzMuODE5IDQ1Ni40NTQgMTEyLjU0N0M0NTYuMjIyIDEwMy4wMTYgNDU1Ljk4OSA5My42MjM0IDQ1NS44NzMgODMuOTU0NUM0NTUuNDA4IDU2Ljg4MTQgNDU1LjI5MiAyOS41MzIxIDQ1Ny41IDIuNDU5MTFDNDI3Ljg3IDIuMzIwOTkgMzk4LjI0IDAuMjQ5MDcgMzY4LjcyNiAwLjUyNTMyNkMzNTEuNDEzIDAuNjYzNDUzIDMzNC4xIDEuMzU0MDkgMzE2LjkwMiAyLjE4Mjg2QzMwNi45MSAyLjg3MzUgMjk2LjkxNyAzLjU2NDEzIDI4Ni45MjQgMy44NDAzOUMyODEuNTc5IDQuMTE2NjUgMjc2LjM1IDQuMzkyOSAyNzEuMDA1IDQuNjY5MTZDMjM4LjU4NiA2LjE4ODU2IDIwNi4wNTEgOC45NTExMSAxNzMuNjMyIDguNjc0ODZDMTQxLjc5NSA4LjM5ODYgMTEwLjE4OSA0LjUzMTAzIDc4LjM1MTUgMy4yODc4OEM2MS4xNTQ1IDIuNTk3MjQgNDMuODQxMiAyLjczNTM3IDI2LjY0NDIgMi4zMjA5OUMyNS4xMzM2IDIuMzIwOTkgMjMuNzM5MiAyLjE4Mjg2IDIyLjIyODcgMi4xODI4NkMyMS45OTYzIDMuNTY0MTMgMjEuNzYzOSA0LjgwNzI4IDIxLjg4MDEgNi40NjQ4MkMxOS45MDQ4IDUuMDgzNTQgMTcuODEzMiAzLjcwMjI2IDE1LjgzNzkgMi4zMjA5OUMxMi4zNTIgMi4xODI4NiA4Ljk4MjMyIDIuMDQ0NzMgNS40OTY0MyAyLjMyMDk5QzQuMTAyMDcgMi4zMjA5OSAyLjcwNzY4IDIuNDU5MTEgMS4zMTMzMiAyLjU5NzI0QzEuNjYxOTEgNy41Njk4NCAwLjUgMTMuNTA5MyAwLjUgMTguMzQzOEMwLjUgMjYuMzU1MiAwLjUwMDAxNSAzNC4zNjY2IDAuNjE2MjExIDQyLjM3OEMwLjg0ODYwNCA1OC4yNjI3IDEuMzEzMzMgNzQuMDA5MyAwLjg0ODU0MSA4OS44OTM5QzAuOTY0NzM4IDkzLjA3MDkgMS4wODA5NSA5Ni4zODU5IDEuMTk3MTQgOTkuNTYyOUMxLjc3ODEyIDExNS4xNzEgMi40NzUzMiAxMzEuMzMyIDEuMDgwOTYgMTQ2LjgwM0MwLjk2NDc2NyAxNDYuOTQxIDAuOTY0NzUyIDE0Ny4yMTcgMC45NjQ3NTIgMTQ3LjM1NUMxLjg5NDMyIDE1NS41MDUgMi45NDAwOCAxNjMuNzkyIDIuNTkxNDkgMTcxLjk0MkMyMi40NjExIDE3Mi4zNTYgNDIuMzMwNiAxNzEuNTI3IDYyLjIwMDIgMTcxLjI1MUM2MS45Njc4IDE2OS41OTQgNTMuMDE5NiAxNjAuNjg4IDUyLjY3MTEgMTU5LjMwN0M1Mi42NzExIDE1OC44OTIgNDEuMTIxMiAxNDUuMDQzIDYxLjI3MDYgMTY1LjU4OEM2My40Nzg0IDE2Ny4zODQgNjUuNTY5OSAxNjkuMzE3IDY3LjY2MTUgMTcxLjExM0M3My45MzYxIDE3MS4xMTMgODAuMjEwNiAxNzEuMTEzIDg2LjQ4NTIgMTcxLjI1MUMxOTYuNDk3IDE3NC40NTQgMTI1LjYyMyAxNjguOTAzIDI2Ny44NjggMTY4LjkwM0MyODkuNzc1IDE2OC45MDMgMjM5LjgxOSAxMzMuODEgMjk1Ljg3MSAxNjkuNTk0QzMxNi4wODkgMTcwLjQyMiAzMzYuNDIzIDE3Mi4zNTYgMzU2LjY0MiAxNzQuNDI4QzM2Ny43OTYgMTc1LjUzMyAzNzkuMDY4IDE3Ni4yMjQgMzkwLjIyMiAxNzYuNSIgc3Ryb2tlPSIjQ0M1NTQxIj48L3BhdGg+CiAgICAgICAgICAgICAgICA8L3N2Zz4=");
          }

          .clippedImg.bgYellow {
            background-image: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0NTkiIGhlaWdodD0iMTc3IiB2aWV3Qm94PSIwIDAgNDU5IDE3NyIgZmlsbD0iI0UxQkU4MCI+CiAgICAgICAgICAgICAgICAgIDxwYXRoIGQ9Ik0zMjIuOTgyIDE1OC44NDRDMzU1LjE0MiAxODQuMzEzIDQzNC43MyAxNzAuNTg4IDQ0Ni45MjYgMTc2LjVDNDQ5LjgzMSAxNzYuNSA0NTIuNzM2IDE3Ni41IDQ1NS42NDEgMTc2LjVDNDU1LjY0MSAxNTUuMDkgNDU1Ljg3MyAxMzMuODE5IDQ1Ni40NTQgMTEyLjU0N0M0NTYuMjIyIDEwMy4wMTYgNDU1Ljk4OSA5My42MjM0IDQ1NS44NzMgODMuOTU0NUM0NTUuNDA4IDU2Ljg4MTQgNDU1LjI5MiAyOS41MzIxIDQ1Ny41IDIuNDU5MTFDNDI3Ljg3IDIuMzIwOTkgMzk4LjI0IDAuMjQ5MDcgMzY4LjcyNiAwLjUyNTMyNkMzNTEuNDEzIDAuNjYzNDUzIDMzNC4xIDEuMzU0MDkgMzE2LjkwMiAyLjE4Mjg2QzMwNi45MSAyLjg3MzUgMjk2LjkxNyAzLjU2NDEzIDI4Ni45MjQgMy44NDAzOUMyODEuNTc5IDQuMTE2NjUgMjc2LjM1IDQuMzkyOSAyNzEuMDA1IDQuNjY5MTZDMjM4LjU4NiA2LjE4ODU2IDIwNi4wNTEgOC45NTExMSAxNzMuNjMyIDguNjc0ODZDMTQxLjc5NSA4LjM5ODYgMTEwLjE4OSA0LjUzMTAzIDc4LjM1MTUgMy4yODc4OEM2MS4xNTQ1IDIuNTk3MjQgNDMuODQxMiAyLjczNTM3IDI2LjY0NDIgMi4zMjA5OUMyNS4xMzM2IDIuMzIwOTkgMjMuNzM5MiAyLjE4Mjg2IDIyLjIyODcgMi4xODI4NkMyMS45OTYzIDMuNTY0MTMgMjEuNzYzOSA0LjgwNzI4IDIxLjg4MDEgNi40NjQ4MkMxOS45MDQ4IDUuMDgzNTQgMTcuODEzMiAzLjcwMjI2IDE1LjgzNzkgMi4zMjA5OUMxMi4zNTIgMi4xODI4NiA4Ljk4MjMyIDIuMDQ0NzMgNS40OTY0MyAyLjMyMDk5QzQuMTAyMDcgMi4zMjA5OSAyLjcwNzY4IDIuNDU5MTEgMS4zMTMzMiAyLjU5NzI0QzEuNjYxOTEgNy41Njk4NCAwLjUgMTMuNTA5MyAwLjUgMTguMzQzOEMwLjUgMjYuMzU1MiAwLjUwMDAxNSAzNC4zNjY2IDAuNjE2MjExIDQyLjM3OEMwLjg0ODYwNCA1OC4yNjI3IDEuMzEzMzMgNzQuMDA5MyAwLjg0ODU0MSA4OS44OTM5QzAuOTY0NzM4IDkzLjA3MDkgMS4wODA5NSA5Ni4zODU5IDEuMTk3MTQgOTkuNTYyOUMxLjc3ODEyIDExNS4xNzEgMi40NzUzMiAxMzEuMzMyIDEuMDgwOTYgMTQ2LjgwM0MwLjk2NDc2NyAxNDYuOTQxIDAuOTY0NzUyIDE0Ny4yMTcgMC45NjQ3NTIgMTQ3LjM1NUMxLjg5NDMyIDE1NS41MDUgMi45NDAwOCAxNjMuNzkyIDIuNTkxNDkgMTcxLjk0MkMyMi40NjExIDE3Mi4zNTYgNDIuMzMwNiAxNzEuNTI3IDYyLjIwMDIgMTcxLjI1MUM2MS45Njc4IDE2OS41OTQgNTMuMDE5NiAxNjAuNjg4IDUyLjY3MTEgMTU5LjMwN0M1Mi42NzExIDE1OC44OTIgNDEuMTIxMiAxNDUuMDQzIDYxLjI3MDYgMTY1LjU4OEM2My40Nzg0IDE2Ny4zODQgNjUuNTY5OSAxNjkuMzE3IDY3LjY2MTUgMTcxLjExM0M3My45MzYxIDE3MS4xMTMgODAuMjEwNiAxNzEuMTEzIDg2LjQ4NTIgMTcxLjI1MUMxOTYuNDk3IDE3NC40NTQgMTI1LjYyMyAxNjguOTAzIDI2Ny44NjggMTY4LjkwM0MyODkuNzc1IDE2OC45MDMgMjM5LjgxOSAxMzMuODEgMjk1Ljg3MSAxNjkuNTk0QzMxNi4wODkgMTcwLjQyMiAzMzYuNDIzIDE3Mi4zNTYgMzU2LjY0MiAxNzQuNDI4QzM2Ny43OTYgMTc1LjUzMyAzNzkuMDY4IDE3Ni4yMjQgMzkwLjIyMiAxNzYuNSIgc3Ryb2tlPSIjRTFCRTgwIj48L3BhdGg+CiAgICAgICAgICAgICAgICA8L3N2Zz4=");
          }

          .clippedImg.bgLightBlue {
            background-image: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0NTkiIGhlaWdodD0iMTc3IiB2aWV3Qm94PSIwIDAgNDU5IDE3NyIgZmlsbD0iIzRGODA4QyI+CiAgICAgICAgICAgICAgICAgIDxwYXRoIGQ9Ik0zMjIuOTgyIDE1OC44NDRDMzU1LjE0MiAxODQuMzEzIDQzNC43MyAxNzAuNTg4IDQ0Ni45MjYgMTc2LjVDNDQ5LjgzMSAxNzYuNSA0NTIuNzM2IDE3Ni41IDQ1NS42NDEgMTc2LjVDNDU1LjY0MSAxNTUuMDkgNDU1Ljg3MyAxMzMuODE5IDQ1Ni40NTQgMTEyLjU0N0M0NTYuMjIyIDEwMy4wMTYgNDU1Ljk4OSA5My42MjM0IDQ1NS44NzMgODMuOTU0NUM0NTUuNDA4IDU2Ljg4MTQgNDU1LjI5MiAyOS41MzIxIDQ1Ny41IDIuNDU5MTFDNDI3Ljg3IDIuMzIwOTkgMzk4LjI0IDAuMjQ5MDcgMzY4LjcyNiAwLjUyNTMyNkMzNTEuNDEzIDAuNjYzNDUzIDMzNC4xIDEuMzU0MDkgMzE2LjkwMiAyLjE4Mjg2QzMwNi45MSAyLjg3MzUgMjk2LjkxNyAzLjU2NDEzIDI4Ni45MjQgMy44NDAzOUMyODEuNTc5IDQuMTE2NjUgMjc2LjM1IDQuMzkyOSAyNzEuMDA1IDQuNjY5MTZDMjM4LjU4NiA2LjE4ODU2IDIwNi4wNTEgOC45NTExMSAxNzMuNjMyIDguNjc0ODZDMTQxLjc5NSA4LjM5ODYgMTEwLjE4OSA0LjUzMTAzIDc4LjM1MTUgMy4yODc4OEM2MS4xNTQ1IDIuNTk3MjQgNDMuODQxMiAyLjczNTM3IDI2LjY0NDIgMi4zMjA5OUMyNS4xMzM2IDIuMzIwOTkgMjMuNzM5MiAyLjE4Mjg2IDIyLjIyODcgMi4xODI4NkMyMS45OTYzIDMuNTY0MTMgMjEuNzYzOSA0LjgwNzI4IDIxLjg4MDEgNi40NjQ4MkMxOS45MDQ4IDUuMDgzNTQgMTcuODEzMiAzLjcwMjI2IDE1LjgzNzkgMi4zMjA5OUMxMi4zNTIgMi4xODI4NiA4Ljk4MjMyIDIuMDQ0NzMgNS40OTY0MyAyLjMyMDk5QzQuMTAyMDcgMi4zMjA5OSAyLjcwNzY4IDIuNDU5MTEgMS4zMTMzMiAyLjU5NzI0QzEuNjYxOTEgNy41Njk4NCAwLjUgMTMuNTA5MyAwLjUgMTguMzQzOEMwLjUgMjYuMzU1MiAwLjUwMDAxNSAzNC4zNjY2IDAuNjE2MjExIDQyLjM3OEMwLjg0ODYwNCA1OC4yNjI3IDEuMzEzMzMgNzQuMDA5MyAwLjg0ODU0MSA4OS44OTM5QzAuOTY0NzM4IDkzLjA3MDkgMS4wODA5NSA5Ni4zODU5IDEuMTk3MTQgOTkuNTYyOUMxLjc3ODEyIDExNS4xNzEgMi40NzUzMiAxMzEuMzMyIDEuMDgwOTYgMTQ2LjgwM0MwLjk2NDc2NyAxNDYuOTQxIDAuOTY0NzUyIDE0Ny4yMTcgMC45NjQ3NTIgMTQ3LjM1NUMxLjg5NDMyIDE1NS41MDUgMi45NDAwOCAxNjMuNzkyIDIuNTkxNDkgMTcxLjk0MkMyMi40NjExIDE3Mi4zNTYgNDIuMzMwNiAxNzEuNTI3IDYyLjIwMDIgMTcxLjI1MUM2MS45Njc4IDE2OS41OTQgNTMuMDE5NiAxNjAuNjg4IDUyLjY3MTEgMTU5LjMwN0M1Mi42NzExIDE1OC44OTIgNDEuMTIxMiAxNDUuMDQzIDYxLjI3MDYgMTY1LjU4OEM2My40Nzg0IDE2Ny4zODQgNjUuNTY5OSAxNjkuMzE3IDY3LjY2MTUgMTcxLjExM0M3My45MzYxIDE3MS4xMTMgODAuMjEwNiAxNzEuMTEzIDg2LjQ4NTIgMTcxLjI1MUMxOTYuNDk3IDE3NC40NTQgMTI1LjYyMyAxNjguOTAzIDI2Ny44NjggMTY4LjkwM0MyODkuNzc1IDE2OC45MDMgMjM5LjgxOSAxMzMuODEgMjk1Ljg3MSAxNjkuNTk0QzMxNi4wODkgMTcwLjQyMiAzMzYuNDIzIDE3Mi4zNTYgMzU2LjY0MiAxNzQuNDI4QzM2Ny43OTYgMTc1LjUzMyAzNzkuMDY4IDE3Ni4yMjQgMzkwLjIyMiAxNzYuNSIgc3Ryb2tlPSIjNEY4MDhDIj48L3BhdGg+CiAgICAgICAgICAgICAgICA8L3N2Zz4=");
          }

          .bookBoxContainer img {
            max-height: 100%;
            height: 100%;
          }

          .bookBoxContainer {
            display: flex;
            flex-direction: row;
          }

          .flipImg {
            aspect-ratio: 0.41;
            height: calc(100% + 30px);
          }

          .liftBottomText {
            color: #000;
            text-align: center;
            font-family: Nexa;
            font-size: 20px;
            font-weight: 400;
            max-width: 740px;
            margin: auto;
          }

          .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            justify-items: center;
          }

          .WhySection .card-img {
            max-width: 200px;
            margin: auto;
          }

          .color-white {
            color: #ffffff !important;
          }

          .color-black {
            color: #000000 !important;
          }

          .roadblock-section img {
            max-width: 70%;
          }

          .aboutSection .challenge-title {
            color: #00677E;
            font-family: 'Nexa-Bold' !important;
            font-size: 25px;
            font-style: normal;
            font-weight: 900;
            line-height: 130.42%
          }

          .youtube-approach {
            text-transform: uppercase;
          }

          .desktop-banner,
          .mobile-banner {
            position: relative;
            z-index: 1;
          }



          .petrikor-header .petrikor-main-menu li a {
            color: #3b8290 !important;
          }

          .redBtn {
            background-image: url('https://petrikorsolutions.com/wp-content/uploads/2024/03/Bootom-1-3.png') !important;
            font-family: 'Nexa-Bold' !important;
            padding-right: 30px !important;
            font-size: 20px !important;
          }

          .centeredButtonText {
            align-self: center;
            padding-right: 30px;
            padding-top: 10px;
          }

          .customButtonContainer {
            flex-direction: column !important;
            align-items: flex-start !important;
            width: fit-content !important;
          }

          .aboutSection .challenge-card {
            text-align: left !important;
          }

          @media (min-width: 768px) {
            .h-md-100 {
              height: 100%;
            }

            .performanceSection {
              margin-top: -3rem;
              z-index: 1;
            }

          }

          @media (min-width: 992px) {

            .absolute-lg-center {
              position: absolute;
              top: 50%;
              transform: translateY(-50%);
              margin: auto;
              left: 0;
              right: 0;
            }
          }

          @media (max-width: 768px) {

            .challenge-card p,
            .flex-riv-row-ch2 a,
            .liftBottomText,
            .results-note {
              font-size: 14px !important;
            }

            .bookBox h6,
            .aboutSection .challenge-title,
            .youtube-approach {
              font-size: 18px !important;
            }

            .performanceSection {
              margin-top: 3rem;
              z-index: 0;
            }

            .title-case-studies-23 {
              font-size: 25px !important;
              line-height: 35px !important;
            }

            .edited-header-img-mobile {
              padding-bottom: 1rem !important;
            }

            .redBtn {
              padding: 10px 17px !important;
              font-size: 14px !important;
            }

            .phase2-stat .stat-number,
            .stats .stat-number {
              font-size: 25px !important;
              line-height: 105%;
            }

          }

          @media (max-width: 991px) {
            .redBtn {
              font-size: 16px !important;
            }
          }

          .desktop-banner,
          .mobile-banner {
            position: relative;
            z-index: 3;
          }

          .lets_talk-section {
            background-color: #CC5541 !important;
            padding: 20px 0;
            mix-blend-mode: normal !important;
            z-index: 1;
          }
        </style>
      <?php endif; ?>
      <!-- Performance Snapshot -->
      <section class="py-5 red-back position-relative paid-growth bg-custom-blue1 line-top divider-1-bottom performanceSection">
        <div class="container mt-5">
          <h2 class="mb-3 usc-sec-title text-capitalize white-color" data-aos="fade-right">Performance Snapshot</h2>
          <div class="py-3 row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-12 col-md-6 col-lg-4">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">180</h3>
                <p class="my-0 youtube-approach">Days</p>
                <p class="mt-1 color-black">
                  Jan 6 – Jun 6, 2025
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-4">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">3</h3>
                <p class="my-0 youtube-approach">Luxury Brands</p>
                <p class="mt-1 color-black">
                  Across GCC region
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>

            <div class="col-12 col-md-12 col-lg-4">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">3.3x</h3>
                <p class="my-0 youtube-approach">ROAS</p>
                <p class="mt-1 color-black">
                  Up from 2.5
                  (flagship brand)
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>

          <div class="row g-4 justify-content-center" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">60+</h3>
                <p class="my-0 youtube-approach">Quick Wins</p>
                <p class="mt-1 color-black">
                  Actionable fixes implemented
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">32%</h3>
                <p class="my-0 youtube-approach">Marketing Efficiency</p>
                <p class="mt-1 color-black">
                  More revenue on same spend
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>
          <p class="mt-5 mb-2 text-center text-white results-note font-weight-normal" data-aos="fade-up">Comprehensive systems audit across ERP, POS, CRM, and Site UX unlocked immediate performance gains and long-term strategic advantages.</p>
        </div>
      </section>

      <!-- The Roadblock -->
      <section class="overflow-hidden position-relative phase2-section roadblock-section">

        <img
          src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Mask-group-1.webp"
          class="d-lg-block d-none mw-70"
          alt="Luxury storefront" />


        <div class="container pt-5 pt-lg-0 absolute-lg-center">
          <div class="row align-items-center">

            <!-- Left visual -->
            <div class="mb-4 col-lg-5 mb-lg-0">
              <div class="position-relative">
                <!-- Main image -->

              </div>
            </div>

            <!-- Right content -->
            <div class="col-lg-7">
              <div class="px-lg-4" data-aos="fade-left">

                <h2 class="mb-5 usc-sec-title text-capitalize">digital marketing case study GCC</h2>

                <div class="color-black font-weight-normal">
                  <p class="mb-3">
                    Prestige in store, frustration online. Despite commanding respect in physical retail, the luxury group faced
                    a digital disconnect that threatened market position and profitability.
                  </p>

                  <p class="mb-3">
                    Traffic stagnated while conversion costs climbed precipitously. Without a single source of truth guiding
                    decisions, marketing investments yielded diminishing returns. Fragmented data across disconnected platforms
                    created blind spots in customer journeys, while unclear ownership structures delayed critical improvements.
                  </p>

                  <p class="mb-0">
                    The result: premium brands hemorrhaging digital potential and market share to more agile competitors.
                  </p>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>
      <!-- our playbook section -->
      <section class="py-5 my-5 position-relative bg-custom-yellow line-top divider-1-bottom m-lg-n5">
        <div class="container mt-5 playbookSection">
          <h2 class="mb-5 usc-sec-title text-capitalize" data-aos="fade-right">Our Playbook</h2>
          <div class="mb-5 row g-4 " data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card ">
                <h3 class="challenge-title">UX + SEO + Mobile + Ads + Influencer + Social + data mapping</h3>
                <p class="blue-text">
                  •Deep-dive audits across UX, SEO, mobile, ads, influencer, and social channels<br><br>
                  •Mapped ERP–POS–CRM touch points to identify data leaks<br><br>
                  •Surfaced 60+ "fix now" and "build next" priorities
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h3 class="challenge-title">RACI, sprint rituals, zero-gap tracking: GA4 + Meta + Google Ads</h3>
                <p class="blue-text">
                  •Established clear roles, RACI matrices and sprint rituals for marketing teams<br><br>
                  •Implemented zero-gap tracking with rebuilt GA4, Meta, and Google Ads tagging<br><br>
                  •Upskilled teams through live and remote coaching
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>

          <div class="row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h3 class="challenge-title">SEO hygiene + Ads restructuring + email & WhatsApp journeys</h3>
                <p class="blue-text">
                  •SEO clean-ups and technical hygiene across five brand domains<br><br>
                  •Re-architected Ads accounts with accurate SKUs and higher match scores<br><br>
                  •Planned automated journeys via email & WhatsApp for buyers
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card postion-relative">
                <h3 class="challenge-title">POS/ERP assessment + Shopify migration path + executive dashboard</h3>
                <p class="blue-text">
                  •Conducted first formal POS & ERP assessment in the group's history <br><br>
                  •Created Shopify migration path with complete hand-off playbook <br><br>
                  •Implemented executive dashboard tracking online sales
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- The Lift: Measurable Results -->
      <section class="py-3 my-0 py-md-5 my-md-5">
        <div class="container mt-5 playbookSection">
          <h2 class="mb-5 usc-sec-title text-capitalize" data-aos="fade-right">The Lift: Measurable Results</h2>
          <div class="mb-5 liftBottomText" data-aos="fade-up">
            "For the first time we actually have proper SEO and paid ads implementation, and reliable reporting", Group CMO
          </div>
          <div class="mb-3 row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="mb-5 col-lg-6 col-md-6 bookBoxContainer" data-aos="fade-right">
              <div class="flipImg">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Isolation-Mode.svg" />
              </div>
              <div class="clippedImg bgBlue">
                <div class="bookBox">
                  <h6>ROAS 2.5 → 3.3</h6>
                  <p>Achieved during traditionally low-sales season, representing significant efficiency improvement</p>
                </div>
              </div>
            </div>
            <!-- Card 2 -->
            <div class="mb-5 col-lg-6 col-md-6 bookBoxContainer">
              <div class="flipImg">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Isolation-Mode.svg" />
              </div>
              <div class="clippedImg bgOrange">
                <div class="bookBox">
                  <h6>Marketing Efficiency +32%</h6>
                  <p>Generated substantially more revenue on the same marketing spend</p>
                </div>
              </div>
            </div>
          </div>
          <div class="mb-5 row" data-aos="fade-right">
            <!-- Card 3 -->
            <div class="mb-5 col-lg-6 col-md-6 bookBoxContainer">
              <div class="flipImg">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Isolation-Mode.svg" />
              </div>
              <div class="clippedImg bgYellow">
                <div class="bookBox">
                  <h6>SEO Health Score +28%</h6>
                  <p>Reduced reliance on costly paid traffic with organic growth fundamentals</p>
                </div>
              </div>
            </div>
            <!-- Card 4 -->
            <div class="mb-5 col-lg-6 col-md-6 bookBoxContainer">
              <div class="flipImg">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Isolation-Mode.svg" />
              </div>
              <div class="clippedImg bgLightBlue">
                <div class="bookBox">
                  <h6>Zero Blind Spots</h6>
                  <p>Unified tracking and weekly insight reports provided complete visibility</p>
                </div>
              </div>
            </div>
          </div>
          <p class="mt-5 text-center  results-note font-weight-normal" data-aos="fade-up">
            <strong>Timeframe:</strong> Jan 6 – Jun 6, 2025 (180 days) across 3 luxury brands in the GCC | <strong>ROAS:</strong> 2.5 → 3.3 (flagship brand) | <strong>Marketing Efficiency:</strong> +32% (more revenue on same spend) | <strong>SEO Health Score:</strong> +28% (stronger organic fundamentals) | <strong>Execution:</strong> 60+ quick wins implemented + zero blind spots via unified tracking & weekly insight reports
          </p>

      </section>
      <!-- Why it worked section -->
      <section class="py-5 position-relative bg-custom-orange line-top divider-1-bottom">
        <div class="container mt-5 WhySection">
          <h2 class="mb-5 usc-sec-title text-capitalize color-white z-index-1" data-aos="fade-right">End-to-End Scope + Hands-On Coaching + Action Bias</h2>
          <div class="mb-5 grid-3 z-index-1" data-aos="fade-up">
            <!-- Card 1 -->
            <div class="p-3 py-5 text-center challenge-card">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/ChatGPT-Image-Oct-27-2025-05_17_53-PM-1.svg" class="card-img">
              <div class="text-left card-body">
                <h3 class="card-title challenge-title">End-to-End Scope</h3>
                <p class="card-text blue-text">We addressed marketing, technology, and operations as interconnected systems rather than isolated challenges. This holistic approach eliminated the root causes of performance issues instead of merely treating symptoms.</p>
              </div>
            </div>
            <!-- Card 2 -->
            <div class="p-3 py-5 text-center challenge-card">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/ChatGPT-Image-Oct-28-2025-09_16_00-AM-1.svg" class="card-img">
              <div class="text-left card-body">
                <h3 class="card-title challenge-title">Hands-On Coaching</h3>
                <p class="card-text blue-text"> Instead of creating dependency, we built internal capability through side-by-side work with your teams. This approach ensured knowledge transfer and sustainable performance improvements long after our engagement ended.</p>
              </div>
            </div>
            <!-- Card 3 -->
            <div class="p-3 py-5 text-center challenge-card">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/ChatGPT-Image-Oct-28-2025-10_24_50-AM-1.svg" class="card-img">
              <div class="text-left card-body">
                <h3 class="card-title challenge-title">Action Bias</h3>
                <p class="card-text blue-text">We prioritized implementation over extended analysis, with 60% of identified fixes deployed within 90 days. This rapid execution created momentum and early wins that funded and justified the larger strategic initiatives.</p>
              </div>
            </div>

          </div>


        </div>
      </section>
      <!-- Ready For Your Own Turnaround? -->
      <section class="overflow-hidden position-relative phase2-section turnaoundSection roadblock-section">

        <img
          src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-6-1-1-1.webp"
          class="ml-auto d-lg-block d-none mw-70"
          alt="Luxury storefront" />


        <div class="container pt-5 absolute-lg-center pt-lg-0">
          <div class="row align-items-center" data-aos="fade-right">

            <!-- Left content -->
            <div class="col-lg-6">
              <div class="px-lg-4">
                <h2 class="mb-5 usc-sec-title text-capitalize">Ready For Your Own Turnaround?</h2>
                <div class="color-black">
                  <p class="mb-3">
                    Stop patching symptoms. Fix the system.
                  </p>
                  <p class="mb-3">
                    Luxury retail groups face unique challenges in today's digital landscape. The pressure to maintain brand exclusivity while meeting modern customer expectations creates complexity that generic solutions cannot address.
                  </p>
                  <p class="mb-0">
                    Our proven methodology delivers rapid results by addressing the entire ecosystem, from marketing efficiency to operational excellence to technical infrastructure, creating a foundation for sustainable growth.
                  </p>
                </div>
                <div class="mt-5 flex-riv-row-ch2 justify-content-start customButtonContainer">
                  <a href="#contact-" class="w-auto redBtn">Book a 30min Growth Conversation</a>
                  <p class="text-center blue-text font-weight-normal centeredButtonText">(We reply within one business day.)</p>
                </div>
              </div>
            </div>

            <!-- Right visual -->
            <div class="mb-4 col-lg-6 mb-lg-0">
              <div class="position-relative">
                <!-- Main image -->

              </div>
            </div>


          </div>
        </div>
      </section>
      <!-- About Petrikor Digital Solutions section -->
      <section class="py-5 phase2-section position-relative bg-custom-blue line-top aboutSection line-bottom">
        <div class="container mt-5 ">
          <h2 class="mb-5 usc-sec-title text-capitalize color-white" data-aos="fade-right">About Petrikor Digital Solutions</h2>
          <p class="mb-5 color-white font-weight-normal pr-lg-4" data-aos="fade-right">Petrikor Digital Solutions is a Dubai-based growth consultancy helping premium and luxury brands scale profitably across the GCC and beyond. We specialize in transforming fragmented digital ecosystems into cohesive growth engines that honor brand heritage while embracing digital innovation.</p>
          <div class="mb-5 row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-4">
              <div class="challenge-card ">
                <h4 class="challenge-title blue-text">Services</h4>
                <p class="color-black">
                  •Digital Strategy<br>
                  •E-commerce Optimization<br>
                  •Marketing Efficiency
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
            <!-- Card 2 -->
            <div class="col-lg-4">
              <div class="challenge-card">
                <h4 class="challenge-title blue-text">Industries</h4>
                <p class="color-black">
                  •Perfumes & Beauty<br>
                  •Food & Beverage<br>
                  •Sports & Lifestyle
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
            <!-- Card 3 -->
            <div class="col-lg-4">
              <div class="challenge-card">
                <h4 class="challenge-title blue-text">Contact</h4>
                <p class="color-black">
                  +971 58 10 11 504 <br>
                  info@petrikorsolutions.com
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>

        </div>
      </section>

      <?php
      $last_section_group = get_field('last_section'); // Assuming 'analytics' is the field name
      $left_title = '';
      $center_title_image = '';
      $center_description = '';
      $center_small_image = '';
      if ($last_section_group) {
        $left_title = $last_section_group['left_title']; // Subfield 'title'
        $center_title_image = $last_section_group['center_title_image']; // Subfield 'description'
        $center_description = $last_section_group['center_description']; // Subfield 'title'
        $center_small_image = $last_section_group['center_small_image']; // Subfield 'description'
      }
      ?>

      <section class="pt-5 mt-5 faq ">

        <div class="container  playbookSection position-relative faq-card-height">
          <h2 class="mb-5 usc-sec-title" data-aos="fade-right">Frequently Asked Questions (FAQ)</h2>
          <div class="faq-card card-1">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">Does this SEO & SEM strategy work for other luxury brands?</span></p>
            <p class="text-correct mb-0 faq-answer">because the framework is built around fundamentals: technical SEO hygiene, bilingual intent mapping, accurate tracking, and bottom-funnel campaign structure. The exact channels and creatives change by category, but the full-funnel approach scales well across luxury retail in the GCC.</p>
          </div>
          <div class="faq-card card-2">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">How long did it take to see measurable results?</span></p>
            <p class="text-correct mb-0 faq-answer">efficiency improvements typically appear within weeks once tracking and campaign structure are fixed. In this project, paid-channel revenue climbed from AED 90,000 to AED 499,000+ within four months, alongside ROAS improvement from 2.5x to 3.28x.</p>
          </div>
          <div class="faq-card card-3">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">Which channels delivered the biggest impact?</span></p>
            <p class="text-correct mb-0 faq-answer">biggest impact came from aligning Google and Meta paid media with accurate purchase attribution, then optimizing toward bottom-funnel outcomes. SEO work supported performance by improving site health, multilingual consistency, and search-intent-aligned content.</p>
          </div>
          <div class="faq-card card-4">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">What changed in tracking to connect ad spend to revenue?</span></p>
            <p class="text-correct mb-0 faq-answer">standardized UTMs, aligned platform reporting with back-end purchase data, and built a unified dashboard so leadership could see ROAS, MER, and revenue contribution in one place.</p>
          </div>
          <div class="faq-card card-5">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">How did you adapt campaigns for Ramadan shopping behavior in the UAE?</span></p>
            <p class="text-correct mb-0 faq-answer" style="margin-top:-2rem;">adjusted budgets, bidding, creatives, and audience segmentation around high-intent demand spikes, then monitored MER and ROAS daily to preserve efficiency through the season.</p>
          </div>
        </div>

      </section>
      <div class="" style="position:relative;z-index:5;">
        <img style="width:100%;height:25px;" src="https://petrikorsolutions.com/wp-content/uploads/2026/02/Frame-1.webp" />
      </div>
      <div class="lets_talk-section   bg-image bg-image-fixed has-clouds lazyloaded" data-clouds="has-clouds" data-bg="" style="z-index:5;padding:40px 0;">
        <div class="d-flex flex-column justify-content-between align-items-center">
          <p class="title pt-3 aos-init aos-animate" data-aos="zoom-in-up" style="color:#F1E4B2 !important;">Interested in working with us?</p>
          <div class="content aos-init aos-animate" data-aos="zoom-in-up" style="text-align:center;">
            <h4><span style="color: #F1E4B2;">Tell Us Your Problem</span></h4>
            <h4><span style="color: #F1E4B2;">and Get The Best Services for You</span></h4>
          </div>
          <a id="to-contact" href="#contact-"><i class="fas fa-chevron-down" style="color:#F1E4B2;"></i></a>
        </div>
      </div>
      <div class=" divider-blog-after" style="margin-top: -1rem;">
        <img style="width:100%;height:25px;" src="https://petrikorsolutions.com/wp-content/uploads/2026/02/Frame-1-1.webp" />
      </div>

      <!--
      <div class="lets_talk-section bg-image bg-image-fixed has-clouds lazyloaded" data-clouds="has-clouds" data-bg="" style="background-image: url(data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20500%20300%22%3E%3C/svg%3E);z-index:5;">
        <div class="d-flex flex-column justify-content-between align-items-center">
          <p class="pt-3 title aos-init aos-animate" data-aos="zoom-in-up" style="color:#F1E4B2 !important;">Interested in working with us?</p>
          <div class="content aos-init aos-animate" data-aos="zoom-in-up" style="text-align:center;">
            <h4><span style="color: #F1E4B2;">Tell Us Your Problem</span></h4>
            <h4><span style="color: #F1E4B2;">and Get The Best Services for You</span></h4>
          </div>
          <a id="to-contact" href="#contact-"><i class="fas fa-chevron-down" style="color:#F1E4B2;"></i></a>

        </div>
      </div>
      <div class="divider-talk-portfolio divider-blog-after" style>
        <img style="width:100%;height:25px;" src="https://petrikorsolutions.com/wp-content/themes/petrikor/assets/img/divider-blog-small.png" />
      </div>
        -->
      <section class="contact-form" id="<?= is_front_page() ? "contact" : "contact-" . $postType; ?>">
        <div class="container">
          <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6 column-1 social-sec-box" data-aos="fade-right">
              <div class="social-sec">
                <div class="boxed" data-aos="fade-right">

                  <?php if ($linkedin) : ?>
                    <a class="linkedin" target="_blank" href="<?= $linkedin; ?>" data-aos="fade-left"></a>
                  <?php endif; ?>
                  <?php if ($instagram) : ?>
                    <a class="instagram" target="_blank" href="<?= $instagram; ?>" data-aos="fade-down"></a>
                  <?php endif; ?>
                  <?php if ($tiktok) : ?>
                    <a class="tiktok" target="_blank" href="<?= $tiktok; ?>" data-aos="fade-down"></a>
                  <?php endif; ?>
                  <?php if ($facebook) : ?>
                    <a class="facebook" target="_blank" href="<?= $facebook; ?>" data-aos="fade-up"></a>
                  <?php endif; ?>
                  <?php if ($twitter) : ?>
                    <a class="twitter" target="_blank" href="<?= $twitter; ?>" data-aos="fade-down"></a>
                  <?php endif; ?>
                  <?php if ($be) : ?>
                    <a class="behance" target="_blank" href="<?= $be; ?>" data-aos="fade-up"></a>
                  <?php endif; ?>
                  <?php if ($youtube) : ?>
                    <a class="youtube" target="_blank" href="<?= $youtube; ?>" data-aos="fade-down"></a>
                  <?php endif; ?>
                  <?php if ($pinterest) : ?>
                    <a class="pinterest" target="_blank" href="<?= $pinterest; ?>" data-aos="fade-right"></a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-6 column-2" data-aos="fade-left">
              <div class="form-sec">
                <?php
                $lang = get_bloginfo("language");
                if ($lang == 'ar')
                  echo do_shortcode('[contact-form-7 id="2098" title="Contact Us_ar"]');
                else
                  echo do_shortcode('[contact-form-7 id="5" title="Contact Us"]');
                ?>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
    <script>
      function setEqualHeights() {
        const tiers = document.querySelectorAll('.pyramid-tier');
        if (!tiers.length) return;

        // Reset heights first (important when resizing smaller)
        tiers.forEach(tier => tier.style.height = 'auto');

        // Find the tallest one
        const maxHeight = Math.max(...Array.from(tiers).map(tier => tier.offsetHeight));

        // Apply that height to all
        tiers.forEach(tier => tier.style.height = `${maxHeight}px`);
      }

      // Run on load and on resize
      window.addEventListener('load', setEqualHeights);
      window.addEventListener('resize', setEqualHeights);

      function setFaqCardEqualHeights() {
        if (window.innerWidth >= 768 && window.innerWidth <= 991) {
          const cards = document.querySelectorAll('.faq-card');
          if (!cards.length) return;

          cards.forEach(card => card.style.height = 'auto');
          const maxHeight = Math.max(...Array.from(cards).map(card => card.offsetHeight));
          cards.forEach(card => card.style.height = `${maxHeight}px`);
        }
      }

      window.addEventListener('load', setFaqCardEqualHeights);
      window.addEventListener('resize', setFaqCardEqualHeights);

      // FAQ card click functionality
      document.addEventListener('DOMContentLoaded', function() {
        const faqCards = document.querySelectorAll('.faq-card');

        faqCards.forEach(card => {
          card.addEventListener('click', function() {
            // Check if card is already active
            const isActive = this.classList.contains('active');

            // Remove active class from all cards
            faqCards.forEach(c => c.classList.remove('active'));

            // If card wasn't active, add active class to clicked card
            if (!isActive) {
              this.classList.add('active');
            }
          });
        });
      });
    </script>
<?php
  endwhile;
endif;

get_footer();
