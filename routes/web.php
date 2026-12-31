<?php

use App\Exports\LaporanExport;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\SpbController;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\SpjController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\kategoryController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\EmailBroadcastController;
use App\Http\Controllers\TokenController;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\PenjualanBarang;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes();

Route::group(['middleware' => ['auth']], function () {
    // Route keluar dari mode impersonate HARUS di atas /developer/impersonate/{id} dan di luar middleware status/developer
    Route::post('/developer/impersonate/leave', [DeveloperController::class, 'leaveImpersonate'])->name('developer.impersonate.leave');

    Route::group(['middleware' => ['status']], function () {

        // ====================================================================
        // ROUTE KHUSUS PEMILIK
        // ====================================================================
        Route::group(['middleware' => ['pemilik']], function () {
            Route::get('/add-user', [UserController::class, 'addUser'])->name('user.add');
            Route::post('/post-user', [UserController::class, 'storeUser'])->name('user.store');
            Route::get('/daftar-user', [UserController::class, 'index'])->name('user.index');
            Route::get('/status-user/{id}', [UserController::class, 'status'])->name('user.status');
            Route::get('/edit-user/{id}', [UserController::class, 'edit'])->name('user.edit');
            Route::put('/update-user/{id}', [UserController::class, 'update'])->name('user.update');
            Route::delete('/delete-user/{id}', [UserController::class, 'destroy'])->name('user.delete');
            
            // ROUTE BUDGET
            Route::get('/tambah-budget', [BudgetController::class, 'tambah'])->name('budget.add');
            Route::get('/daftar-budget', [BudgetController::class, 'index'])->name('budget.list');
            Route::post('/store-budget', [BudgetController::class, 'store'])->name('budget.store');
            Route::get('/edit-budget/{id}', [BudgetController::class, 'edit'])->name('budget.edit');
            Route::put('/update-budget/{id}', [BudgetController::class, 'update'])->name('budget.update');
            Route::delete('/delete-budget/{id}', [BudgetController::class, 'delete'])->name('budget.delete');
            
            // ROUTE KATEGORI
            Route::get('/daftar-kategori', [kategoryController::class, 'daftarKategori'])->name('daftar.kategori');
            Route::get('/tambah-kategori', [kategoryController::class, 'tambahKategori'])->name('tambah.kategori');
            Route::post('/tambah-kategori', [kategoryController::class, 'storeKategori'])->name('store.kategori');
            Route::delete('/delete-kategori/{id}', [kategoryController::class, 'deleteKategori'])->name('destroy.kategori');
            Route::get('/edit-kategori/{id}', [kategoryController::class, 'editKategori'])->name('edit.kategori');
            Route::get('/invoice/edit-kategori/{id}', [kategoryController::class, 'editKategori']);
            Route::put('/edit-kategori/{id}', [kategoryController::class, 'updateKategori'])->name('put.kategori');
            Route::put('/invoice/edit-kategori/{id}', [kategoryController::class, 'updateKategori']);
            
            // ROUTE PERUSAHAAN
            Route::get('/daftar-perusahaan', [PerusahaanController::class, 'index'])->name('perusahaan.list');
            Route::get('/tambah-perusahaan', [PerusahaanController::class, 'tambah'])->name('perusahaan.add');
            Route::post('/store-perusahaan', [PerusahaanController::class, 'store'])->name('perusahaan.store');
            Route::delete('/delete-perusahaan/{id}', [PerusahaanController::class, 'delete'])->name('perusahaan.delete');
            Route::get('/edit-perusahaan/{id}', [PerusahaanController::class, 'edit'])->name('perusahaan.edit');
            Route::put('/update-perusahaan/{id}', [PerusahaanController::class, 'update'])->name('perusahaan.update');
        });
        
        // ====================================================================
        // ROUTE ADMIN
        // ====================================================================
        Route::group(['middleware' => ['admin']], function () {
            
            Route::get('/', [HomeController::class, 'index']);
            Route::get('/dashboard/data-barang-dibeli', [HomeController::class, 'getDataBarangDibeli'])->name('dashboard.data-barang-dibeli');
            Route::get('/dashboard/data-payment-activity', [HomeController::class, 'getDataPaymentActivity'])->name('dashboard.data-payment-activity');
            Route::get('/dashboard/data-invoice-management', [HomeController::class, 'getDataInvoiceManagement'])->name('dashboard.data-invoice-management');
            Route::get('/dashboard/data-stok', [HomeController::class, 'getDataStokDashboard'])->name('dashboard.data-stok');
            Route::get('/dashboard/data-customer-analytics', [HomeController::class, 'getDataCustomerAnalytics'])->name('dashboard.data-customer-analytics');
            Route::get('/dashboard/data-customer-analytics/invoices', [HomeController::class, 'getCustomerAnalyticsInvoices'])->name('dashboard.data-customer-analytics.invoices');
            
            // ROUTE INVOICE
            Route::get('/addInvoice', [PenjualanController::class, 'loadInvoice']);
            Route::post('/storeInvoice', [PenjualanController::class, 'tambahPenjualan'])->name('store.invoice');
            Route::get('/cetak/{id}', [InvoiceController::class, 'cetakInvoice']);
            Route::get('invoices/{selectedOption}', [InvoiceController::class, 'getInvoiceByOption']);
            Route::get('/invoice/generate-nomor', [PenjualanController::class, 'previewNoInvoice'])->name('invoice.generate_nomor');
            Route::get('editInvoice/{id}/edit', [InvoiceController::class, 'editInvoice']);
            Route::put('updateInvoice/{id}', [InvoiceController::class, 'updateInvoice'])->name('update-invoice');
            Route::put('/invoice/updateInvoice/{id}', [InvoiceController::class, 'updateInvoice']);
            
            // ROUTE UBAH STATUS INVOICE (Mendukung dengan/tanpa prefix /invoice/ dan spasi)
            Route::post('/ubah-status-batal/{id}', [InvoiceController::class, 'storeStatusBatal'])
                ->middleware('role:Pemilik')
                ->name('invoice.batal');
            Route::post('/invoice/ubah-status-batal/{id}', [InvoiceController::class, 'storeStatusBatal'])->middleware('role:Pemilik');
            Route::post('/invoice/ubah status batal/{id}', [InvoiceController::class, 'storeStatusBatal'])->middleware('role:Pemilik');
            Route::post('/ubah status batal/{id}', [InvoiceController::class, 'storeStatusBatal'])->middleware('role:Pemilik');
            
            Route::post('/ubah-status-lunas/{id}', [InvoiceController::class, 'statusLunas'])->middleware('role:Pemilik')->name('invoice.lunas');
            Route::post('/invoice/ubah-status-lunas/{id}', [InvoiceController::class, 'statusLunas'])->middleware('role:Pemilik');
            
            Route::post('/ubah-status-unlock/{id}', [InvoiceController::class, 'unlock'])->middleware('role:Pemilik')->name('invoice.unlock');
            Route::post('/invoice/ubah-status-unlock/{id}', [InvoiceController::class, 'unlock'])->middleware('role:Pemilik');
            Route::get('/ubah-status-unlock/{id}', [InvoiceController::class, 'unlock'])->middleware('role:Pemilik');
            Route::get('/invoice/ubah-status-unlock/{id}', [InvoiceController::class, 'unlock'])->middleware('role:Pemilik');
            
            Route::post('/ubah-status-lock/{id}', [InvoiceController::class, 'lock'])->middleware('role:Pemilik')->name('invoice.lock');
            Route::post('/invoice/ubah-status-lock/{id}', [InvoiceController::class, 'lock'])->middleware('role:Pemilik');
            Route::get('/ubah-status-lock/{id}', [InvoiceController::class, 'lock'])->middleware('role:Pemilik');
            Route::get('/invoice/ubah-status-lock/{id}', [InvoiceController::class, 'lock'])->middleware('role:Pemilik');
            
            // ROUTE DELETE INVOICE
            Route::match(['delete', 'post'], '/delete-invoice/{id}', [InvoiceController::class, 'destroy'])->name('invoice.destroy');
            Route::match(['delete', 'post'], '/invoice/delete/{id}', [InvoiceController::class, 'destroy']);
            
            Route::get('/invoice-approval/{id}', [InvoiceController::class, 'approvalPage'])
            ->middleware('auth', 'role:Pemilik') 
            ->name('invoice.approval.page');
            
             Route::get('/invoice-pelunasan/{id}', [InvoiceController::class, 'pelunasanPage'])
            ->middleware('auth', 'role:Pemilik') 
            ->name('invoice.pelunasan.page');
            
            Route::get('/invoice/update-log/{id}', [InvoiceController::class, 'getUpdateLog']);
            Route::get('/list-invoice', [InvoiceController::class, 'loadListInvoice'])->name('daftar_invoice');
            Route::redirect('/list-invoice-tokabe', '/list-invoice');
            Route::get('/list-invoice/cards-data', [InvoiceController::class, 'getCardsData'])->name('invoice.cards_data');
            Route::match(['get', 'post'], '/list-invoice/datatable-data', [InvoiceController::class, 'getDatatableInvoices'])->name('invoice.datatable_data');


            Route::get('/getInvoices/{id}', [CustomerController::class, 'getInvoices']);

            // ROUTE SPB
            Route::get('/daftar-spb', [SpbController::class, 'indexSPB'])->name('daftar-spb');
            Route::get('/cetak-spb/{id}', [SpbController::class, 'cetakSPB'])->name('spb.cetak');
            Route::patch('/spb/{id}/tanggal', [SpbController::class, 'updateTanggalSPB'])->name('spb.update-tanggal');
            Route::get('/tambah-spb', [SpbController::class, 'tambahSPB']);
            Route::post('/store-spb', [SpbController::class, 'storeSPB']);
            Route::get('/edit-spb/{id}', [SpbController::class, 'editSPB']);
            Route::put('/update-spb/{id}', [SpbController::class, 'updateSPB']);
            Route::delete('/delete-spb/{id}', [SpbController::class, 'destroySPB']);
            Route::get('/ubah-status/{id}', [SpbController::class, 'ubahStatus'])->name('spb.ubah-status');

            // ROUTE SPK (daftar-spk, lihat-spk, ubah-proses-spk aktif di grup karyawan di bawah)
            Route::get('/tambah-spk', [SpkController::class, 'addSPK']);
            Route::post('/store-spk', [SpkController::class, 'storeSPK']);
            Route::post('/invoice/store-spk', [SpkController::class, 'storeSPK']);
            Route::post('/store-spk-dari-invoice', [SpkController::class, 'storeDariInvoice'])->name('spk.store_dari_invoice');
            Route::get('/edit-spk/{id}', [SpkController::class, 'editSPK']);
            Route::put('/update-spk/{id}', [SpkController::class, 'updateSPK']);
            Route::put('/invoice/update-spk/{id}', [SpkController::class, 'updateSPK']);
            Route::delete('/delete-spk/{id}', [SpkController::class, 'destroySPK']);
            Route::delete('/invoice/delete-spk/{id}', [SpkController::class, 'destroySPK']);
            Route::get('/cetak-spk/{id}', [SpkController::class, 'cetakSPK']);
            Route::get('/ubah-status-spk/{id}', [SpkController::class, 'statusSPK']);

            // ROUTE SPJ
            Route::get('/daftar-spj', [SpjController::class, 'index'])->name('spj.index');
            Route::get('/tambah-spj', [SpjController::class, 'create']);
            Route::get('/generate-spj-number', [SpjController::class, 'generateNumber']);
            Route::post('/store-spj', [SpjController::class, 'store']);
            Route::get('/cetak-spj/{id}', [SpjController::class, 'cetak']);
            Route::get('/lihat-spj/{id}', [SpjController::class, 'lihat']);
            Route::delete('/delete-spj/{id}', [SpjController::class, 'destroy']);
            Route::put('/update-spj/{id}', [SpjController::class, 'update']);
            Route::get('/edit-spj/{id}', [SpjController::class, 'edit']);

            // ROUTE BARANG
            Route::get('listBarang', [BarangController::class, 'index'])->name('listBarang');
            Route::get('addBarang', [BarangController::class, 'create']);
            Route::post('barang', [BarangController::class, 'store'])->name('barang.store');
            Route::delete('deleteBarang/{id}', [BarangController::class, 'destroy']);
            Route::delete('/invoice/deleteBarang/{id}', [BarangController::class, 'destroy']);
            Route::get('/edit-stok/{id}', [BarangController::class, 'edit']);
            Route::put('/update-stok/{id}', [BarangController::class, 'update']);
            Route::put('/invoice/update-stok/{id}', [BarangController::class, 'update']);
            Route::post('/barang/toggle-material/{id}', [BarangController::class, 'toggleMaterial'])->name('barang.toggle_material');
            Route::post('/invoice/barang/toggle-material/{id}', [BarangController::class, 'toggleMaterial'])->name('barang.toggle_material_invoice');
            Route::post('kategori-barang', [KategoriBarangController::class, 'store'])->name('kategori_barang.store');
            Route::post('/invoice/kategori-barang', [KategoriBarangController::class, 'store']);
            
            // (ROUTE MATERIAL dipindahkan ke grup middleware 'produksi' agar dapat diakses Produksi & Admin/Pemilik/Dev/Magang, namun diblokir untuk Pengrajin)

             // ROUTE INVENTARIS
            Route::get('listInventaris', [InventarisController::class, 'index'])->name('listInventaris');
            Route::get('addInventaris', [InventarisController::class, 'create']);
            Route::post('inventaris', [InventarisController::class, 'store'])->name('inventaris.store');
            Route::delete('deleteInventaris/{id}', [InventarisController::class, 'destroy']);
            Route::get('/edit-stokInventaris/{id}', [InventarisController::class, 'edit']);
            Route::put('/update-stokInventaris/{id}', [InventarisController::class, 'update']);
            Route::put('/invoice/update-stokInventaris/{id}', [InventarisController::class, 'update']);

            // ROUTE VENDOR & PEMBELIAN
            Route::get('/daftar-vendor', [VendorController::class, 'index'])->name('vendor.list');
            Route::get('/tambah-vendor', [VendorController::class, 'add'])->name('vendor.add');
            Route::post('/store-vendor', [VendorController::class, 'store'])->name('vendor.store');
            Route::get('/edit-vendor/{id}', [VendorController::class, 'edit'])->name('vendor.edit');
            Route::put('/update-vendor/{id}', [VendorController::class, 'update'])->name('vendor.update');
            Route::delete('/delete-vendor/{id}', [VendorController::class, 'destroy'])->name('vendor.delete');
            
            Route::get('/daftar-pembelian/{uid}', [PembelianController::class, 'index'])->name('pembelian.list');
            Route::get('/tambah-pembelian/{uid}', [PembelianController::class, 'addPembelian'])->name('pembelian.add');
            Route::get('/pembelian/{uid}/import-template', [PembelianController::class, 'importTemplate'])->middleware('role:Pemilik,Developer')->name('pembelian.import.template');
            Route::post('/pembelian/{uid}/import-preview', [PembelianController::class, 'importPreview'])->middleware('role:Pemilik,Developer')->name('pembelian.import.preview');
            Route::post('/pembelian/{uid}/import-store', [PembelianController::class, 'importStore'])->middleware('role:Pemilik,Developer')->name('pembelian.import.store');
            Route::post('/store-pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
            Route::get('/edit-pembelian/{uid}', [PembelianController::class, 'edit'])->name('pembelian.edit');
            Route::put('/update-pembelian/{uid}', [PembelianController::class, 'update'])->name('pembelian.update');
            Route::delete('/delete-pembelian/{uid}', [PembelianController::class, 'destroy'])->name('pembelian.delete');
            Route::delete('/pembelian/{uid}', [PembelianController::class, 'destroy'])->name('pembelian.destroy');
            Route::match(['get', 'post'], '/lunas-pembelian/{uid}', [PembelianController::class, 'lunas'])->middleware('role:Pemilik')->name('pembelian.lunas');
            Route::post('/pembelian/unlock/{id}', [PembelianController::class, 'unlock'])->middleware('role:Pemilik')->name('pembelian.unlock');
            Route::get('/pembelian/lock/{id}', [PembelianController::class, 'lock'])->middleware('role:Pemilik')->name('pembelian.lock');
            Route::get('/pembelian-approval/{id}', [PembelianController::class, 'approvalPage'])->middleware('role:Pemilik')->name('pembelian.approval.page');
            Route::get('/pembelian-pelunasan/{id}', [PembelianController::class, 'pelunasanPage'])->middleware('role:Pemilik')->name('pembelian.pelunasan.page');

            // ROUTE DAFTAR CUSTOMER
            Route::get('/daftar-pelanggan', [CustomerController::class, 'index'])->name('daftar.pelanggan');
            Route::get('/daftar-customer', [CustomerController::class, 'index'])->name('daftar.customer');
            Route::get('/daftar-costumer', [CustomerController::class, 'index']);
            Route::get('/customer', [CustomerController::class, 'index']);
            Route::get('/costumer', [CustomerController::class, 'index']);
            Route::post('/pdf-pelanggan', [CustomerController::class, 'show'])->name('export.pelanggan');

            // ROUTE EMAIL BROADCAST
            Route::prefix('email-broadcast')->name('email-broadcast.')->group(function () {
                Route::get('/', [EmailBroadcastController::class, 'index'])->name('index');
                Route::get('/customers', [EmailBroadcastController::class, 'customers'])->name('customers');
                Route::post('/customers/save-email', [EmailBroadcastController::class, 'saveCustomerEmail'])->name('customers.save-email');
                Route::post('/preview', [EmailBroadcastController::class, 'preview'])->name('preview');
                Route::post('/send', [EmailBroadcastController::class, 'send'])->name('send');
                Route::post('/test-smtp', [EmailBroadcastController::class, 'testSmtp'])->name('test-smtp');
                Route::post('/inbox/sync', [EmailBroadcastController::class, 'syncInbox'])->name('inbox.sync');
                Route::get('/inbox/{id}', [EmailBroadcastController::class, 'showInboxMessage'])->whereNumber('id')->name('inbox.show');
                Route::delete('/inbox/{id}', [EmailBroadcastController::class, 'destroyInboxMessage'])->whereNumber('id')->name('inbox.destroy');
                Route::get('/history/{id}', [EmailBroadcastController::class, 'showHistory'])->whereNumber('id')->name('history.show');
                Route::post('/history/{id}/retry', [EmailBroadcastController::class, 'retryFailed'])->whereNumber('id')->name('history.retry');
                Route::delete('/history/{id}', [EmailBroadcastController::class, 'destroyHistory'])->whereNumber('id')->name('history.destroy');
                Route::post('/templates', [EmailBroadcastController::class, 'storeTemplate'])->name('templates.store');
                Route::put('/templates/{id}', [EmailBroadcastController::class, 'updateTemplate'])->whereNumber('id')->name('templates.update');
                Route::delete('/templates/{id}', [EmailBroadcastController::class, 'destroyTemplate'])->whereNumber('id')->name('templates.destroy');
            });

            // ROUTE LAPORAN
            Route::get('/daftar-laporan', [LaporanController::class, 'index']);
            Route::post('/laporan-export', [LaporanController::class, 'exportByInvoice']);
            Route::post('/laporan-export-date', [LaporanController::class, 'exportByDate']);
            Route::post('/laporan-export-month', [LaporanController::class, 'exportByMonth']);
            Route::post('/laporan-export-year', [LaporanController::class, 'exportByYear']);
            Route::post('/laporan-penjualan-barang-export', [LaporanController::class, 'exportByBarang'])->name('export.barang');
            Route::post('/invoice-export', [LaporanController::class, 'exportInvoice'])->name('export.invoice');

            // ALIAS ROUTE LAPORAN DENGAN PREFIX /invoice
            Route::post('/invoice/laporan-export', [LaporanController::class, 'exportByInvoice']);
            Route::post('/invoice/laporan-export-date', [LaporanController::class, 'exportByDate']);
            Route::post('/invoice/laporan-export-month', [LaporanController::class, 'exportByMonth']);
            Route::post('/invoice/laporan-export-year', [LaporanController::class, 'exportByYear']);
            Route::get('/invoice/getInvoices/{id}', [CustomerController::class, 'getInvoices']);

            // ROUTE LAPORAN PEMBELIAN
            Route::get('/daftar-laporanPembelian', [LaporanPembelianController::class, 'index']);
            Route::post('/laporan-exportPembelian', [LaporanPembelianController::class, 'exportByVendor']);
            Route::post('/laporanPembelian-export-date', [LaporanPembelianController::class, 'exportByDate']);
            Route::post('/laporanPembelian-export-month', [LaporanPembelianController::class, 'exportByMonth']);
            Route::post('/laporanPembelian-export-year', [LaporanPembelianController::class, 'exportByYear']);

            // ALIAS ROUTE LAPORAN PEMBELIAN DENGAN PREFIX /invoice
            Route::post('/invoice/laporan-exportPembelian', [LaporanPembelianController::class, 'exportByVendor']);
            Route::post('/invoice/laporanPembelian-export-date', [LaporanPembelianController::class, 'exportByDate']);
            Route::post('/invoice/laporanPembelian-export-month', [LaporanPembelianController::class, 'exportByMonth']);
            Route::post('/invoice/laporanPembelian-export-year', [LaporanPembelianController::class, 'exportByYear']);
        });

        // ====================================================================
        // ROUTE PRODUKSI (Daftar Material & Stok Tinta untuk Produksi, Admin, Pemilik, Dev, Magang)
        // ====================================================================
        Route::group(['middleware' => ['produksi']], function () {
            // ROUTE MATERIAL
            Route::get('listMaterial', [MaterialController::class, 'index'])->name('listMaterial');
            Route::get('addMaterial', [MaterialController::class, 'create']);
            Route::post('material', [MaterialController::class, 'store'])->name('material.store');
            Route::delete('deleteMaterial/{id}', [MaterialController::class, 'destroy']);
            Route::get('/edit-stokMaterial/{id}', [MaterialController::class, 'edit']);
            Route::put('/update-stokMaterial/{id}', [MaterialController::class, 'update']);
            Route::put('/invoice/update-stokMaterial/{id}', [MaterialController::class, 'update']);

            // ROUTE TINTA
            Route::get('/stok-tinta', [BarangController::class, 'daftarTinta'])->name('stokTinta');
            Route::get('/tambah-tinta', [BarangController::class, 'addTinta'])->name('tambahTinta');
            Route::post('/stok-tinta/store', [BarangController::class, 'storeTinta'])->name('store.tinta');
            Route::get('/stok-tinta/edit/{id}', [BarangController::class, 'editStokTinta'])->name('edit.tinta');
            Route::delete('/tinta/delete/{id}', [BarangController::class, 'destroyTinta'])->name('delete.tinta');
            Route::put('/tinta/update/{id}', [BarangController::class, 'updateTinta'])->name('update.tinta');
        });
        
        // ====================================================================
        // ROUTE KARYAWAN
        // ====================================================================
        Route::group(['middleware' => ['karyawan']], function () {
            Route::get('/daftar-spk', [SpkController::class, 'indexSPK'])->name('daftar-spk');
            Route::get('/lihat-spk/{id}', [SpkController::class, 'lihatSPK']);
            Route::get('/ubah-proses-spk/{id}', [SpkController::class, 'prosesSPK']);
        });
        
        // ====================================================================
        // ROUTE LOG ACTIVITY (Khusus Role Developer & Auditor)
        // ====================================================================
        Route::group(['middleware' => ['role:Developer,Auditor']], function () {
            Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');
            Route::get('/activity-logs/data', [\App\Http\Controllers\ActivityLogController::class, 'data'])->name('activity-logs.data');
            Route::get('/activity-logs/export/csv', [\App\Http\Controllers\ActivityLogController::class, 'exportCsv'])->name('activity-logs.export');
            Route::get('/activity-logs/{id}', [\App\Http\Controllers\ActivityLogController::class, 'show'])->whereNumber('id')->name('activity-logs.show');
        });

        // ====================================================================
        // ROUTE KHUSUS DEVELOPER PANEL & SYSTEM TOOLS
        // ====================================================================
        Route::group(['middleware' => ['developer'], 'prefix' => 'developer', 'as' => 'developer.'], function () {
            Route::get('/', [DeveloperController::class, 'index'])->name('index');
            Route::post('/cache', [DeveloperController::class, 'runCache'])->name('cache');
            Route::get('/logs', [DeveloperController::class, 'logs'])->name('logs');
            Route::get('/logs/download/{file}', [DeveloperController::class, 'downloadLog'])->name('logs.download');
            Route::post('/logs/clear/{file}', [DeveloperController::class, 'clearLog'])->name('logs.clear');
            Route::get('/database', [DeveloperController::class, 'database'])->name('database');
            Route::get('/routes', [DeveloperController::class, 'routes'])->name('routes');
            Route::post('/maintenance', [DeveloperController::class, 'toggleMaintenance'])->name('maintenance');
            Route::post('/impersonate/{id}', [DeveloperController::class, 'impersonate'])->whereNumber('id')->name('impersonate');
        });

        // Amankan route utilitas /test & /clear-cache khusus role Developer
        Route::group(['middleware' => ['developer']], function () {
            Route::get('/test', function () {
                return view('pages.laporan.pdf');
            })->name('developer.test');

            Route::get('/clear-cache', function () {
                \Illuminate\Support\Facades\Artisan::call('view:clear');
                \Illuminate\Support\Facades\Artisan::call('cache:clear');
                \Illuminate\Support\Facades\Artisan::call('config:clear');
                \Illuminate\Support\Facades\Artisan::call('route:clear');
                \App\Services\ActivityLogger::log('developer', 'cache_command', 'Menjalankan /clear-cache', null, null, null, 'info', 'Clear Cache');
                return '<div style="font-family: sans-serif; text-align: center; margin-top: 50px;">
                    <h2 style="color: #10B981;">✓ Semua Cache Berhasil Dibersihkan!</h2>
                    <p>Cache View, Config, dan Route sudah di-reset ulang.</p>
                    <a href="' . route('developer.index') . '" style="display: inline-block; padding: 10px 20px; background: #2563EB; color: #fff; text-decoration: none; border-radius: 6px;">Kembali ke Developer Panel</a>
                </div>';
            })->name('developer.clear-cache');
        });

        // ====================================================================
        // ROUTE UMUM (PROFILE & JSON)
        // ====================================================================
        Route::get('/profile', [UserController::class, 'profiles'])->name('auth.profile');
        Route::put('/profile/update/{id}', [UserController::class, 'updateProfile']);
        Route::put('/invoice/profile/update/{id}', [UserController::class, 'updateProfile']);
        
        Route::get('invoice/get-barang-data/{kategoriId}', [BarangController::class, 'dataBarang']);
        Route::get('invoice/get-potensi-profit/{kategoriId}', [BarangController::class, 'potensiProfit']);


    
    });
    
    Route::post('/token-notif', TokenController::class)->name('token');
    Route::post('/invoice/token-notif', TokenController::class);
});

// ROUTE JSON
Route::get('/mark-as-read', [SpkController::class, 'markAsRead'])->name('baca-semua');

Route::get('/jenis-barang', function () {
    $jenis = Barang::all();
    return response()->json($jenis);
});
Route::get('/kategori-barang', function () {
    $jenis = KategoriBarang::all();
    return response()->json($jenis);
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// ROUTE PUBLIC DOWNLOAD (tanpa login)
Route::get('/view/download/{id}', [InvoiceController::class, 'viewDownloadInvoice'])->name('download.inv');
Route::get('/invoice/public-download/{id}', [InvoiceController::class, 'publicDownload'])
    ->name('invoice.public_download')
    ->middleware('signed');
