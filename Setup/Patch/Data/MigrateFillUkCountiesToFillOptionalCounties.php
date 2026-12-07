<?php
declare(strict_types=1);

namespace Fetchify\Fetchify\Setup\Patch\Data;

use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Sql\Expression;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Migrates the removed "fill_uk_counties" setting to "fill_optional_counties".
 *
 * The new option defaults to enabled, so only merchants who explicitly
 * disabled the old option need a row. This copies each stored "0" value to
 * the new path at the same scope (default, website or store view). Scopes
 * where the new option already has a value are left untouched.
 *
 * Can be removed once the majority of customers have upgraded to 2.11.0, or
 * a few months after 2.11.0 has been made public.
 */
class MigrateFillUkCountiesToFillOptionalCounties implements DataPatchInterface
{
    private const OLD_PATH = 'fetchify_global/advanced/fill_uk_counties';
    private const NEW_PATH = 'fetchify_global/advanced/fill_optional_counties';

    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup
    ) {
    }

    public function apply(): self
    {
        $connection = $this->moduleDataSetup->getConnection();
        $table = $this->moduleDataSetup->getTable('core_config_data');

        $connection->startSetup();

        // Copy every explicit "disabled" row to the new path at the same scope.
        // INSERT IGNORE skips scopes where the new option already has a value.
        $select = $connection->select()
            ->from($table, [
                'scope',
                'scope_id',
                'path' => new Expression($connection->quote(self::NEW_PATH)),
                'value' => new Expression($connection->quote('0')),
            ])
            ->where('path = ?', self::OLD_PATH)
            ->where('value = ?', '0');

        $connection->query(
            $connection->insertFromSelect(
                $select,
                $table,
                ['scope', 'scope_id', 'path', 'value'],
                AdapterInterface::INSERT_IGNORE
            )
        );

        $connection->endSetup();

        return $this;
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }
}
