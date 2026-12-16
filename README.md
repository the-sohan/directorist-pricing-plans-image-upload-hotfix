# Directorist hotfixes

## FAQ drag-and-drop

Install the [FAQ drag-and-drop hotfix ZIP](https://github.com/the-sohan/directorist-pricing-plans-image-upload-hotfix/releases/tag/faq-v1.0.0) if reordering FAQs in the Add Listing form causes a `tinymce is not defined` error. It is a separate plugin and can run alongside the image upload hotfix.

1. Go to **Plugins → Add New Plugin → Upload Plugin** in WordPress. Upload and activate the FAQ hotfix ZIP.
2. With Directorist and Directorist FAQs enabled, add or edit a listing, reorder its FAQ entries, then save and reopen it to confirm the order.
3. After updating to a version of Directorist FAQs that includes the permanent fix, deactivate this hotfix and repeat the test.

## Pricing Plans image upload

This temporary WordPress plugin addresses the `Invalid field` error returned by Directorist when a listing image uses the Pricing Plans image field type.

1. Download the plugin ZIP from the [Pricing Plans image upload release](https://github.com/the-sohan/directorist-pricing-plans-image-upload-hotfix/releases/tag/v1.0.0).
2. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**. Upload the ZIP, install it, and activate it.
3. With Directorist and Pricing Plans still active, submit a listing with an image and confirm that the image appears on the saved listing.

The hotfix only changes image field resolution inside Directorist's temporary upload callback. The normal upload permissions, file validation, and final listing save still run. Once your installed Directorist release includes the permanent fix, deactivate this plugin and repeat the image submission test.

License: GPL-3.0-or-later.
