<?php /** @noinspection PhpDeprecationInspection only the deprecated stock registry knows the allowed quantities */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductQtySteps\Helper;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Attribute;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\Product;
use Magento\CatalogInventory\Api\StockRegistryInterface;
use Magento\Framework\Exception\LocalizedException;
use Psr\Log\LoggerInterface;

/**
 * Provides the quantity steps of the products.
 */
class Data
{
    /**
     * @param Stores $storeHelper
     * @param Attribute $attributeHelper
     * @param Variables $variables
     * @param StockRegistryInterface $stockRegistry
     * @param LoggerInterface $logger
     */
    public function __construct(
        protected Stores $storeHelper,
        protected Attribute $attributeHelper,
        protected Variables $variables,
        protected StockRegistryInterface $stockRegistry,
        protected LoggerInterface $logger
    ) {
    }

    /**
     * Checks if the product has quantity steps.
     *
     * @param Product $product
     *
     * @return bool
     */
    public function hasQtySteps(Product $product): bool
    {
        return count($this->getQtySteps($product)) > 0;
    }

    /**
     * Returns the quantity steps in ascending order; there are none if the product keeps the normal quantity field.
     *
     * @param Product $product
     *
     * @return int[]
     */
    public function getQtySteps(Product $product): array
    {
        if (! $this->storeHelper->getStoreConfigFlag('infrangible_catalogproductqtysteps/general/enable')) {
            return [];
        }

        $stockItem = $this->stockRegistry->getStockItem(
            $this->variables->intValue($product->getId()),
            $this->variables->intValue($product->getStore()->getWebsiteId())
        );

        $minQty = max(1, $stockItem->getMinSaleQty());
        $maxQty = $stockItem->getMaxSaleQty();

        $qtySteps = array_filter(
            array_map(fn (string $qtyStep): int => (int)$qtyStep, $this->getConfiguredSteps($product)),
            fn (int $qtyStep): bool => $qtyStep >= $minQty && ($maxQty <= 0 || $qtyStep <= $maxQty)
        );

        $qtySteps = array_unique($qtySteps);
        sort($qtySteps);

        return $qtySteps;
    }

    /**
     * Returns the steps of the attribute, if one is selected, or the ones of the configuration.
     *
     * @param Product $product
     *
     * @return string[]
     */
    private function getConfiguredSteps(Product $product): array
    {
        $attributeCode = $this->variables->stringValueOrDefault(
            $this->storeHelper->getStoreConfig('infrangible_catalogproductqtysteps/general/attribute')
        );

        if ($attributeCode === '') {
            $value = $this->storeHelper->getStoreConfig('infrangible_catalogproductqtysteps/general/steps');
        } else {
            try {
                $value = $this->attributeHelper->getProductAttributeValue(
                    $this->variables->intValue($product->getId()),
                    $attributeCode,
                    $this->storeHelper->getStoreId()
                );
            } catch (LocalizedException $exception) {
                $this->logger->error($exception);

                $value = null;
            }
        }

        return explode(',', $this->variables->stringValueOrDefault($value));
    }
}
