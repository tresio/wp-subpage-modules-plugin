# S3E Subpage Modules

Reusable WPBakery modules for the Salient theme, used as the subpage template on Studio 3 Marketing client sites: hero, quick links, intro, two-column layouts, tabs, FAQ, pricing, boxed content, quotes, treatment overview, before/after slider and CTA, plus one saved template and a Brand Settings screen.

All rights reserved. The code is public so WordPress sites can fetch updates from it. It is not licensed for reuse or redistribution.

The plugin lives in the `s3-subpage-modules` folder.

## Installing

Download `s3e-subpage-modules.zip` from the [latest release](../../releases/latest) and upload it in WordPress under Plugins > Add New > Upload Plugin. After that first install, new versions show up as normal "update available" notices on the Plugins screen.

## Releasing a new version

1. Put the new files in the `s3-subpage-modules` folder: Add file > Upload files, drag the unzipped `s3-subpage-modules` folder in, and commit to `main`. The version must be the same in all three places: the `Version:` line and `S3SP_VERSION` in `s3-subpage-modules.php`, and `Stable tag:` in `readme.txt`.
2. Go to Releases > Draft a new release. Under "Choose a tag" type the version with a leading v (for example `v0.1.31`) and pick "Create new tag on publish". Target the `main` branch.
3. Title it with the version number and describe what changed in the notes. The notes appear in WordPress under "View details".
4. Publish the release. The "Build release zip" action then checks the tag against the plugin version, builds the zip with the correct folder name, and attaches `s3e-subpage-modules.zip` to the release. Watch it under the Actions tab. It takes about a minute.
5. Sites see the update within about 6 to 12 hours, or right away from Dashboard > Updates > Check again.

If the action fails because the tag and version don't match, delete the release and its tag, fix the version, and publish again. A release without the zip attached is never offered to sites.
