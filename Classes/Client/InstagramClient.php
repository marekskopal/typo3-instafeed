<?php

declare(strict_types=1);

namespace MarekSkopal\MsInstafeed\Client;

use MarekSkopal\MsInstafeed\Dto\MediaItemsResponse;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use const JSON_THROW_ON_ERROR;

/** @phpstan-import-type MediaItemsResponseArray from MediaItemsResponse */
class InstagramClient
{
    private const string BASE_URL = 'https://graph.instagram.com/';

    private readonly string $accessToken;

    public function __construct(private readonly RequestFactory $requestFactory, private readonly LoggerInterface $logger,)
    {
        //@phpstan-ignore-next-line classConstant.internalInterface
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManagerInterface::class);
        /**
         * @var array{accessToken: string} $settings
         * @phpstan-ignore-next-line classConstant.internalInterface
         */
        $settings = $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_SETTINGS, 'MsInstafeed');

        $this->accessToken = $settings['accessToken'];
    }

    public function getMediaItems(?int $limit = null): MediaItemsResponse
    {
        $parameters = [
            'access_token' => $this->accessToken,
            'fields' => 'id,caption,comments_count,like_count,media_type,media_url,permalink,username,timestamp',
        ];

        if ($limit !== null && $limit > 0) {
            $parameters['limit'] = $limit;
        }

        $url = self::BASE_URL . 'me/media?' . http_build_query($parameters);

        try {
            $response = $this->requestFactory->request($url, 'GET', [
                'headers' => ['User-Agent' => 'ms_instafeed'],
            ]);

            /** @var MediaItemsResponseArray $data */
            $data = json_decode($response->getBody()->getContents(), true, flags: JSON_THROW_ON_ERROR);

            return MediaItemsResponse::fromArray($data);
        } catch (\JsonException $exception) {
            $this->logger->warning('Instagram feed response could not be decoded. - ' . $exception->getMessage());
        } catch (\Throwable $exception) {
            $this->logger->warning('Instagram feed can\'t be loaded. - ' . $exception->getMessage());
        }

        return new MediaItemsResponse(data: []);
    }
}
