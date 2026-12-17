<?php

namespace app\assets;

use yii\web\AssetBundle;

class IconsAsset extends AssetBundle
{
    public $sourcePath = '@npm/bootstrap-icons/font';

    public $css = [
        'bootstrap-icons.min.css',
    ];
}