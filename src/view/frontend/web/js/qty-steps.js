/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'Infrangible_CatalogProductQtySteps/js/qty-select',
    'domReady',
    'jquery-ui-modules/widget'
], function ($, createQtySelect, domReady) {
    'use strict';

    $.widget('mage.productQtySteps', {
        options: {
            productId: 0,
            itemId: 0,
            steps: [],
            formIdentifier: '#product_addtocart_form',
            qtyIdentifier: '.box-tocart .field.qty #qty'
        },

        /**
         * Shows the drop-down on the product page or for an item on the cart page.
         *
         * @private
         */
        _create: function () {
            domReady(this._replaceField.bind(this));
        },

        /**
         * Replaces the quantity field with the drop-down.
         *
         * @private
         */
        _replaceField: function () {
            const itemId = this.options.itemId,
                productId = this.options.productId,
                form = $(this.options.formIdentifier),
                qty = itemId > 0 ? $('#cart-' + itemId + '-qty') : $(this.options.qtyIdentifier, form),
                suffix = itemId > 0 ? '-' + itemId : '';

            let select;

            if (qty.length === 0) {
                return;
            }

            select = createQtySelect(
                qty,
                this.options.steps,
                'qty_steps' + suffix.replace('-', '_'),
                'qty-steps' + suffix
            );

            $('body').trigger('qty-steps-initialized', [select, qty]);
            form.trigger('form-qty-steps-initialized', [select, qty]);

            if (productId > 0) {
                // the price box shows the tier price of the quantity when the field reports it
                qty.trigger('input');

                $('[data-role="priceBox"]').on('price-box-initialized', function () {
                    if ($(this).data('product-id') === productId) {
                        // the price box loads its prices right after this event
                        setTimeout(function () {
                            qty.trigger('input');
                        });
                    }
                });
            }
        }
    });

    return $.mage.productQtySteps;
});
