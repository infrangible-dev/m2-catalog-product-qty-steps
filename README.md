# Infrangible Catalog Product Qty Steps

Replaces the quantity field with a drop-down of fixed quantities, for example 1, 5 and 10, on the product page, on the
cart page and in the mini cart.

## Configuration

Stores > Configuration > Infrangible Solutions > Catalog Product Quantity Steps > General. All settings can be different
for each website and store view:

- **Enable**: switches the drop-downs on.
- **Steps**: the quantities for all products, separated by commas.
- **Attribute**: a product attribute with the quantities, separated by commas. If one is selected, only its steps are
  used, and products without a value keep the normal quantity field.

The steps are whole numbers. Steps below the minimum or above the maximum quantity that is allowed for a product in the
cart are left out. The smallest step is preselected on the product page.

## Good to know

- A quantity in the cart that is not one of the steps, for example of an older cart, is added to the drop-down. It only
  changes if the customer selects another one.
- The steps are a help for customers, not a restriction: other quantities can still be added in other ways, for example
  with the API.
- The module is made for Luma and themes that are based on it. For the Hyvä theme:
  [Infrangible Catalog Product Qty Steps Hyvä](https://www.infrangible.dev/modules/catalog-product-qty-steps-hyva).
- For themes and other modules, the product and cart page trigger the event `qty-steps-initialized` on `body` with the
  drop-down and the quantity field. The product page also triggers `form-qty-steps-initialized` on the form.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-qty-steps
bin/magento module:enable Infrangible_CatalogProductQtySteps
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Qty Steps is licensed under the MIT License - see the LICENSE file for details.
