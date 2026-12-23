# Release notes: v0.4.2

v0.4.2 is a privacy fix for push notifications, and shows the real DigitalOcean, AWS and Google Cloud logos. **Every product that uses v0.4.0's notifications should move to it before turning them on.** Nothing is removed or renamed. There is no v0.4.1.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.4.2"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.4.2"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild. Browsers pick up the new service worker the next time the app is opened.

If the product sends push notifications, check two things:

- Every push carries `badge.stream`. One without it now shows no details.
- The state address answers `401` when nobody is signed in. A redirect to the sign-in page is understood too.

## Fixed: whose notification it is

- **A push could show its details when the browser couldn't tell whose they were**: with no record of who was signed in, with storage that failed or was slow, or with no stream in the message. It now shows only "Open … to see what needs you" unless the record names the same person.
- **A page's late answer could bring back the person who was signed in before**, with their count. The answer is now dropped and the question asked again.
- **A session that ended in another tab left the record in place.** A `401` now clears the record, the icon and the notifications on screen, as a signed-out page does.
- **Notifications already on screen stayed after signing out.** They are now closed.
- **Storage that never answered could stop every later update.** It is given up on after a second.

[Push notifications and app icon badges](notifications.md) has the reasons.

## Changed: cloud logos

`<x-lifna::brand-logo>` shows the DigitalOcean, AWS and Google Cloud logos in place of the letters DO, AW and GC.

Their owners' terms ask for permission before their logo is used, and none is recorded. Read "DigitalOcean, AWS and Google Cloud" in [Brand logos](brand-logos.md) before releasing.
