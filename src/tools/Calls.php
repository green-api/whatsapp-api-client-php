<?php

namespace GreenApi\RestApi\tools;

use GreenApi\RestApi\GreenApiClient;
use stdClass;

class Calls
{
    /**
     * @param GreenApiClient $greenApi
     */
    private $greenApi;

    public function __construct(GreenApiClient $greenApi)
    {
        $this->greenApi = $greenApi;
    }

    /**
     * The method starts an outgoing voice call. Outgoing calls work only to chats that wrote or called
     * in the last 72 hours. The call ID in data->callId is the idMessage of the call webhooks.
     *
     * @param string $chatId
     *
     * @return stdClass
     *
     * @link https://green-api.com/en/docs/api/calls/callsDial/
     */
    public function callsDial(string $chatId): stdClass
    {
        $requestBody = [
            'chatId' => $chatId,
        ];

        return $this->greenApi->request(
            'POST', '{{host}}/waInstance{{idInstance}}/callsDial/{{apiTokenInstance}}', $requestBody
        );
    }

    /**
     * The method accepts the incoming call.
     *
     * @return stdClass
     *
     * @link https://green-api.com/en/docs/api/calls/callsAccept/
     */
    public function callsAccept(): stdClass
    {
        return $this->greenApi->request(
            'POST', '{{host}}/waInstance{{idInstance}}/callsAccept/{{apiTokenInstance}}'
        );
    }

    /**
     * The method rejects the incoming call.
     *
     * @return stdClass
     *
     * @link https://green-api.com/en/docs/api/calls/callsReject/
     */
    public function callsReject(): stdClass
    {
        return $this->greenApi->request(
            'POST', '{{host}}/waInstance{{idInstance}}/callsReject/{{apiTokenInstance}}'
        );
    }

    /**
     * The method ends the current call.
     *
     * @return stdClass
     *
     * @link https://green-api.com/en/docs/api/calls/callsHangUp/
     */
    public function callsHangUp(): stdClass
    {
        return $this->greenApi->request(
            'POST', '{{host}}/waInstance{{idInstance}}/callsHangUp/{{apiTokenInstance}}'
        );
    }

    /**
     * The method returns the current call state: idle, inc-call, out-call or on-call.
     *
     * @return stdClass
     *
     * @link https://green-api.com/en/docs/api/calls/callsState/
     */
    public function callsState(): stdClass
    {
        return $this->greenApi->request(
            'GET', '{{host}}/waInstance{{idInstance}}/callsState/{{apiTokenInstance}}'
        );
    }

    /**
     * The method returns the ICE servers for the call audio.
     *
     * @return stdClass
     *
     * @link https://green-api.com/en/docs/api/calls/callsGetIceServers/
     */
    public function callsGetIceServers(): stdClass
    {
        return $this->greenApi->request(
            'GET', '{{host}}/waInstance{{idInstance}}/callsGetIceServers/{{apiTokenInstance}}'
        );
    }

    /**
     * The method returns the recording of a call by its idMessage. The download link works for 1 hour.
     *
     * @param string $idMessage
     *
     * @return stdClass
     */
    public function getCallRecording(string $idMessage): stdClass
    {
        $requestBody = [
            'idMessage' => $idMessage,
        ];

        return $this->greenApi->request(
            'POST', '{{host}}/waInstance{{idInstance}}/getCallRecording/{{apiTokenInstance}}', $requestBody
        );
    }
}
