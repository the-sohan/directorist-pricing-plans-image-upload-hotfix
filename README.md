# Directorist Pricing Plans Image Upload Hotfix

This temporary WordPress plugin addresses the `Invalid field` error returned by Directorist when a listing image uses the Pricing Plans image field type.

## Install

1. Download the plugin ZIP from [Releases](https://github.com/the-sohan/directorist-pricing-plans-image-upload-hotfix/releases/latest).
2. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**. Upload the ZIP, install it, and activate it.
3. With Directorist and Pricing Plans still active, submit a listing with an image and confirm that the image appears on the saved listing.

The hotfix only changes image field resolution inside Directorist's temporary upload callback. The normal upload permissions, file validation, and final listing save still run. Once your installed Directorist release includes the permanent fix, deactivate this plugin and repeat the image submission test.

License: GPL-3.0-or-later.
