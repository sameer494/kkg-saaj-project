<?php

namespace Database\Seeders;

use App\Models\CscService;
use Illuminate\Database\Seeder;

class CscServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // === E-Governance ===
            [
                'category' => 'e-Governance Services',
                'title' => 'Aadhaar Services',
                'icon' => 'bi-person-vcard',
                'description' => 'Aadhaar enrollment, updates, biometric authentication, and Aadhaar-linked services.',
                'items' => 'New Aadhaar enrollment, Name/address update, Mobile number update, Biometric update, Aadhaar printout',
                'sort_order' => 1,
            ],
            [
                'category' => 'e-Governance Services',
                'title' => 'PAN Card Services',
                'icon' => 'bi-credit-card-2-front',
                'description' => 'Application for new PAN cards, corrections, and updates.',
                'items' => 'New PAN card application, PAN correction/update, PAN-Aadhaar linking, Digital PAN (e-PAN)',
                'sort_order' => 2,
            ],
            [
                'category' => 'e-Governance Services',
                'title' => 'Certificates & Documents',
                'icon' => 'bi-file-earmark-text',
                'description' => 'Issuance and application of various government certificates and documents.',
                'items' => 'Birth certificate, Death certificate, Marriage certificate, Caste certificate, Income certificate, Domicile certificate',
                'sort_order' => 3,
            ],
            [
                'category' => 'e-Governance Services',
                'title' => 'Voter ID & License',
                'icon' => 'bi-card-checklist',
                'description' => 'Application and updates for Voter ID cards, driving licenses, and other identity documents.',
                'items' => 'New Voter ID, Voter ID correction, Driving license application, Learner license, License renewal',
                'sort_order' => 4,
            ],
            [
                'category' => 'e-Governance Services',
                'title' => 'Ration Card & Government Schemes',
                'icon' => 'bi-journal-text',
                'description' => 'Ration card application/updates and registration for various government welfare schemes.',
                'items' => 'New ration card, Ration card modification, BPL/APL card, e-Shram registration, PMJDY enrollment',
                'sort_order' => 5,
            ],

            // === Financial Services ===
            [
                'category' => 'Financial Services',
                'title' => 'Banking Services',
                'icon' => 'bi-bank2',
                'description' => 'Banking services including account opening, deposits, withdrawals, and mini statements.',
                'items' => 'Jan Dhan account opening, Cash deposit, Cash withdrawal, Mini statement, Account balance enquiry, Money transfer (AEPS)',
                'sort_order' => 6,
            ],
            [
                'category' => 'Financial Services',
                'title' => 'Insurance Services',
                'icon' => 'bi-shield-check',
                'description' => 'Life insurance, health insurance, crop insurance, and vehicle insurance services.',
                'items' => 'Life insurance (PMJJBY), Health insurance (PMSBY), Crop insurance (PMFBY), Vehicle insurance',
                'sort_order' => 7,
            ],
            [
                'category' => 'Financial Services',
                'title' => 'Pension & NPS',
                'icon' => 'bi-cash-coin',
                'description' => 'Registration for pension schemes including Atal Pension Yojana and National Pension System.',
                'items' => 'Atal Pension Yojana (APY), National Pension System (NPS), Old age pension, Widow pension',
                'sort_order' => 8,
            ],
            [
                'category' => 'Financial Services',
                'title' => 'Loan Services',
                'icon' => 'bi-currency-exchange',
                'description' => 'Loan applications, EMI payments, and loan-related assistance.',
                'items' => 'KCC loan application, Personal loan assistance, EMI payment, Loan enquiry',
                'sort_order' => 9,
            ],

            // === Education ===
            [
                'category' => 'Education Services',
                'title' => 'Online Education & Courses',
                'icon' => 'bi-mortarboard',
                'description' => 'Access to online courses, certifications, and distance education programs.',
                'items' => 'CSC Academy courses, Digital literacy (PMGDISHA), Computer courses, Certification programs',
                'sort_order' => 10,
            ],
            [
                'category' => 'Education Services',
                'title' => 'Exam Registration & Scholarships',
                'icon' => 'bi-pencil-square',
                'description' => 'Registration for competitive exams and application for government scholarships.',
                'items' => 'Competitive exam form fill-up, Scholarship applications, Board exam registration, Result checking',
                'sort_order' => 11,
            ],

            // === Healthcare ===
            [
                'category' => 'Healthcare Services',
                'title' => 'Telemedicine',
                'icon' => 'bi-heart-pulse',
                'description' => 'Online consultations with doctors and medical specialists via telemedicine.',
                'items' => 'Doctor consultation (online), Specialist referral, Health check-up booking, Medical advice',
                'sort_order' => 12,
            ],
            [
                'category' => 'Healthcare Services',
                'title' => 'Health Insurance & Schemes',
                'icon' => 'bi-clipboard2-pulse',
                'description' => 'Registration for health insurance schemes and health-related government programs.',
                'items' => 'Ayushman Bharat (PM-JAY) card, Health insurance enrollment, Health camp registration, eHospital services',
                'sort_order' => 13,
            ],

            // === Other Services ===
            [
                'category' => 'Other Services',
                'title' => 'Bill Payments',
                'icon' => 'bi-receipt',
                'description' => 'Payment of electricity, water, gas, telephone and other utility bills.',
                'items' => 'Electricity bill, Water bill, Gas bill, Telephone/Mobile bill, Broadband bill, Property tax',
                'sort_order' => 14,
            ],
            [
                'category' => 'Other Services',
                'title' => 'Recharge Services',
                'icon' => 'bi-phone',
                'description' => 'Mobile and DTH recharge for all networks and operators.',
                'items' => 'Mobile recharge (all networks), DTH recharge, Data pack recharge, FASTag recharge',
                'sort_order' => 15,
            ],
            [
                'category' => 'Other Services',
                'title' => 'Ticket Booking',
                'icon' => 'bi-ticket-perforated',
                'description' => 'Online booking for railway, bus, and air tickets.',
                'items' => 'Railway ticket booking (IRCTC), Bus ticket booking, Flight ticket booking, Hotel booking',
                'sort_order' => 16,
            ],
            [
                'category' => 'Other Services',
                'title' => 'E-Commerce & Home Delivery',
                'icon' => 'bi-bag',
                'description' => 'Online shopping, product ordering, and home delivery services.',
                'items' => 'Product ordering, Home delivery, Online shopping assistance, Digital Seva Kendra products',
                'sort_order' => 17,
            ],
            [
                'category' => 'Other Services',
                'title' => 'Tele-Law & Legal Aid',
                'icon' => 'bi-bank2',
                'description' => 'Free legal consultation and advice through the Tele-Law service.',
                'items' => 'Free legal advice, Lawyer consultation (online), Legal document assistance, Para-legal support',
                'sort_order' => 18,
            ],
            [
                'category' => 'Other Services',
                'title' => 'Digital Services & Printing',
                'icon' => 'bi-printer',
                'description' => 'Photostat, lamination, printing, scanning, and other digital document services.',
                'items' => 'Photostat (Xerox), Lamination, Color printing, Document scanning, Passport-size photos, CD/DVD writing',
                'sort_order' => 19,
            ],
        ];

        foreach ($services as $service) {
            CscService::updateOrCreate(
                ['title' => $service['title']],
                array_merge($service, ['is_active' => true])
            );
        }
    }
}
