<?php
namespace App\Components;

class MainHeader
{
    public static function render(object $title, string $custom_class = ''): void
    {
        // Set target and rel attributes based on the newTab property
        $link_attributes = '';
        if ($title->newTab ?? false) {
            $link_attributes = ' target="_blank" rel="noopener noreferrer"';
        }
        // Determine the heading tag based on the 'level' property


        $heading_tag = '<h' . ($title->level ?? 2) . '>';

        if (!empty($custom_class)) {
            $heading_tag = '<h' . ($title->level ?? 2) . " class='" . $custom_class . "'" . '>';
        }
        $closing_heading_tag = '</h' . ($title->level ?? 2) . '>';
        // Determine the alignment class based on the 'align' property
        $alignment_class = 'heading-' . ($title->align ?? 'center');

        // Concatenate the optional custom class with existing classes
        $header_classes = 'heading ' . esc_attr($alignment_class);


        ?>
        <div class="wrapper">
            <a href="<?php echo esc_url($title->url ?? '#'); ?>" title="<?php echo esc_attr($title->text); ?>"
                class="<?php echo $header_classes; ?>" <?php echo $link_attributes; ?>>
                <?php echo $heading_tag; ?>
                <?php echo esc_html($title->text ?? 'Text Heading'); ?>
                <?php echo $closing_heading_tag; ?>
            </a>
        </div>
        <?php
    }
}