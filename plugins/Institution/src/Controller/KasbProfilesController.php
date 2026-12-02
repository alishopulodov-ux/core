<?php
declare(strict_types=1);

namespace Institution\Controller;

use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;

/**
 * Institution-scoped extension of the existing OpenEMIS Institution module.
 * Uses the institution selected in the authenticated user's server session.
 * No arbitrary institution IDs are accepted from URLs or form data.
 */
class KasbProfilesController extends AppController
{
    public function index()
    {
        $session = $this->request->getSession();
        $institutionId = filter_var($session->read('Institution.Institutions.id'), FILTER_VALIDATE_INT);
        if (!$institutionId || $institutionId < 1) {
            throw new NotFoundException('Муассиса интихоб нашудааст');
        }

        // Reuse OpenEMIS Institutions permission; never bypass platform authorization.
        if (!$this->AccessControl->check(['Institutions', 'Institutions', 'view'])) {
            throw new ForbiddenException('Дастрасӣ иҷозат дода нашудааст');
        }
        $canEdit = (bool)$this->AccessControl->check(['Institutions', 'Institutions', 'edit']);

        $institutions = $this->fetchTable('Institution.Institutions');
        $institution = $institutions->get($institutionId);
        $passports = $this->fetchTable('Institution.KasbInstitutionPassports');
        $passport = $passports->find()->where(['institution_id' => $institutionId])->first()
            ?? $passports->newEmptyEntity();

        if ($this->request->is(['post', 'put', 'patch'])) {
            if (!$canEdit) {
                throw new ForbiddenException('Таҳрир иҷозат дода нашудааст');
            }
            $allowed = [
                'legacy_ikod', 'license_number', 'license_valid_from',
                'license_valid_until', 'accreditation_number',
                'accreditation_valid_from', 'accreditation_valid_until',
                'building_count', 'classroom_count', 'computer_count', 'dormitory_count'
            ];
            $input = array_intersect_key((array)$this->request->getData(), array_flip($allowed));
            foreach ($allowed as $field) {
                if (isset($input[$field]) && is_string($input[$field])) {
                    $input[$field] = trim($input[$field]);
                    if ($input[$field] === '') {
                        $input[$field] = null;
                    }
                }
            }
            $passport = $passports->patchEntity($passport, $input);
            $passport->set('institution_id', $institutionId);
            foreach ([['license_valid_from','license_valid_until'],['accreditation_valid_from','accreditation_valid_until']] as [$from,$until]) {
                if (!empty($passport->get($from)) && !empty($passport->get($until))
                    && $passport->get($from) > $passport->get($until)) {
                    $passport->setError($until, ['date_order' => 'Санаи анҷом бояд баъд аз санаи оғоз бошад']);
                }
            }
            if (!$passport->hasErrors() && $passports->save($passport)) {
                $this->Flash->success('Маълумоти муассиса сабт шуд');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Маълумот сабт нашуд. Майдонҳоро санҷед.');
        }

        $this->set(compact('institution', 'passport', 'canEdit'));
    }
}
