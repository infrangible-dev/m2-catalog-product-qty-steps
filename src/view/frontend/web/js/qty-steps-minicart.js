/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'Magento_Customer/js/customer-data',
    'Infrangible_CatalogProductQtySteps/js/qty-select',
    'jquery-ui-modules/widget'
], function ($, customerData, createQtySelect) {
    'use strict';

    $.widget('mage.productQtyStepsMinicart', {
        /**
         * Shows the drop-downs each time the content of the mini cart was updated.
         *
         * @private
         */
        _create: function () {
            this._on({
                contentUpdated: this._replaceFields
            });

            this._replaceFields();
        },

        /**
         * Replaces the quantity fields of the items that have steps.
         *
         * @private
         */
        _replaceFields: function () {
            const element = this.element,
                items = customerData.get('cart')().items || [];

            items.forEach(function (item) {
                const itemId = item['item_id'],
                    steps = item['qty_steps'] || [],
                    qty = element.find('#cart-item-' + itemId + '-qty');

                if (steps.length > 0 && qty.length > 0) {
                    createQtySelect(qty, steps, 'qty_item_steps_' + itemId, 'qty-item-steps-' + itemId);
                }
            });
        }
    });

    return $.mage.productQtyStepsMinicart;
});
