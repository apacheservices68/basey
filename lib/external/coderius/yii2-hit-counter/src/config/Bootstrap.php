<?php

namespace zyz_external\counter\config;

use zyz_external\counter\Module;
use yii\base\BootstrapInterface;
use yii\console\Application as ConsoleApplication;
use yii\web\Application as WebApplication;
use yii\di\Instance;

class Bootstrap implements BootstrapInterface
{
    public function bootstrap($app)
    {
        $module = Module::selfInstance();

        if ($app instanceof WebApplication) {
            $module->addUrlManagerRules($app);
        } elseif ($app instanceof ConsoleApplication) {
            $module->controllerNamespace = 'zyz_external\counter\commands';
        }

        $this->addDependencies();
    }

    private function addDependencies(){
        $container = \Yii::$container;
        
        $container->set(
            'zyz_external\counter\components\deviceDetect\IDeviceDetect',
            'zyz_external\counter\components\deviceDetect\DeviceDetector'
        );

        // $container->setSingleton(hitCounterService::class,
        //     ['class' => 'zyz_external\counter\services\HitCounterService'],
        //     [],
        //     []//constructor params
        // );

        

    }

}
