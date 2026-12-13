<?php

declare(strict_types=1);

namespace MarekSkopal\MsInstafeed\Controller;

use MarekSkopal\MsInstafeed\Domain\Model\Post;
use MarekSkopal\MsInstafeed\Domain\Repository\InstafeedRepository;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

class InstafeedController extends ActionController
{
    private const string CACHE_IDENTIFIER = 'msinstafeed_posts';
    private const string CACHE_ENTRY_IDENTIFIER = 'ms_instafeed_posts';
    private const int CACHE_LIFITEME = 86400;

    public function __construct(private readonly InstafeedRepository $instafeedRepository)
    {
    }

    public function listAction(): ResponseInterface
    {
        /** @var array{limit?: int|numeric-string} $settings */
        $settings = $this->settings['list'];

        $limit = null;
        if (is_numeric($settings['limit'] ?? null)) {
            $limit = (int) $settings['limit'];
        }

        $cacheIdentifier = self::CACHE_ENTRY_IDENTIFIER . (string) $limit;

        $cacheManager = GeneralUtility::makeInstance(CacheManager::class)->getCache(self::CACHE_IDENTIFIER);

        /** @var list<Post>|false $posts */
        $posts = $cacheManager->get($cacheIdentifier);
        if ($posts === false) {
            //@phpstan-ignore-next-line shipmonk.variableTypeOverwritten
            $posts = $this->instafeedRepository->findPosts($limit);

            $cacheManager->set($cacheIdentifier, $posts, [], self::CACHE_LIFITEME);
        }

        $this->view->assign('posts', $posts);

        return $this->htmlResponse();
    }
}
