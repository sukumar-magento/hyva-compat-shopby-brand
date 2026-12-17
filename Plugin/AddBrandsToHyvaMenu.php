<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatShopbyBrand\Plugin;

use Hyva\Theme\Service\Navigation;
use Mage2Expert\ShopbyBrand\Observer\AddBrandCategoriesNav;
use Magento\Framework\Data\Tree\Node;
use Magento\Framework\Event\Observer;

/**
 * Adds the base module's "Brands" item to Hyvä's top menu.
 *
 * Luma builds the menu in Magento\Theme\Block\Html\Topmenu, which dispatches
 * "page_block_html_topmenu_gethtml_before"; the base module adds its menu item in an observer for that event.
 * Hyvä builds the menu tree in its Navigation service without that event, so this plugin runs the base
 * module's observer on Hyvä's tree. All settings and rules stay in the base module.
 */
class AddBrandsToHyvaMenu
{
    private const NODE_PREFIX = 'mage2expert-shopbybrand-nav';
    private const FLAG = 'mage2expert_shopbybrand_menu_added';

    /**
     * @param AddBrandCategoriesNav $addBrandCategoriesNav
     */
    public function __construct(
        private readonly AddBrandCategoriesNav $addBrandCategoriesNav
    ) {
    }

    /**
     * Add the "Brands" menu item once per menu tree.
     *
     * @param Navigation $subject
     * @param Node $menu
     * @return Node
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetMenuTree(Navigation $subject, Node $menu): Node
    {
        if ($menu->getData(self::FLAG)) {
            return $menu;
        }
        $menu->setData(self::FLAG, true);

        $this->addBrandCategoriesNav->execute(new Observer(['menu' => $menu]));

        foreach ($menu->getChildren() as $child) {
            if ($child->getId() === self::NODE_PREFIX) {
                $this->renameNodeIds($child);
            }
        }

        return $menu;
    }

    /**
     * Give the brand nodes ids that do not end in "-<number>".
     *
     * Hyvä reads a category id from the part after the last "-" of a menu node id (e.g. for product page
     * breadcrumbs), so "...-nav-cat-3" would be taken for catalog category 3.
     *
     * @param Node $node
     * @return void
     */
    private function renameNodeIds(Node $node): void
    {
        $node->setId(str_replace(self::NODE_PREFIX, 'mage2expert-shopbybrand_nav', (string) $node->getId())
            . '_brand');
        foreach ($node->getChildren() as $child) {
            $child->setId(str_replace('-', '_', (string) $child->getId()) . '_brand');
        }
    }
}
