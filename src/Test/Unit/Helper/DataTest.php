<?php /** @noinspection PhpDeprecationInspection only the deprecated stock registry knows the allowed quantities */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductQtySteps\Test\Unit\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductQtySteps\Helper\Data;
use Infrangible\Core\Helper\Attribute;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\Product;
use Magento\CatalogInventory\Api\Data\StockItemInterface;
use Magento\CatalogInventory\Api\StockRegistryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * Tests the quantity steps of the products.
 */
class DataTest extends TestCase
{
    /**
     * The steps are sorted, and unusable or repeated values are left out.
     *
     * @return void
     */
    public function testConfiguredSteps(): void
    {
        $this->assertSame([1, 5, 10], $this->getQtySteps('10, 1,5'));
        $this->assertSame([5], $this->getQtySteps('5,,0,x,-2,5'));
        $this->assertSame([], $this->getQtySteps(''));
        $this->assertSame([], $this->getQtySteps(null));
    }

    /**
     * Without the module being enabled, there are no steps.
     *
     * @return void
     */
    public function testDisabled(): void
    {
        $this->assertSame([], $this->getQtySteps('1,5', enabled: false));
    }

    /**
     * Steps outside the allowed quantities are left out.
     *
     * @return void
     */
    public function testAllowedQuantities(): void
    {
        $this->assertSame([5, 10], $this->getQtySteps('1,5,10', minQty: 4.0));
        $this->assertSame([1, 5], $this->getQtySteps('1,5,10', maxQty: 9.0));
        $this->assertSame([], $this->getQtySteps('1,5,10', minQty: 11.0));
    }

    /**
     * A selected attribute replaces the steps of the configuration.
     *
     * @return void
     */
    public function testAttribute(): void
    {
        $this->assertSame([2, 6], $this->getQtySteps('1,5', attributeCode: 'steps', attributeValue: '6, 2'));
        $this->assertSame([], $this->getQtySteps('1,5', attributeCode: 'steps'));
        $this->assertSame([], $this->getQtySteps('1,5', attributeCode: 'missing'));
    }

    /**
     * Returns the steps of a product.
     *
     * @param string|null $steps
     * @param bool $enabled
     * @param float $minQty
     * @param float $maxQty
     * @param string|null $attributeCode
     * @param string|null $attributeValue
     *
     * @return int[]
     */
    private function getQtySteps(
        ?string $steps,
        bool $enabled = true,
        float $minQty = 1.0,
        float $maxQty = 10000.0,
        ?string $attributeCode = null,
        ?string $attributeValue = null
    ): array {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStoreConfigFlag')->willReturn($enabled);
        $storeHelper->method('getStoreId')->willReturn(1);
        $storeHelper->method('getStoreConfig')->willReturnCallback(
            fn (string $path): ?string => str_ends_with($path, '/attribute') ? $attributeCode : $steps
        );

        $attributeHelper = $this->createStub(Attribute::class);

        if ($attributeCode === 'missing') {
            $attributeHelper->method('getProductAttributeValue')->willThrowException(new NoSuchEntityException());
        } else {
            $attributeHelper->method('getProductAttributeValue')->willReturn($attributeValue);
        }

        $stockItem = $this->createStub(StockItemInterface::class);
        $stockItem->method('getMinSaleQty')->willReturn($minQty);
        $stockItem->method('getMaxSaleQty')->willReturn($maxQty);

        $stockRegistry = $this->createStub(StockRegistryInterface::class);
        $stockRegistry->method('getStockItem')->willReturn($stockItem);

        $store = $this->createStub(Store::class);
        $store->method('getWebsiteId')->willReturn('1');

        $product = $this->createStub(Product::class);
        $product->method('getId')->willReturn('7');
        $product->method('getStore')->willReturn($store);

        $logger = $this->createStub(LoggerInterface::class);

        $helper = new Data($storeHelper, $attributeHelper, new Variables(), $stockRegistry, $logger);

        return $helper->getQtySteps($product);
    }
}
