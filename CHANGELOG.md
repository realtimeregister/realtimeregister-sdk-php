# Changelog

The changes to `realtimeregister/realtimeregister` per release, newest first.

## 0.1.1 - 2026-12-22 (API 2.18.0)

### API changes

None: the api is at 2.18.0, as in the previous release.

### Changes in this client

- Composer refuses to install this package next to `realtimeregister/realtimeregister-php`:
  both define classes such as `RealtimeRegister\Api\DomainsApi`, and with both installed one of
  them silently replaced the other's.

## 0.1.0 - 2026-12-22 (API 2.18.0)

The first release, generated from API 2.18.0: the api's changes up to it are in the [API changelog](https://realtimeregister.com/docs/api/changelog/).

A 0.x beta: a new minor version marks a change to how the client is set up that may break your code, and every other release, a new API version included, is a patch release.
