<?php
namespace App\Components;

class Card
{
    public static function render(object $card, string $size = "medium", string $classes = ""): void
    {
        $html = '';
        $classes .= "";
        switch ($size) {
            case 'large':
                $html = self::render_large_card($card, $classes);
                break;
            case 'small':
                $html = self::render_small_card($card, $classes);
                break;
            case 'medium':
            default:
                $html = self::render_medium_card($card, $classes);
                break;
        }

        echo $html;
    }

    private static function render_small_card(object $card, string $classes): string
    {
        ob_start();
        ?>
        <a title="<?php echo $card->title; ?>" href="<?php echo esc_url($card->url ?? '#'); ?>"
            class="card card-sm  shadow <?php echo esc_attr($classes); ?>">
            <div class="card-figure">
                <?php echo get_post_image($card->image_id, 'card_small', 'image-cover'); ?>
            </div>
            <div class="card-content  overflow-hidden">
                <h3 class="lines text-md fw-500">
                    <?php echo esc_html($card->title ?? 'Card Title'); ?>
                </h3>
            </div>
        </a>
        <?php
        return ob_get_clean();
    }

    private static function render_medium_card(object $card, string $classes): string
    {
        ob_start();
        ?>
        <a title="<?php echo $card->title; ?>" href="<?php echo esc_url($card->url ?? '#'); ?>"
            class="card card-md shadow <?php echo esc_attr($classes); ?>">
            <div class="card-figure">
                <?php echo get_post_image($card->image_id, 'card_medium', 'image-cover'); ?>
            </div>
            <div class="card-content ">
                <h3 class="lines text-md fw-500">
                    <?php echo esc_html($card->title ?? 'Card Title'); ?>
                </h3>

            </div>
        </a>
        <?php
        return ob_get_clean();
    }

    private static function render_large_card(object $card, string $classes): string
    {
        ob_start();
        ?>
        <a title="<?php echo $card->title; ?>" href="<?php echo esc_url($card->url ?? '#'); ?>"
            class="card card-lg shadow <?php echo esc_attr($classes); ?>">
            <div class="card-figure">
                <?php echo get_post_image($card->image_id, 'card_large', 'image-cover'); ?>
            </div>
            <div class="card-content">
                <h3 class="lines text-lg fw-500">
                    <?php echo esc_html($card->title ?? 'Card Title'); ?>
                </h3>
            </div>
        </a>
        <?php
        return ob_get_clean();
    }
}
?>