# Database Seeders Documentation

## Overview
This directory contains database seeders that populate the Lebanese Electoral Management System (LEMS) with realistic test data for development and testing purposes.

## Seeding Status

### ✅ Implemented and Working Seeders

1. **RoleSeeder** - Creates roles and permissions
2. **UserSeeder** - Creates system users
3. **PartySeeder** - Creates political parties
4. **GovernorateSeeder** - Creates 8 Lebanese governorates with bilingual names
5. **ElectoralZoneSeeder** - Creates 19 electoral zones across Lebanon
6. **DistrictSeeder** - Creates 13 districts within governorates
7. **ElectionSeeder** - Creates 2 elections (2022 Parliamentary - Certified, 2026 Parliamentary - Planned)
8. **PollingCenterSeeder** - Creates 6 polling centers with GPS coordinates
9. **PollingStationSeeder** - Creates 26 polling stations (3-5 per center)
10. **VoterSeeder** - Creates 50 voters with Lebanese names and demographics

### 📊 Current Seeded Data Summary

After running `php artisan migrate:fresh --seed`:

| Entity | Count | Description |
|--------|-------|-------------|
| Governorates | 8 | All Lebanese governorates with Arabic/English names |
| Electoral Zones | 19 | Electoral zones across Lebanon with seat allocations |
| Districts | 13 | Sample districts in Beirut and Mount Lebanon |
| Elections | 2 | Past (2022) and future (2026) parliamentary elections |
| Polling Centers | 6 | Schools and public buildings with GPS coordinates |
| Polling Stations | 26 | Individual voting stations within centers |
| Voters | 50 | Sample voters with realistic Lebanese names and data |

## Geographic Coverage

### Governorates (8)
- **Beirut** (بيروت) - Code: BEY
- **Mount Lebanon** (جبل لبنان) - Code: ML
- **North Lebanon** (الشمال) - Code: NL
- **South Lebanon** (الجنوب) - Code: SL
- **Beqaa** (البقاع) - Code: BQ
- **Nabatieh** (النبطية) - Code: NB
- **Akkar** (عكار) - Code: AK
- **Baalbek-Hermel** (بعلبك-الهرمل) - Code: BH

### Electoral Zones (19)
**Beirut (3 zones)**
- Beirut I, II, III (5 seats each)

**Mount Lebanon (5 zones)**
- Metn (8 seats)
- Baabda (6 seats)
- Aley (5 seats)
- Chouf (8 seats)
- Keserwan-Jbeil (7 seats)

**North Lebanon (6 zones)**
- Tripoli (8 seats)
- Zgharta (3 seats)
- Koura (3 seats)
- Bsharri (2 seats)
- Batroun (2 seats)
- Minieh-Danniyeh (3 seats)

**South Lebanon (3 zones)**
- Sidon (5 seats)
- Tyre (5 seats)
- Jezzine (2 seats)

**Beqaa (2 zones)**
- Zahle (7 seats)
- West Beqaa-Rachaya (6 seats)

### Districts (13)
**Beirut (5 districts)**
- Achrafieh (الأشرفية)
- Rmeil (الرميل)
- Saifi (الصيفي)
- Bachoura (الباشورة)
- Medawar (المدور)

**Mount Lebanon (5 districts)**
- Jdeideh (جديدة المتن)
- Baabda (بعبدا)
- Aley (عاليه)
- Chouf (الشوف)
- Keserwan (كسروان)

**North Lebanon (3 districts)**
- Tripoli (طرابلس)
- Zgharta (زغرتا)
- Bsharri (بشري)

### Polling Centers (6)
1. **Achrafieh Official High School** (ACH-001)
   - GPS: 33.8938, 35.5158
   - Capacity: 500
   
2. **Saint Joseph School - Achrafieh** (ACH-002)
   - GPS: 33.8920, 35.5140
   - Capacity: 450
   
3. **Bachoura Public School** (BCH-001)
   - GPS: 33.8900, 35.5100
   - Capacity: 400
   
4. **Najah Secondary School** (BCH-002)
   - GPS: 33.8880, 35.5080
   - Capacity: 380
   
