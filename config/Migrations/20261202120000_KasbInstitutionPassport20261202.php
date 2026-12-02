<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

/**
 * Additional Tajik vocational-education institution passport values.
 * Existing OpenEMIS institution identity/contact fields stay in institutions.
 */
class KasbInstitutionPassport20261202 extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('kasb_institution_passports', ['id' => false, 'primary_key' => ['institution_id']]);
        $table
            ->addColumn('institution_id', 'integer', ['null' => false])
            ->addColumn('legacy_ikod', 'integer', ['null' => true])
            ->addColumn('license_number', 'string', ['limit' => 60, 'null' => true])
            ->addColumn('license_valid_from', 'date', ['null' => true])
            ->addColumn('license_valid_until', 'date', ['null' => true])
            ->addColumn('accreditation_number', 'string', ['limit' => 60, 'null' => true])
            ->addColumn('accreditation_valid_from', 'date', ['null' => true])
            ->addColumn('accreditation_valid_until', 'date', ['null' => true])
            ->addColumn('building_count', 'integer', ['null' => true])
            ->addColumn('classroom_count', 'integer', ['null' => true])
            ->addColumn('computer_count', 'integer', ['null' => true])
            ->addColumn('dormitory_count', 'integer', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['legacy_ikod'], ['unique' => false])
            ->addForeignKey('institution_id', 'institutions', 'id', ['delete' => 'CASCADE'])
            ->create();
    }
}
