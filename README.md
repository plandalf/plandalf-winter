# Plandalf for Winter CMS

Add a Buy button, an inline Checkout or a Deadline timer. Sellers need a Plandalf account. Checkouts are **Free for your first $2k in sales**. The plugin uses the [MIT licence](LICENSE).

## Install

Use Winter CMS 1.2.15 on PHP 8.2 to 8.5. October CMS is untested. The package metadata targets Winter.

1. Download `plandalf-winter-1.0.0.zip` from the [latest release](https://github.com/plandalf/plandalf-winter/releases/latest).
2. From the Winter project root, run the following commands. The ZIP contains the plugin files at its root.

```sh
unzip -o plandalf-winter-1.0.0.zip -d plugins/plandalf/checkout
php artisan winter:up
php artisan plugin:list
```

Check that Plandalf.Checkout is enabled. Grant **Manage Plandalf settings** to the people who configure the shop.

## Settings and testing

Open **Settings → Plandalf**. Enter your shop’s host without a scheme, port or path. The default is `admin.plandalf.dev`. Only subdomains of `plandalf.dev` are accepted. Deadline timers require your shop’s own host. Choose Live (default) or Test and save.

**Add the site’s address in Plandalf under Settings → Advanced → Test domains and connect a Stripe test account. Without both, the Checkout is LIVE even when you choose Test.** Check for the yellow Test mode strip before using a test card. See [Test mode](https://plandalf.com/docs/get-started/test-mode).

## Add an element

In the Theme Editor, open a page, choose a component, click it to open its properties and paste your Checkout link or slug. Place the component tag in the visible page body. Use the optional declarations below to keep the page usable after removal. Replace the example slugs.

```twig
[@plandalfBuy]
slug = "course"
label = "Join the course"

[@plandalfCheckout]
slug = "course"

[@plandalfTimer]
slug = "summer"
==
{% component 'plandalfBuy' %}
{% component 'plandalfCheckout' %}
{% component 'plandalfTimer' %}
```

- **Buy button** opens a Checkout as a centred box, a panel from the side, a sheet from the bottom or full screen. Set button text, CSS classes (default `btn btn-primary`), Checkout size and an optional Deadline timer slug.
- **Checkout** displays the Checkout inside the page. Both Checkout components can override the site mode.
- **Deadline timer** shows in the page, as a floating bar or as a strip at the top of the page. Use the timer’s own slug.

With Winter Pages installed, insert the same elements from the snippets picker in a static page. If a slug or host is invalid, open the page while signed into the backend to read the warning. Exclude signed-in previews from shared caches.

## Browser requests and going live

The visitor’s browser loads one async script from `https://<host>/js/plandalf-sdk.js` on pages with an element. The SDK contacts Plandalf and can prefetch Checkout details before a click. The plugin makes no server requests to Plandalf and needs no API key. See the [content security policy list](https://plandalf.com/docs/help/troubleshooting#csp).

For launch, verify the production domain is outside Test domains, choose Live, check component overrides and clear page caches. Open the public page signed out and confirm the item, price and mode before sharing the link.

## Remove

Remove Plandalf snippets from static pages. Remove ordinary component declarations or prefix the component name with @ as above. Run `php artisan plugin:remove Plandalf.Checkout` and confirm. Rollback deletes saved settings. If Winter reports a template dependency, update that template and retry. Clear page caches. Avoid deleting the directory by hand.

## Checks

Run `composer test` for markup tests. The command also checks permissions, properties and validation when this checkout has the local Winter sandbox with Winter Pages and the plugin installed.
