# Marketplace Katering 

Marketplace Katering adalah aplikasi berbasis web yang dibangun
menggunakan **Laravel 12** dengan arsitektur **Repository Pattern**.\
Aplikasi ini menghubungkan perusahaan katering (Merchant) dengan kantor
(Customer) yang membutuhkan layanan makan siang.

------------------------------------------------------------------------

## Fitur Utama

### Portal Merchant (Katering)

-   Registrasi & Login
-   Dashboard statistik
-   Kelola Profil Merchant
-   CRUD Menu
-   Manajemen Order
-   Update Status Order & Invoice
-   Lihat Detail Invoice

### Portal Customer (Kantor)

-   Registrasi & Login
-   Dashboard Order
-   Pencarian Merchant & Menu
-   Checkout (Keranjang Dinamis)
-   Generate Invoice
-   Lihat & Print Invoice

------------------------------------------------------------------------

## Arsitektur

Project menggunakan:

-   Laravel 12
-   Repository Pattern
-   Form Request Validation
-   Eloquent ORM
-   Blade + Tailwind CSS + Flowbite
-   Database Transaction untuk Checkout
-   Role-based middleware

------------------------------------------------------------------------

## Database Structure (Ringkas)

### Users

-   id
-   name
-   email
-   password
-   role (merchant/customer)

### Merchant Profiles

-   user_id
-   company_name
-   address
-   phone
-   description

### Menus

-   id
-   merchant_id
-   name
-   description
-   price
-   photo_path
-   is_active

### Orders

-   id
-   customer_id
-   merchant_id
-   delivery_date
-   status
-   subtotal
-   total

### Order Items

-   order_id
-   menu_id
-   qty
-   price
-   line_total

### Invoices

-   order_id
-   invoice_no
-   issued_at
-   status
-   total

------------------------------------------------------------------------

### 1. Clone Repository

    git clone https://github.com/WayanDev/Katering-Marketplace.git
    cd Katering-Marketplace

### 2. Install Dependency

    composer install
    npm install

### 3. Setup Environment

    cp .env.example .env
    php artisan key:generate

Edit file `.env` dan sesuaikan database:

    DB_DATABASE=marketplace_katering
    DB_USERNAME=root
    DB_PASSWORD=

### 4. Migration Database

    php artisan migrate

### 5. Link Storage

Karena aplikasi menggunakan upload foto menu ke storage Laravel,
jalankan perintah berikut:

    php artisan storage:link

Perintah ini akan membuat symbolic link dari:

    storage/app/public

ke:

    public/storage

Tanpa langkah ini, gambar menu tidak akan tampil di browser.

### 6. Compile Assets

    npm run build

Atau untuk development:

    npm run dev

### 7. Jalankan Server

    php artisan serve

Akses aplikasi di:

    http://127.0.0.1:8000

------------------------------------------------------------------------


## Role Middleware

-   merchant → hanya akses portal merchant
-   customer → hanya akses portal customer

------------------------------------------------------------------------

## Checkout Flow

1.  Customer pilih merchant
2.  Tambahkan menu ke keranjang
3.  Validasi server-side
4.  DB Transaction:
    -   Create Order
    -   Create Order Items
    -   Generate Invoice
5.  Redirect ke halaman Invoice

------------------------------------------------------------------------

## Invoice

-   Format tanggal
-   Status: unpaid / paid / canceled
-   Bisa print langsung dari browser

------------------------------------------------------------------------

