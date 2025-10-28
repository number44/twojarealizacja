<?php
namespace App\Components;

use DateTime;
use App\Services\AcademyService;
use App\Services\AcademyDetailsService;


class Course
{
  private $academyService;
  private $academyDetailsService;

  private $academy;
  private $academy_details;

  public function __construct($academy, $academy_details)
  {
    $this->academyService = new AcademyService();
    $this->academyDetailsService = new AcademyDetailsService();

    $this->academy = $academy;
    $this->academy_details = $academy_details;
  }
  public function isBasic()
  {
    $promo_bronze_end = new DateTime($this->academy->promo_bronze_end);
    $timestamp = ($promo_bronze_end instanceof DateTime) ? $promo_bronze_end->getTimestamp() : strtotime($promo_bronze_end);
    $currentTimestamp = time();
    if ($timestamp < $currentTimestamp) {
      $isBasic = true;
    } else {
      $isBasic = false;
    }
    return $isBasic;
  }
  public function generateSchool()
  {
    $isBasic = $this->isBasic();
    ob_start();
    ?>
    <section class="school">
      <?php
      echo $this->generateSchoolHeader();
      ?>
    </section>
    <?php
    return ob_get_clean();
  }
  public function generateSchoolHeader()
  {
    $isBasic = $this->isBasic();
    $media_id = $this->academy_details->banner_id ?? null;
    $header_classes = ($isBasic) ? 'school-header' : 'school-header  has-banner';
    if (!$media_id) {
      $header_classes = str_replace("has-banner", "", $header_classes);
    }
    $placeholder = get_template_directory_uri() . ('/assets/images/placeholder.png');
    $imgSmSrc = $placeholder;
    $imgMdSrc = $placeholder;
    $imgLgSrc = $placeholder;

    $academy_url = get_permalink() . "/" . $this->academy->slug;

    if ($media_id) {
      $imgSmSrc = wp_get_attachment_image_src($media_id, 'banner_sm')[0] ?: $placeholder;
      $imgMdSrc = wp_get_attachment_image_src($media_id, 'banner_md')[0] ?: $placeholder;
      $imgLgSrc = wp_get_attachment_image_src($media_id, 'banner_lg')[0] ?: $placeholder;
    }
    ob_start();
    ?>

    <div class="<?php echo $header_classes; ?>">
      <a href="<?php echo $this->academy_details->banner_target_url; ?>"
        title="<?php echo $this->academy_details->academy_longname; ?>" class="<?php echo $header_classes; ?>">
        <?php if (!$isBasic): ?>
          <?php if ($media_id): ?>
            <picture class="full-width banner">
              <img class="placeholder" data-src-small="<?php echo $imgSmSrc; ?>" data-src-large="<?php echo $imgMdSrc; ?>"
                alt="">
            </picture>
          <?php endif; ?>
        <?php endif; ?>
      </a>
      <div class="school-header__text">
        <div class="school-desc">
          <a href="<?php echo esc_url($academy_url); ?>" title="<?php echo $this->academy_details->academy_longname; ?>">
            <h1 class="school-name"><?php echo $this->academy_details->academy_longname; ?></h1>
          </a>
          <p class="school-type">Uczelnia <span><?php echo $this->academy_details->type; ?></span></p>
        </div>
      </div>

    </div>
    <?php
    return ob_get_clean();
  }
}