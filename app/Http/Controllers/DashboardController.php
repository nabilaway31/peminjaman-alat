<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Variabel untuk data umum
    protected $title = 'Dashboard';
    protected $menu = 'dashboard';
    protected $directory = 'admin.dashboard';

    public function index()
    {
        // Menyiapkan array untuk dikirim ke view
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        // Mengambil data dari database
        $data['total_user'] = User::where('role', '!=', 'admin')->count();
        $data['total_item'] = Alat::count();
        $data['total_loan'] = Peminjaman::where('status', 'dipinjam')->count();

        // Me-return view beserta data
        return view($this->directory . '.index', $data);
    }
}
