<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductQtySteps\Block\Cart;

use FeWeDev\Base\Json;
use Infrangible\CatalogProductQtySteps\Helper\Data;
use Magento\Checkout\Block\Cart\AbstractCart;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\View\Element\Template\Context;
use Magento\Quote\Model\Quote\Item;

/**
 * Provides the quantity steps of the items on the cart page.
 */
class QtySteps extends AbstractCart
{
    /**
     * @param Context $context
     * @param CustomerSession $customerSession
     * @param CheckoutSession $checkoutSession
     * @param Data $helper
     * @param Json $json
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        CustomerSession $customerSession,
        CheckoutSession $checkoutSession,
        protected Data $helper,
        protected Json $json,
        array $data = []
    ) {
        parent::__construct($context, $customerSession, $checkoutSession, $data);
    }

    /**
     * Checks if the product of the item has quantity steps.
     *
     * @param Item $item
     *
     * @return bool
     */
    public function hasItemQtySteps(Item $item): bool
    {
        return $this->helper->hasQtySteps($item->getProduct());
    }

    /**
     * Returns the quantity steps of the item as JSON.
     *
     * @param Item $item
     *
     * @return string
     */
    public function getItemQtySteps(Item $item): string
    {
        return $this->json->encode($this->helper->getQtySteps($item->getProduct())) ?? '[]';
    }
}
