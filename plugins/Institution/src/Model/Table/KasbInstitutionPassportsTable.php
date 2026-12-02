<?php
declare(strict_types=1);

namespace Institution\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class KasbInstitutionPassportsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('kasb_institution_passports');
        $this->setPrimaryKey('institution_id');
        $this->belongsTo('Institutions', [
            'className' => 'Institution.Institutions',
            'foreignKey' => 'institution_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator->integer('institution_id')->requirePresence('institution_id', 'create');
        $validator->integer('legacy_ikod')->allowEmptyString('legacy_ikod');
        foreach (['building_count', 'classroom_count', 'computer_count', 'dormitory_count'] as $field) {
            $validator->integer($field)
                ->greaterThanOrEqual($field, 0, 'Шумора набояд манфӣ бошад')
                ->allowEmptyString($field);
        }
        foreach (['license_number', 'accreditation_number'] as $field) {
            $validator->scalar($field)->maxLength($field, 60)->allowEmptyString($field);
        }
        foreach (['license_valid_from', 'license_valid_until', 'accreditation_valid_from', 'accreditation_valid_until'] as $field) {
            $validator->date($field)->allowEmptyDate($field);
        }
        return $validator;
    }
}
