-- =============================================================================
-- LEBANESE PARLIAMENTARY ELECTION SYSTEM - FULL MYSQL 8+ SCHEMA
-- This script is fully converted and ready for a MySQL 8.0.16+ environment.
-- =============================================================================

-- =============================================================================
-- Section 1: Core Election & Phases
-- =============================================================================

CREATE TABLE election (
    election_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    code VARCHAR(30) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    type ENUM('Parliamentary', 'By-Election', 'Referendum') NOT NULL,
    decree_no VARCHAR(50),
    announcement_date DATE,
    election_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    status ENUM('Planned', 'Active', 'Suspended', 'Closed', 'Certified') NOT NULL DEFAULT 'Planned',
    law_version VARCHAR(30),
    notes TEXT
) ENGINE=InnoDB;

CREATE TABLE election_phase (
    phase_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    name ENUM('Registration', 'Campaign', 'Silence', 'Voting', 'Counting', 'Appeals', 'Certification') NOT NULL,
    start_ts TIMESTAMP NOT NULL,
    end_ts TIMESTAMP NOT NULL,
    status ENUM('Planned', 'Active', 'Closed') NOT NULL DEFAULT 'Planned',
    remarks TEXT,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================================================
-- Section 2: Geography / Administrative Units
-- =============================================================================

CREATE TABLE governorate (
    gov_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    code VARCHAR(10) UNIQUE NOT NULL,
    name_ar VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE district (
    district_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    gov_id CHAR(36) NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    name_ar VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    FOREIGN KEY (gov_id) REFERENCES governorate(gov_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE city (
    city_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    district_id CHAR(36) NOT NULL,
    name_ar VARCHAR(120) NOT NULL,
    name_en VARCHAR(120) NOT NULL,
    is_capital BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (district_id) REFERENCES district(district_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE electoral_zone (
    zone_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    code VARCHAR(10) UNIQUE NOT NULL,
    name_ar VARCHAR(120) NOT NULL,
    name_en VARCHAR(120) NOT NULL,
    seats_total INT,
    seats_by_community_json JSON,
    diaspora_allowed BOOLEAN
) ENGINE=InnoDB;

CREATE TABLE polling_center (
    center_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    district_id CHAR(36) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    address TEXT,
    geo_lat DECIMAL(9,6),
    geo_lng DECIMAL(9,6),
    type ENUM('Local', 'Diaspora', 'SpecialNeeds') NOT NULL,
    capacity INT,
    contact_phone VARCHAR(30),
    FOREIGN KEY (district_id) REFERENCES district(district_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE polling_station (
    station_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    center_id CHAR(36) NOT NULL,
    code VARCHAR(20),
    station_no INT NOT NULL,
    capacity INT,
    accessibility BOOLEAN,
    UNIQUE(center_id, station_no),
    FOREIGN KEY (center_id) REFERENCES polling_center(center_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================================
-- Section 3: Parties, Alliances, Lists & Candidates
-- =============================================================================

CREATE TABLE party (
    party_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    name VARCHAR(150) NOT NULL,
    acronym VARCHAR(30),
    registration_no VARCHAR(50) UNIQUE,
    founded_on DATE,
    hq_address TEXT,
    website VARCHAR(200)
) ENGINE=InnoDB;

CREATE TABLE alliance (
    alliance_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    name VARCHAR(150) NOT NULL,
    description TEXT,
    formed_on DATE,
    dissolved_on DATE NULL
) ENGINE=InnoDB;

CREATE TABLE party_alliance (
    party_alliance_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    alliance_id CHAR(36) NOT NULL,
    party_id CHAR(36) NOT NULL,
    role ENUM('Lead', 'Member') NOT NULL,
    start_on DATE,
    end_on DATE NULL,
    UNIQUE(alliance_id, party_id),
    FOREIGN KEY (alliance_id) REFERENCES alliance(alliance_id) ON DELETE CASCADE,
    FOREIGN KEY (party_id) REFERENCES party(party_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE candidate (
    candidate_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    national_id VARCHAR(20) UNIQUE NOT NULL,
    full_name_ar VARCHAR(150),
    full_name_en VARCHAR(150) NOT NULL,
    dob DATE,
    gender ENUM('M', 'F', 'Other'),
    religion_community VARCHAR(60),
    photo_url VARCHAR(250),
    education VARCHAR(200),
    contact_email VARCHAR(150),
    phone VARCHAR(40),
    website VARCHAR(200),
    status ENUM('Approved', 'Rejected', 'Withdrawn') NOT NULL DEFAULT 'Approved'
) ENGINE=InnoDB;

CREATE TABLE list (
    list_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    zone_id CHAR(36) NOT NULL,
    name VARCHAR(150) NOT NULL,
    slogan VARCHAR(200),
    list_no INT,
    submitting_agent_name VARCHAR(150),
    deposit_receipt_no VARCHAR(50),
    approved BOOLEAN DEFAULT FALSE,
    color VARCHAR(30),
    UNIQUE(election_id, zone_id, name),
    UNIQUE(election_id, zone_id, list_no),
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT,
    FOREIGN KEY (zone_id) REFERENCES electoral_zone(zone_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE list_candidate (
    list_candidate_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    list_id CHAR(36) NOT NULL,
    candidate_id CHAR(36) NOT NULL,
    order_on_list INT,
    UNIQUE(list_id, candidate_id),
    FOREIGN KEY (list_id) REFERENCES list(list_id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidate(candidate_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================================
-- Section 4: Voters, Eligibility & Registration
-- =============================================================================

CREATE TABLE voter (
    voter_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    national_id VARCHAR(20) UNIQUE NOT NULL,
    full_name_ar VARCHAR(150),
    full_name_en VARCHAR(150) NOT NULL,
    dob DATE,
    gender ENUM('M', 'F', 'Other'),
    religion_community VARCHAR(60),
    domicile_district_code VARCHAR(10),
    disability BOOLEAN DEFAULT FALSE,
    preferred_lang ENUM('ar', 'en', 'fr'),
    phone VARCHAR(40),
    details TEXT
) ENGINE=InnoDB;

CREATE TABLE voting_eligibility (
    elig_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    voter_id CHAR(36) NOT NULL,
    is_eligible BOOLEAN NOT NULL,
    reason TEXT,
    assigned_by_rule_version VARCHAR(30),
    UNIQUE(election_id, voter_id),
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE CASCADE,
    FOREIGN KEY (voter_id) REFERENCES voter(voter_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE registration (
    registration_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    voter_id CHAR(36) NOT NULL,
    station_id CHAR(36) NOT NULL,
    sequence_no INT,
    voting_status VARCHAR(20) DEFAULT 'Registered',
    voting_timestamp TIMESTAMP NULL,
    UNIQUE(election_id, voter_id),
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE CASCADE,
    FOREIGN KEY (voter_id) REFERENCES voter(voter_id) ON DELETE CASCADE,
    FOREIGN KEY (station_id) REFERENCES polling_station(station_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE voter_opinion (
    opinion_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    voter_id CHAR(36) NOT NULL,
    election_id CHAR(36) NOT NULL,
    subject_type ENUM('Candidate', 'List', 'Party') NOT NULL,
    subject_id CHAR(36) NOT NULL,
    sentiment ENUM('Neg', 'Neu', 'Pos') NOT NULL,
    survey_date DATE NOT NULL,
    FOREIGN KEY (voter_id) REFERENCES voter(voter_id) ON DELETE CASCADE,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================================================
-- Section 5: Polling Operations (Machines, Votes, Counting, Results)
-- =============================================================================

CREATE TABLE staff (
    staff_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    national_id VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    role_type ENUM('Manager', 'Clerk', 'Security', 'IT') NOT NULL,
    contact_phone VARCHAR(30),
    email VARCHAR(150)
) ENGINE=InnoDB;

CREATE TABLE staff_assignment (
    staff_asg_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    station_id CHAR(36) NOT NULL,
    staff_id CHAR(36) NOT NULL,
    duty ENUM('Opening', 'Voting', 'Counting', 'IT', 'Security') NOT NULL,
    shift_start_ts TIMESTAMP,
    shift_end_ts TIMESTAMP,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE CASCADE,
    FOREIGN KEY (station_id) REFERENCES polling_station(station_id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE delegate_accreditation (
    acc_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    list_id CHAR(36),
    issuing_auth VARCHAR(120),
    badge_no VARCHAR(40) UNIQUE,
    valid_from TIMESTAMP,
    valid_to TIMESTAMP,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE CASCADE,
    FOREIGN KEY (list_id) REFERENCES list(list_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE voting_machine (
    machine_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    vendor VARCHAR(80),
    model VARCHAR(80),
    serial_no VARCHAR(80) UNIQUE NOT NULL,
    type ENUM('Electronic', 'PaperAssist'),
    firmware_ver VARCHAR(40),
    status ENUM('Ready', 'InUse', 'Fault', 'Decommissioned') NOT NULL,
    seal_no VARCHAR(40)
) ENGINE=InnoDB;

CREATE TABLE ballot (
    ballot_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    zone_id CHAR(36) NOT NULL,
    design_version INT,
    security_features_json JSON,
    type ENUM('Paper', 'Electronic') NOT NULL,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT,
    FOREIGN KEY (zone_id) REFERENCES electoral_zone(zone_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE vote_batch (
    batch_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    station_id CHAR(36) NOT NULL,
    opened_ts TIMESTAMP NULL,
    closed_ts TIMESTAMP NULL,
    batch_no INT,
    sealed_bag_no VARCHAR(40) UNIQUE,
    UNIQUE(station_id, batch_no),
    FOREIGN KEY (station_id) REFERENCES polling_station(station_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE vote (
    vote_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    batch_id CHAR(36) NOT NULL,
    ballot_id CHAR(36) NOT NULL,
    list_id CHAR(36),
    preferential_candidate_id CHAR(36),
    recorded_ts TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    method ENUM('Paper', 'Electronic', 'Assisted'),
    is_valid BOOLEAN,
    invalid_reason VARCHAR(120) NULL,
    voter_age_at_vote INT,
    voter_gender ENUM('M', 'F', 'Other'),
    voter_religion VARCHAR(60),
    voter_district CHAR(36),
    voter_city CHAR(36),
    FOREIGN KEY (batch_id) REFERENCES vote_batch(batch_id) ON DELETE RESTRICT,
    FOREIGN KEY (ballot_id) REFERENCES ballot(ballot_id) ON DELETE RESTRICT,
    FOREIGN KEY (list_id) REFERENCES list(list_id) ON DELETE SET NULL,
    FOREIGN KEY (preferential_candidate_id) REFERENCES candidate(candidate_id) ON DELETE SET NULL,
    FOREIGN KEY (voter_district) REFERENCES district(district_id) ON DELETE SET NULL,
    FOREIGN KEY (voter_city) REFERENCES city(city_id) ON DELETE SET NULL,
    CONSTRAINT chk_pref_requires_list CHECK (preferential_candidate_id IS NULL OR list_id IS NOT NULL)
) ENGINE=InnoDB;

CREATE TABLE count_record (
    count_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    batch_id CHAR(36) NOT NULL,
    list_votes_json JSON,
    candidate_pref_votes_json JSON,
    invalid_count INT,
    remarks TEXT,
    signed_protocol_url VARCHAR(250),
    FOREIGN KEY (batch_id) REFERENCES vote_batch(batch_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE result (
    result_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    scope ENUM('Station', 'Center', 'District', 'Zone', 'National') NOT NULL,
    zone_id CHAR(36),
    district_id CHAR(36),
    aggregate_json JSON,
    turnout_pct DECIMAL(5,2),
    published_ts TIMESTAMP NULL,
    status ENUM('Prelim', 'Official') NOT NULL,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT,
    FOREIGN KEY (zone_id) REFERENCES electoral_zone(zone_id) ON DELETE RESTRICT,
    FOREIGN KEY (district_id) REFERENCES district(district_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE result_history (
    hist_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    result_id CHAR(36) NOT NULL,
    version_no INT NOT NULL,
    snapshot_ts TIMESTAMP NOT NULL,
    snapshot_hash VARCHAR(64),
    changed_by_user_id CHAR(36),
    change_log TEXT,
    FOREIGN KEY (result_id) REFERENCES result(result_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE result_audit (
    audit_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    result_id CHAR(36) NOT NULL,
    audit_type ENUM('Random', 'RiskLimiting', 'Recount', 'Forensic') NOT NULL,
    sample_size INT,
    findings_json JSON,
    auditor_org VARCHAR(150),
    signed_report_url VARCHAR(250),
    FOREIGN KEY (result_id) REFERENCES result(result_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================================
-- Section 6: Campaign Finance & Materials
-- =============================================================================

CREATE TABLE donor (
    donor_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    type ENUM('Person', 'Org') NOT NULL,
    name VARCHAR(150) NOT NULL,
    nat_id_or_regno VARCHAR(40),
    country VARCHAR(100),
    phone VARCHAR(40),
    email VARCHAR(150)
) ENGINE=InnoDB;

CREATE TABLE donation (
    donation_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    donor_id CHAR(36) NOT NULL,
    candidate_id CHAR(36) NULL,
    list_id CHAR(36) NULL,
    party_id CHAR(36) NULL,
    amount DECIMAL(14,2) NOT NULL,
    currency CHAR(3) NOT NULL,
    method ENUM('Cash', 'Bank', 'Online', 'InKind'),
    date_received DATE,
    is_anonymous BOOLEAN DEFAULT FALSE,
    compliance_status ENUM('Pending', 'Compliant', 'Breach'),
    notes TEXT,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT,
    FOREIGN KEY (donor_id) REFERENCES donor(donor_id) ON DELETE RESTRICT,
    FOREIGN KEY (candidate_id) REFERENCES candidate(candidate_id) ON DELETE SET NULL,
    FOREIGN KEY (list_id) REFERENCES list(list_id) ON DELETE SET NULL,
    FOREIGN KEY (party_id) REFERENCES party(party_id) ON DELETE SET NULL,
    CONSTRAINT chk_donation_subject CHECK (
        (candidate_id IS NOT NULL) +
        (list_id IS NOT NULL) +
        (party_id IS NOT NULL) = 1
    )
) ENGINE=InnoDB;

CREATE TABLE campaign_material (
    material_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    subject_type ENUM('Candidate', 'List', 'Party') NOT NULL,
    subject_id CHAR(36) NOT NULL,
    type ENUM('Poster', 'Flyer', 'Video', 'Social', 'Billboard') NOT NULL,
    url_or_hash VARCHAR(250),
    approved BOOLEAN,
    approval_ts TIMESTAMP NULL,
    takedown_ts TIMESTAMP NULL,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE campaign_event (
    event_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    subject_type ENUM('Candidate', 'List', 'Party') NOT NULL,
    subject_id CHAR(36) NOT NULL,
    name VARCHAR(150) NOT NULL,
    start_ts TIMESTAMP NULL,
    end_ts TIMESTAMP NULL,
    venue VARCHAR(200),
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================================
-- Section 7: Public Sphere: Debates, Media, Surveys
-- =============================================================================

CREATE TABLE debate (
    debate_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    topic VARCHAR(200) NOT NULL,
    host_org VARCHAR(150),
    venue VARCHAR(200),
    start_ts TIMESTAMP NULL,
    end_ts TIMESTAMP NULL,
    broadcast_url VARCHAR(250),
    status ENUM('Scheduled', 'Completed', 'Cancelled'),
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE debate_participant (
    deb_part_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    debate_id CHAR(36) NOT NULL,
    candidate_id CHAR(36),
    role ENUM('Speaker', 'Moderator') NOT NULL,
    FOREIGN KEY (debate_id) REFERENCES debate(debate_id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidate(candidate_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE media_report (
    media_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    outlet_name VARCHAR(150),
    headline VARCHAR(250),
    url VARCHAR(250),
    publish_ts TIMESTAMP NULL,
    sentiment ENUM('Neg', 'Neu', 'Pos'),
    tags_json JSON,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE survey (
    survey_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    title VARCHAR(200),
    org VARCHAR(150),
    methodology VARCHAR(200),
    sample_size INT,
    field_start DATE,
    field_end DATE,
    margin_error DECIMAL(4,2),
    url VARCHAR(250),
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE survey_result (
    surv_res_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    survey_id CHAR(36) NOT NULL,
    zone_id CHAR(36),
    subject_type ENUM('Candidate', 'List', 'Party') NOT NULL,
    subject_id CHAR(36) NOT NULL,
    metric ENUM('Intent', 'Approval'),
    value_pct DECIMAL(5,2),
    FOREIGN KEY (survey_id) REFERENCES survey(survey_id) ON DELETE CASCADE,
    FOREIGN KEY (zone_id) REFERENCES electoral_zone(zone_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================================================
-- Section 8: Complaints, Adjudication & Observation
-- =============================================================================

CREATE TABLE complaint (
    complaint_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36) NOT NULL,
    filed_by_type ENUM('Voter', 'Candidate', 'List', 'Observer', 'Staff') NOT NULL,
    filed_by_ref CHAR(36),
    station_id CHAR(36),
    filed_ts TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    category ENUM('Fraud', 'Violence', 'Intimidation', 'Procedural', 'Equipment', 'Other'),
    description TEXT,
    evidence_url VARCHAR(250),
    status ENUM('Received', 'UnderReview', 'Resolved', 'Escalated'),
    priority ENUM('Low', 'Medium', 'High', 'Critical'),
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT,
    FOREIGN KEY (station_id) REFERENCES polling_station(station_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE adjudication (
    adj_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    complaint_id CHAR(36) NOT NULL,
    body ENUM('StationCmte', 'DistrictCmte', 'NationalCmte', 'Court'),
    decision VARCHAR(200),
    decision_ts TIMESTAMP NULL,
    notes TEXT,
    attachments_url VARCHAR(250),
    FOREIGN KEY (complaint_id) REFERENCES complaint(complaint_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE observer_mission (
    mission_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    org_name VARCHAR(150) NOT NULL,
    type ENUM('Domestic', 'International'),
    accred_decree_no VARCHAR(60),
    contact_email VARCHAR(150)
) ENGINE=InnoDB;

CREATE TABLE observer_accreditation (
    obs_acc_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    mission_id CHAR(36) NOT NULL,
    badge_no VARCHAR(40) UNIQUE,
    holder_name VARCHAR(150),
    valid_from TIMESTAMP NULL,
    valid_to TIMESTAMP NULL,
    FOREIGN KEY (mission_id) REFERENCES observer_mission(mission_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE observer_report (
    obs_report_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    mission_id CHAR(36) NOT NULL,
    election_id CHAR(36) NOT NULL,
    scope ENUM('Station', 'District', 'Zone', 'National'),
    submitted_ts TIMESTAMP NULL,
    findings_json JSON,
    scorecards_json JSON,
    url VARCHAR(250),
    FOREIGN KEY (mission_id) REFERENCES observer_mission(mission_id) ON DELETE RESTRICT,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =============================================================================
-- Section 9: Notifications & Security
-- =============================================================================

CREATE TABLE notification (
    notif_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    election_id CHAR(36),
    audience ENUM('Voter', 'Candidate', 'List', 'Staff', 'Observer', 'All'),
    channel ENUM('SMS', 'Email', 'Push', 'Letter'),
    subject VARCHAR(200),
    body TEXT,
    scheduled_ts TIMESTAMP NULL,
    sent_ts TIMESTAMP NULL,
    status ENUM('Planned', 'Sent', 'Failed'),
    stats_json JSON,
    FOREIGN KEY (election_id) REFERENCES election(election_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `user` (
    user_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    username VARCHAR(60) UNIQUE NOT NULL,
    password_hash VARCHAR(120) NOT NULL,
    full_name VARCHAR(150),
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(40),
    status ENUM('Active', 'Suspended') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB;

CREATE TABLE role (
    role_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    code VARCHAR(40) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE role_assignment (
    role_asg_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    user_id CHAR(36) NOT NULL,
    role_id CHAR(36) NOT NULL,
    start_ts TIMESTAMP NULL,
    end_ts TIMESTAMP NULL,
    UNIQUE(user_id, role_id),
    FOREIGN KEY (user_id) REFERENCES `user`(user_id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES role(role_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE permission (
    perm_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    code VARCHAR(60) UNIQUE NOT NULL,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE role_permission (
    role_perm_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    role_id CHAR(36) NOT NULL,
    perm_id CHAR(36) NOT NULL,
    UNIQUE(role_id, perm_id),
    FOREIGN KEY (role_id) REFERENCES role(role_id) ON DELETE CASCADE,
    FOREIGN KEY (perm_id) REFERENCES permission(perm_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE system_audit_log (
    log_id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
    user_id CHAR(36),
    action VARCHAR(120) NOT NULL,
    entity VARCHAR(80),
    entity_id CHAR(36),
    ts TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ip_addr VARCHAR(45),
    details_json JSON,
    FOREIGN KEY (user_id) REFERENCES `user`(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================================================
-- End of Schema
-- =============================================================================