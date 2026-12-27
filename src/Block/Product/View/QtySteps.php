<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductQtySteps\Block\Product\View;

use FeWeDev\Base\Json;
use Infrangible\CatalogProductQtySteps\Helper\Data;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

/**
 * Provides the quantity steps of the product on its page.
 */
class QtySteps extends Template
{
    /**
     * @param Context $context
     * @param Registry $registryHelper
     * @param Data $helper
     * @param Json $json
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected Registry $registryHelper,
        protected Data $helper,
        protected Json $json,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the product of the page.
     *
     * @return Product|null
     */
    public function getProduct(): ?Product
    {
        $product = $this->registryHelper->registry('current_product');

        return $product instanceof Product ? $product : null;
    }

    /**
     * Checks if the product has quantity steps.
     *
     * @return bool
     */
    public function hasQtySteps(): bool
    {
        $product = $this->getProduct();

        return $product !== null && $this->helper->hasQtySteps($product);
    }

    /**
     * Returns the quantity steps of the product as JSON.
     *
     * @return string
     */
    public function getQtySteps(): string
    {
        $product = $this->getProduct();

        return $this->json->encode($product === null ? [] : $this->helper->getQtySteps($product)) ?? '[]';
    }
}
