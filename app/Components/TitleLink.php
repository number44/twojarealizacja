<?php
namespace App\Components;

class TitleLink
{
    /**
     * Renders a link component.
     *
     * @param object $link The link object containing properties like url, title, and newTab.
     * @param string $classes Optional CSS classes to add to the anchor tag.
     * @param callable|null $childrenRenderer A callable that returns the children content.
     * @return void
     */
    public static function render(object $link, $classes = "", ?callable $childrenRenderer = null): void
    {
        // Set target and rel attributes based on the newTab property
        $link_attributes = '';
        if ($link->newTab ?? false) {
            $link_attributes = ' target="_blank" rel="noopener noreferrer"';
        }

        // Render the children content using the callable, or fall back to link title
        if (is_callable($childrenRenderer)) {
            // Start output buffering to capture the output of the callable
            ob_start();
            $childrenRenderer();
            $link_content = ob_get_clean();
        } else {
            $link_content = esc_html($link->title ?? '...');
        }

        ?>
        <a href="<?php echo esc_url($link->url ?? '#'); ?>" title="<?php echo esc_attr($link->title) ?> "
            class="<?php echo esc_attr($classes); ?>" <?php echo $link_attributes; ?>>
            <?php echo $link_content; ?>
        </a>
        <?php
    }
}