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
        // The legacy widget loads the database items in init(); its Bootstrap 4 assets are registered only by run().
        $source = new DbCarousel(['key' => $this->key, 'assetManager' => $this->assetManager]);
        return $source->items === [] ? '' : Carousel::widget([
            'items' => $source->items,
            'options' => $this->options,
        ]);
    }
}
