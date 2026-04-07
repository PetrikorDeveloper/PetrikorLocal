<?php /*
PREVIOUS VERSION - SAVED COPY
<?php $our_full_capabilities = get_field('our_full_capabilities'); ?>
<?php if ($our_full_capabilities['display'] == 'true') : ?>
  <div class="our_full_capabilities-section bg-image bg-image-fixed has-clouds" data-clouds="has-clouds" id="services" style="background-image: url(<?= $our_full_capabilities['background']; ?>);">
    <div class="container">
      <div class="row">
        <div class="col-sm-6 mr-auto pt-5 pb-5">
          <h3 class="site-title gray pt-3" data-aos="fade-down"><?= $our_full_capabilities['title']; ?></h3>
        </div>
      </div>
      <?php $services = $our_full_capabilities['services']; ?>
      <?php if ($services) : ?>
        <div class="row">
          <?php
          $z = 0;
          $zz = 100;
          $data_aos = ['zoom-in-left', 'zoom-in-down', 'zoom-in-right'];
          foreach ($services as $service) :
            $icon = $service['icon'];
            $title = $service['title'];
            $content = $service['content'];
            $link = $service['link'];
          ?>
            <div class="col-sm-4" data-aos="<?= $data_aos[$z]; ?>" data-aos-delay="<?= $zz + 100 ?>">
              <div class="service">
                <i class="bg-image icon mb-2 <?= str_replace(' ', '-', strtolower($title)); ?>" style="background-image: url(<?= $icon; ?>)"></i>
                <a href="<?php if ($link) : echo $link['url'];
                          endif; ?>">
                  <h4 class="title mb-2"><?= $title; ?></h4>
                </a>
                <div class="content">
                  <?= $content; ?>
                  <?php
                  if ($link) :
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                  ?>
                    <a class="read-more" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                  <?php endif; ?>
                </div>

              </div>
            </div>
            <?php $z == 2 ? $z = 0 : $z++; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php if ($our_full_capabilities['has_clouds'] == 'true') : ?>
      <?php get_template_part('template-parts/content', 'clouds'); ?>
    <?php endif; ?>
  </div>

<?php endif; ?>
*/ ?>

<style>
  .ns-section {
    background-size: cover;
    background-position: center;
    /* background-attachment: fixed; */
    position: relative;
    overflow: hidden;

  }

  .ns-wrapper {
    display: flex;
    align-items: center;
    padding: 60px 0;
    gap: 40px;
  }

  /* Left: Icon Grid */
  .ns-icons-grid {
    flex: 0 0 50%;
    max-width: 50%;
    display: flex;
    flex-wrap: wrap;
  }

  .ns-icon-item {
    flex: 0 0 33.333%;
    max-width: 33.333%;
    text-align: center;
    margin-bottom: 50px;
    padding: 0 10px;
  }

  .ns-icon-img {
    display: block;
    width: 80px;
    height: 80px;
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    margin: 0 auto 30px;
  }

  .ns-icon-title {
    font-size: 25px;
    font-weight: 400;
    color: #333;
    margin: 0;
    font-family: Retroking;
  }

  /* Right: Checklist */
  .ns-checklist-wrap {
    flex: 0 0 50%;
    max-width: 50%;
  }

  .ns-checklist-heading {
    font-family: 'Retroking Rough';
    font-size: 40px;
    font-weight: 400;
    color: #00677E;
    margin-bottom: 3rem;

    text-align: center;
    text-transform: capitalize;
  }

  .ns-checklist-grid {
    display: flex;
    flex-wrap: wrap;
  }

  .ns-checklist-item {
    flex: 0 0 50%;
    max-width: 50%;
    margin-bottom: 1.5rem;
  }

  .ns-checkbox-label {
    display: flex;
    align-items: center;
    gap: 30px;
    cursor: pointer;
    font-family: 'Retroking';
    font-size: 25px;
    font-weight: 400;
    color: #00677E;
  }

  .ns-checkbox-label input[type="checkbox"] {
    display: none;
  }

  .ns-custom-check {
    position: relative;
    display: inline-block;
    width: 40px;
    height: 40px;
    background-image: url('http://localhost/petrikor/wp-content/uploads/2026/03/Landing-page-2024-Draft-02-1.svg');
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    flex-shrink: 0;
    cursor: pointer;
  }

  .ns-custom-check::after {
    content: '';
    display: none;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 0;
    height: 0;
    border-top: 7px solid transparent;
    border-bottom: 7px solid transparent;
    border-left: 12px solid #c0392b;
  }

  .ns-checkbox-label input[type="checkbox"]:checked+.ns-custom-check::after {
    display: block;
  }

  .ns-btn-wrap {
    text-align: center;
    margin-top: 20px;
  }

  .ns-lets-talk-btn {
    display: inline-block;
    padding: 15px 30px;
    background-image: url('http://localhost/petrikor/wp-content/uploads/2026/03/Bootom-1.png');
    background-size: contain;
    background-position: center;
    background-repeat: no-repeat;
    background-color: transparent;
    color: #fff;
    font-family: 'Retroking';
    font-size: 20px;
    font-weight: 400;
    border-radius: 0;
    text-decoration: none;
    text-transform: capitalize;

  }


  /* Tablet */
  @media (max-width: 1024px) {
    .ns-icon-title {
      font-size: 17px;
    }

    .ns-checklist-heading {
      font-size: 30px;
    }

    .ns-checkbox-label {
      font-size: 18px;
      gap: 18px;
    }

    .ns-lets-talk-btn {
      font-size: 16px;
    }
  }

  /* Mobile */
  @media (max-width: 767px) {
    .ns-wrapper {
      flex-direction: column;
      padding: 40px 0;
    }

    .ns-icons-grid,
    .ns-checklist-wrap {
      flex: 0 0 100%;
      max-width: 100%;
    }

    .ns-icon-img {
      width: 60px;
      height: 60px;
      margin-bottom: 15px;
    }

    .ns-icon-title {
      font-size: 15px;
    }

    .ns-checklist-heading {
      font-size: 24px;
      margin-bottom: 1.5rem;
    }

    .ns-checkbox-label {
      font-size: 17px;
      gap: 12px;
    }

    .ns-custom-check {
      width: 28px;
      height: 28px;
    }

    .ns-lets-talk-btn {
      font-size: 15px;
      padding: 12px 24px;
    }
  }
