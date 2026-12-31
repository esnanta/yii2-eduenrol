<?php

namespace frontend\widgets;

use common\widgets\DbCarousel;
use yii\base\Widget;
use yii\bootstrap5\Carousel;

final class ModernizeCarousel extends Widget
{
    public string $key;
    public mixed $assetManager;
    public array $options = [];

    public function run(): string
    {
        // Reuse the Starter Kit item selection without saving derived asset URLs during rendering.
        $source = new class (['key' => $this->key, 'assetManager' => $this->assetManager]) extends DbCarousel {
            /** @param \common\models\WidgetCarouselItem $item */
            protected function publishItem($item): string
            {
                return $item->asset_url ?: \sprintf('%s/%s', $item->base_url, $item->path);
            }
        };
        return $source->items === [] ? '' : Carousel::widget([
            'items' => $source->items,
            'options' => $this->options,
        ]);
    }
}
