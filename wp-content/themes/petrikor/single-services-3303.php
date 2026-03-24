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



    <div class="service " id="<?php the_title(); ?>">

      <?php if ($display_header_image == 'true') : ?>
        <header class="page-top-section has-clouds desktop-banner">
          <section class="header-img edited-header-img position-relative" style="<?= esc_attr($style); ?>" data-aos="fade-down">

            <div class="page-title edited-width" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200"
              data-aos-easing="ease-in-sine">
              <?= wp_kses_post($title); ?>
              <p class="desc-desc">أمازون فرصة كبيرة، لكن التفاصيل كثيرة: سياسات ومتطلبات، حملات PPC، FBA/FBM، وصحة حساب لازم تظل ممتازة. دورنا هو إدارة حساب البائع بالكامل - من الإعداد إلى التوسّع ــ عشان تركز على البيزنس ونركز نحن على نموّك.</p>
              <div class="flex-riv-row-ch2 justify-content-center edited-buttons ">
                <a href="/case-studies/">دراسات الحالة</a>
                <a href="#contact-">احجز مكالمة اكتشاف</a>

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
        </style>
      <?php endif; ?>
      <?php if ($display_header_image == 'true') : ?>
        <header class="page-top-section has-clouds mobile-banner">
          <section class=" edited-header-img-mobile" style="<?= esc_attr($style); ?>;background-image:url(https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-173-1.webp)" data-aos="fade-down">
            <div class="container">
              <div class="page-title edited-width" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="200"
                data-aos-easing="ease-in-sine">
                <?= wp_kses_post($title); ?>

              </div>

            </div>
          </section>
          <div class="container mobile-buttons">
            <p class="desc-desc text-center">أمازون فرصة كبيرة، لكن التفاصيل كثيرة: سياسات ومتطلبات، حملات PPC، FBA/FBM، وصحة حساب لازم تظل ممتازة. دورنا هو إدارة حساب البائع بالكامل - من الإعداد إلى التوسّع ــ عشان تركز على البيزنس ونركز نحن على نموّك.</p>
            <div class="flex-riv-row-ch2 justify-content-center edited-buttons ">

              <a href="/case-studies/">دراسات الحالة</a>
              <a href="#contact-">احجز مكالمة اكتشاف</a>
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
          .page-top-section .header-img .page-title:has(.title-case-studies-23) {
            right: unset;
            left: 50%;
            bottom: 20px;
            top: unset !important;
            transform: translateX(-50%);
            text-align: center;
          }

          .title-case-studies-23 {
            text-align: center !important;
          }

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

          @media (max-width:768px) {
            .label-p {
              width: 50%;
              padding: 1rem;
            }

            .performanceSection {
              margin-top: 3rem;
              z-index: 0;
            }

            .edited-center {
              text-align: left !important;
            }

            .items-image {
              max-width: 200px
            }

            .service-edited-title {
              font-size: 30px !important;
            }

            .title-case-studies-23 {
              font-size: 25px !important;
              line-height: 36px !important;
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

          .bg-custom-blue1 {
            background-color: #004758e6;
            position: relative;
          }

          .bg-custom-blue1.divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-5-4.svg') no-repeat center top;
            aspect-ratio: 11.5;
          }

          .bg-custom-yellow {
            background-color: #e8c5834d;
            position: relative;
          }



          .service-edited-title {
            text-align: center;
            font-family: "FFKhallab-Italic", "Retroking Rough", sans-serif;
            font-weight: 400;
            font-size: 50px;
            font-style: normal;
            line-height: 105%;
          }

          .paid-growth .edited-cards .challenge-card {
            background-image: url(https://petrikorsolutions.com/wp-content/uploads/2026/01/Vector-6.webp);
            /* width: 555px; */
            /* height: 259px; */
            padding: 70px 30px 50px 30px;
          }

          .paid-growth .phase3-section .challenge-card .borderr-top {
            left: 0;
          }

          .cloud-1 {
            position: absolute;
            left: 0;
          }

          .cloud-2 {
            position: absolute;
            right: 0;
            bottom: 0;
          }

          .cloud-bg-centered {
            background-image: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-2-1.png');
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain;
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

          .z-index-1 {
            z-index: 1;
            position: relative;
          }

          /* .text-gold {
            color: #e8c583 !important;
          } */

          @media (min-width:769px) and (max-width:1199px) {
            .margin-section {
              margin-top: -3rem;
              z-index: 0;
            }

            .page-top-section .header-img .page-title:has(.title-case-studies-23) {
              bottom: 60px !important;
            }

            .page-top-section .header-img .page-title .title-case-studies-23 {
              line-height: 90% !important;
            }

            .paid-growth .phase3-section .challenge-card {
              padding: 50px 30px !important;
            }
          }

          @media (min-width:991px) and (max-width:1199px) {
            .paid-growth .phase3-section .challenge-card .borderr-top {
              left: 0rem !important;
              top: -1.5rem !important;
            }
          }

          @media (min-width:768px) and (max-width:990px) {
            .paid-growth .phase3-section .challenge-card .borderr-top {
              left: 0rem !important;
              top: -0.5rem !important;
            }
          }

          .text-edited-color {
            color: #5E5E5E;
          }

          .playbookSection ul {
            list-style: none;
            padding-right: 0;
          }

          .playbookSection li {
            position: relative;
            padding-right: 20px;
            margin: 10px 0;
          }

          .playbookSection li::before {
            content: "•";
            position: absolute;
            right: 0;
            color: #fff;
            /* or brand color */
            font-size: 16px;
            line-height: 1;
          }


          /* .bg-custom-yellow .divider-1-bottom:after {
            background: url('https://petrikorsolutions.com/wp-content/uploads/2026/01/Frame-9-1.webp') no-repeat center top;
            aspect-ratio: 11.5;
          } */
        </style>
      <?php endif; ?>

      <!-- The Lift: Measurable Results -->
      <section class="py-5 red-back position-relative paid-growth bg-custom-blue1 line-top divider-1-bottom margin-section  ">
        <div class="container mt-5 py-5 playbookSection">
          <h5 class="mb-5 service-edited-title text-gold text-center" data-aos="fade-right">ليش هالخدمة مهمة؟</h5>
          <ul class="text-correct font-weight-bold  mb-5 text-white" data-aos="fade-right">
            <li>
              المنصّة تنافسية: بدون إستراتيجية واضحة تضيع الميزانية والوقت.
            </li>
            <li>
              إجراءات ومتطلبات: القوائم (Listings) تحتاج تحسين مستمر وامتثال دائم.
            </li>
            <li>
              إعلانات مدفوعة تتطلب خبرة:
              ضبط الحملات، الكلمات المفتاحية، والميزانيات يؤثر مباشرةً على الربحية.

              نقدّم لك فريق أمازون جاهز يختصر التعقيد ويحوّله لنمو ملموس.
            </li>
          </ul>




        </div>
      </section>


      <section class="paid-growth py-5 my-5 position-relative cloud-bg-centered">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-3.svg" class="cloud-1">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-5.svg" class="cloud-2">
        <div class="container mt-5 edited-cards phase3-section">
          <h3 class="text-center  mb-5 red-bg service-edited-title " data-aos="fade-right">إيش نقدّم؟</h3>
          <div class="row g-4 mb-5 pt-5" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">أبحاث السوق والاستراتيجية</h5>
                <p>
                  تحليل الكلمات المفتاحية والمنافسين والربحية لتحديد الفرص وبناء استراتيجية نمو تناسب فئتك
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-185-1.png" class="border-img borderr-top" alt="">

              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">إعداد الحساب والعلامة التجارية</h5>
                <p>
                  تجهيز حساب البائع، الصلاحيات، إعداد FBA/FBM، دعم Brand Registry والعلامة التجارية، وجلسة Onboarding.</p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-186.png" class="border-img borderr-top" alt="">

              </div>
            </div>
          </div>
          <div class="row g-4 mb-5" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">إنشاء القوائم وبناء الهوية</h5>
                <p>
                  عناوين ونِقَاط بيع محسّنة SEO، A+ Content، صور/فيديو للمنتج، نص عربي/إنجليزي، وتصميم Storefront.
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-187-3.png" class="border-img borderr-top" alt="">

              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">إدارة الموردين والمخزون</h5>
                <p>
                  ترشيح موردين، طلب عينات، وخطط مخزون لتفادي نفاد المنتجات ومراعات الهوامش.</p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-188.png" class="border-img borderr-top" alt="">

              </div>
            </div>
          </div>
          <div class="row g-4 mb-5" data-aos="fade-right">
            <!-- Card 1 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">تحسين مستمر ودعم تشغيلي</h5>
                <p>
                  مراجعات العملاء، Account Health، تقارير شهرية واضحة، منافسة علىBuy Box ، وتوسّع لأسواق أمازون بالمنطقة.
                </p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-189-3.png" class="border-img borderr-top" alt="">

              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-6 col-md-6">
              <div class="challenge-card">
                <h5 class="challenge-title">الإطلاق والإعلانات</h5>
                <p>
                  حملات PPC مضبوطه، ضبط الأسعار، وبرامج ترويج (كوبونات/Deals) حسب الأهلية وجداول أمازون.</p>
                <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-190.png" class="border-img borderr-top" alt="">

              </div>
            </div>
          </div>


        </div>
      </section>
      <section class="py-5 my-5 position-relative bg-custom-yellow line-top divider-1-bottom">
        <div class="container mt-5 ">
          <div class="mb-3 row g-4 align-items-center">
            <div class=" col-lg-7 col-md-12 col-12" data-aos="fade-left">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/a-hand-drawn-vintage-style-bar-chart-ill_nuxWksJdT-IS0decelp9w_RcTNvyxBR_GkRjSrT2wKsQ-1-1.webp">
            </div>
            <div class=" col-lg-5 col-md-12 col-12" data-aos="fade-right">
              <h5 class="mb-5 usc-sec-title text-left service-edited-title text-blue">أرقام تثبت الشغل</h5>
              <div class="content-content">
                <p class="text-correct text-edited-color font-weight-bold mb-3">عميل في السعودية انتقل من حساب غير نشط إلى بيع أكثر من 80 وحدة في أول شهر بفضل أبحاث المنتج، تسعير تنافسي، وحملات PPC موجّهة.</p>

              </div>
            </div>

          </div>
      </section>

      <section class="paid-growth py-5 position-relative cloud-bg-centered">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-3.svg" class="cloud-1">
        <img src="https://petrikorsolutions.com/wp-content/uploads/2025/12/Cloud-5.svg" class="cloud-2">
        <div data-aos="fade-right" class=" phase3-section ">
          <div class="container mt-5">
            <h5 class="mb-5 usc-sec-title service-edited-title text-blue" data-aos="fade-right">طريقتنا</h5>
            <div class="mb-5 pt-5 row g-4">
              <!-- Card 1 -->
              <div class="col-lg-6 col-md-6">
                <div class="challenge-card">
                  <h5 class="challenge-title">1. نكتشف ونوائم</h5>
                  <p>
                    نفهم أهدافك، الأسواق المستهدفة، والموارد المتاحة. </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-137.svg" class="border-img borderr-top" alt="">

                </div>
              </div>

              <!-- Card 2 -->
              <div class="col-lg-6 col-md-6">
                <div class="challenge-card">
                  <h5 class="challenge-title">2.نخطط ونتحقق</h5>
                  <p>
                    بحث عميق للكلمات المفتاحية ونمذجة ربحية لتقليل المخاطر ورفع العائد. </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-138.svg" class="border-img borderr-top" alt="">


                </div>
              </div>
            </div>

            <div class="row g-4">
              <!-- Card 1 -->
              <div class="col-lg-6 col-md-6">
                <div class="challenge-card">
                  <h5 class="challenge-title">3.نطلق ونسّرع</h5>
                  <p>
                    نفعّل القوائم بإعلانات منظمة لرفع المبيعات والرتبة من البداية. </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Group-139.svg" class="border-img borderr-top" alt="">

                </div>
              </div>

              <!-- Card 2 -->
              <div class="col-lg-6 col-md-6">
                <div class="challenge-card postion-relative">
                  <h5 class="challenge-title">4. نحسّن ونتوسّع</h5>
                  <p>
                    مراجعة بيانات مستمرة، فرص كلمات جديدة، أسواق جديدة، و العمل علىROI أعلى. </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2025/10/Mask-group-1.svg" class="border-img borderr-top" alt="">

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="perfume-dubai py-5 position-relative bg-custom-orange line-top divider-1-bottom">
        <div class="  paid-growth ">
          <div class="container mt-5">
            <h5 class="mb-5 text-white usc-sec-title service-edited-title z-index-1" data-aos="fade-right">ليه بتريكور؟</h5>

            <div class="mb-5 row g-4 z-index-1" data-aos="fade-right">
              <!-- Card 1 -->
              <div class="col-lg-6 col-md-6">
                <div class="challenge-card">
                  <h5 class="challenge-title text-light-blue">خدمة شاملة بدون عناء</h5>
                  <p>


                    من التسجيل حتى آخر ميل في التوصيل — نمتلك العملية كاملة.
                  </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-182.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181.svg" class="border-img borderr-bottom" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-182.svg" class="border-img borderr-left" alt="">
                </div>
              </div>

              <!-- Card 2 -->
              <div class="col-lg-6 col-md-6">
                <div class="challenge-card">
                  <h5 class="challenge-title text-light-blue">فهم محلي وخبرة عالمية</h5>
                  <p>
                    : خبرة بأسواق .MENA </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-182.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181.svg" class="border-img borderr-bottom" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-182.svg" class="border-img borderr-left" alt="">
                </div>
              </div>
            </div>

            <div class="row g-4 z-index-1" data-aos="fade-right">
              <!-- Card 1 -->
              <div class="col-lg-6 col-md-6">
                <div class="challenge-card">
                  <h5 class="challenge-title text-light-blue">تقارير واضحة: KPIs</h5>
                  <p>
                    مفهومة بلغة بسيطة ونصيحة صادقة. </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-182.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181.svg" class="border-img borderr-bottom" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-182.svg" class="border-img borderr-left" alt="">
                </div>
              </div>

              <!-- Card 2 -->
              <div class="col-lg-6 col-md-6">
                <div class="challenge-card postion-relative">
                  <h5 class="challenge-title text-light-blue">نتائج حقيقية</h5>
                  <p>
                    دراسات حالة تعكس نمو إيرادات، مو أرقام سطحية. </p>
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181.svg" class="border-img borderr-top" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-182.svg" class="border-img borderr-right" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-181.svg" class="border-img borderr-bottom" alt="">
                  <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-182.svg" class="border-img borderr-left" alt="">
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>


      <section class="py-5  position-relative bg-custom-yellow  ">
        <div class="container my-5 py-5 ">
          <div class="mb-3 row g-4 align-items-center">
            <div class=" col-lg-6 col-md-12 col-12" data-aos="fade-left">
              <img src="https://petrikorsolutions.com/wp-content/uploads/2026/01/Group-184-2-1.webp">
            </div>
            <div class=" col-lg-5 col-md-12 col-12" data-aos="fade-right">

              <div class="content-content">
                <p class="text-correct mb-3">خلّنا نجتمع جلسة تعارف ونشوف الأنسب لشغلك، والقهوة أو الشاي علينا. بناخذ ونعطي ونصير أصحاب..</p>
                <div class="flex-riv-row-ch2 justify-content-center edited-buttons">
                  <a href="/case-studies/">احجز مكالمة الاستكشاف المجانية الخاصة بك</a>
                </div>

              </div>
            </div>

          </div>
      </section>









      <div class="divider-blog-before">
        <img style="width:100%;height:25px;" src="https://petrikorsolutions.com/wp-content/themes/petrikor/assets/img/divider-blog-big.png" />
      </div>
      <div class="lets_talk-section  bg-image bg-image-fixed has-clouds lazyloaded" data-clouds="has-clouds" data-bg="" style="background-image: url(data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20500%20300%22%3E%3C/svg%3E);">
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
    </script>
<?php
  endwhile;
endif;

get_footer();
