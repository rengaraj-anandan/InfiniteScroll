<?php
/**
 * Copyright © 2025 Magento. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Renga\InfiniteScroll\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Add category attribute for enabling/disabling infinite scroll
 */
class AddCategoryInfiniteScrollAttribute implements DataPatchInterface
{
    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param EavSetupFactory $eavSetupFactory
     */
    public function __construct(
        protected ModuleDataSetupInterface $moduleDataSetup,
        protected EavSetupFactory $eavSetupFactory
    ) {
    }

    /**
     * Get dependencies
     *
     * @return array
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * Apply the data patch
     *
     * @throws LocalizedException
     */
    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

        $attributeCode = 'enable_infinite_scroll';
        $attributeId = $eavSetup->getAttributeId(Category::ENTITY, $attributeCode);

        if (!$attributeId) {
            $eavSetup->addAttribute(
                Category::ENTITY,
                $attributeCode,
                [
                    'type' => 'int',
                    'label' => 'Enable Infinite Scroll',
                    'input' => 'boolean',
                    'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                    'required' => false,
                    'sort_order' => 100,
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'group' => 'Display Settings',
                    'is_used_in_grid' => true,
                    'is_visible_in_grid' => true,
                    'is_filterable_in_grid' => true,
                    'default' => '0',
                    'visible' => true,
                    'user_defined' => true,
                    'used_in_forms' => ['catalog_category_form']
                ]
            );

            // Explicitly add the attribute to the category form
            $entityTypeId = $eavSetup->getEntityTypeId(Category::ENTITY);
            $attributeSetId = $eavSetup->getDefaultAttributeSetId($entityTypeId);
            $attributeGroupId = $eavSetup->getAttributeGroupId($entityTypeId, $attributeSetId, 'Display Settings');
            $attributeId = $eavSetup->getAttributeId($entityTypeId, $attributeCode);

            // Add to attribute group
            $eavSetup->addAttributeToGroup(
                $entityTypeId,
                $attributeSetId,
                $attributeGroupId,
                $attributeId,
                100
            );

            // Add to form
            $eavSetup->addAttributeToSet(
                $entityTypeId,
                $attributeSetId,
                $attributeGroupId,
                $attributeId
            );
        }

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * Get aliases
     *
     * @return array
     */
    public function getAliases()
    {
        return [];
    }
}
