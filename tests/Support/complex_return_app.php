<?php

declare(strict_types = 1);

namespace Milewski\ECS\Tests\Support;

use stdClass;

/**
 * @template TClass of object
 * @param class-string<TClass>|string|null $abstract
 * @return ($abstract is class-string<TClass> ? TClass : ($abstract is null ? object : mixed))
 */
function complex_return_app(string|null $abstract = null)
{
    return $abstract !== null ? new $abstract() : new stdClass();
}

/**
 * @return ReflectionRecordManager
 */
function record_manager_for(string $model)
{
    return new ReflectionRecordManager();
}

/**
 * @param class-string $class
 */
function resolve_service(string $class)
{
    return new $class();
}

/**
 * @return object
 */
function resolve_object(string $class)
{
    return resolve_service($class);
}
