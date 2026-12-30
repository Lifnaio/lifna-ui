# Releasing Lifna UI

A release is a version tag that Lifna Cloud and Lifna Pilot can move to. It changes neither of them by itself: each app moves to it in its own pull request and then has its own release. Only the release manager, GitHub user `c-archer`, can publish one here.

## Make a release

1. If `package.json` still has the last version number, update it on `main` first.
2. Open [Draft a new release](https://github.com/lifnaio/lifna-ui/releases/new), signed in as `c-archer`. Any other account is refused, including your own second one.
3. Type a new tag, such as `v0.5.0`, with `main` as the target.
4. Press **Generate release notes**, say at the top what apps must change to move to it, and press **Publish release**.

The **Release** workflow checks that the tag is on `main` and that CI passed there for that commit. If not, it marks the release as a pre-release, so don't use it in an app. Once CI has passed, re-run the workflow and it becomes the latest release.

There is no approval step, unlike in Lifna Cloud, Pilot and the Pod agent, because nothing picks a release up by itself.

## Settings this relies on

1. **Settings › Rules › Rulesets › New ruleset › Import a ruleset**, once for each file in `.github/rulesets/`:
   - `main.json`: changes to `main` need a pull request and passing checks, with no exceptions, and nobody can force-push or delete it.
   - `release-tags.json`: only `c-archer` can create, move or delete `v*` tags.

   GitHub does not read these files by itself. After changing one, import it again and delete the old ruleset.

Leave release immutability **off** here, so the workflow can mark a release that failed its checks.
