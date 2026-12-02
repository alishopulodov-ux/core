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
