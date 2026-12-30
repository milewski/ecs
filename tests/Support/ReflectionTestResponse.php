<?php

declare(strict_types = 1);

namespace Milewski\ECS\Tests\Support;

final class ReflectionTestResponse
{
    /**
     * @return $this
     */
    public function assertOk()
    {
        return $this;
    }

    public function assertJsonPath(string $path, mixed $expect): self
    {
        return $this;
    }
}
