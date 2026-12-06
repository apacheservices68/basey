<?php

namespace lib\external\slugify\Bridge\League;

use lib\external\slugify\RuleProvider\DefaultRuleProvider;
use lib\external\slugify\RuleProvider\RuleProviderInterface;
use lib\external\slugify\Slugify;
use lib\external\slugify\SlugifyInterface;
use League\Container\ServiceProvider\AbstractServiceProvider;

class SlugifyServiceProvider extends AbstractServiceProvider
{
    protected $provides = [
        SlugifyInterface::class,
    ];

    public function register()
    {
        $this->container->share(SlugifyInterface::class, function () {
            $options = [];
            if ($this->container->has('config.slugify.options')) {
                $options = $this->container->get('config.slugify.options');
            }

            $provider = null;
            if ($this->container->has(RuleProviderInterface::class)) {
                /* @var RuleProviderInterface $provider */
                $provider = $this->container->get(RuleProviderInterface::class);
            }

            return new Slugify(
                $options,
                $provider
            );
        });
    }
}
