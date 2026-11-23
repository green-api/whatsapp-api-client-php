# Calls — PHP SDK (`$greenApi->calls`)

Source: `src/tools/Calls.php`
Docs: https://green-api.com/en/docs/calls/

The methods control calls only. The call audio needs WebRTC, which this SDK does not include, so a call answered from
PHP is silent. 1:1 calls only, one call at a time, on plans that include calls. Methods that need a call return
`code` 409 with `error->message` when there is none.

---

## `callsDial`

**Docs:** https://green-api.com/en/docs/api/calls/callsDial/

```php
public function callsDial(string $chatId): stdClass
```

`data->callId` is the `idMessage` of the call webhooks and the input of `getCallRecording`. Outgoing calls work only to
chats that wrote or called the instance in the last 72 hours. A malformed chatId returns 400.

---

## `callsAccept`, `callsReject`, `callsHangUp`

**Docs:** https://green-api.com/en/docs/api/calls/callsAccept/, https://green-api.com/en/docs/api/calls/callsReject/,
https://green-api.com/en/docs/api/calls/callsHangUp/

```php
public function callsAccept(): stdClass
public function callsReject(): stdClass
public function callsHangUp(): stdClass
```

Accept and reject work on a ringing incoming call, hang up on any current call.

---

## `callsState`

**Docs:** https://green-api.com/en/docs/api/calls/callsState/

```php
public function callsState(): stdClass
```

`data->state` is `idle`, `inc-call`, `out-call` or `on-call`.

---

## `callsGetIceServers`

**Docs:** https://green-api.com/en/docs/api/calls/callsGetIceServers/

```php
public function callsGetIceServers(): stdClass
```

ICE servers for a WebRTC client that handles the call audio.

---

## `getCallRecording`

```php
public function getCallRecording(string $idMessage): stdClass
```

`data->status` is `notFound` for an unknown call and for a call without audio, such as one answered only through these
methods. The download link of a ready recording works for 1 hour.
