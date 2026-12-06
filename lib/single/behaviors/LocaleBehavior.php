<?php

namespace lib\single\behaviors;

use Yii;
use yii\base\Behavior;
use yii\web\Application;

/**
 * Class LocaleBehavior
 * @package lib\single
 */
class LocaleBehavior extends Behavior
{
    /**
     * @var string
     */
    public $cookieName = '_locale';

    /**
     * @var bool
     */
    public $enablePreferredLanguage = true;

    /**
     * @return array
     */
    public function events()
    {
        return [
            Application::EVENT_BEFORE_REQUEST => 'beforeRequest'
        ];
    }

    /**
     * Resolve application language by checking user cookies, preferred language and profile settings
     */
    public function beforeRequest()
    {
        $hasCookie = z()->getRequest()->getCookies()->has($this->cookieName);
        $forceUpdate = z()->session->hasFlash('forceUpdateLocale');
        if ($hasCookie && !$forceUpdate) {
            $locale = z()->getRequest()->getCookies()->getValue($this->cookieName);
        } else {
            $locale = $this->resolveLocale();
        }
        z()->language = $locale;
    }

    public function resolveLocale()
    {
        #$locale = z()->language;

//        if (!z()->user->isGuest && z()->user->identity->userProfile->locale) {
//            $locale = z()->user->getIdentity()->userProfile->locale;
//        } elseif ($this->enablePreferredLanguage) {
//            $locale = z()->request->getPreferredLanguage($this->getAvailableLocales());
//        }
        $locale = 'vi';

        return $locale;
    }

    /**
     * @return array
     */
    protected function getAvailableLocales()
    {
        return array_keys(z()->params['availableLocales']);
    }
}
