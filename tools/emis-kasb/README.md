# EMIS KASB adaptation — foundation (work in progress)

This branch belongs to **alishopulodov-ux/core**, a fork of **OpenEMIS/core**. It does **not** use `lyceum-erp-professional`.

## Verified source
Original EMIS KASB reference files are in the separate repository `alishopulodov-ux/kasb`. Never copy these raw DBF/FPT/CDX files into the public OpenEMIS fork: they may contain student/staff personal data and credentials (notably `spr/parol.dbf`).

The original data structures are **not** the OpenEMIS Core database schema. The mapping in `field_mapping.csv` is a preliminary functional mapping, not confirmed one-to-one column equivalence.

## Foundation implementation
- `dbf_schema.php` inspects DBF *header metadata only*, including field names/types, and outputs JSON. It does not decode or export records.
- `field_mapping.csv` lists verified EMIS KASB source fields and intended destinations to research in OpenEMIS.
- `tests/dbf_schema_test.php` builds an artificial DBF header and validates the inspector without requiring real student data.

Run locally with PHP 8.1+:

```bash
php tools/emis-kasb/tests/dbf_schema_test.php
php tools/emis-kasb/dbf_schema.php /path/to/synthetic.dbf
```

## Preliminary integration plan
1. Confirm real OpenEMIS Institution/Student/Staff/Education schema and migration boundaries.
2. Implement a **read-only** import preview with field-level validation and a dry-run mode.
3. Design configurable local Tajik education classifiers without altering upstream core tables unnecessarily.
4. Implement import transactional controls, deduplication, and audit log; review access restrictions and privacy before any production migration.
5. Add Tajik localization to existing translation resources after inspecting their loading rules.
6. Add automated CI tests against *synthetic* fixtures.

## Known limitations
No core OpenEMIS logic is changed yet. This branch has not deployed a working EMIS KASB system and has not migrated real records. The exact EXE screen layout and DBF memo contents have not been verified. External GPL-2.0 license and copyright notices must be preserved.

## Security
OpenEMIS's example Docker Compose includes default/demo credentials. Never use those in production. Configure secrets outside version control and rotate any exposed credentials. Consider making the separate original `kasb` repository private and invalidating any real stored passwords.


## Implemented: Муассиса (institution passport)

- Existing OpenEMIS `institutions` record remains the primary identity record.
- New migration: `config/Migrations/20261202120000_KasbInstitutionPassport20261202.php`.
- New model: `Institution.KasbInstitutionPassports`.
- New controller and Tajik form: `/Institution/KasbProfiles`.
- Institution context comes from `Institution.Institutions.id` in the user's authenticated server session, never from an untrusted request field.
- Existing Institutions view/edit permissions are checked. Form input is allowlisted; data are validated before being saved.
- Includes license/accreditation periods and numbers, buildings, classrooms, computers and dormitories; it does not duplicate OpenEMIS institution name or address.

### Local acceptance checklist (not yet executed)
1. Deploy branch in a **non-production OpenEMIS environment**, with a separate DB backup.
2. Run the project's standard migration mechanism in that environment, and confirm `kasb_institution_passports` exists.
3. Log in as a user with Institution edit permission and select an institution.
4. Open `/Institution/KasbProfiles`; save a synthetic sample, reload, verify that values persist.
5. Switch to a different institution and verify no data leakage.
6. Check read-only role, invalid and negative values, date-order errors, CSRF handling and the native OpenEMIS authorization.
7. Only after verification, add a navigation menu entry and promote via reviewed PR.

This extension has **not** been deployed or tested end-to-end. Do not merge to production before confirming authorization and migration behavior.
