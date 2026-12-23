# Release notes: v0.4.2

v0.4.2 quietens the charts to match the approved Lifna Cloud designs and removes a stray scrollbar from tab bars. Nothing is removed or renamed.

## Upgrade

`composer.json`: `"lifnaio/lifna-ui": "0.4.2"`. `package.json`: `"@lifnaio/ui": "github:Lifnaio/lifna-ui#v0.4.2"`. Then `composer update lifnaio/lifna-ui`, `npm install` and rebuild. Every product's charts change appearance; their properties don't.

## Changed

- **`chart`** has rounded bars and no vertical gridlines or box around the plot, only a baseline and two faint levels. Bars in the `ink` tone are softened.
- When every point is zero, the plot is a baseline with no "0" at the top. Pass `empty`, such as `empty="No errors"`, to say so in the plot.

## Fixed

- **`tabs`** showed a small vertical scrollbar at its right-hand end in browsers that always show scrollbars.
- **`page-header`** let a row of three or more actions run past the edge of a phone screen; they now wrap.
