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



    <div class="case-study perfume-dubai" id="<?php the_title(); ?>">

      <?php if ($display_header_image == 'true') : ?>
        <header class="page-top-section has-clouds desktop-banner">
          <section class="header-img edited-header-img" style="<?= esc_attr($style); ?>" data-aos="fade-down">
            <div class="container h-md-100">
              <div class="page-title edited-width" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200"
                data-aos-easing="ease-in-sine">
                <h1 class="title-case-studies-23" style="color: #00677e !important;"> <?= esc_html(wp_strip_all_tags($title)); ?></h1>
                <p class="desc-desc">An eCommerce growth case study showcasing SEM + SEO integration results through strategic integrated SEM/PPC & SEO optimization.</p>
                <div class="flex-riv-row-ch2 justify-content-start edited-buttons ">
                  <a href="/case-studies/">View All Case Studies</a>
                  <a href="#contact-">Contact Us</a>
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
          <section class=" edited-header-img-mobile" style="<?= esc_attr($style); ?>;background-image:url(https://petrikorsolutions.com/wp-content/uploads/2026/01/Mask-group-25-1.webp)" data-aos="fade-down">
            <div class="container">
              <div class="page-title edited-width">
                <p class="title-case-studies-23" style="color: #00677e !important;"><?= esc_html(wp_strip_all_tags($title)); ?></p>

              </div>

            </div>
          </section>
          <div class="container mobile-buttons">
            <p class="text-center desc-desc">An eCommerce growth case study showcasing SEM + SEO integration results through strategic integrated SEM/PPC & SEO optimization.</p>
            <div class="flex-riv-row-ch2 justify-content-center edited-buttons ">
              <a href="/case-studies/">View All Case Studies</a>
              <a href="#contact-">Contact Us</a>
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
            min-height: 600px;
            display: flex;
            justify-content: center;
            align-items: end;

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
              padding: 30px 17px !important;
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

          .a-inline {
            color: #000;
            /* font-family: Nexa;
            font-size: 17px; */
            font-family: 'Nexa-Bold', sans-serif !important;
          }

          /*NEW*/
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

          .z-index-1 {
            z-index: 1;
            position: relative;
          }

          .z-index-0 {
            z-index: 0;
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

          .bg-custom-yellow {
            background: #e8c5834d;
            position: relative;
          }

          .bg-custom-blue {
            background: #00677eb3;
            position: relative;
            height: fit-content !important;
            overflow: unset !important;
          }

          .bg-custom-blue1 {
            background-color: #004758e6;
            position: relative;
          }

          .bg-custom-blue1.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-5-4.svg') no-repeat center top;
            aspect-ratio: 13.8;
          }

          .bg-custom-blue.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-3-2.svg') no-repeat center top;
            aspect-ratio: 11.5;
          }

          .youtube-approach,
          .StrategicSection h5 {
            text-transform: uppercase;
          }

          .nexaBold {
            font-family: 'Nexa-Bold', sans-serif !important;
          }

          .base-card {
            background-position: bottom;
          }

          .results-note {
            max-width: 740px;
            margin: auto;
          }

          .perfume-dubai .pf.edited-pf .challenge-card {
            background-size: 100% 100%;
            padding: 4rem 4rem;
          }

          .keyPerfSection .stats .stat-number {
            font-size: 35px !important;
          }

          .performanceSection {
            margin-top: -3rem;
            z-index: 0;
          }

          @media only screen and (min-width: 769px) {
            .desc-desc {
              max-width: 80% !important;

            }
          }

          @media (min-width: 769px) and (max-width:1200px) {

            .stats .stat-number {
              font-size: 25px;
            }

            .keyPerfSection .stats .stat-number {
              font-size: 20px;
            }
          }


          @media (min-width:1200px) {

            .header-img {
              aspect-ratio: 2.37;
              max-width: 100%;
            }
          }

          @media (min-width: 768px) {
            .h-md-100 {
              height: 100%;
            }
          }

          @media (max-width: 768px) {
            .bookBox {
              position: relative;
            }

            .clippedImg {
              display: flex;
              justify-content: start;
              align-items: center;
            }

            .performanceSection {
              margin-top: 3rem;
              z-index: 0;
            }

            .desktop-border {
              display: none !important;
            }
          }

          @media (max-width: 550px) {
            .flipImg {
              width: 55px;
            }

            .bookBoxContainer img {
              object-fit: fill;
            }
          }

          .yellow-cloud {
            position: absolute;
            top: 0;
            left: -100px;
            height: 100%;
            width: 100%;
          }

          .lets_talk-section {
            background-color: #CC5541 !important;
            padding: 20px 0;
            mix-blend-mode: normal !important;
            z-index: 1;
          }

          .faq.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-5-5.svg') no-repeat center top;
            aspect-ratio: 13.8;
            z-index: 1;
          }

          .edited-challeng-p .challenge-card p:not(.stat-number) {
            font-size: 18px;
          }

          .desktop-banner,
          .mobile-banner {
            position: relative;
            z-index: 1;
          }
        </style>
      <?php endif; ?>

      <!-- Phase 3 Section -->
      <section class="py-5 position-relative paid-growth bg-custom-blue1 line-top divider-1-bottom edited-challeng-p performanceSection">
        <div class="container mt-5">
          <h2 class="mb-3 usc-sec-title white-color" data-aos="fade-right">Executive Summary </h2>
          <div class="py-3 row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-12 col-md-6 col-lg-4">
              <div class="text-center challenge-card stats">
                <p class="stat-number">Challenge </p>

                <p class="mt-1">
                  Break the AED 100,000/month online sales barrier while improving efficiency and strengthening organic visibility in a competitive market. </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-4">
              <div class="text-center challenge-card stats">
                <p class="stat-number">Strategy </p>

                <p class="mt-1">
                  Scale Google Ads + evolve Meta into an L1–L2–L3 funnel, while rebuilding SEO through technical fixes (GSC, speed, schema), on-page optimization, and seasonal content.
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>

            <div class="col-12 col-md-12 col-lg-4">
              <div class="text-center challenge-card stats">
                <p class="stat-number">Alignment </p>

                <p class="mt-1">
                  One unified customer journey, paid captures demand now, SEO compounds visibility and improves landing-page performance, delivering stronger SEM + SEO integration results. </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>

          <div class="row g-4 justify-content-center" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="text-center challenge-card stats">
                <p class="stat-number">Result </p>

                <p class="mt-1">
                  Holiday 2024–2025 (SEM): AED 522,104 revenue, 289% MER; SEO holiday revenue grew from AED 47,864.96 to AED 56,169.87 Eid SEO sales jumped from AED 4,407.63 to AED 10,385.16 (+135.62%) with 13,300 sessions (+12%) and 3.5K keywords.
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="text-center challenge-card stats">
                <p class="stat-number">Impact </p>

                <p class="mt-1">
                  A repeatable framework for scaling online retail UAE the client confirmed they’re happy with results and ready to keep investing to scale further.
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>

        </div>
      </section>

      <section class="py-5 challenge-section position-relative">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/a-sophisticated-product-shot-advertiseme_G2iIjyEYTCqvp80ZGZDhbw_LgjBrB_vSuiaXqrlMXA0bg-1-1.png" class="lap-image desktop-banner" alt="">
        <div class="container py-5 padding-none">
          <div class="py-5 row g-4 padding-none">

            <div class="col-12 col-md-6 col-lg-6 ">
              <h2 class="mb-3 usc-sec-title" data-aos="fade-right">The Challenge: Breaking the AED <span class="nexaBold">100,000</span> Barrier</h2>
              <p class="mb-4 results-note " data-aos="fade-right">
                The client established an ambitious target: achieve AED 100,000 per month in online sales. We determined the advertising investment needed to reach this threshold, powered by existing SEO efforts. We aligned paid and organic into one eCommerce growth strategy UAE to reach the target faster and sustain it.
              </p>
              <p class="mb-4 results-note " data-aos="fade-right" style="position:relative;z-index:1">
                Implementation began in February 2024, focusing on increasing <a href="https://petrikorsolutions.com/services/search-engine-marketing/" class="a-inline">Google Ads</a> budget, unlocking Meta's potential, and improving <a href="https://petrikorsolutions.com/services/seo-agency/ " class="a-inline">SEO</a> tactics.
              </p>

            </div>


            <div class="col-12 col-md-6 col-lg-6 d-none d-md-block">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/a-sophisticated-product-shot-advertiseme_G2iIjyEYTCqvp80ZGZDhbw_LgjBrB_vSuiaXqrlMXA0bg-1-1.png" class=" mobile-banner" alt="">
            </div>
          </div>

        </div>
      </section>

      <!-- Phase 1 Section -->
      <section class="pt-5 pb-3 position-relative paid-growth bg-custom-orange line-top divider-1-bottom">
        <div class="container mt-5">
          <h2 class="mb-3 usc-sec-title white-color z-index-1" data-aos="fade-right">Baseline Performance: Holiday Season<br> <span class="nexaBold">2023-2024</span></h2>
          <div class="z-index-1" data-aos="fade-right">
            <div class="py-3 row g-4">
              <!-- Card 1 -->
              <div class="col-12 col-md-6 col-lg-4">
                <div class="text-center challenge-card stats">
                  <h3 class="stat-number">AED <span class="nexaBold">194,715</span></h3>
                  <p class="my-0 youtube-approach">Total Online Revenue</p>
                  <p class="mt-1">
                    During the peak holiday shopping period
                  </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-142.svg" class="border-img borderr-bottom" alt="">
                  <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg
                " class="border-img borderr-left" alt="">
                </div>
              </div>

              <!-- Card 2 -->
              <div class="col-12 col-md-6 col-lg-4">
                <div class="text-center challenge-card stats">
                  <h3 class="stat-number">AED <span class="nexaBold"> 84,911</span></h3>
                  <p class="my-0 youtube-approach">Total Ad Spend</p>
                  <p class="mt-1">
                    Investment across all digital advertising channels
                  </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-142.svg" class="border-img borderr-bottom" alt="">
                  <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg
                " class="border-img borderr-left" alt="">
                </div>
              </div>

              <div class="col-12 col-md-12 col-lg-4">
                <div class="text-center challenge-card stats">
                  <h3 class="stat-number"> <span class="nexaBold">229%</span></h3>
                  <p class="my-0 youtube-approach">MER</p>
                  <p class="mt-1">
                    Return on advertising spend before optimization
                  </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-142.svg" class="border-img borderr-bottom" alt="">
                  <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg
                " class="border-img borderr-left" alt="">
                </div>
              </div>
            </div>

            <div class="row g-4 justify-content-center">
              <!-- Card 1 -->
              <div class="col-lg-4 col-md-6">
                <div class="text-center challenge-card stats">
                  <h3 class="stat-number">AED <span class="nexaBold">47,865</span></h3>
                  <p class="my-0 youtube-approach">Organic Revenue</p>
                  <p class="mt-1">
                    Solid sales, yet technical issues limited growth potential
                  </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-142.svg" class="border-img borderr-bottom" alt="">
                  <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg
                " class="border-img borderr-left" alt="">
                </div>
              </div>

              <!-- Card 2 -->
              <div class="col-lg-4 col-md-6">
                <div class="text-center challenge-card stats">
                  <h3 class="stat-number"><span class="nexaBold">2.5</span> K</h3>
                  <p class="my-0 youtube-approach">Ranked Keywords</p>
                  <p class="mt-1">
                    Good, yet highly expandable
                  </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-142.svg" class="border-img borderr-bottom" alt="">
                  <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg
                " class="border-img borderr-left" alt="">
                </div>
              </div>
            </div>
            <p class="mt-5 mb-2 text-center text-white results-note font-weight-normal">This baseline performance during the holiday season provided valuable insights into customer behavior and channel potential.</p>
            <p class="text-center text-white results-note font-weight-normal">Organic traffic delivered solid sales, yet technical issues and limited content depth capped growth potential.</p>
          </div>
        </div>
      </section>


      <!-- Phase 2 Section -->
      <section class="py-5 my-5 phase2-section paid-growth mobile-edits">
        <div class="container pt-5" data-aos="fade-up">
          <h2 class="mb-3 usc-sec-title edited-back">Baseline Metrics: Key Performance Indicators</h2>
          <div class="d-flex justify-content-start mobile-direction">
            <div class="base-card stats ">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Vector-40.svg" class="image-border desktop-border">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-105.svg" class="image-border mobile-banner">
              <div class="left-left-border"></div>
              <h3 class="stat-number">AED <span class="nexaBold">383.1</span></h3>
              <p class="mt-1">
                Average cost per acquisition through PPC campaigns
              </p>
            </div>
            <div class="base-card stats">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Vector-41.svg" class="image-border desktop-border">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-106.svg" class="image-border mobile-banner">
              <div class="left-left-border"></div>
              <h3 class="stat-number">AED <span class="nexaBold">224.63</span></h3>
              <p class="mt-1">
                Overall cost per acquisition across all channels
              </p>
            </div>
            <div class="base-card stats ">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140-1.svg" class="image-border desktop-border">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-107.svg" class="image-border mobile-banner">
              <div class="left-left-border"></div>
              <h3 class="stat-number"><span class="nexaBold">0.33%</span></h3>
              <p class="mt-1">
                This highlighted immediate conversion rate optimization in eCommerce opportunities, later reflected in the conversion rate lift.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section class="py-5 position-relative paid-growth pf bg-custom-yellow line-top divider-1-bottom StrategicSection">
        <div class="container mt-5 margin-none">
          <h2 class="usc-sec-title " data-aos="fade-right">Strategic Approach: Two-Pronged Strategy</h2>
          <div class="py-3 row align-items-center">
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-right">
              <div class="big-div stats">
                <div class="d-flex align-items-start justify-content-start ">
                  <div class="mr-3 number-text edited-number">1</div>
                  <div class="">
                    <h5 class="mb-2 challenge-title">Budget Reallocation</h5>
                    <p class="result-result">
                      Increased <a href="https://petrikorsolutions.com/services/search-engine-marketing/" class="a-inline">Google Ads</a> investment to capitalize on existing performance, our Google Ads strategy for online store growth.
                    </p>
                  </div>
                </div>
                <div class="d-flex align-items-start justify-content-start ">
                  <div class="mr-3 number-text ">2</div>
                  <div class="">
                    <h5 class="mb-2 challenge-title">Meta Expansion </h5>
                    <p class="result-result">
                      Expanded Meta budget, aiming for better use of channel capabilities </p>
                  </div>
                </div>
                <div class="d-flex align-items-start justify-content-start ">
                  <div class="mr-3 number-text ">3</div>
                  <div class="">
                    <h5 class="mb-2 challenge-title">Creative Optimization</h5>
                    <p class="result-result">
                      Enhanced assets to improve performance across channels </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 col-md-6 col-lg-8">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/a-visually-engaging-infographic-advertis_VsDKmOCATnm8Dsx7QhP-0A_6-jJnkjFSXWVIowDooxUYA-1-2.png" class="">

            </div>
          </div>
          <p class="mb-2 text-center results-note" data-aos="fade-up">This reallocation was implemented in February 2024, with continuous </p>
          <p class="text-center results-note" data-aos="fade-up">monitoring and adjustments based on performance data.</p>
        </div>
      </section>

      <section class="py-md-5 pf challenge-section position-relative paid-growth">
        <div class="container mt-5 pb-5">
          <h2 class="mb-3 usc-sec-title" data-aos="fade-right">Key SEO Actions (Feb – May 2024)</h2>

          <div class="mb-5 row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h4 class="challenge-title">1. Technical Fixes</h4>
                <p>
                  Fixed Google Search Console errors, enhanced site speed, and implemented schema markup (core SEO for Shopify stores improvements).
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
                <h4 class="challenge-title">2. Content Enhancement</h4>
                <p>
                  Published SEO-optimized blogs, new landing pages, and seasonal banners (Ramadan, Mother's Day) </p>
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
                <h4 class="challenge-title">3. Local Presence</h4>
                <p>
                  Strengthened Google My Business presence & local links </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card postion-relative">
                <h4 class="challenge-title">4. UX Improvements</h4>
                <p>
                  Improved navigation, faster mobile experience, and easier product discovery. </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-132.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-135.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-133.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>
          <p class="mt-5 mb-2 text-center results-note" data-aos="fade-up">These foundational moves rebuilt <a href="https://petrikorsolutions.com/services/seo-agency/ " class="a-inline">SEO</a> momentum and improved UX (our SEO for perfume eCommerce in UAE foundation for sustainable growth).</p>
          <p class="text-center results-note" data-aos="fade-up"> helping recover from the 3-month pause that had caused ranking and visibility drops.</p>
        </div>
      </section>

      <!-- Phase 3 Section -->
      <section class="py-5 position-relative paid-growth bg-custom-blue1 line-top divider-1-bottom">
        <div class="container mt-5">
          <h2 class="mb-3 usc-sec-title white-color" data-aos="fade-right">Results: Holiday Season <span class="nexaBold">2024-2025</span></h2>
          <div class="py-3 row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-12 col-md-6 col-lg-4">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">AED <span class="nexaBold">522,104</span> </h3>
                <p class="my-0 youtube-approach">Total Revenue</p>
                <p class="mt-1">
                  +168% year-over-year increase </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-4">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">AED <span class="nexaBold">180,524</span></h3>
                <p class="my-0 youtube-approach">Total Ad Spend</p>
                <p class="mt-1">
                  +112.6% year-over-year increase </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>

            <div class="col-12 col-md-12 col-lg-4">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number"><span class="nexaBold">289%</span></h3>
                <p class="my-0 youtube-approach">MER</p>
                <p class="mt-1">
                  +26.12% improvement in efficiency </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>

          <div class="row g-4 justify-content-center" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">AED <span class="nexaBold">56,170</span></h3>
                <p class="my-0 youtube-approach">Organic Revenue</p>
                <p class="mt-1">
                  +17.4% year-over-year increase </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number"><span class="nexaBold">3.0</span> K</h3>
                <p class="my-0 youtube-approach">Ranked Keywords</p>
                <p class="mt-1">
                  +20% year-over-year increase </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-160.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-161.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>

        </div>
      </section>

      <section class="py-5 my-md-5 position-relative pf edited-pf keyPerfSection">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-3.svg" class="cloud-1">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-4.svg" class="cloud-2">
        <div class="container mt-5">
          <h2 class="mb-3 usc-sec-title" data-aos="fade-right">Key Performance Indicators: Dramatic Improvements</h2>

          <div class="py-3" data-aos="fade-right">
            <p class="mb-2 key-title"><a href="https://petrikorsolutions.com/services/search-engine-marketing/ " style="color: #00677e !important;">PPC Campaign Performance</a></p>
            <div class=" row g-4 justify-content-center">
              <!-- Card 1 -->
              <div class="col-lg-6 col-md-6 ">
                <div class="challenge-card stats text-start" style="background-image: url(https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-117.png);">
                  <h3 class="stat-number"><span class="nexaBold">661</span> Sales</h3>

                  <p class="mt-1 font-weight-normal">
                    +206% increase from previous period </p>

                </div>
              </div>

              <!-- Card 2 -->
              <div class="col-lg-6 col-md-6 ">
                <div class="challenge-card stats text-start">
                  <h3 class="stat-number">AED <span class="nexaBold">273</span> CPA</h3>

                  <p class="mt-1 font-weight-normal">
                    28.7% reduction in acquisition cost</p>

                </div>
              </div>


            </div>
          </div>

          <div class="pt-5" data-aos="fade-right">
            <p class="mb-2 key-title"><a href="https://petrikorsolutions.com/services/search-engine-marketing/ " style="color: #00677e !important;">PPC Campaign Performance</a></p>
            <div class="row g-4 justify-content-between">

              <!-- Card 1 -->
              <div class="col-lg-6 col-md-6 ">
                <div class="challenge-card stats text-start" style="background-image: url(https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-119.png);">
                  <h3 class="stat-number"><span class="nexaBold">852</span> Sales</h3>

                  <p class="mt-1 font-weight-normal">
                    +125% increase in total transactions </p>

                </div>
              </div>

              <!-- Card 2 -->
              <div class="col-lg-6 col-md-6 ">
                <div class="challenge-card stats text-start" style="background-image: url(https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-117.png);">
                  <h3 class="stat-number"><span class="nexaBold">0.51%</span> Conversion Rate</h3>

                  <p class="mt-1 font-weight-normal">
                    +35.29% improvement in conversion efficiency </p>

                </div>
              </div>
            </div>
            <div class="row g-4 justify-content-center">
              <!-- Card 1 -->
              <div class="mt-4 col-lg-6 col-md-6">
                <div class="challenge-card stats text-start">
                  <h3 class="stat-number"><span class="nexaBold">732</span> New Customers</h3>

                  <p class="mt-1 font-weight-normal">
                    +121% growth in new customer acquisition </p>

                </div>
              </div>


            </div>
          </div>
          <p class="mt-5 mb-2 text-center results-note mw-700">Revenue growth outpaced advertising spend increase, validating our MER optimization strategy and improving <a href="https://petrikorsolutions.com/services/digital-marketing-services/  " class="a-inline">marketing</a> dollar deployment.</p>
        </div>
      </section>


      <section class="py-5 position-relative paid-growth pf bg-custom-yellow line-top divider-1-bottom ">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/a-vintage-style-conceptual-illustration-_lB1wd7u2QNOM_gCacIPkqA_Rb4kIXfLT7WplACHezk7Lw-1-1.png" class="d-none d-md-block settings-image-edited">
        <div class="container p-5 mt-5 margin-none">

          <div class="row ">
            <div class="col-12 col-md-6">
              <h2 class="mb-5 usc-sec-title " data-aos="fade-right">Challenge #2: Scaling With Efficiency</h2>
              <p class="mb-3 result-result" data-aos="fade-right">
                After exceeding our initial AED 100,000 monthly target, we identified an opportunity to scale operations further while maintaining or improving efficiency metrics.
              </p>
              <p class="result-result" data-aos="fade-right">
                Scaling was not only about growth, it was about scaling online retail in UAE with control and predictability.
              </p>
              <p class="result-result" data-aos="fade-right">
                This became our playbook for how to scale Shopify sales in UAE while protecting efficiency.
              </p>
              <p class="result-result" data-aos="fade-right">
                Our enhanced strategy focused on sustainable scaling that would deliver consistent returns over time.
              </p>
            </div>

          </div>

          <div class="pt-3 mt-5 row" data-aos="fade-right">
            <div class="col-4">
              <div class="justify-start d-flex align-items-start flex-column">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-163.svg" class="desktop-banner" />
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-174.svg" class="mobile-banner" />
                <p class="mt-4 result-result">Meta Budget Increase</p>
              </div>
            </div>
            <div class="col-4">
              <div class="justify-start d-flex align-items-start flex-column">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-164.svg" class="desktop-banner" />
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-175.svg" class="mobile-banner" />
                <p class="mt-4 result-result">Controlled Targeting Funnel</p>
              </div>
            </div>
            <div class="col-4">
              <div class="justify-start d-flex align-items-start flex-column">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-165.svg" class="desktop-banner" />
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-176.svg" class="mobile-banner" />
                <p class="mt-4 result-result">Full Customer Journey</p>
              </div>
            </div>

          </div>

        </div>


      </section>


      <section class="py-5 position-relative edited-challenge-card paid-growth">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-3.svg" class="cloud-1">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-5.svg" class="cloud-2">
        <div class="container mt-5">
          <h2 class="mb-3 usc-sec-title" data-aos="fade-right">Results: Spring 2025 Performance</h2>
          <div class="py-3 row ggap-4 justify-content-center" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-5 col-md-6">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">AED <span class="nexaBold">639,361</span></h3>
                <p class="my-0 youtube-approach">Total Online Revenue</p>
                <p class="mt-1">
                  +22.45% increase from previous period </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-166.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-167.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-166.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-167.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-5 col-md-6">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number">AED <span class="nexaBold">210,810</span></h3>
                <p class="my-0 youtube-approach">Total Ad Spend</p>
                <p class="mt-1">
                  +16.77% increase from previous period </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-166.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-167.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-166.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-167.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>


          </div>

          <div class="py-3 row ggap-4 justify-content-center " data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-5 col-md-6">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number"><span class="nexaBold">3.5</span> K</h3>
                <p class="my-0 youtube-approach">Ranked Keywords</p>
                <p class="mt-1">
                  +40% YoY </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-166.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-167.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-166.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-167.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-5 col-md-6">
              <div class="text-center challenge-card stats">
                <h3 class="stat-number"><span class="nexaBold">303%</span></h3>
                <p class="my-0 youtube-approach">MER</p>
                <p class="mt-1">
                  +4.76% improvement in efficiency </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-166.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-167.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-166.svg" class="border-img borderr-bottom" alt="">
                <img src=" https://petrikorsolutions.com/wp-content/uploads/2025/12/Group-167.svg
                " class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>
          <p class="mt-5 mb-2 text-center results-note">The second phase of scaling delivered continued growth with improving efficiency, validating our approach to controlled expansion.</p>
        </div>
      </section>


      <section class="py-5 ruban-section position-relative paid-growth pf edited-desktop-banner bg-custom-blue line-top divider-1-bottom">
        <div class="container mt-5">
          <h2 class="mb-5 usc-sec-title white-color " data-aos="fade-right">The L1-L2-L3 Funnel Strategy</h2>
          <div>

            <div class="" data-aos="fade-up">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-12.svg" />
            </div>
          </div>

        </div>
      </section>

      <section class="py-5 edited-mobile-banner ruban-section bg-custom-blue line-top divider-1-bottom position-relative ">
        <div class="container mt-5 playbookSection">
          <h2 class="mb-5 text-center text-white usc-sec-title" data-aos="fade-right">The L1-L2-L3 Funnel Strategy</h2>
          <div class="mb-3 row g-4" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="mb-5 col-lg-6 col-md-12 bookBoxContainer">
              <div class="flipImg">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-14.png" />
              </div>
              <div class="clippedImg bgBlue">
                <div class="bookBox">
                  <h6>Level 1: New Customer Acquisition</h6>
                  <p>Broad targeting parameters focused on reaching potential customers who match our ideal customer profile but have not yet engaged with the brand</p>
                </div>
              </div>
            </div>
            <!-- Card 2 -->
            <div class="mb-5 col-lg-6 col-md-12 bookBoxContainer">
              <div class="flipImg">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-14.png" />
              </div>
              <div class="clippedImg bgOrange">
                <div class="bookBox">
                  <h6>Level 2: Engagement Deepening</h6>
                  <p>Retargeting viewers of Level 1 ads while excluding website visitors from the past 90 days, focusing on nurturing interest</p>
                </div>
              </div>
            </div>
          </div>
          <div class="mb-5 row justify-content-center" data-aos="fade-right">
            <!-- Card 3 -->
            <div class="mb-5 col-lg-6 col-md-12 bookBoxContainer">
              <div class="flipImg">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-14.png" />
              </div>
              <div class="clippedImg bgYellow">
                <div class="bookBox">
                  <h6>Level 3: Conversion Focus</h6>
                  <p>Highly targeted campaigns for recent website visitors, driving final conversion at the moment of highest purchase intent</p>
                </div>
              </div>
            </div>

          </div>

        </div>
      </section>


      <section class="py-5 position-relative paid-growth">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-3.svg" class="cloud-1">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-5.svg" class="cloud-2">
        <div class="container mt-5">
          <h2 class="mb-3 usc-sec-title" data-aos="fade-right">Eid Al Adha: Year-Over-Year Comparison</h2>
          <div class="py-3 row " data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-12 col-md-6 col-lg-6 mobile-card">
              <div class="card-card">
                <p class="mb-3 youtube-approach">2024 PERFORMANCE</p>
                <ul class="mt-3 card-ul">
                  <li class="card-li ">AED 43,689 Total Revenue</li>
                  <li class="card-li">256% Media Efficiency Ratio</li>
                  <li class="card-li">82 Sales Total Transactions</li>
                  <li class="card-li">3.0K Ranked Keywordse</li>
                  <li class="card-li">11,923 Organic Sessions</li>
                  <li class="card-li">AED 4,408 Organic Sales</li>

                </ul>
              </div>




            </div>
            <!-- Card 2 -->
            <div class="col-12 col-md-6 col-lg-6 mobile-card ">
              <div class="card-card">
                <p class="mb-3 youtube-approach">2025 PERFORMANCE</p>
                <ul class="mt-3 card-ul">
                  <li class="card-li">AED 99,731 Total Revenue (+128%)</li>
                  <li class="card-li">397% Media Efficiency Ratio (+55%)</li>
                  <li class="card-li">142 Sales Total Transactions (+73%)</li>
                  <li class="card-li">3.5K Ranked Keywords (+16%)</li>
                  <li class="card-li">13,300 Organic Sessions (+12%)</li>
                  <li class="card-li">AED 10,385 Organic Sales (+136%)</li>

                </ul>
              </div>
            </div>


          </div>
      </section>


      <section class="py-5 pf position-relative paid-growth bg-custom-orange line-top divider-1-bottom">
        <div class="container mt-5">
          <h2 class="mb-5 text-white usc-sec-title z-index-1" data-aos="fade-right">Key Learnings & Future Opportunities </h2>

          <div class="mb-5 row g-4 z-index-1" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">Strategic Scaling Requires Solid Foundations</h5>
                <p>
                  Baseline diagnostics in both channels de-risked spend increases.
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">Structured Funnels Provide Control</h5>
                <p>
                  The L1-L2-L3 Meta structure gave us leverage over the full customer journey, improving ROAS, CPA and retention metrics. </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-left" alt="">
              </div>
            </div>
          </div>

          <div class="row g-4 z-index-1" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">Seasonal Synergy Wins</h5>
                <p>
                  Coordinated SEM blitz + SEO-primed pages doubled holiday upside. </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-left" alt="">
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card postion-relative">
                <h5 class="challenge-title">Structured Content Safeguards Visibility</h5>
                <p>
                  Consistent on-page, content, UX, and technical cadence prevented ranking erosion. </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-top" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-right" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-140.svg" class="border-img borderr-bottom" alt="">
                <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-141.svg" class="border-img borderr-left" alt="">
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
      <section class="usc-end-section z-index-0 pt-4 pt-xl-5" data-aos="fade-up">
        <img class="yellow-cloud" src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Cloud-green-1-e1769086132588.png">
        <div class="container">
          <div class="row">
            <div class="col-md-6 last-col-1">
              <img class="top-starts" src="https://petrikorsolutions.com/wp-content/uploads/2023/10/Group-5.svg" />
              <p><?php echo $left_title; ?></p>
              <img class="bottom-quota" src="https://petrikorsolutions.com/wp-content/uploads/2023/10/Group-7.svg">
            </div>
            <div class="col-md-6 last-col-2">
              <img class="top-quota" src="https://petrikorsolutions.com/wp-content/uploads/2023/10/Frame-7.svg">
              <div class="content-c-bio" style="width:100%;height:auto;">
                <div class="usc-header-bio">
                  <img class="ucs-small-img" src="<?php echo $center_small_image; ?>">
                  <img src="<?php echo $center_title_image; ?>">
                </div>
                <p><?php echo $center_description; ?></p>
              </div>
              <div class="btn-section">
                <a class="seo-btn" href="https://petrikorsolutions.com/services/seo-agency/">Do SEO</a>
                <a class="sem-btn" href="https://petrikorsolutions.com/services/search-engine-marketing-sem/">Get SEM</a>
              </div>
            </div>
          </div>
        </div>

      </section>

      <section class="pt-5 mt-5 faq ">

        <div class="container  playbookSection position-relative faq-card-height">
          <h2 class="mb-5 usc-sec-title" data-aos="fade-right">Frequently Asked Questions (FAQ)</h2>
          <div class="faq-card card-1">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">How do SEO and PPC work together for eCommerce growth?</span></p>
            <p class="text-correct mb-0 faq-answer">PPC drives immediate demand capture (high-intent buyers searching now), while SEO compounds visibility and reduces reliance on paid traffic over time. Together, they create a full-funnel loop: PPC performance data informs the best SEO keywords and landing pages to build, and SEO improvements (site speed, relevance, content depth) lift conversion rates across both organic and paid traffic.</p>
          </div>
          <div class="faq-card card-2" style="bottom: -20%;">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">What is a good MER for online retail?</span></p>
            <p class="text-correct mb-0 faq-answer">MER (Media Efficiency Ratio) is typically calculated as Total Revenue &divide; Total Ad Spend. A "good" MER depends on your gross margin, product pricing, repeat purchase rate, and operational costs. Many eCommerce brands aim to sustain ~3.0+ MER (300%+) as a healthy baseline, with higher being stronger, especially during seasonal peaks, so long as growth remains scalable and consistent.</p>
          </div>
          <div class="faq-card card-3">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">Can SEO reduce dependency on paid ads?</span></p>
            <p class="text-correct mb-0 faq-answer">Yes. Strong SEO increases qualified organic traffic and helps stabilize revenue when paid acquisition costs rise. Over time, organic growth can improve blended acquisition costs and protect performance during off-peak periods. Paid ads still play a key role in scaling faster and launching seasonal campaigns, but SEO helps make overall growth more resilient.</p>
          </div>
          <div class="faq-card card-4" style="bottom: -10%;">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">How long does it take to scale an eCommerce store?</span></p>
            <p class="text-correct mb-0 faq-answer">It depends on your baseline, budget, product-market fit, and tracking maturity. PPC can show measurable gains within weeks when campaigns are structured and creatives are tested properly. SEO usually needs 3–6 months for meaningful momentum and 6–12 months for compounding growth. The fastest results typically come from running both together: paid captures demand now, while SEO builds durable long-term acquisition.</p>
          </div>
          <div class="faq-card card-5">
            <p class="text-correct text-white mb-0 faq-question"><span class="text-bold">Is SEO or PPC better for eCommerce?</span></p>
            <p class="text-correct mb-0 faq-answer">Both SEO and PPC play different but complementary roles in eCommerce growth. PPC delivers immediate traffic and sales by targeting high-intent buyers, while SEO builds long-term organic visibility that reduces customer acquisition costs over time. For most online stores, the strongest results come from using both together, PPC captures demand now, and SEO compounds growth sustainably.</p>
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
