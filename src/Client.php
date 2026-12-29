<?php

declare(strict_types=1);

namespace Smarfle\Booking;

use Concrete\Core\Application\Application;
use Concrete\Core\Cache\Level\ExpensiveCache;
use Concrete\Core\Http\Client\Client as HttpClient;
use GuzzleHttp\Exception\GuzzleException;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * Asks Smarfle about a booking link: does it exist, does it take bookings, and which services does it offer? Only
 * the settings page and the block forms ask, never a page a visitor opens.
 */
class Client
{
    private const KEEP_SECONDS = 600;

    private readonly HttpClient $http;

    private readonly ExpensiveCache $cache;

    public function __construct(Application $app)
    {
        $this->http = $app->make('http/client');
        $this->cache = $app->make('cache/expensive');
    }

    /**
     * The answer, up to ten minutes old.
     */
    public function bookingPage(BookingLink $link): BookingPage
    {
        $item = $this->cache->getItem("smarfle_booking/{$link->slug}");
        $answer = $item->isMiss() ? null : $item->get();

        return is_array($answer) ? $this->read($answer) : $this->check($link);
    }

    /**
     * The answer as of now.
     */
    public function check(BookingLink $link): BookingPage
    {
        try {
            $response = $this->http->request('GET', "https://www.smarfle.com/api/booking/{$link->slug}/services", [
                'headers' => ['Accept' => 'application/json'],
                'http_errors' => false,
                'connect_timeout' => 5,
                'timeout' => 8,
            ]);
        } catch (GuzzleException) {
            return new BookingPage(false);
        }

        if ($response->getStatusCode() === 404) {
            return new BookingPage(true);
        }
        $answer = json_decode((string) $response->getBody(), true);
        if ($response->getStatusCode() !== 200 || !is_array($answer) || !is_string($answer['business'] ?? null)) {
            return new BookingPage(false);
        }

        $item = $this->cache->getItem("smarfle_booking/{$link->slug}");
        $this->cache->save($item->set($answer)->expiresAfter(self::KEEP_SECONDS));

        return $this->read($answer);
    }

    /**
     * @param array<mixed> $answer
     */
    private function read(array $answer): BookingPage
    {
        $services = [];
        foreach (is_array($answer['services'] ?? null) ? $answer['services'] : [] as $service) {
            $id = $service['id'] ?? null;
            $name = $service['name'] ?? null;
            if (is_string($id) && is_string($name) && BookingLink::isServiceID($id)) {
                $services[$id] = $name;
            }
        }

        return new BookingPage(true, $answer['business'], ($answer['booking_enabled'] ?? false) === true, $services);
    }
}
