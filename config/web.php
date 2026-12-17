<?php

use Da\User\Module as UserModule;
use yii\mail\MailerInterface;
use yii\symfonymailer\Mailer;
use yii\web\User as WebUser;

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),

    'bootstrap' => [
        'log',
        'user',
    ],

    'modules' => [
        'user' => [
            'class' => UserModule::class,

            'enableRegistration' => true,
            'enableEmailConfirmation' => false,
            'generatePasswords' => false,
            'allowPasswordRecovery' => true,

            'classMap' => [
                'User' => \app\models\User::class,
            ],
        ],
    ],

    'container' => [
        'singletons' => [
            MailerInterface::class => [
                'class' => Mailer::class,
                'useFileTransport' => true,
                'viewPath' => '@app/mail',
            ],
        ],
    ],

    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => dirname(__DIR__) . '/node_modules',
    ],

    'components' => [
        'request' => [
            'cookieValidationKey' => 'gBmDIh5Wf1TTTt0NNXrLdAHOTKQ9zb7U',
        ],

        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],

        'user' => [
            'class' => WebUser::class,
            'identityClass' => \app\models\User::class,
            'enableAutoLogin' => true,
            'loginUrl' => ['/user/security/login'],
        ],

        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        'mailer' => MailerInterface::class,

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],

        'db' => $db,

        /*
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [],
        ],
        */
    ],

    'params' => $params,

    'defaultRoute' => 'catalog',
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';

    $config['modules']['debug'] = [
        'class' => \yii\debug\Module::class,
        // 'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';

    $config['modules']['gii'] = [
        'class' => \yii\gii\Module::class,
        // 'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
