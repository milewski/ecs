<?php

declare(strict_types = 1);

namespace Milewski\ECS\Tests\Support;

interface ReflectionAnnouncementRepository
{
    public function create(
        object $author,
        string $audience,
        object $kind,
        string $title,
        string $body,
        array $userIds,
        array $teamIds,
        ?string $startsAt,
        ?string $endsAt,
    ): object;
}
