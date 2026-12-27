/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'mage/translate'
], function ($, $t) {
    'use strict';

    /**
     * Replaces a quantity field with a drop-down of the steps. The field stays in the page and gets the selected value.
     *
     * A quantity that is not one of the steps, for example of an older cart, is added to the drop-down, so it only
     * changes if the visitor selects another one.
     *
     * @param {jQuery} qty
     * @param {Number[]} steps
     * @param {String} name
     * @param {String} id
     *
     * @return {jQuery}
     */
    return function (qty, steps, name, id) {
        const current = parseFloat(qty.val()),
            values = current > 0 && steps.indexOf(current) === -1 ? steps.concat(current) : steps.slice(),
            select = $('<select>', {
                name: name,
                id: id,
                class: 'qty-steps',
                'aria-label': $t('Select the quantity')
            });

        values.sort(function (first, second) {
            return first - second;
        }).forEach(function (value) {
            select.append($('<option>', {
                value: value,
                text: value,
                selected: value === current
            }));
        });

        select.on('change', function () {
            if (qty.val() !== select.val()) {
                qty.val(select.val()).trigger('input').trigger('change');
            }
        });

        // the content of the page can be initialized several times
        qty.siblings('select.qty-steps').remove();
        qty.hide().after(select);

        if (!(current > 0)) {
            select.trigger('change');
        }

        return select;
    };
});
