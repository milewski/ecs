<?php

declare(strict_types = 1);

namespace Milewski\ECS\Tests\Support;

trait ReflectionPestApi
{
    protected function api(object $endpoint, array $filters = [], ?string $secret = null): ReflectionTestResponse
    {
        return new ReflectionTestResponse();
    }
}
