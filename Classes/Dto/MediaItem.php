<?php

declare(strict_types=1);

namespace MarekSkopal\MsInstafeed\Dto;

use DateTimeImmutable;

/**
 * @phpstan-type MediaItemArray array{
 *     id: string,
 *     username: string,
 *     media_type: string,
 *     permalink: string,
 *     timestamp: string,
 *     caption?: string|null,
 *     comments_count?: int|null,
 *     like_count?: int|null,
 *     media_url?: string|null,
 * }
 */
readonly class MediaItem
{
    public function __construct(
        public string $id,
        public string $username,
        public string $mediaType,
        public string $permalink,
        public DateTimeImmutable $timestamp,
        public ?string $caption = null,
        public ?int $commentsCount = null,
        public ?int $likeCount = null,
        public ?string $mediaUrl = null,
    ) {
    }

    /** @param MediaItemArray $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            username: $data['username'],
            mediaType: $data['media_type'],
            permalink: $data['permalink'],
            timestamp: new DateTimeImmutable($data['timestamp']),
            caption: $data['caption'] ?? null,
            commentsCount: $data['comments_count'] ?? null,
            likeCount: $data['like_count'] ?? null,
            mediaUrl: $data['media_url'] ?? null,
        );
    }
}
