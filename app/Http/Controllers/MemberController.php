<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Instansi;
use App\Models\Pendaftaran;
use App\Models\PaymentUpload;
use App\Models\DocumentUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class MemberController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = User::query();

        if ($user->type === 'adminPsb') {
            $query->where('type', 'User')
                ->whereHas('pendaftaran', function($query) use ($user) {
                    $query->where('instansi_id', $user->instansi_id);
                })
                ->with(['pendaftaran' => function($query) use ($user) {
                    $query->where('instansi_id', $user->instansi_id)->with('instansi');
                }, 'biodata']);
        } else {
            $query->with(['pendaftaran.instansi', 'biodata']);
        }

        $users = $query->orderByRaw("
                            FIELD(type, 'user', 'adminPsb', 'adminSystem')
                        ")->orderBy('created_at', 'desc')->get();
        $instansis = Instansi::all();

        return view('member.index', compact('users', 'instansis'));
    }

    // Fungsi destroy untuk menghapus pengguna dan data terkait
    public function destroy($userId)
    {
        // Hapus dokumen terkait
        $documents = DocumentUpload::where('user_id', $userId)->get();
        foreach ($documents as $document) {
            Storage::disk('public')->delete('documents/' . $document->file_path);
            $document->delete();
        }

        // Hapus pembayaran terkait dari model PaymentUpload
        $payments = PaymentUpload::where('user_id', $userId)->get();
        foreach ($payments as $payment) {
            Storage::disk('public')->delete('payments/' . $payment->file_path);
            $payment->delete();
        }

        // Hapus entri terkait dari model Pendaftaran
        $registrations = Pendaftaran::where('user_id', $userId)->get();
        foreach ($registrations as $registration) {
            $registration->delete();
        }

        // Hapus pengguna
        User::find($userId)->delete();

        // Flash message sukses
        Session::flash('success', 'Data user berhasil dihapus!');
        return redirect()->route('member.index')->with('message', 'Data user berhasil dihapus!');
    }
}


