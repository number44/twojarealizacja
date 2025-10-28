<?php
namespace App\Components;

class Heading
{
    public static function render(string $text, int $level = 2, string $custom_class = ''): void
    {
        // Set target and rel attributes based on the newTab property


        $heading_tag = '<h' . ($level ?? 2) . '>';

        if (!empty($custom_class)) {
            $heading_tag = '<h' . ($level ?? 2) . " class='" . $custom_class . "'" . '>';
        }
        $closing_heading_tag = '</h' . ($level ?? 2) . '>';
        // Concatenate the optional custom class with existing classes
        ?>
        <?php echo $heading_tag; ?>
        <?php echo esc_html($text ?? 'Text Heading'); ?>
        <?php echo $closing_heading_tag; ?>
    <?php
    }
}