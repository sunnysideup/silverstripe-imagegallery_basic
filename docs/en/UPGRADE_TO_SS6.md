# Upgrade to Silverstripe CMS 6

## Requirements

- ⚠️ BREAKING CHANGE: `silverstripe/recipe-cms` is now `^6.0`. Support for CMS 4 and 5 is dropped.
- ⚠️ BREAKING CHANGE: `sunnysideup/prettyphoto` moves from `5.x-dev` to `dev-main`.

**🚨 CRITICAL REVIEW REQUIRED: `sunnysideup/prettyphoto` is pinned to `dev-main`, an unstable branch. Replace it with a tagged SS6-compatible release before deploying. Projects with `minimum-stability: stable` will need an explicit `@dev` constraint until then.**

## Config

- ⚠️ BREAKING CHANGE: In `_config/legacy.yml`, the `classname_value_remapping` config now targets `SilverStripe\Dev\Command\DbBuild` instead of `SilverStripe\ORM\DatabaseAdmin`. If your project has its own remapping config on `DatabaseAdmin`, move it to `DbBuild`.

## API changes

- ⚠️ BREAKING CHANGE: `PrettyPhoto` is now namespaced. Replace `use PrettyPhoto;` with `use Sunnysideup\PrettyPhoto\PrettyPhoto;`, and use `PrettyPhoto::class` instead of the string `"PrettyPhoto"` in `class_exists()` checks. Update any subclasses or templates that reference the global class.
- ⚠️ BREAKING CHANGE: Tree icons (`ImageGalleryHolder`, `ImageGalleryPage`) now use module resource paths, e.g. `sunnysideup/imagegallery_basic: client/images/treeicons/ImageGalleryPage-file.gif`. The old `imagegallery_basic/images/treeicons/...` paths and extension-less names no longer work. Update any `$icon` overrides in your own subclasses.

**🚨 CRITICAL REVIEW REQUIRED: Check that the icon files exist under `client/images/treeicons/` and appear in the CMS site tree.**

## CMS fields

- `ImageGalleryPage` now sets `scaffold_cms_fields_settings` with `ignoreRelations => ['ImageGalleryEntries']`. This stops the scaffolder from adding a duplicate grid for the relation. The module already adds its own `GridField`.
- `AutomaticallyIncludedFolderID` is no longer created manually with `TreeDropdownField::create()`. `getCMSFields()` now fetches the scaffolded field, retitles it "Quick Add from Folder", sets its description, and moves it to `Root.Gallery`.
- If you extend `ImageGalleryPage::getCMSFields()` or use `updateCMSFields`, check for the field on its new scaffold-derived basis.

**🚨 CRITICAL REVIEW REQUIRED: If the scaffolded field is not found, the "Quick Add from Folder" field is silently omitted from the CMS. Check that it appears under the Gallery tab.**

## Known issues (not fixed by this upgrade)

**🚨 CRITICAL REVIEW REQUIRED: `ImageGalleryPageController::updateimagegalleryentries()` calls `$this->onBeforeWrite()`, which does not exist on the controller. This bug predates the upgrade. Fix it, for example by calling the method on the page record, before relying on that action.**

## Other

- `.agents/` is added to `.gitignore`. No action needed.
