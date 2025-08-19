<?php
/**
 * Copyright © 2025 Magento. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Renga\InfiniteScroll\Block;

use Magento\Catalog\Model\Layer\Resolver;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class InfiniteScroll extends Template
{
    /**
     * @var Resolver
     */
    private $layerResolver;

    /**
     * @var Json
     */
    private $jsonSerializer;

    /**
     * @param Context $context
     * @param Resolver $layerResolver
     * @param Json $jsonSerializer
     * @param array $data
     */
    public function __construct(
        Context $context,
        Resolver $layerResolver,
        Json $jsonSerializer,
        array $data = []
    ) {
        $this->layerResolver = $layerResolver;
        $this->jsonSerializer = $jsonSerializer;
        parent::__construct($context, $data);
    }

    /**
     * Check if infinite scroll is enabled for the current category
     *
     * @return bool
     */
    public function isInfiniteScrollEnabled(): bool
    {
        $category = $this->getCurrentCategory();
        if ($category && $category->getId()) {
            return (bool)$category->getEnableInfiniteScroll();
        }
        return false;
    }

    /**
     * Get current category
     *
     * @return \Magento\Catalog\Model\Category|null
     */
    public function getCurrentCategory()
    {
        try {
            $layer = $this->layerResolver->get();
            return $layer->getCurrentCategory();
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get serialized JS layout configuration
     *
     * @return string
     */
    public function getJsLayout(): string
    {
        return $this->jsonSerializer->serialize($this->jsLayout);
    }

    /**
     * Render block HTML
     *
     * @return string
     */
    protected function _toHtml(): string
    {
        if (!$this->isInfiniteScrollEnabled()) {
            return '';
        }
        return parent::_toHtml();
    }
}
