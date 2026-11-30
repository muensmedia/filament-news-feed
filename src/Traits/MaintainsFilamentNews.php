<?php

namespace Muensmedia\FilamentNewsFeed\Traits;

trait MaintainsFilamentNews
{
    abstract public function canMaintainFilamentNews(): bool;
    abstract function getNewsMaintainerName(): string;
}
