<?php
require './vendor/autoload.php';

use GreenApi\RestApi\GreenApiClient;

define( "ID_INSTANCE", "1101712345" );
define( "API_TOKEN_INSTANCE", "d75b3a66374942c5b3c019c698abc2067e151558acbd412345" );

$greenApi = new GreenApiClient( ID_INSTANCE, API_TOKEN_INSTANCE );

$dial = $greenApi->calls->callsDial('11001234567@c.us');

if ($dial->code !== 200) {
    print_r($dial->error);
    exit(1);
}

$callId = $dial->data->callId;

for ($i = 0; $i < 30; $i++) {
    sleep(1);
    $state = $greenApi->calls->callsState();
    print_r($state->data);

    if ($state->data->state !== 'out-call') {
        break;
    }
}

$greenApi->calls->callsHangUp();

sleep(15);

$recording = $greenApi->calls->getCallRecording($callId);
print_r($recording->data);

$incoming = $greenApi->journals->lastIncomingCalls(60);
print_r($incoming->data);
