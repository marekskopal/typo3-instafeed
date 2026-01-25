<?php

declare(strict_types=1);

namespace MarekSkopal\MsInstafeed\Domain\Repository;

use MarekSkopal\MsInstafeed\Client\InstagramClient;
use MarekSkopal\MsInstafeed\Domain\Model\Post;
use MarekSkopal\MsInstafeed\Dto\MediaItem;
use TYPO3\CMS\Core\Resource\Enum\DuplicationBehavior;
use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class InstafeedRepository
{
    public function __construct(private readonly InstagramClient $client, private readonly StorageRepository $storageRepository,)
    {
    }

    /** @return list<Post> */
    public function findPosts(?int $limit = null): array
    {
        $posts = [];

        $mediaItemsResponse = $this->client->getMediaItems($limit);

        foreach ($mediaItemsResponse->data as $mediaItem) {
            $post = $this->createPostFromMediaItem($mediaItem);

            if ($post === null) {
                continue;
            }

            $posts[] = $post;
        }

        return $posts;
    }

    private function createPostFromMediaItem(MediaItem $mediaItem): ?Post
    {
        $imageFile = $this->createImageFromMediaItem($mediaItem);
        if ($imageFile === null) {
            return null;
        }

        return new Post(
            id: $mediaItem->id,
            username: $mediaItem->username,
            imageUid: $imageFile->getUid(),
            link: $mediaItem->permalink,
            createdTime: $mediaItem->timestamp,
            caption: $mediaItem->caption ?? '',
        );
    }

    private function createImageFromMediaItem(MediaItem $mediaItem): ?File
    {
        if ($mediaItem->mediaUrl === null) {
            return null;
        }

        $tempFile = GeneralUtility::tempnam('ms_instafeed_' . $mediaItem->id . '_');
        $tempFileContents = file_get_contents($mediaItem->mediaUrl);
        if ($tempFileContents === false) {
            return null;
        }
        GeneralUtility::writeFile($tempFile, $tempFileContents);

        $storage = $this->storageRepository->getDefaultStorage();
        if ($storage === null) {
            return null;
        }

        $folder = !$storage->hasFolder('ms_instafeed') ? $storage->createFolder('ms_instafeed') : $storage->getFolder('ms_instafeed');

        return $storage->addFile(
            localFilePath: $tempFile,
            targetFolder: $folder,
            targetFileName: 'ms_instafeed_' . $mediaItem->id . '.jpg',
            conflictMode: DuplicationBehavior::REPLACE,
        );
    }
}
