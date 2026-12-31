<?php

namespace App\Http\Controllers;

use App\Exports\DaftarCustomerExport;
use App\Models\CustomerEmail;
use App\Models\Penjualan;
use App\Models\Invoice;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Pastikan kolom email tersedia agar query tidak error
        if (! Schema::hasColumn('penjualan', 'email')) {
            Schema::table('penjualan', function (Blueprint $table) {
                if (! Schema::hasColumn('penjualan', 'email')) {
                    $table->string('email', 255)->nullable()->after('no_telepon');
                }
            });
        }

        // Ambil daftar semua invoice
        $invoices = Invoice::all();

        // Jika ada invoice yang dipilih dari formulir
        $selectedInvoice = $request->input('invoice');

        $customerQuery = Penjualan::select(
            'customer',
            'perusahaan',
            'no_telepon',
            'invoice',
            DB::raw("MAX(NULLIF(TRIM(email), '')) as email")
        )
            ->groupBy('customer', 'perusahaan', 'no_telepon', 'invoice')
            ->orderBy('customer');

        if ($selectedInvoice) {
            $customerQuery->where('invoice', $selectedInvoice);
        }

        $customers = $customerQuery->get();

        $savedEmails = Schema::hasTable('customer_emails')
            ? CustomerEmail::all()->keyBy('customer_key')
            : collect();
        $customers->transform(function ($cust) use ($savedEmails) {
            $key = CustomerEmail::makeKey($cust->customer, $cust->no_telepon);
            $cust->customer_key = $key;
            $savedEmail = optional($savedEmails->get($key))->email;
            $cust->email = $savedEmail ?: (trim((string) ($cust->email ?? '')) ?: null);
            return $cust;
        });

        return view('pages.customer.daftar-pelanggan', compact('customers', 'invoices', 'selectedInvoice'));
    }

   function getInvoices($nama)  {
        // $invoice = Invoice::where('perusahaan_id', $nama)->get();
        // $perusahaan = Perusahaan::find($nama);

        // // Mengonversi data ke dalam bentuk array
        // $invoiceArray = $invoice->toArray();
        // $perusahaanArray = $perusahaan->toArray();

        // // Menggabungkan data invoice dan data perusahaan ke dalam satu array
        // $result = [
        // 'invoice' => $invoiceArray,
        // 'perusahaan' => $perusahaanArray,
        // ];

        // // Mengembalikan respons JSON
        // return response()->json($result);

         // Retrieve the invoice based on the selected option
        $invoice = Invoice::where('perusahaan_id', $nama)->get();
        // $perusahaan=Perusahaan::find($nama);
        return response()->json($invoice);
        // Return the invoice or appropriate response
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        // Ambil daftar semua invoice
        $invoices = Invoice::where('id', $request->invoice)->first();
        if($invoices == null){
            $namaInvoice = 'semua';
        } else {
            $namaInvoice = $invoices->nama_invoice ;
        }
       
        // Pastikan kolom email tersedia agar export PDF/Excel tidak error
        if (! Schema::hasColumn('penjualan', 'email')) {
            Schema::table('penjualan', function (Blueprint $table) {
                if (! Schema::hasColumn('penjualan', 'email')) {
                    $table->string('email', 255)->nullable()->after('no_telepon');
                }
            });
        }

        // Jika ada invoice yang dipilih dari formulir
        $selectedInvoice = $request->input('invoice');

        $customerQuery = Penjualan::select(
            'customer',
            'perusahaan',
            'no_telepon',
            'invoice',
            DB::raw("MAX(NULLIF(TRIM(email), '')) as email")
        )
            ->groupBy('customer', 'perusahaan', 'no_telepon', 'invoice')
            ->orderBy('customer');

        if ($selectedInvoice != null) {
            $customerQuery->where('invoice', $selectedInvoice);
        }

        $customers = $customerQuery->get();
        if ($customers->isEmpty()) {
            Alert::error('Data Pelanggan tidak tersedia');
            return redirect(route('daftar.pelanggan'));
        } else {
            $savedEmails = Schema::hasTable('customer_emails')
                ? CustomerEmail::all()->keyBy('customer_key')
                : collect();
            $customers->transform(function ($cust) use ($savedEmails) {
                $key = CustomerEmail::makeKey($cust->customer, $cust->no_telepon);
                $savedEmail = optional($savedEmails->get($key))->email;
                $cust->email = $savedEmail ?: (trim((string) ($cust->email ?? '')) ?: null);
                return $cust;
            });

            if ($request->export_type == 'excel') {
                // Menghapus karakter '-' dan tambahkan awalan '62' jika diperlukan
                $kustomer = $customers->map(function ($customer) {
                    // Menghapus karakter '-'
                    $customer->no_telepon = str_replace([' ', '-'], '', $customer->no_telepon);

                    // Cek apakah nomor telepon memiliki awalan '0', jika iya tambahkan '62'
                    if (substr($customer->no_telepon, 0, 1) == '0') {
                        $customer->no_telepon = '62' . substr($customer->no_telepon, 1);
                    }
                    // Cek apakah angka kedua adalah 6 atau 8, jika iya tambahkan '62'
                    if (strlen($customer->no_telepon) >= 2 && in_array(substr($customer->no_telepon, 1, 1), ['6', '8'])) {
                        $customer->no_telepon = '62' . substr($customer->no_telepon, 1);
                    }

                    return $customer;
                });
                // var_dump(json_encode($kustomer));die;
                // var_dump($kustomer);die;

                return Excel::download(new DaftarCustomerExport($kustomer, $selectedInvoice), 'Daftar Pelanggan ' . $namaInvoice. '.xlsx', \Maatwebsite\Excel\Excel::XLSX);
            } else {
                $allInvoices = Invoice::all();
                return view('pages.customer.pdf-pelanggan', compact('customers', 'invoices', 'allInvoices'));
            }
        }

    }
}
