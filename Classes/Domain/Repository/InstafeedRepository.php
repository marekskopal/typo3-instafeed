<?php

declare(strict_types=1);

namespace MarekSkopal\MsInstafeed\Domain\Repository;

use MarekSkopal\MsInstafeed\Domain\Model\Post;
use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerAwareTrait;
use TYPO3\CMS\Core\Resource\Enum\DuplicationBehavior;
use TYPO3\CMS\Core\Resource\ResourceFactory;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;

class InstafeedRepository implements LoggerAwareInterface
{
    use LoggerAwareTrait;

    private readonly \RestClient $client;

    public function __construct(private readonly StorageRepository $storageRepository)
    {
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManagerInterface::class);
        $settings = $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_SETTINGS, 'MsInstafeed');

        $this->client = new \RestClient([
            'base_url' => 'https://graph.instagram.com/',
            'user_agent' => 'ms_instafeed',
            'parameters' => [
                'access_token' => $settings['accessToken']
            ],
        ]);
    }

    /** @return list<Post> */
    public function findPosts(?int $limit = null): array
    {
        $parameters = [
            'fields' => 'id,caption,comments_count,like_count,media_type,media_url,permalink,username,timestamp'
        ];

        if ($limit > 0) {
            $parameters['limit'] = $limit;
        }

        $posts = [];

        try {
            $response = $this->client->get('me/media', $parameters);
            $mediaItems = $response->decode_response();

            if (isset($mediaItems->error)) {
                $this->logger->error('Instagram feed can\'t be loaded. - ' . $mediaItems->error->message);
            }

            if (isset($mediaItems->data)) {
                foreach ($mediaItems->data as $mediaItem) {
                    $post = $this->createPostFromMediaItem($mediaItem);

                    if ($post === null) {
                        continue;
                    }

                    $posts[] = $post;
                }
            }
        } catch (\RestClientException $exception) {
            $this->logger->warning('Instagram feed can\'t be loaded. - ' . $exception->getMessage());
        }

        return $posts;
    }

    private function createPostFromMediaItem(\stdClass $mediaItem): ?Post
    {
        if (!isset($mediaItem->media_url)) {
            return null;
        }

        $tempFile = GeneralUtility::tempnam('ms_instafeed_' . $mediaItem->id . '_');
        GeneralUtility::writeFile($tempFile, file_get_contents($mediaItem->media_url));

        $storage = $this->storageRepository->getDefaultStorage();

        if (!$storage->hasFolder('ms_instafeed')) {
            $folder = $storage->createFolder('ms_instafeed');
        } else {
            $folder = $storage->getFolder('ms_instafeed');
        }

        $imageFile = $storage->addFile(
            localFilePath: $tempFile,
            targetFolder: $folder,
            targetFileName: 'ms_instafeed_' . $mediaItem->id . '.jpg',
            conflictMode: DuplicationBehavior::REPLACE
        );

        return new Post(
            id: $mediaItem->id,
            username: $mediaItem->username,
            imageUid: $imageFile->uid,
            link: $mediaItem->permalink,
            createdTime: new \DateTimeImmutable($mediaItem->timestamp),
            caption: $mediaItem->caption,
        );
    }

}
