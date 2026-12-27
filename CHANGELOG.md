# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0 and `infrangible/m2-core` 5.0.
- `Infrangible\CatalogProductQtySteps\Helper\Data::getQtySteps()` returns an empty array instead of null if the module
  is disabled.
- The methods `getItemProduct()` and `getQuoteQtySteps()` of `Infrangible\CatalogProductQtySteps\Block\Cart\QtySteps`
  are removed. The mini cart gets the steps as `qty_steps` with the items of the customer data.

### Fixed

- A quantity in the cart that is not one of the steps was silently replaced by the first step when the cart was updated.
  It is added to the drop-down now.
- The drop-down was missing in the mini cart, because the steps were part of the page, which comes from the page cache.
- The default quantity of a product was determined for the product of the page instead of the requested one.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-core`, `psr/log` and the used Magento modules.

### Changed

- Steps above the maximum quantity that is allowed for a product in the cart are left out.
- Repeated steps and values that are no positive number are left out.
- An attribute that does not exist anymore is logged as an error.

### Added

- The drop-downs have a label for screen readers.
- Hints in the configuration.
- Translations into 24 languages and regions.
- Unit tests.
