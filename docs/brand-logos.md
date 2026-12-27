# Brand logos

`<x-lifna::brand-logo>` draws the mark of a service an app connects to. The registry is `src/BrandLogos.php` and the marks are SVG files in `resources/brand-logos/`. They are written into the page when it renders, so an app makes no request for a logo and needs no copies of its own.

```blade
<x-lifna::brand-logo brand="github" size="sm" />              {{-- beside the name: decorative --}}
<x-lifna::brand-logo brand="github" size="sm" label="GitHub" /> {{-- on its own: named --}}
<x-lifna::brand-logo :brand="$server->provider" :label="true" /> {{-- named from the registry --}}
<x-lifna::button><x-lifna::brand-logo brand="github" size="sm" mono />Connect GitHub</x-lifna::button>
<x-lifna::provider-button provider="github" />
<x-lifna::choice-card name="provider" value="hetzner" label="Hetzner" brand="hetzner" />
```

| Prop | What it does |
| --- | --- |
| `brand` | A key from the table below, or a name an app already stores: "Bunny.net", "Google Cloud" and "GCP" all work. |
| `size` | `xs` 14px, `sm` 16px, `md` 20px (default), `lg` 24px, `xl` 32px. |
| `label` | The accessible name, or `true` for the brand's own. Without it the logo is hidden from screen readers, which is right when the name is written beside it. |
| `mono` | Uses the surrounding text colour, for a primary button. Marks with their own colours (Jira, Bitbucket, Google, Hetzner, Bunny.net) keep them. |

## Where to use them

| Place | How |
| --- | --- |
| Integration cards | `lg`, beside the name. The card stays neutral. |
| Sign-in and connect buttons | `provider-button`, or `sm` in a secondary button. |
| Provider selectors | `choice-card` with `brand`. |
| Compact table rows | `sm` or `xs` before the name, or `sm` with a `label` when it is alone in the cell. |

Don't use them in navigation or as interface icons: those stay monochrome Lucide. Don't recolour, stretch or crop them, set them larger than the product's own logo, or word things so that the owner seems to endorse Lifna.

## What each owner allows

Terms were read on 21 December 2026, and Figma's on 23 December and the Linux Foundation's (for Valkey) on 27 December. It lets anyone name a project truthfully, but asks for written permission before a project logo is used to promote a product. This is a reading of public pages, not legal advice.

- **Permitted:** the owner's published terms allow the mark for naming a real integration.
- **No published terms:** no public page setting them out was found, so the mark is used only to name the service.
- **Permission needed:** the owner's terms ask for permission or a licence first. No mark is bundled, and a two-letter monogram shows instead.
- **Owner's decision:** the terms refuse or restrict the mark, and Lifna's owner chose to show it anyway, only to name a real integration.

### GitLab

Chris Archer asked for GitLab's logo in place of the monogram on 22 December 2026. GitLab's trademark guidelines, read again that day, let anyone use the **name** to say truthfully that a product works with GitLab. They say requests to use the **logo** in product interfaces, integrations and sign-in buttons will generally be refused, and they give intellectualproperty@gitlab.com for questions. The package licence covers copying the file, not the trademark.

So this is a risk Lifna has accepted, not a permission it holds. The mark is unaltered, in full colour, as GitLab's design guide asks. To go back to the monogram, set `usage` to `PERMISSION_NEEDED`, add `'monogram' => 'GL'` and delete `resources/brand-logos/gitlab.svg`.

### DigitalOcean, AWS and Google Cloud

