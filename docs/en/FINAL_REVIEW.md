# Final review

## Fixed
- src/ImageGalleryPageController.php: `PrettyPhoto` import was the old global class; now `Sunnysideup\PrettyPhoto\PrettyPhoto`.
- src/ImageGalleryHolder.php, src/ImageGalleryPage.php: `$icon` pointed at a non-existent legacy path; now uses the `vendor/module: client/...` resource path of the existing gifs.

## ⚠️ Upgrade work still to do

- src/ImageGalleryPageController.php: `updateimagegalleryentries()` calls `$this->onBeforeWrite()`, which does not exist on the controller (pre-existing bug).
- composer.json: `sunnysideup/prettyphoto` is `dev-main`; pin to an SS6-compatible release.
