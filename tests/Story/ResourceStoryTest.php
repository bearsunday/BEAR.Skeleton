<?php

declare(strict_types=1);

namespace BEAR\Skeleton\Story;

use BEAR\Dev\Story\AbstractStoryTest;
use BEAR\Dev\Story\StoryResource;
use BEAR\Resource\ResourceInterface;
use Override;
use PHPUnit\Framework\Attributes\DataProviderExternal;

class ResourceStoryTest extends AbstractStoryTest
{
    #[Override]
    protected function newResource(): ResourceInterface
    {
        return StoryResource::create('BEAR\Skeleton');
    }

    /**
     * @param array<string, mixed>  $body
     * @param array<string, string> $files
     */
    #[DataProviderExternal(Stories::class, 'followable')]
    public function testStory(string $uri, int $code, string $path, array $body, array $files = [], mixed ...$meta): void
    {
        $this->assertStory($uri, $code, $path, $body, $files);
    }
}
