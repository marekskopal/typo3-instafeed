<?php

declare(strict_types=1);

namespace MarekSkopal\MsInstafeed\Dto;

use MarekSkopal\MsInstafeed\Dto\MediaItem as MediaItemDto;

/**
 * @phpstan-import-type MediaItemArray from MediaItemDto
 * @phpstan-type MediaItemsResponseArray array{data?: list<MediaItemArray>}
 */
readonly class MediaItemsResponse
{
    /** @param list<MediaItem> $data */
    public function __construct(public array $data,)
    {
    }

    /** @param MediaItemsResponseArray $response */
    public static function fromArray(array $response): self
    {
        $data = [];

        foreach ($response['data'] ?? [] as $item) {
            $data[] = MediaItem::fromArray($item);
        }

        return new self(data: $data);
    }
}
