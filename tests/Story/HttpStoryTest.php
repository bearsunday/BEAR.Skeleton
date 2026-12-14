<?php

declare(strict_types=1);

namespace BEAR\Skeleton\Story;

use BEAR\Dev\Http\HttpResource;
use BEAR\Resource\ResourceInterface;
use Override;

use function dirname;

final class HttpStoryTest extends ResourceStoryTest
{
    #[Override]
    protected function newResource(): ResourceInterface
    {
        return HttpResource::create(
            dirname(__DIR__) . '/Http/index.php',
            $this->storyLog(dirname(__DIR__) . '/Http/log/http'),
        );
    }
}
