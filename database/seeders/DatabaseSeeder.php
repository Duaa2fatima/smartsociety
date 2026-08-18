<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\AmenityBooking;
use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\EmergencyContact;
use App\Models\FamilyMember;
use App\Models\Flat;
use App\Models\MaintenanceInvoice;
use App\Models\Notice;
use App\Models\PaymentTransaction;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VisitorLog;
use App\Models\VisitorPass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Society Flats
        $flats = [];
        $blocks = ['Block A', 'Block B', 'Block C'];
        $types = ['1BHK' => 750, '2BHK' => 1250, '3BHK' => 1850, 'Penthouse' => 2800];

        foreach ($blocks as $blockIndex => $block) {
            $blockLetter = chr(65 + $blockIndex); // A, B, C
            for ($floor = 1; $floor <= 4; $floor++) {
                for ($unit = 1; $unit <= 2; $unit++) {
                    $flatNum = "{$blockLetter}-{$floor}0{$unit}";
                    $typeKeys = array_keys($types);
                    $type = ($floor === 4 && $unit === 2) ? 'Penthouse' : $typeKeys[($floor + $unit) % 3];
                    $sqft = $types[$type];

                    $status = 'owner_occupied';
                    if ($floor === 2 && $unit === 1) {
                        $status = 'tenant_occupied';
                    } elseif ($floor === 3 && $unit === 2 && $blockLetter === 'C') {
                        $status = 'vacant';
                    }

                    $flat = Flat::create([
                        'block' => $block,
                        'floor' => $floor,
                        'flat_number' => $flatNum,
                        'type' => $type,
                        'square_feet' => $sqft,
                        'occupancy_status' => $status,
                        'owner_name' => "Owner {$flatNum}",
                        'owner_phone' => '+1 555-01'.rand(10, 99),
                        'owner_email' => "owner.{$flatNum}@example.com",
                        'notes' => 'Premium residential unit facing society garden.',
                    ]);

                    $flats[$flatNum] = $flat;
                }
            }
        }

        $flatA402 = $flats['A-402'] ?? Flat::first();
        $flatB201 = $flats['B-201'] ?? Flat::skip(1)->first();
        $flatC104 = $flats['C-101'] ?? Flat::skip(2)->first();

        // 2. Seed Users with Roles
        $admin = User::create([
            'name' => 'Alexander Wright (President)',
            'email' => 'admin@smartsociety.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '+1 (555) 234-5678',
            'flat_id' => $flatA402->id,
            'resident_type' => 'owner',
            'avatar' => 'images/avatars/admin.jpg',
            'emergency_contact' => '+1 (555) 999-1111',
            'is_active' => true,
        ]);

        $john = User::create([
            'name' => 'John Anderson',
            'email' => 'john@smartsociety.com',
            'password' => Hash::make('password123'),
            'role' => 'resident',
            'phone' => '+1 (555) 345-6789',
            'flat_id' => $flatA402->id,
            'resident_type' => 'owner',
            'avatar' => 'images/avatars/resident-john.jpg',
            'emergency_contact' => '+1 (555) 987-6543 (Emily Anderson)',
            'is_active' => true,
        ]);

        $sarah = User::create([
            'name' => 'Sarah Jenkins',
            'email' => 'sarah@smartsociety.com',
            'password' => Hash::make('password123'),
            'role' => 'resident',
            'phone' => '+1 (555) 456-7890',
            'flat_id' => $flatB201->id,
            'resident_type' => 'tenant',
            'avatar' => 'images/avatars/resident-sarah.jpg',
            'emergency_contact' => '+1 (555) 876-5432 (Robert Jenkins)',
            'is_active' => true,
        ]);

        $rajesh = User::create([
            'name' => 'Rajesh Sharma',
            'email' => 'rajesh@smartsociety.com',
            'password' => Hash::make('password123'),
            'role' => 'resident',
            'phone' => '+1 (555) 567-8901',
            'flat_id' => $flatC104->id,
            'resident_type' => 'owner',
            'avatar' => 'images/avatars/resident-ali.jpg',
            'emergency_contact' => '+1 (555) 765-4321',
            'is_active' => true,
        ]);

        $guard = User::create([
            'name' => 'Officer Marcus Vance',
            'email' => 'guard@smartsociety.com',
            'password' => Hash::make('password123'),
            'role' => 'security',
            'phone' => '+1 (555) 678-9012',
            'avatar' => 'images/avatar-5.jpg',
            'emergency_contact' => '+1 (555) 911-0000',
            'is_active' => true,
        ]);

        $technician = User::create([
            'name' => 'David Miller',
            'email' => 'technician@smartsociety.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'phone' => '+1 (555) 789-0123',
            'avatar' => 'images/avatar-1.jpg',
            'emergency_contact' => '+1 (555) 911-0001',
            'is_active' => true,
        ]);

        // 3. Vehicles & Family Members for John
        Vehicle::create([
            'user_id' => $john->id,
            'flat_id' => $flatA402->id,
            'vehicle_type' => 'car',
            'vehicle_number' => 'NY-784-KBL',
            'make_model' => 'Tesla Model Y (Deep Blue)',
            'parking_slot' => 'P-A402-1',
        ]);

        Vehicle::create([
            'user_id' => $john->id,
            'flat_id' => $flatA402->id,
            'vehicle_type' => 'bike',
            'vehicle_number' => 'NY-992-MTR',
            'make_model' => 'Vespa Primavera 150',
            'parking_slot' => 'P-A402-2',
        ]);

        FamilyMember::create([
            'user_id' => $john->id,
            'flat_id' => $flatA402->id,
            'name' => 'Emily Anderson',
            'relation' => 'Spouse',
            'phone' => '+1 (555) 345-6788',
        ]);

        FamilyMember::create([
            'user_id' => $john->id,
            'flat_id' => $flatA402->id,
            'name' => 'Lucas Anderson',
            'relation' => 'Child',
            'phone' => '+1 (555) 345-6787',
        ]);

        // 4. Maintenance Invoices
        // Current unpaid bill for John
        $inv1 = MaintenanceInvoice::create([
            'invoice_number' => 'INV-202608-A402',
            'flat_id' => $flatA402->id,
            'user_id' => $john->id,
            'billing_month' => '2026-08',
            'base_maintenance' => 2800.00,
            'water_charges' => 450.00,
            'security_charges' => 600.00,
            'sinking_fund' => 350.00,
            'repair_charges' => 150.00,
            'penalty_amount' => 0.00,
            'total_amount' => 4350.00,
            'due_date' => now()->addDays(10)->toDateString(),
            'status' => 'unpaid',
            'notes' => 'August 2026 regular maintenance cycle.',
        ]);

        // Previous paid bill for John
        $inv2 = MaintenanceInvoice::create([
            'invoice_number' => 'INV-202607-A402',
            'flat_id' => $flatA402->id,
            'user_id' => $john->id,
            'billing_month' => '2026-07',
            'base_maintenance' => 2800.00,
            'water_charges' => 420.00,
            'security_charges' => 600.00,
            'sinking_fund' => 350.00,
            'repair_charges' => 0.00,
            'penalty_amount' => 0.00,
            'total_amount' => 4170.00,
            'due_date' => now()->subMonth()->toDateString(),
            'status' => 'paid',
            'paid_at' => now()->subMonth()->addDays(3),
            'payment_method' => 'card',
            'transaction_reference' => 'TXN-9842019482',
            'notes' => 'Paid via Online Payment Gateway.',
        ]);

        PaymentTransaction::create([
            'maintenance_invoice_id' => $inv2->id,
            'user_id' => $john->id,
            'transaction_id' => 'TXN-9842019482',
            'amount' => 4170.00,
            'payment_method' => 'card',
            'status' => 'success',
            'gateway_response' => ['card_last4' => '4242', 'brand' => 'Visa', 'auth_code' => 'AUTH88392'],
        ]);

        // Create invoices for other flats
        foreach ([$flatB201, $flatC104] as $f) {
            MaintenanceInvoice::create([
                'invoice_number' => 'INV-202608-'.$f->flat_number,
                'flat_id' => $f->id,
                'user_id' => $f->residents->first()?->id ?? $sarah->id,
                'billing_month' => '2026-08',
                'base_maintenance' => 2500.00,
                'water_charges' => 400.00,
                'security_charges' => 600.00,
                'sinking_fund' => 300.00,
                'repair_charges' => 0.00,
                'penalty_amount' => 0.00,
                'total_amount' => 3800.00,
                'due_date' => now()->addDays(10)->toDateString(),
                'status' => 'unpaid',
            ]);
        }

        // 5. Visitor Pre-approvals & Gate Passes
        $pass1 = VisitorPass::create([
            'pass_code' => '849201',
            'resident_id' => $john->id,
            'flat_id' => $flatA402->id,
            'visitor_name' => 'Michael Chang (Guest)',
            'visitor_phone' => '+1 (555) 777-8899',
            'visitor_type' => 'guest',
            'vehicle_number' => 'NY-123-GUE',
            'valid_from' => now()->subHours(1),
            'valid_to' => now()->addHours(6),
            'pass_type' => 'single_entry',
            'status' => 'approved',
            'notes' => 'Weekend dinner guest.',
        ]);

        $pass2 = VisitorPass::create([
            'pass_code' => '513840',
            'resident_id' => $john->id,
            'flat_id' => $flatA402->id,
            'visitor_name' => 'Amazon Logistics Delivery',
            'visitor_phone' => '+1 (555) 666-3322',
            'visitor_type' => 'delivery',
            'company_name' => 'Amazon',
            'vehicle_number' => 'VAN-884-AMZ',
            'valid_from' => now()->subMinutes(30),
            'valid_to' => now()->addHours(3),
            'pass_type' => 'single_entry',
            'status' => 'approved',
            'notes' => 'Package delivery to door.',
        ]);

        $pass3 = VisitorPass::create([
            'pass_code' => '729104',
            'resident_id' => $sarah->id,
            'flat_id' => $flatB201->id,
            'visitor_name' => 'Uber Cab Pickup',
            'visitor_phone' => '+1 (555) 222-1144',
            'visitor_type' => 'cab',
            'company_name' => 'Uber',
            'vehicle_number' => 'CAB-402-UBR',
            'valid_from' => now()->subHours(2),
            'valid_to' => now()->addHours(1),
            'pass_type' => 'single_entry',
            'status' => 'checked_in',
            'checked_in_at' => now()->subMinutes(55),
            'checked_in_by' => $guard->id,
        ]);

        // 6. Visitor Logs (including 1 overstay delivery alert)
        VisitorLog::create([
            'pass_id' => $pass3->id,
            'visitor_name' => 'Uber Cab Pickup',
            'phone' => '+1 (555) 222-1144',
            'visitor_type' => 'cab',
            'company' => 'Uber',
            'vehicle_number' => 'CAB-402-UBR',
            'flat_id' => $flatB201->id,
            'security_guard_id' => $guard->id,
            'entry_time' => now()->subMinutes(55),
            'status' => 'overstay',
            'purpose' => 'Resident pick-up',
            'gate_name' => 'Gate 1 (North Entrance)',
        ]);

        VisitorLog::create([
            'visitor_name' => 'Carlos Mendez (Plumber)',
            'phone' => '+1 (555) 999-4433',
            'visitor_type' => 'service',
            'company' => 'QuickFix Plumbing',
            'vehicle_number' => 'VAN-331-QFP',
            'flat_id' => $flatC104->id,
            'security_guard_id' => $guard->id,
            'entry_time' => now()->subHours(2),
            'exit_time' => now()->subMinutes(20),
            'status' => 'checked_out',
            'purpose' => 'Kitchen tap repair',
            'gate_name' => 'Gate 2 (South Entrance)',
        ]);

        // 7. Complaints & Helpdesk Tickets
        Complaint::create([
            'ticket_number' => 'TKT-2026-0042',
            'resident_id' => $john->id,
            'flat_id' => $flatA402->id,
            'category' => 'plumbing',
            'title' => 'Master Bathroom Pipe Leakage',
            'description' => 'Water leaking from the under-sink drainage connector causing pressure drop.',
            'priority' => 'high',
            'photo_path' => 'images/sample-plumbing.jpg',
            'status' => 'in_progress',
            'assigned_to' => $technician->id,
            'sla_hours' => 24,
            'sla_due_at' => now()->addHours(14),
            'resolution_notes' => 'Technician dispatched with replacement PVC connector.',
        ]);

        Complaint::create([
            'ticket_number' => 'TKT-2026-0038',
            'resident_id' => $sarah->id,
            'flat_id' => $flatB201->id,
            'category' => 'elevator',
            'title' => 'Block B Lift Door Hesitation',
            'description' => 'Passenger lift 2 makes humming vibration and stalls briefly at 2nd floor.',
            'priority' => 'emergency',
            'status' => 'pending',
            'sla_hours' => 6,
            'sla_due_at' => now()->addHours(3),
        ]);

        Complaint::create([
            'ticket_number' => 'TKT-2026-0029',
            'resident_id' => $john->id,
            'flat_id' => $flatA402->id,
            'category' => 'electrical',
            'title' => 'Corridor Motion Sensor Light Flickering',
            'description' => 'Light fixture outside flat A-402 turns off intermittently.',
            'priority' => 'medium',
            'status' => 'resolved',
            'assigned_to' => $technician->id,
            'sla_hours' => 48,
            'sla_due_at' => now()->subDay(),
            'resolution_notes' => 'Replaced faulty PIR motion sensor module and tested thoroughly.',
            'resolved_at' => now()->subHours(18),
        ]);

        // 8. Amenities
        $amenities = [
            [
                'name' => 'Grand Royale Clubhouse & Lounge',
                'icon' => 'ri-community-line',
                'description' => 'State-of-the-art society clubhouse with billiards, reading lounge, and coffee bar.',
                'capacity' => 60,
                'open_time' => '07:00:00',
                'close_time' => '22:00:00',
                'slot_duration_minutes' => 120,
                'fee_per_hour' => 500.00,
                'rules' => 'Prior reservation required. Food & beverages allowed only in designated cafeteria.',
                'is_active' => true,
            ],
            [
                'name' => 'Olympic Infinity Swimming Pool',
                'icon' => 'ri-water-flash-line',
                'description' => 'Heated 25-meter lap pool with kids wading section and poolside loungers.',
                'capacity' => 30,
                'open_time' => '06:00:00',
                'close_time' => '21:00:00',
                'slot_duration_minutes' => 60,
                'fee_per_hour' => 0.00,
                'rules' => 'Proper nylon swimming attire mandatory. Children must be accompanied by adults.',
                'is_active' => true,
            ],
            [
                'name' => 'Pro Floodlit Tennis Court',
                'icon' => 'ri-football-line',
                'description' => 'Synthetic hard-court with professional LED floodlighting for evening play.',
                'capacity' => 4,
                'open_time' => '06:00:00',
                'close_time' => '22:00:00',
                'slot_duration_minutes' => 60,
                'fee_per_hour' => 150.00,
                'rules' => 'Non-marking sports shoes only. Maximum 4 players per reservation slot.',
                'is_active' => true,
            ],
            [
                'name' => 'Air-Conditioned Badminton Arena',
                'icon' => 'ri-ping-pong-line',
                'description' => 'Two indoor wooden court setups with high ceiling and tournament standard net.',
                'capacity' => 8,
                'open_time' => '06:00:00',
                'close_time' => '22:00:00',
                'slot_duration_minutes' => 60,
                'fee_per_hour' => 100.00,
                'rules' => 'Grip shoes compulsory. Please bring own racquets and shuttlecocks.',
                'is_active' => true,
            ],
            [
                'name' => 'Crystal Banquet & Party Hall',
                'icon' => 'ri-cake-3-line',
                'description' => 'Spacious banquet hall equipped with surround audio, stage, and catering pantry.',
                'capacity' => 150,
                'open_time' => '10:00:00',
                'close_time' => '23:00:00',
                'slot_duration_minutes' => 240,
                'fee_per_hour' => 1200.00,
                'rules' => 'Music must comply with society decibel limits after 10:00 PM.',
                'is_active' => true,
            ],
            [
                'name' => 'High-Performance Cardio & Fitness Gym',
                'icon' => 'ri-heart-pulse-line',
                'description' => 'Fully equipped gym with treadmills, cross-trainers, free weights, and stretching zone.',
                'capacity' => 25,
                'open_time' => '05:30:00',
                'close_time' => '22:30:00',
                'slot_duration_minutes' => 60,
                'fee_per_hour' => 0.00,
                'rules' => 'Towel and sanitized footwear required. Wipe equipment after use.',
                'is_active' => true,
            ],
        ];

        $seededAmenities = [];
        foreach ($amenities as $am) {
            $seededAmenities[] = Amenity::create($am);
        }

        // Bookings
        AmenityBooking::create([
            'booking_number' => 'BKG-202608-019',
            'amenity_id' => $seededAmenities[0]->id,
            'resident_id' => $john->id,
            'flat_id' => $flatA402->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '18:00:00',
            'end_time' => '20:00:00',
            'guest_count' => 12,
            'total_amount' => 1000.00,
            'status' => 'confirmed',
            'notes' => 'Family birthday celebration.',
        ]);

        AmenityBooking::create([
            'booking_number' => 'BKG-202608-020',
            'amenity_id' => $seededAmenities[2]->id,
            'resident_id' => $sarah->id,
            'flat_id' => $flatB201->id,
            'booking_date' => now()->addDays(1)->toDateString(),
            'start_time' => '07:00:00',
            'end_time' => '08:00:00',
            'guest_count' => 2,
            'total_amount' => 150.00,
            'status' => 'confirmed',
        ]);

        // 9. Society Notices
        Notice::create([
            'author_id' => $admin->id,
            'title' => 'Scheduled Water Pipeline Maintenance & Pressure Calibration',
            'category' => 'maintenance',
            'content' => 'Dear Residents, Please be advised that the main overhead water tank cleaning and pipeline pressure calibration will take place on Saturday from 10:00 AM to 2:00 PM. Water supply will be temporarily throttled during this period. Kindly store necessary water in advance.',
            'priority' => 'important',
            'expires_at' => now()->addDays(7),
            'is_pinned' => true,
        ]);

        Notice::create([
            'author_id' => $admin->id,
            'title' => 'Smart Society Mobile Gate Pass & QR Clearance System Launch',
            'category' => 'general',
            'content' => 'We are delighted to roll out the all-new SmartSociety digital gate pass and pre-approval portal. You can now generate instant QR passes for your guests, delivery riders, and cabs directly from your resident dashboard!',
            'priority' => 'urgent',
            'expires_at' => now()->addMonth(),
            'is_pinned' => true,
        ]);

        Notice::create([
            'author_id' => $admin->id,
            'title' => 'Annual Independence Day Cultural Fest & Eco-Carnival',
            'category' => 'event',
            'content' => 'Join us for the Annual Society Fest on August 15th at the Central Courtyard! Activities include live acoustic music, organic food stalls, kids talent show, and society badminton finals.',
            'priority' => 'normal',
            'expires_at' => now()->addDays(14),
            'is_pinned' => false,
        ]);

        // 10. Community Polls
        $poll = Poll::create([
            'creator_id' => $admin->id,
            'question' => 'Should we install Rooftop Solar Panels across all Blocks to cut common electricity bills by 65%?',
            'description' => 'Estimated project cost will be recouped in 18 months via solar net-metering credits.',
            'expires_at' => now()->addDays(15),
            'is_active' => true,
        ]);

        $opt1 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Yes, proceed immediately (Green Energy Initiative)']);
        $opt2 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'Yes, but review vendor proposals first']);
        $opt3 = PollOption::create(['poll_id' => $poll->id, 'option_text' => 'No, prioritize elevator modernization instead']);

        // Seed some votes
        PollVote::create(['poll_id' => $poll->id, 'poll_option_id' => $opt1->id, 'user_id' => $sarah->id]);
        PollVote::create(['poll_id' => $poll->id, 'poll_option_id' => $opt1->id, 'user_id' => $rajesh->id]);
        PollVote::create(['poll_id' => $poll->id, 'poll_option_id' => $opt2->id, 'user_id' => $admin->id]);

        // 11. Emergency Contacts
        $contacts = [
            ['name' => 'Society Main Gate Security Desk', 'role_designation' => 'Security Gate 1 & 2', 'phone_number' => '+1 (555) 900-GATE', 'alternate_phone' => 'Ext: 100', 'available_hours' => '24x7 Continuous', 'category' => 'society_staff'],
            ['name' => 'David Miller (Head Maintenance Engineer)', 'role_designation' => 'Facility & Repair Lead', 'phone_number' => '+1 (555) 789-0123', 'alternate_phone' => '+1 (555) 789-0124', 'available_hours' => '08:00 AM - 10:00 PM', 'category' => 'society_staff'],
            ['name' => 'Metro Emergency Response / 911 Police Dispatch', 'role_designation' => 'Local Police Precinct', 'phone_number' => '911', 'alternate_phone' => '+1 (555) 911-CITY', 'available_hours' => '24x7 Immediate', 'category' => 'emergency_service'],
            ['name' => 'City Central Fire & Rescue Department', 'role_designation' => 'Fire & Hazard Station 4', 'phone_number' => '911', 'alternate_phone' => '+1 (555) 911-FIRE', 'available_hours' => '24x7 Immediate', 'category' => 'emergency_service'],
            ['name' => 'St. Jude Memorial Hospital Trauma Ambulance', 'role_designation' => 'Critical Care Unit', 'phone_number' => '+1 (555) 555-HOSP', 'alternate_phone' => '+1 (555) 555-AMBL', 'available_hours' => '24x7 Critical', 'category' => 'medical'],
            ['name' => 'City Gas Safety & Hazard Emergency Line', 'role_designation' => 'Natural Gas Grid Support', 'phone_number' => '+1 (555) 427-SAFE', 'alternate_phone' => '1-800-GAS-LEAK', 'available_hours' => '24x7 Emergency', 'category' => 'utility'],
            ['name' => 'Power Grid 24/7 High-Voltage Emergency', 'role_designation' => 'Substation Operator', 'phone_number' => '+1 (555) 769-ELEC', 'alternate_phone' => '1-800-PWR-GRID', 'available_hours' => '24x7 Priority', 'category' => 'utility'],
        ];

        foreach ($contacts as $c) {
            EmergencyContact::create($c);
        }

        // 12. Audit Logs
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'society_init',
            'module' => 'administration',
            'record_id' => $admin->id,
            'ip_address' => '127.0.0.1',
            'details' => 'SmartSociety platform initialized with 24 residential units and active security framework.',
        ]);

        AuditLog::create([
            'user_id' => $guard->id,
            'action' => 'gate_verification',
            'module' => 'security',
            'record_id' => $pass3->id,
            'ip_address' => '192.168.1.50',
            'details' => 'Pass 729104 (Uber Cab) validated and cleared at Gate 1.',
        ]);
    }
}
