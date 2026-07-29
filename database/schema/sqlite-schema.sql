CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "users"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "email_verified_at" datetime,
  "password" varchar not null,
  "remember_token" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "phone" varchar,
  "role" varchar check("role" in('admin', 'seller', 'buyer', 'verifier', 'partner')) not null default 'buyer',
  "seller_type" varchar check("seller_type" in('promoteur', 'agence', 'particulier', 'mandataire', 'heritier')),
  "status" varchar check("status" in('pending', 'verified', 'suspended', 'rejected')) not null default 'pending',
  "phone_verified" tinyint(1) not null default '0',
  "email_verified_at_flag" tinyint(1) not null default '0',
  "two_factor_enabled" tinyint(1) not null default '0',
  "avatar" varchar,
  "bio" text,
  "address" varchar,
  "city" varchar,
  "company_name" varchar,
  "website" varchar,
  "verified_at" datetime,
  "verified_by" integer
);
CREATE UNIQUE INDEX "users_email_unique" on "users"("email");
CREATE TABLE IF NOT EXISTS "password_reset_tokens"(
  "email" varchar not null,
  "token" varchar not null,
  "created_at" datetime,
  primary key("email")
);
CREATE TABLE IF NOT EXISTS "sessions"(
  "id" varchar not null,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text not null,
  "last_activity" integer not null,
  primary key("id")
);
CREATE INDEX "sessions_user_id_index" on "sessions"("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
CREATE TABLE IF NOT EXISTS "cache"(
  "key" varchar not null,
  "value" text not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE INDEX "cache_expiration_index" on "cache"("expiration");
CREATE TABLE IF NOT EXISTS "cache_locks"(
  "key" varchar not null,
  "owner" varchar not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE INDEX "cache_locks_expiration_index" on "cache_locks"("expiration");
CREATE TABLE IF NOT EXISTS "jobs"(
  "id" integer primary key autoincrement not null,
  "queue" varchar not null,
  "payload" text not null,
  "attempts" integer not null,
  "reserved_at" integer,
  "available_at" integer not null,
  "created_at" integer not null
);
CREATE INDEX "jobs_queue_index" on "jobs"("queue");
CREATE TABLE IF NOT EXISTS "job_batches"(
  "id" varchar not null,
  "name" varchar not null,
  "total_jobs" integer not null,
  "pending_jobs" integer not null,
  "failed_jobs" integer not null,
  "failed_job_ids" text not null,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer not null,
  "finished_at" integer,
  primary key("id")
);
CREATE TABLE IF NOT EXISTS "failed_jobs"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "connection" text not null,
  "queue" text not null,
  "payload" text not null,
  "exception" text not null,
  "failed_at" datetime not null default CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs"("uuid");
CREATE TABLE IF NOT EXISTS "permissions"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "guard_name" varchar not null,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "permissions_name_guard_name_unique" on "permissions"(
  "name",
  "guard_name"
);
CREATE TABLE IF NOT EXISTS "roles"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "guard_name" varchar not null,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "roles_name_guard_name_unique" on "roles"(
  "name",
  "guard_name"
);
CREATE TABLE IF NOT EXISTS "model_has_permissions"(
  "permission_id" integer not null,
  "model_type" varchar not null,
  "model_id" integer not null,
  foreign key("permission_id") references "permissions"("id") on delete cascade,
  primary key("permission_id", "model_id", "model_type")
);
CREATE INDEX "model_has_permissions_model_id_model_type_index" on "model_has_permissions"(
  "model_id",
  "model_type"
);
CREATE TABLE IF NOT EXISTS "model_has_roles"(
  "role_id" integer not null,
  "model_type" varchar not null,
  "model_id" integer not null,
  foreign key("role_id") references "roles"("id") on delete cascade,
  primary key("role_id", "model_id", "model_type")
);
CREATE INDEX "model_has_roles_model_id_model_type_index" on "model_has_roles"(
  "model_id",
  "model_type"
);
CREATE TABLE IF NOT EXISTS "role_has_permissions"(
  "permission_id" integer not null,
  "role_id" integer not null,
  foreign key("permission_id") references "permissions"("id") on delete cascade,
  foreign key("role_id") references "roles"("id") on delete cascade,
  primary key("permission_id", "role_id")
);
CREATE TABLE IF NOT EXISTS "personal_access_tokens"(
  "id" integer primary key autoincrement not null,
  "tokenable_type" varchar not null,
  "tokenable_id" integer not null,
  "name" text not null,
  "token" varchar not null,
  "abilities" text,
  "last_used_at" datetime,
  "expires_at" datetime,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE INDEX "personal_access_tokens_tokenable_type_tokenable_id_index" on "personal_access_tokens"(
  "tokenable_type",
  "tokenable_id"
);
CREATE UNIQUE INDEX "personal_access_tokens_token_unique" on "personal_access_tokens"(
  "token"
);
CREATE INDEX "personal_access_tokens_expires_at_index" on "personal_access_tokens"(
  "expires_at"
);
CREATE TABLE IF NOT EXISTS "seller_documents"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "doc_type" varchar check("doc_type" in('id_card', 'passport', 'driving_license', 'registre_commerce', 'ninea', 'mandat_vente', 'procuration', 'certificat_heredite', 'acte_notoriete', 'other')) not null,
  "file_path" varchar not null,
  "original_name" varchar not null,
  "status" varchar check("status" in('pending', 'approved', 'rejected')) not null default 'pending',
  "rejection_reason" text,
  "reviewed_by" integer,
  "reviewed_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "properties"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "title" varchar not null,
  "slug" varchar not null,
  "property_type" varchar check("property_type" in('terrain', 'parcelle_viabilisee', 'maison', 'villa', 'appartement', 'logement_social', 'bien_construction', 'bureau', 'local_commercial', 'entrepot', 'programme_immobilier', 'bien_sensible')) not null,
  "seller_type" varchar check("seller_type" in('promoteur', 'agence', 'particulier', 'mandataire', 'heritier')) not null,
  "description" text not null,
  "price" numeric not null,
  "advance_required" numeric,
  "payment_terms" varchar check("payment_terms" in('comptant', 'echelonne', 'negociable')) not null default 'negociable',
  "surface_area" numeric,
  "address" varchar not null,
  "city" varchar not null default 'Dakar',
  "district" varchar,
  "latitude" numeric,
  "longitude" numeric,
  "clarity_score" integer not null default '0',
  "clarity_level" varchar check("clarity_level" in('faible', 'moyen', 'eleve')) not null default 'faible',
  "status" varchar check("status" in('draft', 'pending', 'published', 'rejected', 'suspended')) not null default 'draft',
  "rejection_reason" text,
  "admin_notes" text,
  "reviewed_by" integer,
  "reviewed_at" datetime,
  "published_at" datetime,
  "views_count" integer not null default '0',
  "favorites_count" integer not null default '0',
  "is_featured" tinyint(1) not null default '0',
  "created_at" datetime,
  "updated_at" datetime,
  "deleted_at" datetime,
  "transaction_type" varchar check("transaction_type" in('vente', 'location', 'vente_location')) not null default 'vente',
  "monthly_rent" numeric,
  "charges_included" tinyint(1) not null default '0',
  "charges_detail" text,
  "deposit_months" integer,
  "lease_duration_months" integer not null default '12',
  "furnished" tinyint(1) not null default '0',
  "available_from" date,
  "tenant_type_preferred" varchar check("tenant_type_preferred" in('any', 'particulier', 'entreprise', 'etudiant')) not null default 'any',
  "availability" varchar not null default 'en_verification',
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE UNIQUE INDEX "properties_slug_unique" on "properties"("slug");
CREATE TABLE IF NOT EXISTS "property_media"(
  "id" integer primary key autoincrement not null,
  "property_id" integer not null,
  "media_type" varchar check("media_type" in('photo', 'video', 'plan', 'document_public')) not null,
  "file_path" varchar not null,
  "original_name" varchar not null,
  "caption" varchar,
  "is_cover" tinyint(1) not null default '0',
  "sort_order" integer not null default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("property_id") references "properties"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "property_documents"(
  "id" integer primary key autoincrement not null,
  "property_id" integer not null,
  "user_id" integer not null,
  "doc_type" varchar check("doc_type" in('titre_foncier', 'bail', 'nicad', 'plan_cadastral', 'autorisation_construire', 'autorisation_vendre', 'mandat_vente', 'procuration', 'piece_identite_proprietaire', 'certificat_heredite', 'acte_notoriete', 'compromis_vente', 'permis_construire', 'attestation_conformite', 'other')) not null,
  "file_path" varchar not null,
  "original_name" varchar not null,
  "is_sensitive" tinyint(1) not null default '1',
  "status" varchar check("status" in('pending', 'approved', 'rejected', 'complement_requested')) not null default 'pending',
  "verifier_notes" text,
  "rejection_reason" text,
  "verified_by" integer,
  "verified_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("property_id") references "properties"("id") on delete cascade,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "verifications"(
  "id" integer primary key autoincrement not null,
  "property_id" integer not null,
  "verifier_id" integer,
  "status" varchar check("status" in('pending', 'in_progress', 'approved', 'rejected', 'complement_needed')) not null default 'pending',
  "has_titre_foncier" tinyint(1) not null default '0',
  "has_cadastral_plan" tinyint(1) not null default '0',
  "has_owner_id" tinyint(1) not null default '0',
  "has_valid_mandat" tinyint(1) not null default '0',
  "has_no_mortgage" tinyint(1) not null default '0',
  "has_building_permit" tinyint(1) not null default '0',
  "seller_identity_verified" tinyint(1) not null default '0',
  "no_dispute_found" tinyint(1) not null default '0',
  "docs_consistent" tinyint(1) not null default '0',
  "location_verified" tinyint(1) not null default '0',
  "score" integer not null default '0',
  "level" varchar check("level" in('faible', 'moyen', 'eleve')) not null default 'faible',
  "summary" text,
  "internal_notes" text,
  "complement_requests" text,
  "assigned_at" datetime,
  "completed_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("property_id") references "properties"("id") on delete cascade,
  foreign key("verifier_id") references "users"("id") on delete set null
);
CREATE TABLE IF NOT EXISTS "visit_requests"(
  "id" integer primary key autoincrement not null,
  "property_id" integer not null,
  "buyer_id" integer not null,
  "visit_type" varchar check("visit_type" in('physique', 'virtuelle', 'video_diaspora')) not null,
  "preferred_date" datetime not null,
  "confirmed_date" datetime,
  "status" varchar check("status" in('pending', 'confirmed', 'rejected', 'completed', 'cancelled')) not null default 'pending',
  "message" text,
  "seller_notes" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("property_id") references "properties"("id") on delete cascade,
  foreign key("buyer_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "reservations"(
  "id" integer primary key autoincrement not null,
  "property_id" integer not null,
  "buyer_id" integer not null,
  "advance_amount" numeric,
  "status" varchar check("status" in('pending', 'seller_approved', 'admin_validated', 'rejected', 'completed', 'cancelled')) not null default 'pending',
  "clarity_check_passed" tinyint(1) not null default '0',
  "buyer_message" text,
  "seller_response" text,
  "admin_notes" text,
  "seller_responded_at" datetime,
  "admin_validated_at" datetime,
  "admin_validated_by" integer,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("property_id") references "properties"("id") on delete cascade,
  foreign key("buyer_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "reports"(
  "id" integer primary key autoincrement not null,
  "property_id" integer not null,
  "reporter_id" integer not null,
  "reason" varchar check("reason" in('faux_document', 'prix_trompeur', 'double_publication', 'vendeur_non_autorise', 'bien_inexistant', 'arnaque', 'other')) not null,
  "description" text,
  "status" varchar check("status" in('pending', 'investigating', 'resolved', 'dismissed')) not null default 'pending',
  "admin_notes" text,
  "handled_by" integer,
  "handled_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("property_id") references "properties"("id") on delete cascade,
  foreign key("reporter_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "favorites"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "property_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("property_id") references "properties"("id") on delete cascade
);
CREATE UNIQUE INDEX "favorites_user_id_property_id_unique" on "favorites"(
  "user_id",
  "property_id"
);
CREATE TABLE IF NOT EXISTS "app_notifications"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "title" varchar not null,
  "body" text not null,
  "type" varchar check("type" in('clarity_update', 'visit_request', 'visit_confirmed', 'reservation_update', 'document_required', 'document_validated', 'property_published', 'property_rejected', 'report_update', 'account_verified', 'account_rejected', 'general')) not null,
  "notifiable_type" varchar not null,
  "notifiable_id" integer not null,
  "read" tinyint(1) not null default '0',
  "data" text,
  "fcm_token" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE INDEX "app_notifications_notifiable_type_notifiable_id_index" on "app_notifications"(
  "notifiable_type",
  "notifiable_id"
);
CREATE TABLE IF NOT EXISTS "audit_logs"(
  "id" integer primary key autoincrement not null,
  "user_id" integer,
  "action" varchar not null,
  "model_type" varchar,
  "model_id" integer,
  "old_values" text,
  "new_values" text,
  "ip_address" varchar,
  "user_agent" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete set null
);
CREATE TABLE IF NOT EXISTS "otp_codes"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "code" varchar not null,
  "purpose" varchar check("purpose" in('phone_verify', 'email_verify', 'two_factor', 'password_reset')) not null,
  "used" tinyint(1) not null default '0',
  "expires_at" datetime not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE INDEX "properties_status_index" on "properties"("status");
CREATE INDEX "properties_city_index" on "properties"("city");
CREATE INDEX "properties_transaction_type_index" on "properties"(
  "transaction_type"
);
CREATE INDEX "properties_availability_index" on "properties"("availability");
CREATE INDEX "properties_clarity_level_index" on "properties"("clarity_level");
CREATE INDEX "properties_property_type_index" on "properties"("property_type");
CREATE INDEX "properties_status_transaction_type_index" on "properties"(
  "status",
  "transaction_type"
);
CREATE INDEX "properties_status_city_index" on "properties"("status", "city");
CREATE INDEX "properties_published_at_index" on "properties"("published_at");
CREATE INDEX "users_role_index" on "users"("role");
CREATE INDEX "users_status_index" on "users"("status");
CREATE INDEX "users_role_status_index" on "users"("role", "status");
CREATE INDEX "app_notifications_user_id_read_index" on "app_notifications"(
  "user_id",
  "read"
);
CREATE INDEX "visit_requests_status_index" on "visit_requests"("status");
CREATE INDEX "reservations_status_index" on "reservations"("status");
CREATE INDEX "reports_status_index" on "reports"("status");

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'2026_07_09_124408_create_permission_tables',1);
INSERT INTO migrations VALUES(5,'2026_07_09_124411_create_personal_access_tokens_table',1);
INSERT INTO migrations VALUES(6,'2026_07_09_130000_modify_users_table',1);
INSERT INTO migrations VALUES(7,'2026_07_09_130001_create_seller_documents_table',1);
INSERT INTO migrations VALUES(8,'2026_07_09_130002_create_properties_table',1);
INSERT INTO migrations VALUES(9,'2026_07_09_130003_create_property_media_table',1);
INSERT INTO migrations VALUES(10,'2026_07_09_130004_create_property_documents_table',1);
INSERT INTO migrations VALUES(11,'2026_07_09_130005_create_verifications_table',1);
INSERT INTO migrations VALUES(12,'2026_07_09_130006_create_visit_requests_table',1);
INSERT INTO migrations VALUES(13,'2026_07_09_130007_create_reservations_table',1);
INSERT INTO migrations VALUES(14,'2026_07_09_130008_create_reports_table',1);
INSERT INTO migrations VALUES(15,'2026_07_09_130009_create_favorites_table',1);
INSERT INTO migrations VALUES(16,'2026_07_09_130010_create_notifications_custom_table',1);
INSERT INTO migrations VALUES(17,'2026_07_09_130011_create_audit_logs_table',1);
INSERT INTO migrations VALUES(18,'2026_07_09_130012_create_otp_codes_table',1);
INSERT INTO migrations VALUES(19,'2026_07_29_100000_add_rental_to_properties',1);
INSERT INTO migrations VALUES(20,'2026_07_29_100001_add_rental_availability_status',1);
INSERT INTO migrations VALUES(21,'2026_07_29_120000_add_indexes_to_properties',2);
