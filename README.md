# OmniaUI Livewire starter kit

A Laravel 13 + Livewire 4 starter kit built with [OmniaCSS](https://omniacss.eu) and [OmniaUI](https://omniaui.eu) instead of
Tailwind and Flux. Same features as Laravel's official Livewire kit, same Fortify backend and the same tests:

- Log in, register, forgot / reset password, email verification, password confirmation
- Two-factor authentication (QR code, setup key, recovery codes) and passkeys
- Settings: profile, password, two-factor, passkeys, appearance (light / dark / system), delete account
- An app shell with a collapsible sidebar (a sheet on phones), a top-bar layout, and three auth layouts (simple, card, split)
- A dashboard made of free OmniaUI components: KPI tiles, an SVG line chart, status rows and a table

```bash
laravel new my-app --using=birdycom/omniaui-livewire-starter-kit
cd my-app && composer run dev
```

## How the styling works

- `resources/css/app.css` has two directives: `@omniaui;` (the OmniaUI components) and `@omnia;` (the OmniaCSS utilities).
  The PostCSS plugin replaces them with only the CSS your views use. The whole kit ships about **58 kB of CSS (11 kB gzip)**, components included.
- `postcss.config.js` scans `resources/views` and the OmniaUI Blade components your views use (`<x-oc::button>` …).
- Colors, radius and fonts are theme tokens: override them in `resources/css/theme.css`. Every component follows
  light and dark mode through `light-dark()`; Settings > Appearance stores the choice as `data-theme` on `<html>`.
- `resources/css/layout.css` holds the few layout rules of the kit itself (auth column, settings grid …).

## Components

The views use the Blade components of [`birdycom/omniaui-laravel`](https://omniaui.eu/ui/frameworks-laravel) (`<x-oc::…>`)
and the Livewire variants of `birdycom/omniaui-livewire` (`<x-oc::wire.modal>`, toasts through `$this->ocToast()`).
Add more with `npx omniaui add <name> --framework blade`, or copy the HTML of any component from omniaui.eu.

OmniaUI Pro blocks (CMS dashboard, charts, kanban …) work in this kit too once you have a license: install
`birdycom/omniaui-pro-laravel` and they appear in the same `@omniaui;` build.

## Icons

The icons are the OmniaCSS webicons, drawn by the `iconify-icon` web component. These Iconify sets are installed:
Material Design Icons (`mdi:`), MDI Light (`mdi-light:`), Material Symbols (`material-symbols:`), SVG Spinners
(`svg-spinners:`), Flags (`flag:`) and VSCode Icons (`vscode-icons:`). Write `<x-icon name="mdi:cog-outline" />` (`resources/views/components/icon.blade.php`) anywhere in
`resources/`; `vite-icons.js` finds every `<set>:<name>` and bundles only those icons, so the app never calls the
Iconify API. Size an icon with classes (`h-1 w-1`), the default is 1.25rem. Find names on
https://omniaui.eu/ui/webicons.

## HTTPS

With `APP_ENV=production` the kit only runs over HTTPS: `ForceHttps` redirects plain HTTP (except the health check `/up`),
browsers remember it for a year (`Strict-Transport-Security`), and the session cookie is HTTPS-only. So your server needs a
certificate before the first visitor. Local development stays on HTTP. Behind a load balancer, also
[trust it as a proxy](https://laravel.com/docs/requests#configuring-trusted-proxies), so Laravel sees the visitor's real address.

## AI assistants

The kit is written so assistants can extend it without falling back to Tailwind:

```bash
claude mcp add omniacss -- npx -y @birdycom/omniacss-mcp
```

The MCP server checks every class and gives the reference markup of every component. Without MCP, point your assistant
at https://omniacss.eu/llms.txt and https://omniaui.eu/llms.txt.

## License

MIT. Based on the MIT-licensed [laravel/livewire-starter-kit](https://github.com/laravel/livewire-starter-kit).