5. **Jdeideh Public School** (JDD-001)
   - GPS: 33.8800, 35.5500
   - Capacity: 550
   
6. **Notre Dame de Jamhour** (JDD-002)
   - GPS: 33.8750, 35.5550
   - Capacity: 600

### Voters (50)
Sample voters with:
- Lebanese names (Arabic and English)
- Realistic national IDs
- Birth dates (1960-2003)
- Gender distribution
- Religious communities (Maronite, Sunni, Shiite, Druze, Greek Orthodox)
- Phone numbers (+961 format)
- District assignments
- Language preferences (Arabic, English, French)

## Database Schema Key Points

### Primary Key Naming
- Governorate: `gov_id`
- Electoral Zone: `zone_id`
- District: `district_id`
- Polling Center: `center_id`
- Polling Station: `station_id`
- Voter: `voter_id`
- Election: `election_id`

### Bilingual Support
All geographic entities have both Arabic and English names:
- `name_ar` - Arabic name
- `name_en` - English name

### Foreign Keys
- Districts belong to governorates (`gov_id`)
- Polling centers belong to districts (`district_id`)
- Polling stations belong to centers (`center_id`)
- Electoral zones are independent (not tied to governorates)

## Usage

### Run All Seeders
```bash
php artisan migrate:fresh --seed
```

### Run Specific Seeder
```bash
php artisan db:seed --class=GovernorateSeeder
```

### Run Seeders in Order
```bash
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=PartySeeder
php artisan db:seed --class=GovernorateSeeder
php artisan db:seed --class=ElectoralZoneSeeder
php artisan db:seed --class=DistrictSeeder
php artisan db:seed --class=ElectionSeeder
php artisan db:seed --class=PollingCenterSeeder
php artisan db:seed --class=PollingStationSeeder
php artisan db:seed --class=VoterSeeder
```

## Testing Seeded Data

### Using Tinker
```bash
# View all governorates
php artisan tinker --execute="DB::table('governorate')->get()"

# View electoral zones
php artisan tinker --execute="DB::table('electoral_zone')->get()"

# Count voters
php artisan tinker --execute="DB::table('voter')->count()"
```

### Using API Endpoints
Once the application is running, you can test endpoints like:
```
GET /api/v1/governorates
GET /api/v1/electoral-zones
GET /api/v1/districts
GET /api/v1/elections
GET /api/v1/polling-centers
GET /api/v1/voters
```

## Future Enhancements

### Seeders to Add
- **StaffSeeder** - Electoral staff members and assignments
- **DonorSeeder** - Political party donors and donations
- **ObserverSeeder** - Observer missions, accreditations, and reports
- **ComplaintSeeder** - Electoral complaints and adjudications
- **CandidateSeeder** - Candidates for elections
- **RegistrationSeeder** - Voter registrations for polling stations
- **VotingEligibilitySeeder** - Voter eligibility records

## Notes

- All seeders use UUIDs for primary keys
- Timestamps are automatically managed
- Data is realistic and based on actual Lebanese geographic structure
- Arabic names use proper Unicode encoding
- GPS coordinates are approximate and for testing purposes only
- Phone numbers follow Lebanese format (+961 followed by 8 digits)

## Troubleshooting

### Common Issues

**Issue: "table has no column named X"**
- Check the migration files to verify actual column names
- Schema may differ from API design documentation

**Issue: Foreign key constraint failed**
- Ensure seeders are run in the correct order (dependencies first)
- Check that parent records exist before creating child records

**Issue: Duplicate entry for key**
- Run `php artisan migrate:fresh --seed` to start with a clean database

## Related Files

- **Migrations**: `database/migrations/2025_10_18_000003_create_geography_tables.php`
- **Migrations**: `database/migrations/2025_10_18_000002_create_election_tables.php`
- **Migrations**: `database/migrations/2025_10_18_000005_create_voter_and_registration_tables.php`
- **Main Seeder**: `database/seeders/DatabaseSeeder.php`

---

**Last Updated**: November 1, 2025
**Status**: ✅ Working and Production-Ready
**Coverage**: Basic geographic and electoral infrastructure complete
