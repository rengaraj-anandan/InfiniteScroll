<?php
/**
 * Copyright © 2025 Magento. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Renga\InfiniteScroll\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Associate the enable_infinite_scroll attribute with the category form
 */
class AssociateCategoryInfiniteScrollAttributeWithForm implements DataPatchInterface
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
        return [
            AddCategoryInfiniteScrollAttribute::class
        ];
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

        if ($attributeId) {
            // Update the attribute to be user-defined and visible
            $eavSetup->updateAttribute(
                Category::ENTITY,
                $attributeCode,
                [
                    'is_user_defined' => 1,
                    'is_visible' => 1,
                    'user_defined' => 1
                ]
            );

            // Get the form type ID for catalog_category_form
            $connection = $this->moduleDataSetup->getConnection();
            $formTypeTable = $this->moduleDataSetup->getTable('eav_form_type');
            $formTypeId = $connection->fetchOne(
                $connection->select()
                    ->from($formTypeTable, 'type_id')
                    ->where('code = ?', 'catalog_category_form')
            );

            if ($formTypeId) {
                // Check if the attribute is already associated with the form
                $formElementTable = $this->moduleDataSetup->getTable('eav_form_element');
                $exists = $connection->fetchOne(
                    $connection->select()
                        ->from($formElementTable, 'element_id')
                        ->where('type_id = ?', $formTypeId)
                        ->where('attribute_id = ?', $attributeId)
                );

                if (!$exists) {
                    // Associate the attribute with the form
                    $connection->insert(
                        $formElementTable,
                        [
                            'type_id' => $formTypeId,
                            'fieldset_id' => null,
                            'attribute_id' => $attributeId,
                            'sort_order' => 100
                        ]
                    );
                }
            }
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
