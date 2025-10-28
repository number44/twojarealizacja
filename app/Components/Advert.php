<?php

namespace App\Components;

class Advert
{
    /**
     * Renders an advertisement component based on the provided data.
     *
     * @param object $advert The advert data object.
     * @param string $size The size of the advert (e.g., 'small', 'medium', 'large').
     * @param string $classes Additional CSS classes to apply to the advert wrapper.
     * @return void
     */
    public static function render(object $advert, string $size = "medium", string $classes = ""): void
    {
        $html = '';
        switch ($advert->advert_type) {
            case 'picture':
                $html = self::render_picture_advert($advert, $size, $classes);
                break;
            case 'custom':
                $html = self::render_custom_advert($advert, $size, $classes);
                break;
            case 'html':
                $html = self::render_raw_html_advert($advert, $classes);
                break;
            default:
                // Fallback to picture advert if type is not recognized
                $html = self::render_picture_advert($advert, $size, $classes);
                break;
        }

        echo $html;
    }

    /**
     * Renders an advert with only a picture.
     *
     * @param object $advert The advert data object.
     * @param string $size The size of the advert.
     * @param string $classes Additional CSS classes.
     * @return string The HTML for the picture advert.
     */
    private static function render_picture_advert(object $advert, string $size, string $classes): string
    {
        ob_start();
        $link_attributes = self::get_link_attributes($advert);
        $size_class = self::get_advert_class($size);
        $image_size = 'advert_' . $size;
        ?>
        <a title="<?php echo $advert->text; ?>" href="<?php echo esc_url($advert->url ?? '#'); ?>"
            class="advert <?php echo esc_attr($size_class . ' ' . $classes); ?>" <?php echo $link_attributes; ?>>
            <div class="advert-figure">
                <?php echo get_post_image($advert->media_id, $image_size, "image-cover"); ?>
            </div>
        </a>
        <?php
        return ob_get_clean();
    }
    /**
     * Renders an advert with a custom layout, including text and an image.
     *
     * @param object $advert The advert data object.
     * @param string $size The size of the advert.
     * @param string $classes Additional CSS classes.
     * @return string The HTML for the custom advert.
     */
    private static function render_custom_advert(object $advert, string $size, string $classes): string
    {
        ob_start();
        $link_attributes = self::get_link_attributes($advert);
        $size_class = self::get_advert_class($size);
        $image_size = 'advert_' . $size;
        ?>
        <a title="<?php echo $advert->text; ?>" href="<?php echo esc_url($advert->url ?? '#'); ?>"
            class="advert <?php echo esc_attr($size_class . ' ' . $classes); ?>" <?php echo $link_attributes; ?>>
            <div class="text-xs advert-tag  uppercase fw-400"
                style="background-color: <?php echo esc_attr($advert->color ?? '#000'); ?>;">
                <?php echo esc_html($advert->tag ?? ''); ?>
            </div>
            <div class="advert-content">
                <?php echo esc_html($advert->text ?? ''); ?>
            </div>
            <div class="advert-figure">
                <?php echo get_post_image($advert->media_id, $image_size, "image-cover"); ?>
            </div>
        </a>
        <?php
        return ob_get_clean();
    }
    /**
     * Renders an advert using raw HTML provided in the advert object.
     *
     * @param object $advert The advert data object.
     * @param string $classes Additional CSS classes.
     * @return string The raw HTML.
     */
    private static function render_raw_html_advert(object $advert, string $classes): string
    {
        ob_start();
        $link_attributes = self::get_link_attributes($advert);

        // Raw HTML is not sanitized, so it should be used with caution
        ?>
        <a title="<?php echo $advert->text; ?>" href="<?php echo esc_url($advert->url ?? '#'); ?>"
            class="advert-html <?php echo esc_attr($classes); ?>" <?php echo $link_attributes; ?>>
            <?php echo $advert->custom_html; // Not sanitized, assuming trusted input ?>
        </a>
        <?php
        return ob_get_clean();
    }

    /**
     * Generates link attributes for target and rel based on the advert's newTab property.
     *
     * @param object $advert The advert data object.
     * @return string The generated link attributes.
     */
    private static function get_link_attributes(object $advert): string
    {
        $link_attributes = '';
        if ($advert->newTab ?? false) {
            $link_attributes = ' target="_blank" rel="noopener noreferrer"';
        }
        return $link_attributes;
    }
    private static function get_advert_class(string $size = "medium"): string
    {
        $short = function () use ($size) {
            switch ($size) {
                case 'large':
                    return 'advert-lg';
                case 'medium':
                    return 'advert-md';
                case 'small':
                    return 'advert-sm';
                default:
                    return 'advert-md';
            }
        };
        return $short();
    }
}