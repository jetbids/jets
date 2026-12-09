# ✈️ Aviation Intelligence Pro (JetBids)

A premium B2B SaaS platform designed for aviation brokers, charter operators, and aircraft acquisition specialists. It provides deep intelligence on private jet flight hours, ownership history, maintenance anomalies, and engine program enrollment, enabling data-driven buying and selling decisions.

## 🌟 Key Features

- **Fleet Intelligence Dashboard**: Beautiful, data-rich UI powered by FilamentPHP to manage jets, entities, and configurations.
- **Smart Tail Number Resolution**: Automatically links historical tail numbers to the physical airframe, ensuring unbroken flight history.
- **Zero-Cost CSV Flight Log Uploader**: Allows brokers to upload their own flight data, automatically calculating block hours and updating jet profiles without expensive API calls.
- **Side-by-Side Jet Comparison**: Instantly compare airframe hours, engine program enrollment, and interior configurations of any two aircraft.
- **Predictive MRO Alerts**: Automated background jobs monitor watched jets and alert brokers when an aircraft flies to a known heavy maintenance facility (potential pre-sale indicator).
- **Monetization Ready**: Integrated Stripe checkout for "Pay-Per-Report" credits ($49/report) and recurring SaaS subscriptions.
- **Live API Integration**: Background scheduler to fetch real-time flight data via Aviationstack (or FlightAware).

## 🛠️ Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Admin Panel**: FilamentPHP v3
- **Database**: MySQL / MariaDB
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Payments**: Stripe API
- **External Data**: Aviationstack API (configurable for FlightAware)
- **Deployment**: Git-based deployment via Plesk Obsidian

---

## 📋 Prerequisites

Before you begin, ensure you have the following installed on your local machine or server:
- PHP >= 8.2 (with `mbstring`, `xml`, `curl`, `zip`, and `bcmath` extensions)
- Composer
- Node.js & NPM (for Tailwind CSS compilation)
- MySQL or MariaDB

---

## 🚀 Local Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/jetbids/jets.git
   cd jets