Chris Archer asked for real logos from [theSVG](https://thesvg.org) on 23 December 2026, in place of the monograms. theSVG's licences cover copying the files. [It grants no trademark rights](https://thesvg.org/legal), so each owner's terms still apply, and no permission is recorded:

- **DigitalOcean** asks for written permission before its logo is used: legal@digitalocean.com.
- **AWS** licenses its "Powered by AWS" logo to customers and its badges to partners. Any other use needs written permission: trademarks@amazon.com. It also forbids altering the logo.
- **Google** asks for approval through its [Partner Marketing Hub](https://partnermarketinghub.withgoogle.com/brands/google/branding-guidelines/how-to-show-googles-brand/), and says not to use its logo in marketing or in a way that implies endorsement.

The shapes are unaltered. AWS has dark letters on light and white letters on dark, with its orange smile in both. To go back to a monogram, set `usage` to `PERMISSION_NEEDED`, remove `color`, `dark` and `scale`, add `monogram` (`DO`, `AW` or `GC`) and delete the SVG file.

| Key | Brand | Usage | Source of the mark | Terms |
| --- | --- | --- | --- | --- |
| `github` | GitHub | Permitted | Simple Icons 16.41 (CC0) | [Terms](https://brand.github.com/foundations/logo) |
| `gitlab` | GitLab | Owner's decision | GitLab's own `@gitlab/svgs` 3.177 (MIT) | [Terms](https://handbook.gitlab.com/handbook/marketing/brand-and-product-marketing/brand/brand-activation/trademark-guidelines/) |
| `bitbucket` | Bitbucket | Permitted | `@atlaskit/logo` 23.4 (Apache-2.0) | [Terms](https://www.atlassian.com/legal/trademark) |
| `jira` | Jira | Permitted | `@atlaskit/logo` 23.4 (Apache-2.0) | [Terms](https://www.atlassian.com/legal/trademark) |
| `atlassian` | Atlassian | Permitted | `@atlaskit/logo` 23.4 (Apache-2.0) | [Terms](https://www.atlassian.com/legal/trademark) |
| `linear` | Linear | Permitted | Simple Icons 16.41 (CC0) | [Terms](https://linear.app/brand) |
| `figma` | Figma | Permitted | [theSVG](https://thesvg.org) 4.1.8 (MIT) | [Terms](https://www.figma.com/using-the-figma-brand/) |
| `anthropic` | Anthropic | No published terms | Simple Icons 16.41 (CC0) |  |
| `claude` | Claude | No published terms | Simple Icons 16.41 (CC0) |  |
| `openai` | OpenAI | Permitted | `@lobehub/icons-static-svg` 1.107 (MIT) | [Terms](https://openai.com/brand/) |
| `google-gemini` | Google Gemini | Permission needed | None bundled | [Terms](https://partnermarketinghub.withgoogle.com/brands/google/branding-guidelines/how-to-show-googles-brand/) |
| `google` | Google | Permitted, on sign-in buttons only | gilbarbara/logos (CC0) | [Terms](https://developers.google.com/identity/branding-guidelines) |
| `hetzner` | Hetzner | No published terms | Simple Icons 16.41 (CC0) |  |
| `digitalocean` | DigitalOcean | Owner's decision | [theSVG](https://thesvg.org) 4.1.8 (CC0) | [Terms](https://www.digitalocean.com/legal/trademark-usage-guidelines) |
| `aws` | AWS | Owner's decision | [theSVG](https://thesvg.org) 4.1.8 (MIT) | [Terms](https://aws.amazon.com/trademark-guidelines) |
| `google-cloud` | Google Cloud | Owner's decision | [theSVG](https://thesvg.org) 4.1.8 (MIT) | [Terms](https://partnermarketinghub.withgoogle.com/brands/google/branding-guidelines/how-to-show-googles-brand/) |
| `azure` | Azure | Permission needed | None bundled | [Terms](https://microsoft.com/legal/intellectualproperty/trademarks) |
| `vultr` | Vultr | Permitted | Simple Icons 16.41 (CC0) | [Terms](https://www.vultr.com/company/brand-assets) |
| `linode` | Linode | Permission needed | None bundled | [Terms](https://akamai.com/site/es/documents/akamai/akamai-brand-guide-for-third-party-use.pdf) |
| `cloudflare` | Cloudflare | Permission needed | None bundled | [Terms](https://www.cloudflare.com/trademark/) |
| `bunny` | Bunny.net | No published terms | gilbarbara/logos (CC0) |  |
| `resend` | Resend | Permitted | Simple Icons 16.41 (CC0) | [Terms](https://resend.com/brand) |
| `logzio` | Logz.io | No published terms | Logz.io's own documentation repository |  |
| `newrelic` | New Relic | Permitted | Simple Icons 16.41 (CC0) | [Terms](https://newrelic.com/about/media-assets) |
| `redis` | Redis | No published terms | Simple Icons 16.41 (CC0) |  |
| `valkey` | Valkey | Permission needed | None bundled | [Terms](https://www.linuxfoundation.org/legal/trademark-usage) |
| `meilisearch` | Meilisearch | No published terms | Simple Icons 16.41 (CC0) |  |
| `rabbitmq` | RabbitMQ | Permission needed | None bundled | [Terms](https://www.rabbitmq.com/trademark-guidelines.html) |
| `stripe` | Stripe | Permitted | Simple Icons 16.41 (CC0) | [Terms](https://stripe.com/legal/marks) |
| `drupal` | Drupal | Permitted | Simple Icons 16.41 (CC0) | [Terms](https://www.drupal.org/about/trademark) |
| `laravel` | Laravel | Permission needed | None bundled | [Terms](https://laravel.com/legal/trademark) |
| `lifna` | Lifna | Our own | `<x-lifna-brand::…>` |  |
| `lifna-cloud` | Lifna Cloud | Our own | `<x-lifna-brand::…>` |  |
| `lifna-pilot` | Lifna Pilot | Our own | `<x-lifna-brand::…>` |  |

A brand that isn't in the registry gets a neutral plug. Nothing ever shows a made-up logo.

All names and logos belong to their owners. Drupal is a registered trademark of Dries Buytaert. The MIT licence of this package doesn't cover them.

## Add a brand, or its mark once permission is given

1. Read the owner's terms and take the mark from its own press kit or package.
   [theSVG](https://thesvg.org) (npm `@thesvg/icons`) is a good second choice, but compare it with the owner's current logo first: in 4.1.8 its Jira, Bitbucket and Redis logos are older than the ones here. Copy the one file; don't add the package.
2. Save it as `resources/brand-logos/<key>.svg` with `viewBox="0 0 24 24"`, centred, with no width, height, script or outside reference. Use `currentColor` for a one-colour mark. Keep the official colours in a multi-colour one.
3. Add the entry in `src/BrandLogos.php`: `usage`, `terms`, `color` (one-colour marks with a brand colour), `dark` (only if the colour fades into a dark surface, using the owner's own variant), and `scale` (about 0.9 for a mark that fills its square). For permission given later, change `usage` and drop `monogram`.
4. Add it to this table and to the showcase's Brand page. The tests fail if a brand is missing from either.