</style>

<?php $our_full_capabilities = get_field('our_full_capabilities'); ?>
<?php if ($our_full_capabilities['display'] == 'true') : ?>
  <div class="ns-section has-clouds" data-clouds="has-clouds" id="services" style="background-image: url(<?= $our_full_capabilities['background']; ?>);">
    <div class="container">
      <?php $services = $our_full_capabilities['services']; ?>
      <?php if ($services) : ?>
        <div class="ns-wrapper">

          <!-- Left: Icon Grid -->
          <div class="ns-icons-grid">
            <?php
            $z = 0;
            $zz = 100;
            $data_aos = ['zoom-in-left', 'zoom-in-down', 'zoom-in-right'];
            foreach ($services as $service) :
              $icon = $service['icon'];
              $title = $service['title'];
            ?>
              <div class="ns-icon-item" data-aos="<?= $data_aos[$z]; ?>" data-aos-delay="<?= $zz + 100 ?>">
                <i class="ns-icon-img <?= str_replace(' ', '-', strtolower($title)); ?>" style="background-image: url(<?= $icon; ?>)"></i>
                <h4 class="ns-icon-title"><?= $title; ?></h4>
              </div>
              <?php $z == 2 ? $z = 0 : $z++; ?>
            <?php endforeach; ?>
          </div>

          <!-- Right: Checklist -->
          <div class="ns-checklist-wrap" data-aos="fade-left">
            <h3 class="ns-checklist-heading"><?= $our_full_capabilities['title']; ?></h3>
            <div class="ns-checklist-grid">
              <?php foreach ($services as $service) :
                $title = $service['title'];
                $slug = str_replace(' ', '-', strtolower($title));
              ?>
                <div class="ns-checklist-item">
                  <label class="ns-checkbox-label" for="ns-service-<?= $slug; ?>">
                    <input type="checkbox" id="ns-service-<?= $slug; ?>" name="services[]" value="<?= esc_attr($title); ?>">
                    <span class="ns-custom-check"></span>
                    <span><?= $title; ?></span>
                  </label>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="ns-btn-wrap">
              <a href="#contact" class="ns-lets-talk-btn">Let's Talk</a>
            </div>
          </div>

        </div>
      <?php endif; ?>
    </div>
    <?php if ($our_full_capabilities['has_clouds'] == 'true') : ?>
      <?php get_template_part('template-parts/content', 'clouds'); ?>
    <?php endif; ?>
  </div>

<?php endif; ?>