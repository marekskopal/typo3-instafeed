<?php

declare(strict_types=1);

namespace MarekSkopal\MsInstafeed\Domain\Model;

use DateTimeImmutable;
use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Resource\ResourceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;

readonly class Post
{
    public function __construct(
        public string $id,
        public string $username,
        public int $imageUid,
        public string $link,
        public DateTimeImmutable $createdTime,
        public string $caption,
    ) {
    }

    public function getImage(): ?File
    {
        $resourceFactory = GeneralUtility::makeInstance(ResourceFactory::class);
        return $resourceFactory->getFileObject($this->imageUid);
    }
}
