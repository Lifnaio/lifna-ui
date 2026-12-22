# Release notes: v0.3.2

v0.3.2 adds the DigitalOcean, AWS and Google Cloud marks to `<x-lifna::brand-logo>`. They showed a two-letter monogram before. Nothing is removed or renamed.

DigitalOcean's, AWS's and Google's published terms ask for permission before their logo is used. That permission isn't recorded yet. [Brand logos](brand-logos.md) says who to ask, and how to go back to a monogram.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.3.2"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.3.2"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild the CSS.
