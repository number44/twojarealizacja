<?php
namespace App\Components;

use DateTime;

class Academy
{
  private $academy;
  private $academy_details;
  private $academy_details_tabs;
  private $details_tab;
  private $academy_faculties;
  private $academy_courses;

  public function __construct($academy, $academy_details, $academy_details_tabs = null, $details_tab = null)
  {
    $this->academy = $academy;
    $this->academy_details = $academy_details;
    $this->academy_details_tabs = $academy_details_tabs;
    $this->details_tab = $details_tab;
    $this->academy_faculties = [];
    $faculties_and_courses = $this->getFacultiesAndCourses();
    $this->academy_faculties = $faculties_and_courses->faculties;
    $this->academy_courses = $faculties_and_courses->courses;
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
  public function getFacultiesAndCourses()
  {
    global $wpdb;
    $academy_courses_response = $wpdb->get_results($wpdb->prepare(
      "SELECT c.id , c.course_name , c.slug, c.order, c.study_types_with_modes, f.name AS faculty_name, f.id AS faculty_id , f.count_courses  FROM `{$wpdb->prefix}academy_course` AS c 
LEFT JOIN `{$wpdb->prefix}academy_course_faculty` AS f ON c.faculty_id = f.id 
WHERE c.academy_details_id = %d 
",
      $this->academy_details->id
    ), ARRAY_A);
    $academy_faculties = [];
    $academy_courses = [];
    foreach ($academy_courses_response as $key => $value) {
      if (empty($value['faculty_id'])) {
        $academy_courses[] = $value;
      } else {
        $faculty_id = $value['faculty_id'];
        if (!isset($academy_faculties[$faculty_id])) {
          $academy_faculties[$faculty_id] = [
            'id' => $faculty_id,
            'name' => $value['faculty_name'] ?? 'Unknown Faculty',
            'count_courses' => $value['count_courses'] ?? 0,
            'courses' => []
          ];
        }
        $academy_faculties[$faculty_id]['courses'][] = $value;
      }


    }
    ;
    $obj = (object) [
      "faculties" => $academy_faculties,
      "courses" => $academy_courses
    ];
    return $obj;

  }
  public function generateName()
  {
    return $this->academy->slug;
  }
  public function generateTitle()
  {
    ob_start();
    ?>
    <div class="section-title-box" style="--color : var(--wp--preset--color--custom-primary);">
      <a style="--color : var(--wp--preset--color--custom-primary);" href="#"
        title="<?php echo $this->academy_details->academy_longname; ?>" class="section-title">
        <h2 class="section-title__text"> Wydziały i kierunki </h2>
      </a>
    </div>
    <?php
    return ob_get_clean();
  }
  public function generateBreadcrumb(): string
  {

    $current_link = get_the_permalink();
    $area_link = get_the_permalink() . '/pl/' . $this->academy_details->area_slug;
    $city_link = get_the_permalink() . '/pl/' . $this->academy_details->area_slug . '/' . $this->academy_details->city_slug;

    ob_start();
    ?>
    <div class="breadcrumb">
      <a href="<?php echo get_home_url(); ?>" class="breadcrumb__link nowrap" title="Studiowac.pl - Strona główna">Strona
        główna</a>
      <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/right-arrow-blue.svg'; ?>" alt="arrow right" />
      <a href="<?php echo $current_link; ?>" class="breadcrumb__link nowrap" title="Uczelnie wyższe">Uczelnie wyższe</a>
      <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/right-arrow-blue.svg'; ?>" alt="arrow right" />
      <a href="<?php echo $area_link; ?>" class="breadcrumb__link nowrap"
        title="woj. <?php echo $this->academy_details->area; ?>">woj. <?= capitalize($this->academy_details->area); ?></a>
      <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/right-arrow-blue.svg'; ?>" alt="arrow right" />
      <a href="<?php echo $city_link; ?>" class="breadcrumb__link nowrap"
        title="<?php echo $city_link; ?>"><?php echo capitalize($this->academy_details->city); ?></a>
      <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/right-arrow-blue.svg'; ?>" alt="arrow right" />
      <a href="#" class=" nowrap" title="<?php esc_attr($this->academy->shortname) ?>">
        <?= $this->academy->shortname; ?>
      </a>
    </div>
    <?php
    return ob_get_clean();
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
    if ($media_id) {
      $imgSmSrc = wp_get_attachment_image_src($media_id, 'banner_sm')[0] ?: $placeholder;
      $imgMdSrc = wp_get_attachment_image_src($media_id, 'banner_md')[0] ?: $placeholder;
      $imgLgSrc = wp_get_attachment_image_src($media_id, 'banner_lg')[0] ?: $placeholder;
    }
    $academy_url = get_permalink() . "/" . $this->academy->slug;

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
  public function generateAcademyInfo()
  {
    $isBasic = $this->isBasic();
    $school_placeholder = get_template_directory_uri() . '/assets/school_placeholder.png';
    $logoSmSrc = wp_get_attachment_image_src($this->academy_details->logo_id, 'logo_sm');
    $logoMdSrc = wp_get_attachment_image_src($this->academy_details->logo_id, 'logo_md');
    $logoLgSrc = wp_get_attachment_image_src($this->academy_details->logo_id, 'logo_lg');
    $area_link = get_the_permalink() . '/pl/' . $this->academy_details->area_slug;
    $city_link = get_the_permalink() . '/pl/' . $this->academy_details->area_slug . '/' . $this->academy_details->city_slug;



    ob_start();
    ?>
    <div class="uczelnia-info p-container">
      <a href="#" title="link-to-school" class="uczelnia-info__logo">

        <?php if (!$isBasic): ?>
          <picture class="info-logo">
            <img class="placeholder" src="<?php echo $logoSmSrc[0]; ?>" data-src-small="<?php echo $logoLgSrc[0]; ?>"
              data-src-large="<?php echo $logoMdSrc[0]; ?>" alt="<?php echo $this->academy_details->academy_longname ?>" />
          </picture>
        <?php else: ?>
          <picture class="info-logo">
            <img class="placeholder" src="<?php echo $school_placeholder; ?>"
              data-src-small="<?php echo $school_placeholder; ?>" data-src-large="<?php echo $school_placeholder; ?>"
              alt="<?php echo $this->academy_details->academy_longname ?>" />
          </picture>
        <?php endif; ?>
      </a>
      <div class="uczelnia-info__text p-container">
        <p class="label pb-1">ADRES:</p>
        <p><?php echo $this->academy_details->address; ?></p>
        <div><?php echo $this->academy_details->zip; ?><a href="<?= $city_link; ?>"
            title="<?php echo $this->academy_details->city; ?>"><?php echo $this->academy_details->city; ?></a></div>
        <a href="<?= $area_link; ?>" title="<?php echo $this->academy_details->area; ?>" class="">woj.
          <?php echo $this->academy_details->area; ?></a>
      </div>
      <?php if (!$isBasic): ?>
        <div class="uczelnia-info__text">
          <p class="label pb-1">DANE KONTAKTOWE:</p>
          <p>tel.: <a
              href="tel:+<?php echo $this->academy_details->phone; ?>"><?php echo $this->academy_details->phone; ?></a></p>
          <a href="mailto:<?php echo $this->academy_details->email; ?>"
            title="Email - <?php echo $this->academy->shortname ?>"><?php echo $this->academy_details->email; ?></a>
          <a href="<?php echo esc_url($this->academy_details->url); ?>"
            class=""><?php echo $this->academy_details->url; ?></a>
        </div>
      <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();

  }
  public function generateFacultiesAndCourses()
  {
    $current_url = get_permalink() . "/" . $this->academy->slug;
    $content_clasess = $this->details_tab == null ? "accordion__wrapper accordion__wrapper--open" : "accordion__wrapper ";
    ob_start();
    ?>
    <article class="<?php echo $content_clasess; ?>" data-tab-id="0">
      <?php foreach ($this->academy_faculties as $key => $faculty): ?>
        <div class="accordion__panel" data-wp-on--click="actions.switchAccordion">
          <h2><?php echo $faculty["name"]; ?><span class="grey ml-2">( <?= $faculty["count_courses"]; ?>
              <?= getCoursesCountName($faculty["count_courses"]); ?> )</span></h2>
          <img class="rotate-180" src="<?php echo get_stylesheet_directory_uri() . '/assets/accordion/arrow-red.svg'; ?>"
            alt="">
        </div>
        <div class="accordion__wrapper">
          <div class="accordion__content">
            <div class="uczelnia-tabs__content">
              <ul>
                <?php foreach ($faculty["courses"] as $key => $course): ?>
                  <div class="academy-courses">

                    <a href="<?php echo $current_url . "/kierunek-" . $course["slug"]; ?>"
                      title="<?php echo $course["course_name"]; ?>" class="course">
                      <div class="course__title">
                        <?= $course["course_name"]; ?>
                      </div>
                      <ul class="course__list">
                        <?php
                        $study_types_with_modes = getArrayString($course['study_types_with_modes']);
                        ?>
                        <?php foreach ($study_types_with_modes as $key => $value): ?>
                          <li><?= $value; ?></li>
                        <?php endforeach; ?>
                      </ul>
                    </a>
                  </div>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php foreach ($this->academy_courses as $key => $course): ?>
        <div class="academy-courses">

          <a href="<?php echo $current_url . "/kierunek-" . $course["slug"]; ?>" title="<?= $course["course_name"]; ?>"
            class="course">
            <div class="course__title">
              <?= $course["course_name"]; ?>
            </div>
            <ul class="course__list">
              <?php
              $study_types_with_modes = getArrayString($course['study_types_with_modes']);
              ?>
              <?php foreach ($study_types_with_modes as $key => $value): ?>
                <li><?= $value; ?></li>
              <?php endforeach; ?>
            </ul>
          </a>
        </div>
      <?php endforeach; ?>
    </article>
    <?php
    return ob_get_clean();

  }
  public function generateAcademyTabs()
  {
    ob_start();
    ?>

    <section class="uczelnia-tabs  hide-on-small">
      <?php foreach ($this->academy_details_tabs as $key => $value): ?>
        <?php
        $tab_clasess = $this->details_tab == $value->slug ? "tab-btn tab-active" : "tab-btn";
        ?>
        <div class="<?= $tab_clasess; ?>" data-wp-on--click="actions.tabSwitch" data-tab-id="<?php echo ($key + 1) ?>"
          data-tab-slug="<?= $value->slug; ?>"><?= $value->title ?></div>
      <?php endforeach; ?>
      <?php
      $tab_clasess = $this->details_tab == null ? "tab-btn tab-active" : "tab-btn";
      ?>
      <div title="link-to" class="<?php echo $tab_clasess; ?>" data-tab-id="0" data-wp-on--click="actions.tabSwitch">
        Kierunki</div>
    </section>
    <section class="hide-on-small">
      <div class="uczelnia-tabs__content">
        <?php foreach ($this->academy_details_tabs as $key => $value): ?>
          <?php
          $content_clasess = $this->details_tab == $value->slug ? "accordion__wrapper accordion__wrapper--open" : "accordion__wrapper ";
          ?>
          <article class="<?php echo $content_clasess; ?>" data-tab-id="<?php echo $key + 1 ?>"
            data-tab-slug="<?= $value->slug; ?>">
            <div class="accordion__content course-prose">
              <?= $value->description_html; ?>
            </div>
          </article>
        <?php endforeach; ?>
        <?php echo $this->generateFacultiesAndCourses(); ?>
      </div>
    </section>
    <?php
    return ob_get_clean();


  }

  public function generateMobileAcademyTabs()
  {
    ob_start();
    ?>
    <div class="hide-on-large">
      <?php foreach ($this->academy_details_tabs as $key => $value): ?>
        <?php
        $isActive = $value->slug == $this->details_tab;
        $panel_classes = !$isActive ? "accordion__panel " : "accordion__panel  accordion__panel--open";
        $icon_red_classes = !$isActive ? "accordion__panel-icon rotate-180 accordion__panel-icon--red" : "accordion__panel-icon d-none accordion__panel-icon--red rotate-180";
        $icon_white_classes = $isActive ? "accordion__panel-icon rotate-0 accordion__panel-icon--white" : " accordion__panel-icon rotate-0 d-none accordion__panel-icon--white";
        ?>

        <div class="<?= esc_attr($panel_classes); ?>" data-wp-on--click="actions.tabSwitch"
          data-tab-id="<?php echo $key + 1 ?>" data-tab-slug="<?= $value->slug; ?>">
          <h2> <?= $value->title; ?></h2>
          <img data-tab-id="<?php echo $key + 1 ?>" data-tab-slug="<?= $value->slug; ?>"
            class="<?php echo esc_attr($icon_white_classes); ?>"
            src="<?php echo get_stylesheet_directory_uri() . '/assets/accordion/arrow-white.svg'; ?>" alt="">
          <img data-tab-id="<?php echo $key + 1 ?>" data-tab-slug="<?= $value->slug; ?>"
            class="<?php echo esc_attr($icon_red_classes); ?>"
            src="<?php echo get_stylesheet_directory_uri() . '/assets/accordion/arrow-red.svg'; ?>" alt="">
        </div>
        <?php $content_clasess = $this->details_tab == $value->slug ? "accordion_mobile__wrapper accordion_mobile__wrapper--open" : "accordion_mobile__wrapper "; ?>
        <article class="<?php echo $content_clasess; ?>" data-tab-id="<?php echo $key + 1 ?>"
          data-tab-slug="<?= $value->slug; ?>">
          <div class="accordion__content">
            <div class="uczelnia-tabs__content">
              <?= esc_html($value->description_html); ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
      <?php
      $isActive = $this->details_tab;
      $panel_classes = $isActive ? "accordion__panel " : "accordion__panel  accordion__panel--open";
      $icon_red_classes = $isActive ? "accordion__panel-icon rotate-180 accordion__panel-icon--red" : "accordion__panel-icon d-none accordion__panel-icon--red rotate-180";
      $icon_white_classes = !$isActive ? "accordion__panel-icon rotate-0 accordion__panel-icon--white" : " accordion__panel-icon rotate-0 d-none accordion__panel-icon--white";
      ?>
      <div class="<?php echo esc_attr($panel_classes); ?> " data-wp-on--click="actions.tabSwitch" data-tab-id="0">
        <h2>Kierunki</h2>
        <img data-tab-id="0" class="<?php echo esc_attr($icon_white_classes); ?>"
          src="<?php echo get_stylesheet_directory_uri() . '/assets/accordion/arrow-white.svg'; ?>" alt="">
        <img data-tab-id="0" class="<?php echo esc_attr($icon_red_classes); ?>"
          src="<?php echo get_stylesheet_directory_uri() . '/assets/accordion/arrow-red.svg'; ?>" alt="">

      </div>
      <?php $content_clasess = !$this->details_tab ? "accordion_mobile__wrapper accordion_mobile__wrapper--open" : "accordion_mobile__wrapper "; ?>

      <article class="<?php echo $content_clasess; ?>" data-tab-id="0">
        <div class="accordion__content">
          <div class="uczelnia-tabs__content ">
            <div class="shadow">
              <?php echo $this->generateFacultiesAndCourses(); ?>
            </div>

          </div>
        </div>
      </article>
    </div>
    <?php
    return ob_get_clean();

  }

}