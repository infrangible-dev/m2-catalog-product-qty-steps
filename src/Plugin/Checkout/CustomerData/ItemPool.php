<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductQtySteps\Plugin\Checkout\CustomerData;

use Infrangible\CatalogProductQtySteps\Helper\Data;
use Magento\Checkout\CustomerData\ItemPoolInterface;
use Magento\Quote\Model\Quote\Item;

/**
 * Adds the quantity steps to the items of the mini cart.
 *
 * The browser loads this data separately for each visitor, while the page itself comes from the cache for all of them.
 */
class ItemPool
{
    /**
     * @param Data $helper
     */
    public function __construct(protected Data $helper)
    {
    }

    /**
     * Adds the steps of the product to the data of the item.
     *
     * @param ItemPoolInterface $subject
     * @param array $result
     * @param Item $item
     * @phpstan-param array<string, mixed> $result
     *
     * @return array
     * @phpstan-return array<string, mixed>
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetItemData(ItemPoolInterface $subject, array $result, Item $item): array
    {
        $result['qty_steps'] = $this->helper->getQtySteps($item->getProduct());

        return $result;
    }
}
