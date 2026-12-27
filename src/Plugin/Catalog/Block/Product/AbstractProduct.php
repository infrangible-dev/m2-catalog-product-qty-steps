<?php /** @noinspection PhpDeprecationInspection the product blocks of Magento still extend AbstractProduct */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductQtySteps\Plugin\Catalog\Block\Product;

use Infrangible\CatalogProductQtySteps\Helper\Data;
use Magento\Catalog\Block\Product\AbstractProduct as Subject;
use Magento\Catalog\Model\Product;

/**
 * Uses the smallest quantity step as the default quantity of a product.
 */
class AbstractProduct
{
    /**
     * @param Data $helper
     */
    public function __construct(protected Data $helper)
    {
    }

    /**
     * Returns the smallest quantity step, if the product has any.
     *
     * @param Subject $subject
     * @param float|int|null $result
     * @param Product $product
     *
     * @return float|int|null
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetMinimalQty(
        Subject $subject,
        float|int|null $result,
        Product $product
    ): float|int|null {
        return $this->helper->getQtySteps($product)[0] ?? $result;
    }
}
