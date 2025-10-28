<?php
namespace App\Traits;
use App\Services\AcademyService;
use App\Services\AcademyDetailsService;
use App\Services\AcademyDetailsTabService;
use App\Services\AcademyCourseService;
use DateTime;
class AcademyTraits
{
    private $academyService;
    private $academyDetailsService;
    private $AcademyDetailsTabService;
    private $academyCourseService;
    public $academy;
    public $academyDetails;
    public $academy_details_tabs;
    private $details_tab;
    private $academy_slug;
    private $panel_url;
    private $academy_faculties;
    private $academy_courses;
    public function __construct($academy_slug, $details_tab = null)
    {
        $this->academyService = new AcademyService();
        $this->academyDetailsService = new AcademyDetailsService();
        $this->AcademyDetailsTabService = new AcademyDetailsTabService();
        $this->academyCourseService = new AcademyCourseService();
        $this->academy = $this->academyService->getOneWhere(['slug' => $academy_slug]);
        if (empty($this->academy) || empty($this->academy->id)) {
            wp_redirect(home_url() . "/uczelnie-wyzsze", 301);
        }
        $this->academyDetails = $this->academyDetailsService->getOneWhere(['academy_id' => $this->academy->id]);
        $this->academy_details_tabs = $this->AcademyDetailsTabService->getWhere(['academy_details_id' => $this->academyDetails->id]);
        $this->details_tab = $details_tab;
        $this->academy_slug = $academy_slug;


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
        if ($this->academy->promo_bronze_end == null) {
            return true;
        }
        return $isBasic;
    }
    public function getFacultiesAndCoursesWTF()
    {
        global $wpdb;

        // Ensure academyDetails and its id are available
        if (!isset($this->academyDetails) || !isset($this->academyDetails->id)) {
            error_log("Error: academyDetails or its ID not set in getFacultiesAndCourses.");
            return (object) ["faculties" => [], "courses" => []]; // Return empty structure
        }

        $sql_template = "
            SELECT
                c.id,
                c.course_name,
                c.slug,
                c.order,
                c.study_types_with_modes,
                f.name AS faculty_name,
                f.id AS faculty_id,
                f.count_courses
            FROM `{$wpdb->prefix}academy_course` AS c
            LEFT JOIN `{$wpdb->prefix}academy_course_faculty` AS f ON c.faculty_id = f.id
            WHERE c.academy_details_id = %d
        ";

        // The value for the WHERE clause
        $sql_values = [$this->academyDetails->id];
        // You can optionally add ordering here if you want the initial query results ordered
        // For example, order courses by 'order' column, then by 'course_name'
        $order_params = [
            'order_by' => 'c.order', // or 'c.course_name'
            'order' => 'ASC'
        ];

        // Call the generic method
        $academy_courses_response = $this->getResultsWithCustomQueryAndOrder(
            $sql_template,
            $sql_values,
            $order_params, // Pass order parameters
            true // Request ARRAY_A for easier processing in the foreach loop
        );
        prettyPrint("s");
        prettyPrint($academy_courses_response);
        if ($academy_courses_response === false) {
            error_log("Failed to retrieve faculty and course data.");
            return (object) ["faculties" => [], "courses" => []];
        }
        $academy_faculties = [];
        $academy_courses = [];
        foreach ($academy_courses_response as $value) {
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

        // Optional: Sort faculties by name if you didn't do it in the SQL
        usort($academy_faculties, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        // Optional: Sort top-level courses if they need sorting
        usort($academy_courses, function ($a, $b) {
            return $a['order'] <=> $b['order']; // PHP 7+ spaceship operator
            // return ($a['order'] < $b['order']) ? -1 : (($a['order'] > $b['order']) ? 1 : 0); // PHP 5.6 compatible
        });


        $obj = (object) [
            "faculties" => $academy_faculties,
            "courses" => $academy_courses
        ];
        return $obj;
    }
    public function getFacultiesAndCourses()
    {
        global $wpdb;
        $academy_courses_response = $wpdb->get_results($wpdb->prepare(
            "SELECT c.id , c.course_name , c.slug, c.order, c.study_types_with_modes, f.name AS faculty_name, f.id AS faculty_id , f.count_courses  FROM `{$wpdb->prefix}academy_course` AS c 
            LEFT JOIN `{$wpdb->prefix}academy_course_faculty` AS f ON c.faculty_id = f.id 
            WHERE c.academy_details_id = %d 
        ",
            $this->academyDetails->id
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
        $obj = (object) [
            "faculties" => $academy_faculties,
            "courses" => $academy_courses
        ];
        return $obj;
    }
    public function generateUserButtons()
    {
        ob_start();
        ?>
        <?php if (is_user_logged_in()): ?>
            <div class="user-buttons">
                <a href="<?php echo $this->panel_url; ?>" title="panel Edycji" class="user-button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                    </svg>
                </a>
            </div>
        <?php endif; ?>
        <?php
        return ob_get_clean();
    }
    public function generateBreadcrumb(): string
    {
        $current_link = get_the_permalink();
        $area_link = get_the_permalink() . 'uczelnie-wyzsze/?wojewodztwo=' . $this->academyDetails->area_slug;
        $city_link = get_the_permalink() . 'uczelnie-wyzsze/?miasto=' . $this->academyDetails->city_slug;
        ob_start();
        ?>
        <div class="breadcrumb">
            <a href="<?php echo get_home_url(); ?>" class="text-secondary breadcrumb__link nowrap"
                title="Studiowac.pl - Strona główna">Strona
                główna</a>
            <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/right-arrow-blue.svg'; ?>"
                alt="arrow right" />
            <a href="<?php echo $current_link; ?>" class="text-secondary breadcrumb__link nowrap"
                title="Uczelnie wyższe">Uczelnie wyższe</a>
            <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/right-arrow-blue.svg'; ?>"
                alt="arrow right" />
            <a href="<?php echo $area_link; ?>" class="text-secondary breadcrumb__link nowrap"
                title="wojx. <?php echo $this->academyDetails->area; ?>">woj.
                <?= mb_strtolower($this->academyDetails->area); ?></a>
            <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/right-arrow-blue.svg'; ?>"
                alt="arrow right" />
            <a href="<?php echo $city_link; ?>" class="text-secondary breadcrumb__link nowrap"
                title="<?php echo $city_link; ?>"><?php echo capitalize($this->academyDetails->city); ?></a>
            <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/right-arrow-blue.svg'; ?>"
                alt="arrow right" />
            <a href="#" class=" nowrap" title="<?php esc_attr($this->academy->shortname) ?>">
                <?= $this->academy->shortname; ?>
            </a>
        </div>
        <?php
        return ob_get_clean();
    }
    public function generateSchoolHeader()
    {
        $isBasic = $this->isBasic();
        $media_id = $this->academyDetails->banner_id ?? null;
        if (empty($media_id)) {
            $isBasic = true;
        }
        $header_classes = ($isBasic) ? 'school-header ' : 'school-header  has-banner';
        $header_banner_classes = ($isBasic) ? 'school-header__banner' : 'school-header__banner  has-banner';
        if (!$media_id) {
            $header_classes = str_replace("has-banner", "", $header_classes);
        }
        $placeholder = get_template_directory_uri() . ('/assets/images/placeholder.png');

        $academy_url = get_permalink() . "/" . $this->academy->slug;

        ob_start();
        ?>

        <div class="<?php echo $header_classes; ?>">
            <a href="<?php echo $this->academyDetails->banner_target_url; ?>"
                title="<?php echo $this->academyDetails->academy_longname; ?>" class="<?php echo $header_banner_classes; ?>">
                <?php if (!$isBasic): ?>
                    <?php if ($media_id): ?>
                        <picture class="banner">
                            <?php if ($media_id != null): ?>
                                <?php echo my_lazy_load_image($media_id, 'academy_banner_desktop') ?>
                            <?php else: ?>
                                <img src="<?php echo $placeholder; ?>" alt="<?php echo $this->academyDetails->academy_longname; ?>">
                            <?php endif; ?>
                        </picture>
                    <?php endif; ?>
                <?php endif; ?>
            </a>
            <div class="school-header__text">
                <div class="school-desc">
                    <a href="<?php echo esc_url($academy_url); ?>"
                        title="<?php echo $this->academyDetails->academy_longname; ?>">
                        <h1 class="school-name"><?php echo $this->academyDetails->academy_longname; ?></h1>
                    </a>
                    <p class="school-type">Uczelnia <span><?php echo $this->academyDetails->type; ?></span></p>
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
        $placeholder = get_template_directory_uri() . '/assets/school_placeholder.png';
        $logoSmSrc = wp_get_attachment_image_src($this->academyDetails->logo_id, 'logo_sm');
        $logoMdSrc = wp_get_attachment_image_src($this->academyDetails->logo_id, 'logo_md');
        $logoLgSrc = wp_get_attachment_image_src($this->academyDetails->logo_id, 'logo_lg');
        $area_link = get_the_permalink() . 'uczelnie-wyzsze/?wojewodztwo=' . $this->academyDetails->area_slug;
        $city_link = get_the_permalink() . 'uczelnie-wyzsze/?miasto=' . $this->academyDetails->city_slug;

        $media_id = $this->academyDetails->logo_id ?? null;
        ob_start();
        ?>
        <div class="uczelnia-info p-container shadow ">
            <a href="#" title="link-to-school" class="uczelnia-info__logo">

                <?php if (!$isBasic): ?>
                    <picture class="">
                        <?php if ($media_id != null): ?>
                            <?php echo my_lazy_load_image($media_id, 'academy_info_logo') ?>
                        <?php else: ?>
                            <img src="<?php echo $placeholder; ?>" alt="<?php echo $this->academyDetails->academy_longname; ?>">
                        <?php endif; ?>
                    </picture>
                <?php else: ?>
                    <picture class="info-logo">
                        <img class="placeholder uczelnia-info__logo" src="<?php echo $school_placeholder; ?>"
                            data-src-small="<?php echo $school_placeholder; ?>" data-src-large="<?php echo $school_placeholder; ?>"
                            alt="<?php echo $this->academyDetails->academy_longname ?>" />
                    </picture>
                <?php endif; ?>
            </a>
            <div class="uczelnia-info__text">
                <p class="label pb-1 grey fw-500">ADRES:</p>
                <p><?php echo $this->academyDetails->address; ?></p>
                <p class="info-line"><?php echo $this->academyDetails->zip; ?>
                    <a class="underline capitalize" href="<?= $city_link; ?>"
                        title="<?php echo $this->academyDetails->city; ?>">
                        <?php echo $this->academyDetails->city; ?>
                    </a>
                </p>
                <p>
                    <a href="<?= $area_link; ?>" title="<?php echo $this->academyDetails->area; ?>"
                        class="underline lowercase">woj.
                        <?php echo $this->academyDetails->area; ?></a>
                </p>
            </div>
            <?php if (!$isBasic): ?>
                <div class="uczelnia-info__text">
                    <p class="label pb-1 grey fw-500">DANE KONTAKTOWE:</p>
                    <p class="info-line">tel.: <a class="underline"
                            href="tel:+<?php echo $this->academyDetails->phone; ?>"><?php echo $this->academyDetails->phone; ?></a>
                    </p>
                    <p>
                        <a class="underline" href="mailto:<?php echo $this->academyDetails->email; ?>"
                            title="Email - <?php echo $this->academy->shortname ?>"><?php echo $this->academyDetails->email; ?></a>
                    </p>
                    <p>
                        <a class="underline" href="<?php echo esc_url($this->academyDetails->url); ?>"
                            class=""><?php echo $this->academyDetails->url; ?>
                        </a>
                    </p>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
    public function generateTitle()
    {
        ob_start();
        ?>
        <div class="section-title-box" style="--color : var(--wp--preset--color--custom-primary);">
            <a style="--color : var(--wp--preset--color--custom-primary);" href="#"
                title="<?php echo $this->academyDetails->academy_longname; ?>" class="section-title">
                <h2 class="section-title__text"> Wydziały i kierunki : </h2>
            </a>
        </div>
        <?php
        return ob_get_clean();
    }
    public function generateAcademyTabsButtonsLg()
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
        <?php
        return ob_get_clean();

    }
    public function generateAcademyTabs()
    {
        ob_start();
        ?>
        <section class="hide-on-small">
            <div class="uczelnia-tabs__content ">
                <?php foreach ($this->academy_details_tabs as $key => $value): ?>
                    <?php
                    $content_clasess = $this->details_tab == $value->slug ? "accordion__wrapper accordion__wrapper--open" : "accordion__wrapper ";
                    ?>
                    <article class="<?php echo $content_clasess; ?> " data-tab-id="<?php echo $key + 1 ?>"
                        data-tab-slug="<?= $value->slug; ?>">
                        <div class="accordion__content course-prose">
                            <div class="p-lg">
                                <?= $value->description_html; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
                <div class="my-lg fac-cou">

                    <?php echo $this->generateFacultiesAndCourses(); ?>
                </div>
            </div>
        </section>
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
            <div class="shadow">

                <?php foreach ($this->academy_faculties as $key => $faculty): ?>

                    <div class="accordion__panel" data-wp-on--click="actions.switchAccordion">
                        <h2 class="panel-text"><?php echo $faculty["name"]; ?><span
                                class="course-count grey ml-2 capitalize">(<?= $faculty["count_courses"]; ?>
                                <?= getCoursesCountName($faculty["count_courses"]); ?>)</span></h2>
                        <img class="rotate-180"
                            src="<?php echo get_stylesheet_directory_uri() . '/assets/accordion/arrow-red.svg'; ?>" alt="">
                    </div>
                    <div class="accordion__wrapper">
                        <div class="accordion__content">
                            <div class="uczelnia-tabs__content">
                                <ul>
                                    <?php foreach ($faculty["courses"] as $key => $course): ?>
                                        <div class="academy-courses">

                                            <a href="<?php echo $current_url . "/kierunek-" . $course["slug"]; ?>"
                                                title="<?php echo $course["course_name"]; ?>" class="course">
                                                <h3 class="course__title">
                                                    <?= $course["course_name"]; ?>
                                                </h3>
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
            </div>
            <?php foreach ($this->academy_courses as $key => $course): ?>
                <div class="academy-courses">

                    <a href="<?php echo $current_url . "/kierunek-" . $course["slug"]; ?>" title="<?= $course["course_name"]; ?>"
                        class="course">
                        <h3 class="course__title">
                            <?= $course["course_name"]; ?>
                        </h3>
                        <ul class="course__list">
                            <?php
                            $study_types_with_modes = getArrayString($course['study_types_with_modes']);
                            ?>
                            <?php foreach ($study_types_with_modes as $key => $value): ?>

                                <?php
                                $value = str_ireplace(
                                    ["Niestacjonarne -", "Stacjonarne -"],
                                    " ",
                                    $value
                                );
                                $value = str_ireplace(
                                    [")"],
                                    "&nbsp;)",
                                    $value
                                );

                                ?>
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
    public function generateMobileAcademyTabs()
    {
        ob_start();
        ?>
        <div class="hide-on-large shadow mobile-tabs">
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
                            <div class="course-prose p-lg">

                                <?= $value->description_html; ?>
                            </div>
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