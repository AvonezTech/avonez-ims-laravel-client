<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient\Enums;

/**
 * What a tax, charge or discount is attached to.
 *
 * Mirrors the `attachment_type` set of `GET /api/v1/enums`.
 */
enum AttachmentType: string
{
    case Product = 'product';
    case ProductVariant = 'product-variant';
    case Brand = 'brand';
    case Category = 'category';
    case ProductType = 'product-type';
    case Inventory = 'inventory';
    case Organization = 'organization';
    case Branch = 'branch';

    /**
     * The label IMS shows for this value.
     */
    public function label(): string
    {
        return match ($this) {
            self::Product => 'Product',
            self::ProductVariant => 'Product variant',
            self::Brand => 'Brand',
            self::Category => 'Category',
            self::ProductType => 'Product type',
            self::Inventory => 'Inventory',
            self::Organization => 'Organization',
            self::Branch => 'Branch',
        };
    }
}
