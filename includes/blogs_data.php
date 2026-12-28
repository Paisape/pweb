<?php
/**
 * Master Blog Registry and Dynamic Scanner for Paisape
 */

function get_all_blogs() {
    $static_blogs = [
        [
            'slug' => 'upi-record-824-million-payments-a-day',
            'url' => '/blog/upi-record-824-million-payments-a-day',
            'title' => 'UPI Hits a Record 824 Million Payments a Day',
            'image' => '/assets/blog/2026-12-28-upi-record-824-million-daily.jpg',
            'category' => 'UPI • Payment Gateway',
            'read_time' => '4 min read',
            'date' => '28 Dec 2026',
            'timestamp' => strtotime('2026-12-28 10:00:00'),
            'description' => "UPI averaged a record 824 million payments a day in November 2026. What the NPCI numbers mean for success rates and your payment gateway in India."
        ],
        [
            'slug' => 'upi-fraud-fy27-1701-crore',
            'url' => '/blog/upi-fraud-fy27-1701-crore',
            'title' => 'UPI Fraud Hits ₹1,701 Crore in 8 Months of FY27',
            'image' => '/assets/blog/2026-12-27-upi-fraud-fy27.jpg',
            'category' => 'Security • UPI Fraud',
            'read_time' => '5 min read',
            'date' => '27 Dec 2026',
            'timestamp' => strtotime('2026-12-27 10:00:00'),
            'description' => "UPI fraud crossed ₹1,701 crore from April to November 2026, more than all of FY26. What the numbers show and how to keep your UPI PIN safe."
        ],
        [
            'slug' => 'upi-market-share-cap-payment-orchestration',
            'url' => '/blog/upi-market-share-cap-payment-orchestration',
            'title' => "UPI's 30% Cap Due Dec 31: Why Payment Orchestration Matters",
            'image' => '/assets/blog/2026-12-24-upi-market-share-cap-payment-orchestration.jpg',
            'category' => 'UPI • Payment Orchestration',
            'read_time' => '4 min read',
            'date' => '24 Dec 2026',
            'timestamp' => strtotime('2026-12-24 10:00:00'),
            'description' => "NPCI's 30% UPI app cap is due on Dec 31, 2026, with another delay under talks. What it means for merchants and why payment orchestration helps."
        ],
        [
            'slug' => 'payment-gateway-without-gst',
            'url' => '/blog/payment-gateway-without-gst',
            'title' => 'Payment Gateway Without GST in India: What New Businesses Need',
            'image' => '/assets/blog/blog_rbi_dpsc_2026_handwritten.jpg',
            'category' => 'Small Business • Onboarding',
            'read_time' => '4 min read',
            'date' => '22 Dec 2026',
            'timestamp' => strtotime('2026-12-22 12:30:00'),
            'description' => "Can you get a payment gateway without GST in India? Learn the RBI 2025 small merchant route, required documents, limits, and how to go live."
        ],
        [
            'slug' => 'rbi-two-factor-authentication-rules-upi-fraud',
            'url' => '/blog/rbi-two-factor-authentication-rules-upi-fraud',
            'title' => 'RBI’s Two-Factor Rules: Who Pays When UPI Fraud Happens?',
            'image' => '/assets/blog/blog_rbi_two_factor_rules_upi_fraud.jpg',
            'category' => 'Security • RBI Guidelines',
            'read_time' => '4 min read',
            'date' => '20 Dec 2026',
            'timestamp' => strtotime('2026-12-20 10:00:00'),
            'description' => "RBI's 2026 rules need two checks on every UPI, card and wallet payment. Learn what changed, why OTP alone isn't enough, and who bears the loss."
        ],
        [
            'slug' => 'upi-intent-vs-collect-vs-qr',
            'url' => '/blog/upi-intent-vs-collect-vs-qr',
            'title' => 'UPI intent, collect or QR: which one should your checkout use?',
            'image' => '/assets/blog/blog_dynamic_qr_engine_handwritten.jpg',
            'category' => 'UPI • Checkout Flows',
            'read_time' => '5 min read',
            'date' => '19 Dec 2026',
            'timestamp' => strtotime('2026-12-19 09:00:00'),
            'description' => "NPCI ended P2P collect requests on 1 Oct 2025. Here's how UPI intent, collect and QR differ for merchants, and which to use at checkout."
        ],
        [
            'slug' => 'imps-neft-rtgs-upi-payouts',
            'url' => '/blog/imps-neft-rtgs-upi-payouts',
            'title' => 'IMPS, NEFT, RTGS or UPI: which rail should your payouts use?',
            'image' => '/assets/blog/blog_upi_active_active_handwritten.jpg',
            'category' => 'Payouts • Banking Rails',
            'read_time' => '5 min read',
            'date' => '19 Dec 2026',
            'timestamp' => strtotime('2026-12-19 09:00:00'),
            'description' => "Limits, timings and charges for IMPS, NEFT, RTGS and UPI, and which rail to use for vendor, salary and customer payouts in India."
        ],
        [
            'slug' => 'penny-drop-bank-account-verification',
            'url' => '/blog/penny-drop-bank-account-verification',
            'title' => 'Penny drop verification: how to check a bank account before you pay',
            'image' => '/assets/blog/blog_kyc_comparison.jpg',
            'category' => 'Onboarding • Verification',
            'read_time' => '5 min read',
            'date' => '19 Dec 2026',
            'timestamp' => strtotime('2026-12-19 09:00:00'),
            'description' => "How penny drop, reverse penny drop and RBI's name lookup confirm a bank account before you pay, and what to do when the name doesn't match."
        ],
        [
            'slug' => 'payment-gateway-settlement-time',
            'url' => '/blog/payment-gateway-settlement-time',
            'title' => 'Payment gateway settlement time: what T+1 means and why money gets delayed',
            'image' => '/assets/blog/blog_nodal.jpg',
            'category' => 'Settlement • Payments',
            'read_time' => '5 min read',
            'date' => '19 Dec 2026',
            'timestamp' => strtotime('2026-12-19 09:00:00'),
            'description' => "What T+1 and T+0 settlement mean, what RBI's 2025 rules say about escrow, and the usual reasons money reaches your bank later than expected."
        ],
        [
            'slug' => 'payment-aggregator-vs-payment-gateway',
            'url' => '/blog/payment-aggregator-vs-payment-gateway',
            'title' => 'Payment aggregator vs payment gateway: what RBI\'s 2025 rules mean for merchants',
            'image' => '/assets/blog/blog_rbi_dpsc_2026_handwritten.jpg',
            'category' => 'Regulation • RBI 2025',
            'read_time' => '5 min read',
            'date' => '19 Dec 2026',
            'timestamp' => strtotime('2026-12-19 09:00:00'),
            'description' => "What separates a payment aggregator from a payment gateway under RBI's 2025 Directions, and what the rules change for merchant KYC and money."
        ],
        [
            'slug' => 'post-quantum-security-in-fintech',
            'url' => '/blog/post-quantum-security-in-fintech',
            'title' => 'Post-Quantum Security in Fintech: Why Indian Payment Infrastructure Must Prepare Today',
            'image' => '/assets/blog/blog_post_quantum_security_fintech.png',
            'category' => 'Security • Post-Quantum Cryptography',
            'read_time' => '5 min read',
            'date' => '07 Dec 2026',
            'timestamp' => strtotime('2026-12-07 12:30:00'),
            'description' => "Why banks, NBFCs, and Indian payment infrastructure providers must prepare for Post-Quantum Cryptography (PQC) today — covering Harvest Now, Decrypt Later (HNDL), NIST ML-KEM & ML-DSA standards, crypto-agility, and hybrid TLS."
        ],
        [
            'slug' => 'npci-upi-dispute-rules-nov-2026-merchants',
            'url' => '/blog/npci-upi-dispute-rules-nov-2026-merchants',
            'title' => 'NPCI Just Rewrote UPI Dispute Rules (Effective Nov 25) — Here’s What Actually Changes for Merchants',
            'image' => '/assets/blog/blog_npci_upi_dispute_rules_handwritten.jpg',
            'category' => 'Fintech News • NPCI Circular',
            'read_time' => '7 min read',
            'date' => '29 Nov 2026',
            'timestamp' => strtotime('2026-11-29 17:35:00'),
            'description' => "Two quiet circulars from NPCI — OC No. 240 and OC No. 241 — went live in the UPI dispute switch on November 25, 2026. Here is the plain-English breakdown of Wrong Payment Reversal Requests, deemed-approved TCC rules, new URCS reason codes, and the evidence merchants must keep ready."
        ],
        [
            'slug' => 'ai-chargeback-arbitration-prevention-engine',
            'url' => '/blog/ai-chargeback-arbitration-prevention-engine',
            'title' => 'Real-Time AI Chargeback Defense: Visa CE 3.0 & Automated Dispute Arbitration',
            'image' => '/assets/blog/blog_chargeback_defense_handwritten.jpg',
            'category' => 'Fraud Defense • Dispute Switch',
            'read_time' => '10 min read',
            'date' => '11 Nov 2026',
            'timestamp' => strtotime('2026-11-11 11:30:00'),
            'description' => "Technical guide to engineering real-time chargeback deflection engines — Visa Compelling Evidence 3.0 (CE 3.0), Ethoca and Verifi pre-dispute API webhooks, digital footprint correlation graphs, and automated merchant liability shifts."
        ],
        [
            'slug' => 'pos-terminal-firmware-remote-key-injection',
            'url' => '/blog/pos-terminal-firmware-remote-key-injection',
            'title' => 'SmartPOS Terminal Fleet Security: Remote Key Injection (RKI) & DUKPT',
            'image' => '/assets/blog/blog_pos_remote_key_injection_handwritten.jpg',
            'category' => 'POS Engineering • Hardware Security',
            'read_time' => '9 min read',
            'date' => '10 Nov 2026',
            'timestamp' => strtotime('2026-11-10 11:30:00'),
            'description' => "Technical guide to securing large-scale Android SmartPOS terminal fleets — TR-34 Remote Key Injection (RKI), ANSI X9.24 DUKPT key derivation, active hardware tamper mesh circuits, and PCI PTS 6.x compliance."
        ],
        [
            'slug' => 'iso-20022-cbs-migration-pacs008-pacs002',
            'url' => '/blog/iso-20022-cbs-migration-pacs008-pacs002',
            'title' => 'ISO 20022 Core Banking Migration: Translating MT103 to MX pacs.008 Rails',
            'image' => '/assets/blog/blog_iso20022_cbs_migration_handwritten.jpg',
            'category' => 'Core Banking • ISO 20022',
            'read_time' => '11 min read',
            'date' => '08 Nov 2026',
            'timestamp' => strtotime('2026-11-08 11:30:00'),
            'description' => "An in-depth engineering blueprint of ISO 20022 MX message migration for enterprise bank switches — converting unformatted SWIFT MT103 telegraphic blocks into structured pacs.008 XML payloads with real-time sanctions screening."
        ],
        [
            'slug' => 'upi-icd-interoperable-cash-deposit-atms',
            'url' => '/blog/upi-icd-interoperable-cash-deposit-atms',
            'title' => 'UPI-ICD (Interoperable Cash Deposit): ATM Cash-In Rails & ISO 8583 Architecture',
            'image' => '/assets/blog/blog_upi_icd_cash_deposit_handwritten.jpg',
            'category' => 'ATM Rails • Cash-In Architecture',
            'read_time' => '10 min read',
            'date' => '06 Nov 2026',
            'timestamp' => strtotime('2026-11-06 11:30:00'),
            'description' => "A comprehensive engineering breakdown of NPCI's UPI Interoperable Cash Deposit (UPI-ICD) rails at Cash Recycler ATMs — cardless dynamic QR authentication, physical note validation sensors, ISO 8583 cash-in messages, and instant CBS balance updates."
        ],
        [
            'slug' => 'aadhaar-facerd-passive-liveness-ekyc',
            'url' => '/blog/aadhaar-facerd-passive-liveness-ekyc',
            'title' => 'Aadhaar FaceRD 2.0 & Passive 3D AI Liveness: Zero-Sensor Spoof Prevention in Digital Onboarding',
            'image' => '/assets/blog/blog_facerd_passive_liveness_handwritten.jpg',
            'category' => 'Identity • AI Liveness',
            'read_time' => '10 min read',
            'date' => '04 Nov 2026',
            'timestamp' => strtotime('2026-11-04 11:30:00'),
            'description' => "Technical guide to UIDAI Aadhaar FaceRD 2.0 integration — single-frame passive 3D AI liveness detection, presentation attack detection (PAD), PID block encryption, and zero-sensor hardware onboarding."
        ],
        [
            'slug' => 'smart-dynamic-routing-multi-acquirer-gateways',
            'url' => '/blog/smart-dynamic-routing-multi-acquirer-gateways',
            'title' => 'Smart Dynamic Routing in Multi-Acquirer Payment Gateways: Thompson Sampling & Automated Health Pings',
            'image' => '/assets/blog/blog_smart_routing_thompson_handwritten.jpg',
            'category' => 'Payment Gateway • Routing Engine',
            'read_time' => '9 min read',
            'date' => '02 Nov 2026',
            'timestamp' => strtotime('2026-11-02 11:30:00'),
            'description' => "Engineering high-availability multi-acquirer payment gateways — implementing Bayesian Thompson Sampling algorithms, active synthetic health probes, and sub-second circuit breaking for maximum SR."
        ],
        [
            'slug' => 'cross-border-fast-payments-upi-paynow-aani',
            'url' => '/blog/cross-border-fast-payments-upi-paynow-aani',
            'title' => 'Cross-Border Real-Time Fast Payment Linkages: UPI-PayNow & UPI-Aani Rails with ISO 20022',
            'image' => '/assets/blog/blog_cross_border_upi_paynow_handwritten.jpg',
            'category' => 'Cross-Border • ISO 20022',
            'read_time' => '10 min read',
            'date' => '31 Oct 2026',
            'timestamp' => strtotime('2026-10-31 11:30:00'),
            'description' => "Technical analysis of cross-border real-time payment linkages connecting India's UPI with Singapore's PayNow and UAE's Aani — ISO 20022 message transformation, FX liquidity switches, and sub-30s settlements."
        ],
        [
            'slug' => 'npci-autopay-recurring-mandate-switch',
            'url' => '/blog/npci-autopay-recurring-mandate-switch',
            'title' => 'NPCI AutoPay 2.0 & Recurring Mandate Switches: Automated Retry Queues & Presentation Windows',
            'image' => '/assets/blog/blog_autopay_mandate_switch_handwritten.jpg',
            'category' => 'AutoPay • Mandate Engine',
            'read_time' => '9 min read',
            'date' => '29 Oct 2026',
            'timestamp' => strtotime('2026-10-29 11:30:00'),
            'description' => "Technical guide to engineering high-volume recurring subscription billing switches on NPCI AutoPay 2.0 — mandate lifecycle management, pre-debit notification webhooks, and intelligent retry queues."
        ],
        [
            'slug' => 'credit-lines-on-upi-shadow-ledgers',
            'url' => '/blog/credit-lines-on-upi-shadow-ledgers',
            'title' => 'Pre-Sanctioned Credit Lines on UPI: Core Banking Shadow Ledgers & Instant Reversal Switches',
            'image' => '/assets/blog/blog_credit_line_upi_shadow_handwritten.jpg',
            'category' => 'UPI • Credit Architecture',
            'read_time' => '9 min read',
            'date' => '27 Oct 2026',
            'timestamp' => strtotime('2026-10-27 11:30:00'),
            'description' => "An in-depth engineering blueprint of RBI & NPCI pre-sanctioned credit lines on UPI — in-memory shadow ledgers, atomic hold reservations, dynamic interest accrual engines, and sub-10ms reversal rails."
        ],
        [
            'slug' => 'ocen-4-embedded-msme-lending-apis',
            'url' => '/blog/ocen-4-embedded-msme-lending-apis',
            'title' => 'OCEN 4.0 (Open Credit Enablement Network): Embedded MSME Lending APIs & Sub-3-Minute Disbursal Rails',
            'image' => '/assets/blog/blog_ocen4_lending_handwritten.jpg',
            'category' => 'Lending • Embedded Finance',
            'read_time' => '10 min read',
            'date' => '25 Oct 2026',
            'timestamp' => strtotime('2026-10-25 11:30:00'),
            'description' => "A comprehensive engineering guide to iSPIRT's OCEN 4.0 specification — connecting Loan Service Providers (LSPs), Derived Credential verifiers, cash-flow underwriting switches, and sub-3-minute MSME loan disbursals."
        ],
        [
            'slug' => 'upi-switch-active-active-multi-region-architecture',
            'url' => '/blog/upi-switch-active-active-multi-region-architecture',
            'title' => 'UPI Switch Active-Active Multi-Region Architecture: Achieving 100,000 TPS & Sub-20ms P99 Latency',
            'image' => '/assets/blog/blog_upi_active_active_handwritten.jpg',
            'category' => 'UPI • High-Scale Switch',
            'read_time' => '11 min read',
            'date' => '23 Oct 2026',
            'timestamp' => strtotime('2026-10-23 11:30:00'),
            'description' => "How to architect an enterprise-grade Active-Active multi-datacenter UPI Switch capable of handling 100,000+ peak Transactions Per Second (TPS) with cross-region Raft state machines and sub-20ms P99 latency."
        ],
        [
            'slug' => 'rbi-mulehunter-ai-fraud-quarantine',
            'url' => '/blog/rbi-mulehunter-ai-fraud-quarantine',
            'title' => 'RBI MuleHunter AI & Digital Intelligence Unit: Real-Time Mule Account Freezing & CFCFRMS 1930 Integration',
            'image' => '/assets/blog/blog_rbi_mulehunter_handwritten.jpg',
            'category' => 'Compliance • Fraud AI',
            'read_time' => '10 min read',
            'date' => '21 Oct 2026',
            'timestamp' => strtotime('2026-10-21 11:30:00'),
            'description' => "A deep technical blueprint of RBI and DIU MuleHunter AI frameworks — graph neural network mule detection, real-time lien imposition, and sub-second automated freeze webhooks with Citizen Financial Cyber Fraud Reporting System (CFCFRMS / 1930)."
        ],
        [
            'slug' => 'conversational-payments-hello-upi-voice-switch',
            'url' => '/blog/conversational-payments-hello-upi-voice-switch',
            'title' => 'Conversational Payments & Hello! UPI: Voice-to-Payment AI Architecture & Bhashini ASR',
            'image' => '/assets/blog/blog_conversational_upi_voice_handwritten.jpg',
            'category' => 'UPI • AI Voice Rails',
            'read_time' => '12 min read',
            'date' => '19 Oct 2026',
            'timestamp' => strtotime('2026-10-19 11:30:00'),
            'description' => "An engineering breakdown of NPCI's 'Hello! UPI' conversational payment switch — edge voice pre-processing, Bhashini multilingual speech recognition, intent parsing, and real-time audio soundbox confirmation."
        ],
        [
            'slug' => 'softpos-tap-to-phone-architecture',
            'url' => '/blog/softpos-tap-to-phone-architecture',
            'title' => 'SoftPOS & NFC Tap-to-Phone: Host Card Emulation (HCE) & EMV MPoC Compliance',
            'image' => '/assets/blog/blog_softpos_tap_to_phone_handwritten.jpg',
            'category' => 'Merchant Acquiring • POS Engineering',
            'read_time' => '12 min read',
            'date' => '17 Oct 2026',
            'timestamp' => strtotime('2026-10-17 11:30:00'),
            'description' => "A comprehensive technical guide to transforming off-the-shelf Android smartphones into certified payment terminals — PCI MPoC security compliance, Host Card Emulation (HCE), RuPay/Visa L2 contactless kernels, and TEE attestation."
        ],
        [
            'slug' => 'bharat-connect-b2b-invoice-settlement',
            'url' => '/blog/bharat-connect-b2b-invoice-settlement',
            'title' => 'Bharat Connect (BBPS B2B) Invoicing Rails: ERP Switch Integration & Supply Chain Escrow',
            'image' => '/assets/blog/blog_bharat_connect_b2b_handwritten.jpg',
            'category' => 'Enterprise • B2B Settlement',
            'read_time' => '10 min read',
            'date' => '15 Oct 2026',
            'timestamp' => strtotime('2026-10-15 11:30:00'),
            'description' => "An engineering breakdown of NPCI Bharat Connect's B2B electronic invoice presentment and payment (EIPP) rails — integrating SAP/Oracle ERPs, automated GSTN cross-checks, dynamic early-payment discounts, and nodal escrow settlement switches."
        ],
        [
            'slug' => 'account-aggregator-fiu-architecture',
            'url' => '/blog/account-aggregator-fiu-architecture',
            'title' => 'Account Aggregator (AA 2.0) & FIU Architecture: End-to-End Encryption, Consent Artefacts & Real-Time Underwriting',
            'image' => '/assets/blog/blog_account_aggregator_aa2_handwritten.jpg',
            'category' => 'Banking • Data & Underwriting',
            'read_time' => '11 min read',
            'date' => '13 Oct 2026',
            'timestamp' => strtotime('2026-10-13 11:30:00'),
            'description' => "A deep architectural breakdown of India's Account Aggregator (AA 2.0) rails — handling digitally signed consent handles, Elliptic Curve Diffie-Hellman (ECDH) payload encryption, asynchronous financial data pipelines, and sub-15 second credit scoring switches."
        ],
        [
            'slug' => 'pci-dss-v4-vault-tokenization-architecture',
            'url' => '/blog/pci-dss-v4-vault-tokenization-architecture',
            'title' => 'PCI-DSS v4.0.1 Compliance & Vault Tokenization Architecture for Indian Payment Switches',
            'image' => '/assets/blog/blog_pci_dss_v4_tokenization_handwritten.jpg',
            'category' => 'Engineering • Security',
            'read_time' => '12 min read',
            'date' => '05 Oct 2026',
            'timestamp' => strtotime('2026-10-05 11:30:00'),
            'description' => "A complete technical guide to PCI-DSS v4.0.1 compliance in Indian payment switches — secure card vault tokenization, HSM key management, network micro-segmentation, and zero-trust payload encryption."
        ],
        [
            'slug' => 'rbi-digital-payment-security-controls-2026',
            'url' => '/blog/rbi-digital-payment-security-controls-2026',
            'title' => 'RBI Digital Payment Security Controls (DPSC 2026): Switch Security, API Authentication & Audit Controls',
            'image' => '/assets/blog/blog_rbi_dpsc_2026_handwritten.jpg',
            'category' => 'Security • RBI Compliance',
            'read_time' => '11 min read',
            'date' => '03 Oct 2026',
            'timestamp' => strtotime('2026-10-03 11:30:00'),
            'description' => "An engineering breakdown of RBI's updated Digital Payment Security Controls framework — multi-factor authentication (MFA) standards, HSM key rotation, continuous API vulnerability scanning, and real-time fraud monitoring compliance."
        ],
        [
            'slug' => 'programmable-erupi-cbdc-interoperability',
            'url' => '/blog/programmable-erupi-cbdc-interoperability',
            'title' => 'Programmable e-RUPI Vouchers & Digital Rupee (CBDC) Interoperability: Switch Architecture & Merchant POS Integration',
            'image' => '/assets/blog/blog_erupi_cbdc_interop_handwritten.jpg',
            'category' => 'CBDC • Programmable Money',
            'read_time' => '12 min read',
            'date' => '01 Oct 2026',
            'timestamp' => strtotime('2026-10-01 11:30:00'),
            'description' => "A complete technical engineering guide to programmable e-RUPI digital vouchers and RBI's Retail CBDC (Digital Rupee) — offline QR tokenization, merchant redemption switches, corporate welfare disbursals, and core banking ledger reconciliation."
        ],
        [
            'slug' => 'pa-cb-cross-border-payment-aggregator',
            'url' => '/blog/pa-cb-cross-border-payment-aggregator',
            'title' => 'PA-CB (Payment Aggregator Cross-Border): Inward & Outward API Switch Architecture',
            'image' => '/assets/blog/blog_pacb_cross_border_handwritten.jpg',
            'category' => 'Cross-Border • Forex',
            'read_time' => '10 min read',
            'date' => '30 Sep 2026',
            'timestamp' => strtotime('2026-09-30 11:30:00'),
            'description' => "An engineering deep-dive into RBI's PA-CB regulatory framework — managing Authorised Dealer Category-1 bank escrow accounts, Liberalised Remittance Scheme (LRS) reporting, real-time FX rate locks, and domestic merchant settlement."
        ],
        [
            'slug' => 'rbi-uli-credit-origination-architecture',
            'url' => '/blog/rbi-uli-credit-origination-architecture',
            'title' => 'RBI Unified Lending Interface (ULI): API Mechanics, Consent Architecture & Instant Credit Origination',
            'image' => '/assets/blog/blog_rbi_uli_handwritten.jpg',
            'category' => 'Lending • API Switch',
            'read_time' => '11 min read',
            'date' => '28 Sep 2026',
            'timestamp' => strtotime('2026-09-28 11:30:00'),
            'description' => "An engineering guide to RBI's Unified Lending Interface (ULI) switch — consent artefact validation, multi-FIP data orchestration (GSTN, land records, credit bureaus), and sub-5 minute loan disbursal switches."
        ],
        [
            'slug' => 'real-time-payment-fraud-prevention-engine',
            'url' => '/blog/real-time-payment-fraud-prevention-engine',
            'title' => 'Real-Time Payment Fraud Prevention: Velocity Rules, Mule Account Detection & Sub-50ms Risk Engines',
            'image' => '/assets/blog/blog_fraud_prevention_handwritten.jpg',
            'category' => 'Engineering • Security & Risk',
            'read_time' => '12 min read',
            'date' => '26 Sep 2026',
            'timestamp' => strtotime('2026-09-26 15:56:00'),
            'description' => 'A technical architecture guide to building sub-50ms payment fraud prevention systems — Kafka event streams, Redis velocity evaluation, XGBoost ML risk models, and automated mule account freeze hooks.'
        ],
        [
            'slug' => 'rupay-credit-card-on-upi',
            'url' => '/blog/rupay-credit-card-on-upi',
            'title' => 'RuPay Credit Card on UPI: Issuer Switch Rails, Interchange Fee Mechanics & ISO 8583 Authorization',
            'image' => '/assets/blog/blog_rupay_cc_upi_handwritten.jpg',
            'category' => 'UPI • Credit Cards',
            'read_time' => '11 min read',
            'date' => '26 Sep 2026',
            'timestamp' => strtotime('2026-09-26 15:52:00'),
            'description' => 'A deep technical breakdown of RuPay Credit Cards linked to UPI — translating XML/JSON payment payloads into ISO 8583 credit issuer switch messages, interchange revenue distribution, and merchant MDR rules.'
        ],
        [
            'slug' => 'upi-circle-delegated-payments',
            'url' => '/blog/upi-circle-delegated-payments',
            'title' => 'NPCI UPI Circle: Delegated Payments API Architecture, Permission Mechanics & Spent Limit Enforcement',
            'image' => '/assets/blog/blog_upi_circle_handwritten.jpg',
            'category' => 'UPI • Delegated Payments',
            'read_time' => '10 min read',
            'date' => '26 Sep 2026',
            'timestamp' => strtotime('2026-09-26 15:50:00'),
            'description' => "An engineering guide to NPCI's UPI Circle framework — linking primary VPAs with secondary delegates, managing full vs. partial delegation modes, enforcing real-time velocity limits, and handling instant revocation hooks."
        ],
        [
            'slug' => 'upi-mdr-effects',
            'url' => '/blog/upi-mdr-effects',
            'title' => "NPCI's Revised UPI MDR Framework (Oct 2026): Technical & Business Impact",
            'image' => '/assets/blog_upi_mdr.jpg',
            'category' => 'Policy & Architecture',
            'read_time' => '8 min read',
            'date' => '18 Sep 2026',
            'timestamp' => strtotime('2026-09-18'),
            'description' => "An engineering and financial breakdown of NPCI's new Merchant Discount Rate (MDR) rules effective 15 October 2026, 0.4% transaction fee tiers, ₹300 caps, 18% GST Input Tax Credit, and payment switch adaptations."
        ],
        [
            'slug' => 'merchant-acquiring-dynamic-qr-engine',
            'url' => '/blog/merchant-acquiring-dynamic-qr-engine',
            'title' => 'Merchant Acquiring & Dynamic QR Code Engine: High-Throughput NPCI Payload Generation',
            'image' => '/assets/blog/blog_dynamic_qr_engine_handwritten.jpg',
            'category' => 'Acquiring • UPI QR',
            'read_time' => '10 min read',
            'date' => '08 Sep 2026',
            'timestamp' => strtotime('2026-09-08'),
            'description' => 'An engineering guide to dynamic UPI QR code generation — EMVCo specification, Base64 payload encoding, transaction reference binding, instant webhook callback hooks, and acquirer switch integration.'
        ],
        [
            'slug' => 'soundbox-audio-notification-rails',
            'url' => '/blog/soundbox-audio-notification-rails',
            'title' => 'Soundbox Audio Notification Rails: Cellular SIM Telemetry & Real-Time Broadcast Architecture',
            'image' => '/assets/blog/blog_soundbox_rails_handwritten.jpg',
            'category' => 'Hardware • Cellular IoT',
            'read_time' => '10 min read',
            'date' => '06 Sep 2026',
            'timestamp' => strtotime('2026-09-06'),
            'description' => 'A complete technical engineering guide to Soundbox audio terminals — MQTT telemetry pipelines, LTE-M/NB-IoT SIM data exchange, speaker-only hardware security, and sub-300ms audio alerts.'
        ],
        [
            'slug' => 'multi-bank-reconciliation-engine',
            'url' => '/blog/multi-bank-reconciliation-engine',
            'title' => 'Automated Multi-Bank Reconciliation Engine: T+0 Batch Settlement & Discrepancy Resolution',
            'image' => '/assets/blog/blog_recon_engine_handwritten.jpg',
            'category' => 'Engineering • Reconciliation',
            'read_time' => '11 min read',
            'date' => '02 Sep 2026',
            'timestamp' => strtotime('2026-09-02'),
            'description' => 'An engineering guide to multi-bank automated reconciliation architecture — 3-way matching algorithms, PG MIS parsing, T+0 ledger updates, and automated exception bucket workflows.'
        ],
        [
            'slug' => 'payment-gateway-failover-architecture',
            'url' => '/blog/payment-gateway-failover-architecture',
            'title' => 'Payment Gateway Switch Failover Architecture: How Intelligent Routing Achieves 99.99% Uptime',
            'image' => '/assets/blog/blog_failover_architecture.jpg',
            'category' => 'Engineering • Routing',
            'read_time' => '9 min read',
            'date' => '28 Aug 2026',
            'timestamp' => strtotime('2026-08-28'),
            'description' => 'A complete technical guide to payment gateway failover architecture — sub-second health checks, automated switch rerouting, latency budgets, and 99.99% uptime strategy for Indian fintechs.'
        ],
        [
            'slug' => 'what-is-mid-and-tid',
            'url' => '/blog/what-is-mid-and-tid',
            'title' => 'What is MID and TID in Digital Payments? Merchant ID & Terminal ID Explained',
            'image' => '/assets/blog/blog_mid_tid.jpg',
            'category' => 'Engineering • Payments',
            'read_time' => '8 min read',
            'date' => '26 Aug 2026',
            'timestamp' => strtotime('2026-08-26'),
            'description' => 'A complete guide to MID and TID in payment processing: definitions, 15-digit vs 8-digit structure, acquiring bank routing, and settlement reconciliation.'
        ],
        [
            'slug' => 'upi-lite-x-offline-payments',
            'url' => '/blog/upi-lite-x-offline-payments',
            'title' => 'UPI Lite X & Offline Payments: Technical Mechanics, On-Device Wallets & NFC Infrastructure',
            'image' => '/assets/blog/blog_upi_lite_x.jpg',
            'category' => 'UPI • Offline',
            'read_time' => '8 min read',
            'date' => '25 Aug 2026',
            'timestamp' => strtotime('2026-08-25'),
            'description' => 'Engineering guide to NPCI UPI Lite X — offline wallet architecture, Secure Element storage, NFC peer-to-peer data exchange, and batch sync settlement.'
        ],
        [
            'slug' => 'waba-business-api',
            'url' => '/blog/waba-business-api',
            'title' => 'WhatsApp Business API (WABA): Complete Engineering Guide for Indian Fintechs',
            'image' => '/assets/blog/blog_waba_api.jpg',
            'category' => 'Engineering • WhatsApp',
            'read_time' => '12 min read',
            'date' => '25 Aug 2026',
            'timestamp' => strtotime('2026-08-25'),
            'description' => 'Architecture, message templates, interactive buttons, webhooks, TRAI compliance, conversation billing, and real fintech use cases for WABA integration.'
        ],
        [
            'slug' => 'aadhaar-ekyc-vs-ckyc-vcip',
            'url' => '/blog/aadhaar-ekyc-vs-ckyc-vcip',
            'title' => 'Aadhaar eKYC vs CKYC vs V-CIP: Which KYC Method Should Your Fintech Choose?',
            'image' => '/assets/blog/blog_kyc_comparison.jpg',
            'category' => 'Compliance • KYC',
            'read_time' => '10 min read',
            'date' => '23 Aug 2026',
            'timestamp' => strtotime('2026-08-23'),
            'description' => "Engineering and compliance guide to India's three KYC methods with cost comparison, decision framework, and waterfall fallback architecture."
        ],
        [
            'slug' => 'dpdpa-consent-architecture',
            'url' => '/blog/dpdpa-consent-architecture',
            'title' => 'Building DPDPA-Compliant Consent Engines & 22-Language Notices',
            'image' => '/assets/blog/blog_dpdpa_consent.jpg',
            'category' => 'Compliance • DPDPA',
            'read_time' => '9 min read',
            'date' => '19 Aug 2026',
            'timestamp' => strtotime('2026-08-19'),
            'description' => 'A deep engineering guide to building DPDPA-compliant consent collection UI, Consent Vault databases, and multilingual notice systems.'
        ],
        [
            'slug' => 'dpdpa-erasure-vs-pmla',
            'url' => '/blog/dpdpa-erasure-vs-pmla',
            'title' => 'Right to Erasure vs. 10-Year KYC Retention: Resolving the Fintech Conflict',
            'image' => '/assets/blog/blog_dpdpa_erasure.jpg',
            'category' => 'Compliance • DPDPA',
            'read_time' => '9 min read',
            'date' => '19 Aug 2026',
            'timestamp' => strtotime('2026-08-19'),
            'description' => "How DPDPA Section 8(7) resolves the conflict between a user's Right to Erasure and mandatory RBI/PMLA retention."
        ],
        [
            'slug' => 'dpdpa-vendor-dpa-apis',
            'url' => '/blog/dpdpa-vendor-dpa-apis',
            'title' => 'Securing Data Processors: DPA Requirements for Cloud, SMS & WhatsApp APIs',
            'image' => '/assets/blog/blog_dpdpa_vendor.jpg',
            'category' => 'Compliance • DPDPA',
            'read_time' => '8 min read',
            'date' => '19 Aug 2026',
            'timestamp' => strtotime('2026-08-19'),
            'description' => 'How to legally bind cloud hosts, SMS gateways, WhatsApp WABA providers, and bank switch APIs under DPDPA-compliant Data Processing Agreements.'
        ],
        [
            'slug' => 'dpdpa-breach-response',
            'url' => '/blog/dpdpa-breach-response',
            'title' => 'Data Breach Management: How to Report Incidents to DPBI to Avoid Rs 200 Cr Fines',
            'image' => '/assets/blog/blog_dpdpa_breach.jpg',
            'category' => 'Compliance • DPDPA',
            'read_time' => '10 min read',
            'date' => '19 Aug 2026',
            'timestamp' => strtotime('2026-08-19'),
            'description' => 'A step-by-step DPDPA incident response SOP for Indian fintechs to detect, assess, and report data breaches to the Data Protection Board within legal timeframes.'
        ],
        [
            'slug' => 'dpdpa-hardware-privacy',
            'url' => '/blog/dpdpa-hardware-privacy',
            'title' => 'Privacy by Design in Payment Devices: Soundboxes, POS and Cellular Telemetry',
            'image' => '/assets/blog/blog_dpdpa_hardware.jpg',
            'category' => 'Compliance • DPDPA',
            'read_time' => '8 min read',
            'date' => '19 Aug 2026',
            'timestamp' => strtotime('2026-08-19'),
            'description' => 'How DPDPA applies to payment hardware including audio soundboxes, POS terminals, and cellular telemetry with engineering guidelines for privacy-by-design.'
        ],
        [
            'slug' => 'dpdpa-guide',
            'url' => '/blog/dpdpa-guide',
            'title' => 'DPDPA 2023 Compliance Guide for Indian Fintechs: Technical Architecture & Implementation Checklist',
            'image' => '/assets/blog/blog_dpdpa_guide.jpg',
            'category' => 'Compliance • DPDPA',
            'read_time' => '12 min read',
            'date' => '19 Aug 2026',
            'timestamp' => strtotime('2026-08-19'),
            'description' => 'A practical engineering and legal compliance roadmap for Indian fintech companies to comply with the Digital Personal Data Protection Act (DPDPA) 2023.'
        ]
    ];

    // Dynamic scanning for any new directories in /blog/ that are not yet registered
    $blog_dir = $_SERVER['DOCUMENT_ROOT'] . '/blog';
    $known_slugs = array_column($static_blogs, 'slug');
    $dynamic_blogs = [];

    if (is_dir($blog_dir)) {
        $dirs = glob($blog_dir . '/*', GLOB_ONLYDIR);
        if (is_array($dirs)) {
            foreach ($dirs as $dir) {
                $slug = basename($dir);
                if (!in_array($slug, $known_slugs) && file_exists($dir . '/index.php')) {
                    $content = file_get_contents($dir . '/index.php');
                    
                    // Extract Title
                    $title = ucwords(str_replace('-', ' ', $slug));
                    if (preg_match('/<title>(.*?)<\/title>/i', $content, $m)) {
                        $title = trim(str_replace(['— Paisape Blog', '— Paisape', '&amp;'], ['', '', '&'], $m[1]));
                    } elseif (preg_match('/<meta\s+property="og:title"\s+content="(.*?)"/i', $content, $m)) {
                        $title = trim(str_replace('&amp;', '&', $m[1]));
                    }

                    // Extract Description
                    $desc = 'Engineering deep-dive into digital payments, API mechanics, and fintech infrastructure by Paisape.';
                    if (preg_match('/<meta\s+name="description"\s+content="(.*?)"/i', $content, $m)) {
                        $desc = trim($m[1]);
                    } elseif (preg_match('/<meta\s+property="og:description"\s+content="(.*?)"/i', $content, $m)) {
                        $desc = trim($m[1]);
                    }

                    // Extract Image
                    $img = '/assets/paisape-og-banner.jpg';
                    if (preg_match('/<meta\s+property="og:image"\s+content="(.*?)"/i', $content, $m)) {
                        $img_path = parse_url(trim($m[1]), PHP_URL_PATH);
                        if ($img_path) $img = $img_path;
                    }

                    // Extract Date
                    $date = '';
                    if (preg_match('/<!--\s*Last Updated:\s*([0-9]{1,2}\s+[A-Za-z]+\s+[0-9]{4})/i', $content, $m)) {
                        $date = trim($m[1]);
                    } elseif (preg_match('/"datePublished":\s*"(.*?)"/i', $content, $m)) {
                        $date = trim($m[1]);
                    }

                    $timestamp = 0;
                    if (!empty($date)) {
                        $ts = strtotime($date);
                        if ($ts !== false && $ts > 0) {
                            $timestamp = $ts;
                        }
                    }
                    if (!$timestamp) {
                        $timestamp = 1577836800; // Older baseline epoch (2020) so unregistered folders never precede current
                        if (empty($date)) $date = '12 Aug 2026';
                    }

                    $dynamic_blogs[] = [
                        'slug' => $slug,
                        'url' => '/blog/' . $slug,
                        'title' => $title,
                        'image' => $img,
                        'category' => 'Engineering & Architecture',
                        'read_time' => '8 min read',
                        'date' => $date,
                        'timestamp' => $timestamp,
                        'description' => $desc
                    ];
                }
            }
        }
    }

    // Merge static and dynamically discovered blogs (static takes precedence)
    $all_blogs = array_merge($static_blogs, $dynamic_blogs);

    // Sort by timestamp descending
    usort($all_blogs, function($a, $b) {
        $tsA = (int)($a['timestamp'] ?? 0);
        $tsB = (int)($b['timestamp'] ?? 0);
        if ($tsA === $tsB) return 0;
        return ($tsB > $tsA) ? 1 : -1;
    });

    return $all_blogs;
}

function get_latest_blogs($limit = 3) {
    $all = get_all_blogs();
    return array_slice($all, 0, $limit);
}
