<?php

namespace App\Livewire\Welcome;

use App\Models\Instansi;
use App\Models\Pendaftaran;
use App\Models\PortalAnnouncement;
use App\Models\PortalBackground;
use App\Models\PortalBrochure;
use App\Models\PortalFaq;
use App\Models\PortalVideo;
use App\Models\PortalWelcome;
use App\Models\PortalFooter;
use App\Models\TahunAjaran;
use App\Models\JadwalPendaftaran;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

#[Layout('layouts.portal')]
class Welcome extends Component
{
    public $welcomeTitle, $welcomeDescription;
    public $background, $backgroundImage;
    public $email_or_phone, $password;
    public $announcementId, $announcementTitle, $announcementContent;
    public $announcements = [];
    public $jadwalPendaftaran;
    public $videoId, $videoTitle, $videoUrl;
    public $videos = [];
    public $faqs, $faqId, $question, $answer;
    public $brosurId, $brosurTitle, $brosurFile, $brosurPreview;
    public $brosurs = [];
    public $footer;
    public $tahunAjaranId;
    public $tahunAjaranName;

    public $pendaftaranData;
    public $jumlahPendaftar;
    public $pendaftaranUser;

    public $jadwalAktif;

    protected $rules = [
        'email_or_phone' => 'required|string',
        'password' => 'required',
    ];

    public function mount() 
    { 
        $welcome = PortalWelcome::first();
        if ($welcome) {
            $this->welcomeTitle = $welcome->title;
            $this->welcomeDescription = $welcome->description;
        }
        $this->background = PortalBackground::first();
        $this->announcements = PortalAnnouncement::all();
        $this->videos = PortalVideo::all();
        // Ambil semua jadwal dari database
        $this->jadwalPendaftaran = JadwalPendaftaran::orderBy('tanggal_mulai')->get();
        // Cek apakah ada jadwal aktif
        $this->jadwalAktif = JadwalPendaftaran::where('status', 'aktif')->exists();
        $this->faqs = PortalFaq::all();
        $this->brosurs = PortalBrochure::all();
        $this->footer = PortalFooter::first();

        $tahunAjaran = TahunAjaran::where('status', true)->first();
        $this->tahunAjaranId = $tahunAjaran ? $tahunAjaran->id : null;
        $this->tahunAjaranName = $tahunAjaran ? $tahunAjaran->name : null;

        $this->pendaftaranData = Instansi::with(['pendaftarans' => function ($query) { 
            $query->where('tahun_ajaran_id', $this->tahunAjaranId); }])->get()->map(function ($instansi) {
            return [ 
                'id' => $instansi->id, 
                'name' => $instansi->name, 
                'title' => $instansi->judul,
                'total_pendaftar' => $instansi->pendaftarans->count(), 
                'total_pending' => $instansi->pendaftarans->where('status', 'Pending')->count(), 
                'total_diterima' => $instansi->pendaftarans->where('status', 'Diterima')->count(), 
            ]; 
        }); 
        // Hitung jumlah semua pendaftar dari seluruh instansi
        $this->jumlahPendaftar = $this->pendaftaranData->sum('total_pendaftar');

        // Cek login dan tipe user
        if (Auth::check() && Auth::user()->type === 'user') {
            $this->pendaftaranUser = Pendaftaran::where('user_id', Auth::id())
                ->where('tahun_ajaran_id', $this->tahunAjaranId)
                ->get();
        } else {
            $this->pendaftaranUser = collect(); // kosongkan
        }
    }

    public function login()
    {
        $this->validate();

        $credentials = [
            filter_var($this->email_or_phone, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone' => $this->email_or_phone,
            'password' => $this->password,
        ];

        if (Auth::attempt($credentials)) {
            session()->flash('message', 'Anda berhasil masuk.');
            return redirect()->intended('dashboard');
        } else {
            session()->flash('error', 'Data anda tidak sesuai.');
        }
    }

    public function downloadBrosur($id)
    {
        $brosur = PortalBrochure::findOrFail($id);

        $extension = pathinfo($brosur->file_path, PATHINFO_EXTENSION);
        $filename  = Str::slug($brosur->title) . '.' . $extension;

        if (Storage::disk('public')->exists($brosur->file_path)) {
            return response()->download(
                storage_path('app/public/' . $brosur->file_path),
                $filename
            );
        }

        return abort(Response::HTTP_NOT_FOUND, 'File brosur tidak ditemukan');
    }

    public function render()
    {
        return view('livewire.welcome.welcome',
        [ 
            'pendaftaranData' => $this->pendaftaranData,
            'tahunAjaranName' => $this->tahunAjaranName,
            'jadwalPendaftaran' => $this->jadwalPendaftaran,
        ]
    );
    }
}
