<?php

namespace App\Http\Services\Vendor;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Api\V2010\Account\MessageInstance;
use Twilio\Rest\Client;
use Exception;

class TwilioService
{
    protected $client;
    protected $from;

    public function __construct()
    {
        $this->client = new Client(config('services.twilio.sid'), config('services.twilio.token'));
        $this->from = config('services.twilio.from');
    }


    /**
     * @param string $to
     * @param string $message
     * @return MessageInstance
     * @throws Exception
     */
    public function sendSms(string $to, string $message): MessageInstance
    {
        try {
            return $this->client->messages->create($to, [
                'from' => $this->from,
                'body' => $message,
            ]);
        } catch (\Exception $e) {
            Log::error('Twilio SMS failed: ' . $e->getMessage());
            throw new Exception('Unable to send SMS logs: ' . $e->getMessage());
        }
    }

    public function getSmsLogs(array $filters, $pageToken = null): array
    {
        try {
            $pageSize = 10;
            $messages = [];
            $allMessages = $this->client->messages->read($filters);

            // Simulate pagination by slicing the array
            $offset = $pageToken ? (int)$pageToken : 0;
            $messages = array_slice($allMessages, $offset, $pageSize);
            Log::info('Total messages available: ' . count($allMessages));
            Log::info('Fetched messages count in this page: ' . count($messages));

            // Calculate the next page token (offset for the next page)
            $nextPageToken = null;
            if ($offset + $pageSize < count($allMessages)) {
                $nextPageToken = (string)($offset + $pageSize);
                Log::info('Next page token (offset): ' . $nextPageToken);
            } else {
                Log::info('No next page available.');
            }

            return [
                'messages' => $messages,
                'nextPageToken' => $nextPageToken
            ];
        } catch (\Exception $e) {
            Log::error('Failed to retrieve Twilio logs: ' . $e->getMessage());
            throw new Exception('Unable to fetch SMS logs: ' . $e->getMessage());
        }
    }
}
