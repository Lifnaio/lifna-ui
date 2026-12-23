# Release notes: v0.4.1

v0.4.1 is a privacy fix for push notifications. **Every product that uses v0.4.0's notifications should move to it before turning them on.** Nothing is renamed, and the components' markup hasn't changed.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.4.1"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.4.1"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild. Browsers pick up the new service worker the next time the app is opened.

Check two things in the product:

- Every push carries `badge.stream`. One without it now shows no details.
- The state address answers `401` when nobody is signed in. A redirect to the sign-in page is understood too.

## Fixed

- **A push could show its details when the browser couldn't tell whose they were**: with no record of who was signed in, with storage that failed or was slow, or with no stream in the message. It now shows only "Open … to see what needs you" unless the record names the same person.
- **A page's late answer could bring back the person who was signed in before**, with their count. The answer is now dropped and the question asked again.
- **A session that ended in another tab left the record in place.** A `401` now clears the record, the icon and the notifications on screen, as a signed-out page does.
- **Notifications already on screen stayed after signing out.** They are now closed.
- **Storage that never answered could stop every later update.** It is given up on after a second.

[Push notifications and app icon badges](notifications.md) has the reasons.
