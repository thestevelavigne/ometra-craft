# Ometra Analytics for Craft CMS

Adds [Ometra](https://ometra.io) to your Craft site: web analytics without cookies, made and hosted in Canada. Paste your snippet once and the script goes on every public page. There are no templates to edit.

- Paste the whole snippet, just your site token, or an environment variable.
- Skips people who can open the control panel, so your team stays out of your numbers. You can also skip everyone who is logged in.
- Leave out pages you don't want counted, with wildcards.
- Never loads in the control panel or in previews.

## Requirements

Craft CMS 5 and an Ometra account. The Basic plan is free for one site.

## Installation

From the Plugin Store, search for "Ometra" and press **Install**. With Composer:

```bash
composer require ometrahq/craft-ometra
php craft plugin/install ometra
```

## Setup

1. In Ometra, go to **Settings**, then **Install**, and copy your snippet.
2. In Craft, go to **Settings**, then **Ometra Analytics**, paste it and save.
3. Visit your site in a private window. Ometra shows "Receiving data" once the first visit arrives.

To use a different token on each environment, create `config/ometra.php`:

```php
<?php

return [
    'token' => '$OMETRA_TOKEN',
];
```

Your templates need a normal `<head>`, because that's where Craft puts the script. If you use full-page caching such as Blitz, clear the cache after changing a setting.

## What gets sent

Nothing loads until you save a token. After that, public pages load a script from ometra.io, which reports the page viewed, the referring site, and the type of device and browser. As with any web request, the visitor's IP address reaches the service. Ometra states that it doesn't store IP addresses or set cookies. See the [Privacy Policy](https://ometra.io/privacy).

## I can't see my own visits

You're probably logged in to Craft, and the plugin skips you. Try a private window. Ometra also respects Do Not Track and Global Privacy Control.

Questions? support@ometra.io
