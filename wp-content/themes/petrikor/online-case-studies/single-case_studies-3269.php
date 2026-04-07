<?php
/* Template for a single Case Study (ID 3122) */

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



    <div class="case-study " id="<?php the_title(); ?>">

      <?php if ($display_header_image == 'true') : ?>
        <header class="page-top-section has-clouds desktop-banner">
          <section class="header-img edited-header-img" style="<?= esc_attr($style); ?>" data-aos="fade-down">
            <div class="container">
              <div class="page-title edited-width" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200"
                data-aos-easing="ease-in-sine">
                <h1 class="title-case-studies-23" style="color: #00677e !important;font-size:40px !important;"> <?= esc_html(wp_strip_all_tags($title)); ?></h1>

                <div class="flex-riv-row-ch2 justify-content-start edited-buttons ">
                  <a href="#contact-">Start Selling on Amazon Saudi Today</a>
                  <a href="/case-studies/">Other Case Studies</a>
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
            aspect-ratio: 2.37;
            max-width: 100%;
          }

          .edited-header-img {
            min-height: 650px;
            background-color: transparent !important;
          }

          .edited-width {
            top: 40% !important;
          }
        </style>
      <?php endif; ?>
      <?php if ($display_header_image == 'true') : ?>
        <header class="page-top-section has-clouds mobile-banner">
          <section class=" edited-header-img-mobile" style="<?= esc_attr($style); ?>;background-image:url(https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-173-1.webp)" data-aos="fade-down">
            <div class="container">
              <div class="page-title edited-width" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200"
                data-aos-easing="ease-in-sine">
                <p class="title-case-studies-23" style="color: #00677e !important;"><?= esc_html(wp_strip_all_tags($title)); ?></p>


              </div>

            </div>
          </section>
          <div class="container mobile-buttons">

            <div class="flex-riv-row-ch2 justify-content-center edited-buttons ">
              <a href="#contact-">Start Selling on Amazon Saudi Today</a>
              <a href="/case-studies/">Other Case Studies</a>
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
            /* min-height: 600px; */
            display: flex;
            justify-content: center;
            align-items: end;

          }

          .edited-header-img-mobile .title-case-studies-23 {
            text-align: center !important;
          }

          .desktop-banner,
          .mobile-banner {
            position: relative;
            z-index: 1;
          }

          .mobile-buttons .edited-buttons a {
            font-size: 0.8rem !important;
          }

          .mobile-buttons .flex-riv-row-ch2 a {
            padding: 20px 17px !important;
          }

          @media (max-width:479px) {
            .mobile-buttons .flex-riv-row-ch2 a:nth-of-type(2) {
              padding: 30px 17px !important;
            }

          }

          .edited-header-img-mobile {
            aspect-ratio: 1.5;
            display: flex;
            align-items: end;
            justify-content: center;
            padding-bottom: 2rem;
            min-height: unset !important;
            background-position: bottom;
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
            font-family: Nexa;
            font-size: 18px;
            font-weight: 900;
            text-transform: uppercase;

          }

          .bookBox p {
            color: #FFF;
            font-family: Nexa;
            font-size: 16px;
            font-weight: 400;
          }

          .clippedImg {
            width: fit-content;
            position: relative;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            width: 100%;
            height: calc(100% + 30px);
            margin-left: -2px;

          }

          @media (min-width:768px) {
            .edited-clip.clippedImg {
              height: 366.391px;
            }
          }

          .clippedImg.first-bg {
            background-image: url(https://petrikorsolutions.com/wp-content/uploads/2026/01/Mask-group-27.png);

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

          .bg-custom-pink {
            background-color: #CC5541CC;
            position: relative;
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
            height: 200px;
            aspect-ratio: unset !important;
          }

          .bg-custom-pink.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-8.webp') no-repeat center top;
            aspect-ratio: 11.5;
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

          .bg-custom-orange.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-5-5.svg') no-repeat center top;
            aspect-ratio: 13.8;
            z-index: 1;
          }

          .faq.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-5-5.svg') no-repeat center top;
            aspect-ratio: 13.8;
            z-index: 1;
          }

          .z-index-1 {
            z-index: 1;
            position: relative;
          }

          .performanceSection {
            margin-top: -3rem;
            z-index: 0;
          }

          .bg-custom-yellow {
            background-color: #e8c5834d;
            position: relative;
          }

          .bg-custom-blue {
            background: #00677eb3;
            position: relative;
            height: fit-content !important;
            overflow: unset !important;
          }

          .bg-custom-blue.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-3-2.svg') no-repeat center top;
            aspect-ratio: 11.5;
          }

          .label-p {
            background-image: url(https://petrikorsolutions.com/wp-content/uploads/2026/01/Mask-group-26.webp);
            background-size: contain;
            background-repeat: no-repeat;
            width: 40%;
            padding: 1rem 2rem;
            background-position: center;
          }

          .a-inline {
            color: #000;
            font-family: Nexa;
            font-weight: 900;
          }

          @media (max-width:768px) {
            .label-p {
              width: 50%;
              padding: 1rem;
            }

            .performanceSection {
              margin-top: 0;
              z-index: 0;
            }

            .edited-center {
              text-align: left !important;
            }

            .items-image {
              max-width: 200px
            }

            .padding-none {
              padding-top: 0 !important;
              padding-bottom: 0 !important;
            }
          }

          @media (min-width:768px) {
            .big-screen-padding {
              padding-left: 3rem !important;
            }
          }

          @media (min-width:769px) and (max-width:991px) {
            .label-p {
              width: 70%;
              padding: 1rem;
            }
          }

          .bg-filetr-beige:before {

            content: "";
            position: absolute;
            inset: 0;
            background-image: inherit;
            background-size: inherit;
            background-position: inherit;
            filter: brightness(0) saturate(100%) invert(100%) sepia(37%) saturate(502%) hue-rotate(314deg) brightness(96%) contrast(95%);
            z-index: 0;
          }


          @media (max-width:400px) {
            .bookBox h6 {
              font-size: 15px;
            }

            .bookBox p {
              font-size: 13px;
            }

          }

          @media only screen and (min-width: 1024px) and (max-height: 1366px) {
            .desc-desc {
              font-size: 18px !important;
              line-height: 120% !important;
              max-width: 75% !important;
            }
          }

          .lets_talk-section {
            background-color: #CC5541 !important;
            padding: 20px 0;
            mix-blend-mode: normal !important;
            z-index: 1;
          }

          .nexaBold {
            font-family: 'Nexa-Bold', sans-serif !important;
          }

          /* .bg-custom-yellow .divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-9-1.webp') no-repeat center top;
            aspect-ratio: 11.5;
          } */
        </style>
      <?php endif; ?>
      <section class="py-5 performanceSection">
        <div class="container mt-5 text-center">
          <p class="text-correct mb-5" data-aos="fade-right">A seller started with an inactive account on Amazon Saudi Arabia and needed a complete activation + launch roadmap for the Saudi eCommerce Market (fast-growing, highly competitive, and price-sensitive).</p>

          <p class="text-correct mb-5" data-aos="fade-right">Petrikor designed and executed the end-to-end activation inside Amazon Seller Central then validated a profitable launch plan using an Amazon KSA Product Research Strategy</p>

          <p class="text-correct mb-5" data-aos="fade-right">The execution included listing creation, creative assets, and an Amazon FBA Setup for KSA Market with Amazon FBA to reduce friction from fulfilment to returns. Outcome: the first product launch surpassed its target, reaching 80+ units sold in one month (vs. 30 units goal) supported by structured Amazon PPC execution and pricing lessons that strengthened long-term margin control.</p>

          <p class="text-correct mb-5" data-aos="fade-right"> Petrikor operated as an Amazon KSA consultant, Marketplace launch expert and Amazon Saudi growth partner focused on activation, validation, and profitable go-to-market execution.</p>
        </div>
      </section>
      <!-- The Lift: Measurable Results -->
      <section class="py-5  bg-custom-orange position-relative line-top divider-1-bottom  ">
        <div class="container mt-5 playbookSection">


          <div class="z-index-1">
            <h2 class="mb-5 usc-sec-title text-white text-center" data-aos="fade-right">Product Research & Validation</h2>
            <p class="text-correct mb-3 text-white text-center " data-aos="fade-right">

              Petrikor executed product validation using <span class="text-bold">AMZScout</span>, leveraging market data, keyword trends, and competitive intelligence. The analysis confirmed that kitchen products showed strong traction and consistent demand in the Saudi market, an ideal entry point for a price-sensitive category on Amazon.sa.

            </p>
            <div class="mb-3 row g-4">
              <!-- Card 1 -->
              <div class=" col-lg-12 col-md-12 ">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-189-2-1-scaled.webp">
              </div>
              <!-- Card 2 -->

            </div>
            <div data-aos="fade-right">
              <p class="text-correct mb-3 text-white">After multiple rounds of research and analysis using Petrikor’s internal filtering system, Petrikor selected two launch candidates:</p>
              <p class="text-correct mb-3 text-white"><span class="text-bold">•Product A</span>: Electric Portable Coffee Grinder with external adjuster, strong perceived value, premium look, and solid profit margin</p>
              <p class="text-correct mb-3 text-white"><span class="text-bold">•Product B</span>: Yuropess, an affordable alternative to Aeropress, targeting budget-conscious Saudi consumers</p>
              <p class="text-correct mb-3 text-white text-center edited-center">The filtering system prioritized market demand, search volume, estimated margin, relevance to kitchen categories, review signals, and competition intensity.</p>

            </div>
          </div>

        </div>
      </section>
      <section class="py-5 mt-5 mb-0 mb-lg-5 challenge-section position-relative">
        <div class="container mt-5">
          <h2 class="text-start mb-5 usc-sec-title " data-aos="fade-right">Supplier Research & Sourcing</h2>

          <div class="row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6">
              <div class="challenge-card border-accent">
                <h5 class="challenge-title">Supplier Selection Criteria</h5>
                <p>
                  Verified suppliers with trade assurance

                </p>
                <p> Prioritized suppliers with more years of experience</p>
                <p> Favorable reviews from international buyers.</p>
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6">
              <div class="challenge-card border-accent">
                <h5 class="challenge-title"> Product Sampling & Approval</h5>
                <p>


                  Ordered samples for hands-on evaluation
                </p>
                <p>Sent branding guidelines for the coffee grinder</p>
                <p>Negotiated final pricing</p>
              </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6  mx-auto">
              <div class="challenge-card border-accent">
                <h5 class="challenge-title"> Quality Assurance & Shipping</h5>
                <p>


                  Third-party inspection service through Alibaba
                </p>
                <p>Detailed quality reports with minor issues resolved</p>
                <p>DSea freight shipping (45 days) for cost savings</p>
              </div>
            </div>
          </div>

        </div>
      </section>

      <section class="paid-growth py-5 mb-5 mt-0 mt-lg-5  position-relative bg-custom-yellow line-top divider-1-bottom m-lg-n5">
        <div class="container mt-5 phase3-section">
          <h2 class="text-start mb-5 usc-sec-title " data-aos="fade-right">Amazon Store Setup</h2>
          <div class="row g-4 mb-5" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card bg-filetr-beige">
                <h5 class="challenge-title z-index-1">Brand Registration</h5>
                <p class="z-index-1">
                  Petrikor registered the brand under the seller’s existing logo trademark to establish <a href="https://petrikorsolutions.com/services/brand-development/ " class="a-inline">brand</a> presence and protection on the platform.
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Vector-5.webp" class="border-img borderr-top" alt="">

              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card bg-filetr-beige">
                <h5 class="challenge-title z-index-1">FBA Logistics</h5>
                <p class="z-index-1">
                  Petrikor implemented Amazon FBA to reduce operational friction and simplify fulfilment and returns, forming the backbone of the Amazon FBA Setup for KSA Market.</p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Vector-5.webp" class="border-img borderr-top" alt="">

              </div>
            </div>
          </div>


        </div>
      </section>
      <section class="py-5 my-5 padding-none">
        <div class="container mt-5 ">
          <div class="mb-3 row g-4 align-items-center">
            <div class=" col-lg-5 col-md-12 col-12" data-aos="fade-right">
              <h2 class="mb-3 usc-sec-title">Listing Strategy & Visual Content</h2>
              <div class="content-content">
                <p class="text-correct mb-3">Petrikor designed listings with a clear user-experience and conversion focus, including:</p>
                <p class="text-correct mb-3">• Persuasive, benefit-led titles aligned with likely search intent</p>
                <p class="text-correct mb-3">• Clear, conversion-driven bullet points</p>
                <p class="text-correct mb-3">• Thoughtful keyword selection and structure</p>
                <p class="text-correct mb-3">Petrikor also produced high-quality product images through in-house <a href="https://petrikorsolutions.com/services/web-design-development/" class="a-inline">design</a> including:</p>
                <p class="text-correct mb-3">• Infographics highlighting product benefits</p>
                <p class="text-correct mb-3">• Bilingual <a href="https://petrikorsolutions.com/services/content-writing-copywriting/ " class="a-inline">content</a> (English & Arabic) to match market expectations</p>
              </div>
            </div>
            <div class=" col-lg-7 col-md-12 col-12" data-aos="fade-left">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-153-1.webp">
            </div>
          </div>
      </section>
      <section class="py-5 red-back position-relative paid-growth bg-custom-blue line-top divider-1-bottom performanceSection">
        <div class="container mt-5">
          <h2 class="mb-3 usc-sec-title white-color" data-aos="fade-right">Product Performance Breakdown</h2>
          <div class="py-3 row g-4 align-items-center">
            <!-- Card 1 -->
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-right">
              <p class="text-correct text-white"><span class="text-bold">Product A</span>: Coffee Grinder</p>
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181-1.webp" class="items-image">
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-8 mt-5  big-screen-padding" data-aos="fade-left">
              <p class="text-correct text-bold text-white label-p mb-3">Success Story</p>
              <div class="mb-3">
                <p class="text-correct text-white mb-0"><span class="text-bold">Result</span>: Over 80 units sold in 1 month</p>
                <p class="text-correct text-white"><span class="text-bold">Objective</span>: Sell 30 units per month</p>
              </div>
              <p class="text-correct text-bold text-white mb-3">What worked:</p>
              <div class="mb-3">
                <p class="results-note text-white mb-0">Product listing matched market expectations</p>
                <p class="results-note text-white mb-3">Competitive pricing strategy</p>
                <p class="results-note text-white ">Amazon PPC campaigns generated sales, increased visibility, and supported ranking momentum.</p>
              </div>
              <p class="text-correct text-bold text-white label-p mb-3">Challenge:</p>
              <p class="results-note text-white mb-3">Prices in the category dropped unexpectedly, reducing overall margin.</p>
              <p class="text-correct text-bold text-white label-p mb-3">Lesson Learned:</p>
              <p class="results-note text-white mb-3">Future product selections must include a margin buffer for market price shifts.</p>
            </div>

          </div>
          <div class="py-5 row g-4 align-items-center">
            <!-- Card 1 -->
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-right">
              <p class="text-correct text-white"><span class="text-bold">Product B</span>: Yuropress Coffee Press</p>
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-183-1.webp" class="items-image">
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-8 big-screen-padding" data-aos="fade-left">

              <p class="text-correct text-bold text-white label-p mb-3">Challenge:</p>
              <p class="results-note text-white mb-3">We believed that by pricing competitively under the Aeropress, we could win market share. However:</p>
              <p class="results-note text-white mb-3">Despite lower pricing, conversions remained low</p>
              <p class="results-note text-white mb-3">PPC campaigns failed to drive meaningful results</p>
              <p class="results-note text-white mb-3">Aeropress had strong brand loyalty</p>
              <p class="results-note text-white mb-3">Category prices dropped unexpectedly, reducing margin</p>

            </div>

          </div>



        </div>
      </section>

      <section class="py-5 my-5 padding-none">
        <div class="container mt-5 playbookSection">
          <h2 class="mb-5 usc-sec-title" data-aos="fade-right">Key Learnings</h2>
          <div class="mb-3 row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="mb-5 col-lg-6 col-md-6 bookBoxContainer" data-aos="fade-right">
              <div class="flipImg">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Isolation-Mode.svg" />
              </div>
              <div class="clippedImg bgBlue">
                <div class="bookBox">
                  <h6>Strategic Supplier Vetting</h6>
                  <p>Selecting the right supplier is a great investment that directly impacts product quality and profitability. </p>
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
                  <h6>Quality Assurance</h6>
                  <p>Independent inspection reports proved valuable, mitigating potential quality issues and future problems. </p>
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
                  <h6>Dynamic Pricing Strategy</h6>
                  <p>Incorporating a margin buffer into the pricing strategy is essential for navigating competitive market fluctuations.</p>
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
                  <h6>In-Depth Product Research</h6>
                  <p>Thorough and extensive product research is fundamental for identifying successful, high-demand products.</p>
                </div>
              </div>
            </div>
          </div>


      </section>



      <section class="pt-5 mt-5 faq padding-none ">

        <div class="container  playbookSection position-relative faq-card-height">
          <h2 class="mb-5 usc-sec-title" data-aos="fade-right">Frequently Asked Questions (FAQ)</h2>
          <div class="faq-card card-1">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">How long does Amazon KSA account activation take?</span></p>
            <p class="text-correct mb-0 faq-answer">Activation timelines vary based on verification and documentation review. In most cases, it can take anywhere from a few days to a few weeks depending on how quickly required documents are approved and whether additional checks are triggered.</p>
          </div>
          <div class="faq-card card-2">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">What is required to activate a Saudi Amazon seller account?</span></p>
            <p class="text-correct mb-0 faq-answer">You typically need verified identity and business details, a valid bank account for disbursements, address/phone verification, and complete tax/compliance information relevant to your business type and products. Accuracy and consistency across submitted documents are the main factors that speed up approval.</p>
          </div>
          <div class="faq-card card-3">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">Is FBA mandatory in KSA?</span></p>
            <p class="text-correct mb-0 faq-answer">No. Sellers can operate with FBM (fulfilment by merchant). Amazon FBA is often chosen to reduce fulfilment complexity, improve delivery reliability, and streamline returns, but it isn't mandatory.</p>
          </div>
          <div class="faq-card card-4">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">What tools help product validation?</span></p>
            <p class="text-correct mb-0 faq-answer">Tools such as AMZScout (used in this case), Helium 10, Jungle Scout, and Keepa help validate demand, competition, pricing trends, and keyword opportunities before launch.</p>
          </div>
          <div class="faq-card card-5">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">Do I need Amazon PPC to succeed in Amazon Saudi Arabia?</span></p>
            <p class="text-correct mb-0 faq-answer">Amazon PPC helps new sellers gain visibility faster in the competitive Amazon Saudi Arabia marketplace. It supports product ranking, drives early sales, and provides valuable data to optimize pricing and listings.</p>
          </div>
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
      <div class="divider-blog-before" style="position:relative;z-index:5;">
        <img style="width:100%;height:25px;" src="https://petrikorsolutions.com/wp-content/themes/petrikor/assets/img/divider-blog-big.png" />
      </div>
      <div class="lets_talk-section   bg-image bg-image-fixed has-clouds lazyloaded" data-clouds="has-clouds" data-bg="" style="background-image: url(data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20500%20300%22%3E%3C/svg%3E);z-index:5;">
        <div class="d-flex flex-column justify-content-between align-items-center">
          <p class="title pt-3 aos-init aos-animate" data-aos="zoom-in-up" style="color:#F1E4B2 !important;">Interested in working with us?</p>
          <div class="content aos-init aos-animate" data-aos="zoom-in-up" style="text-align:center;">
            <h4><span style="color: #F1E4B2;">Tell Us Your Problem</span></h4>
            <h4><span style="color: #F1E4B2;">and Get The Best Services for You</span></h4>
          </div>
          <a id="to-contact" href="#contact-"><i class="fas fa-chevron-down" style="color:#F1E4B2;"></i></a>
        </div>
      </div>
      <div class="divider-talk-portfolio divider-blog-after">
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
        const tiers = document.querySelectorAll('.base-card');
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
