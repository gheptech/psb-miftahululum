<?php

namespace App\Livewire\OrangTua;

use App\Models\Biodata;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\OrangTua;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app')]
class OrangTuaForm extends Component
{
    public $user_id;
    public $nomor_kk;
    public $nama_ayah;
    public $nik_ayah;
    public $nama_ibu;
    public $nik_ibu;
    public $pendidikan_ayah;
    public $pendidikan_ibu;
    public $pekerjaan_ayah;
    public $pekerjaan_ibu;
    public $phone_ayah;
    public $phone_ibu;
    public $alamat;
    public $kode_pos;
    public $provinces = [];
    public $regencies = [];
    public $districts = [];
    public $villages = [];
    public $selectedProvince = null;
    public $selectedRegency = null;
    public $selectedDistrict = null;
    public $selectedVillage;
    public $rt;
    public $rw;
    public $alamat_user;
    public $isSameAlamat = false;
    public $penghasilan;
    public $kks;
    public $pkh;
    public $kip;
    public $isUpdate = false;
    public $orangTuaId = null;
    public $userId = null;
    public $redirectUrl;

    protected $rules = [
        'nomor_kk' => 'required|string|max:255',
        'nama_ayah' => 'required|string|max:255',
        'nik_ayah' => 'required|string|max:16',
        'nama_ibu' => 'required|string|max:255',
        'nik_ibu' => 'required|string|max:16',
        'pendidikan_ayah' => 'required|string|max:255',
        'pendidikan_ibu' => 'required|string|max:255',
        'pekerjaan_ayah' => 'required|string|max:255',
        'pekerjaan_ibu' => 'required|string|max:255',
        'phone_ayah' => 'required|string|max:15',
        'phone_ibu' => 'required|string|max:15',
        'alamat' => 'required|string|max:255',
        'kode_pos' => 'nullable|string|max:255',
        'selectedProvince' => 'required|string|max:255',
        'selectedRegency' => 'required|string|max:255',
        'selectedDistrict' => 'required|string|max:255',
        'selectedVillage' => 'required|string|max:255',
        'rt' => 'required|string|max:255',
        'rw' => 'required|string|max:255',
        'penghasilan' => 'required|string',
        'kks' => 'nullable|string|max:16',
        'pkh' => 'nullable|string|max:16',
        'kip' => 'nullable|string|max:16',
    ];

    public function mount($userId = null)
    {
        // Set userId dari parameter
        $this->userId = $userId;
        $this->provinces = Province::all();
        $this->loadRelatedData();

        // Ambil data pengguna saat ini
        $currentUser = Auth::user();
        
        // Pastikan user yang mengakses adalah admin atau user biasa
        if ($currentUser->type == 'adminSystem' || $currentUser->type == 'adminPsb') {
            $this->user_id = $userId;
        } else {
            $this->user_id = $currentUser->id;
        }

        // Ambil data orang tua berdasarkan user_id
        $orangTuaUserId = OrangTua::where('user_id', $this->user_id)->first();
        
        // Jika ditemukan, isi variabel dari data orang tua
        if ($orangTuaUserId) {
            $this->orangTuaId = $orangTuaUserId->id;
            $this->user_id = $orangTuaUserId->user_id;
            $this->nomor_kk = $orangTuaUserId->nomor_kk;
            $this->nama_ayah = $orangTuaUserId->nama_ayah;
            $this->nik_ayah = $orangTuaUserId->nik_ayah;
            $this->nama_ibu = $orangTuaUserId->nama_ibu;
            $this->nik_ibu = $orangTuaUserId->nik_ibu;
            $this->pendidikan_ayah = $orangTuaUserId->pendidikan_ayah;
            $this->pendidikan_ibu = $orangTuaUserId->pendidikan_ibu;
            $this->pekerjaan_ayah = $orangTuaUserId->pekerjaan_ayah;
            $this->pekerjaan_ibu = $orangTuaUserId->pekerjaan_ibu;
            $this->phone_ayah = $orangTuaUserId->phone_ayah;
            $this->phone_ibu = $orangTuaUserId->phone_ibu;
            $this->alamat = $orangTuaUserId->alamat;
            $this->kode_pos = $orangTuaUserId->kode_pos;
            $this->selectedProvince = $orangTuaUserId->province_id;
            $this->selectedRegency = $orangTuaUserId->regency_id;
            $this->selectedDistrict = $orangTuaUserId->district_id;
            $this->selectedVillage = $orangTuaUserId->village_id;
            $this->rt = $orangTuaUserId->rt;
            $this->rw = $orangTuaUserId->rw;
            $this->penghasilan = $orangTuaUserId->penghasilan;
            $this->kks = $orangTuaUserId->kks;
            $this->pkh = $orangTuaUserId->pkh;
            $this->kip = $orangTuaUserId->kip;
            $this->isUpdate = true;

            // Load data terkait jika ditemukan
            $this->loadRelatedData();
        }
        $this->redirectUrl = request()->query('redirectUrl') ?? route('dashboard');
    }

    public function loadRelatedData() 
    { 
        if ($this->selectedProvince) { 
            $this->regencies = Regency::where('province_id', $this->selectedProvince)->get(); 
        } 
        if ($this->selectedRegency) { 
            $this->districts = District::where('regency_id', $this->selectedRegency)->get(); 
        } 
        if ($this->selectedDistrict) { 
            $this->villages = Village::where('district_id', $this->selectedDistrict)->get(); 
        } 
    }

    public function updatedAlamatUser($value) 
    { 
        if ($value == '1') { 
            $biodata = Biodata::where('user_id', Auth::user()->type == 'user' ? Auth::id() : $this->userId)->first();
            if ($biodata) {
                $this->alamat = $biodata->alamat;
                $this->selectedProvince = $biodata->province_id;
                $this->regencies = Regency::where('province_id', $this->selectedProvince)->get()->toArray();
                $this->selectedRegency = $biodata->regency_id;
                $this->districts = District::where('regency_id', $this->selectedRegency)->get()->toArray();
                $this->selectedDistrict = $biodata->district_id;
                $this->villages = Village::where('district_id', $this->selectedDistrict)->get()->toArray();
                $this->selectedVillage = $biodata->village_id;
                $this->rt = $biodata->rt;
                $this->rw = $biodata->rw;
                $this->kode_pos = $biodata->kode_pos;

                $this->isSameAlamat = true; 
            }
        } else {
            $this->alamat = ''; 
            $this->selectedProvince = null; 
            $this->selectedRegency = null; 
            $this->selectedDistrict = null; 
            $this->selectedVillage = null; 
            $this->rt = ''; 
            $this->rw = ''; 
            $this->kode_pos = '';
            $this->isSameAlamat = false; 
        } 
    }

    public function updatedSelectedProvince($provinceId)
    {
        $this->regencies = Regency::where('province_id', $provinceId)->get()->toArray();
        $this->selectedRegency = null;
        $this->districts = [];
        $this->selectedDistrict = null;
        $this->villages = [];
        $this->selectedVillage = null;
    }

    public function updatedSelectedRegency($regencyId)
    {
        $this->districts = District::where('regency_id', $regencyId)->get()->toArray();
        $this->selectedDistrict = null;
        $this->villages = [];
        $this->selectedVillage = null;
    }

    public function updatedSelectedDistrict($districtId)
    {
        $this->villages = Village::where('district_id', $districtId)->get()->toArray();
        $this->selectedVillage = null;
    }


    public function resetForm()
    {
        $this->nomor_kk = '';
        $this->nama_ayah = '';
        $this->nik_ayah = '';
        $this->nama_ibu = '';
        $this->nik_ibu = '';
        $this->pendidikan_ayah = '';
        $this->pendidikan_ibu = '';
        $this->pekerjaan_ayah = '';
        $this->pekerjaan_ibu = '';
        $this->phone_ayah = '';
        $this->phone_ibu = '';
        $this->alamat = '';
        $this->kode_pos = '';
        $this->selectedProvince = null;
        $this->selectedRegency = null;
        $this->selectedDistrict = null;
        $this->selectedVillage = null;
        $this->rt = '';
        $this->rw = '';
        $this->penghasilan = '';
        $this->kks = '';
        $this->pkh = '';
        $this->kip = '';
    }

    public function save()
    {
        $this->validate();

        if ($this->orangTuaId) {
            $orangTua = OrangTua::find($this->orangTuaId);
            if (!$orangTua) {
                throw new \Exception("Data orang tua tidak ditemukan.");
            }

            $orangTua->update([
                'user_id' => $this->user_id,
                'nomor_kk' => $this->nomor_kk,
                'nama_ayah' => $this->nama_ayah,
                'nik_ayah' => $this->nik_ayah,
                'nama_ibu' => $this->nama_ibu,
                'nik_ibu' => $this->nik_ibu,
                'pendidikan_ayah' => $this->pendidikan_ayah,
                'pendidikan_ibu' => $this->pendidikan_ibu,
                'pekerjaan_ayah' => $this->pekerjaan_ayah,
                'pekerjaan_ibu' => $this->pekerjaan_ibu,
                'phone_ayah' => $this->phone_ayah,
                'phone_ibu' => $this->phone_ibu,
                'alamat' => $this->alamat,
                'kode_pos' => $this->kode_pos,
                'province_id' => $this->selectedProvince,
                'regency_id' => $this->selectedRegency,
                'district_id' => $this->selectedDistrict,
                'village_id' => $this->selectedVillage,
                'rt' => $this->rt,
                'rw' => $this->rw,
                'penghasilan' => $this->penghasilan,
                'kks' => $this->kks,
                'pkh' => $this->pkh,
                'kip' => $this->kip,
            ]);

        } else {
            if (!$this->user_id) {
                throw new \Exception("User ID tidak ditemukan.");
            }
            $orangTua = OrangTua::create([
                'user_id' => $this->user_id,
                'nomor_kk' => $this->nomor_kk,
                'nama_ayah' => $this->nama_ayah,
                'nik_ayah' => $this->nik_ayah,
                'nama_ibu' => $this->nama_ibu,
                'nik_ibu' => $this->nik_ibu,
                'pendidikan_ayah' => $this->pendidikan_ayah,
                'pendidikan_ibu' => $this->pendidikan_ibu,
                'pekerjaan_ayah' => $this->pekerjaan_ayah,
                'pekerjaan_ibu' => $this->pekerjaan_ibu,
                'phone_ayah' => $this->phone_ayah,
                'phone_ibu' => $this->phone_ibu,
                'alamat' => $this->alamat,
                'kode_pos' => $this->kode_pos,
                'province_id' => $this->selectedProvince,
                'regency_id' => $this->selectedRegency,
                'district_id' => $this->selectedDistrict,
                'village_id' => $this->selectedVillage,
                'rt' => $this->rt,
                'rw' => $this->rw,
                'penghasilan' => $this->penghasilan,
                'kks' => $this->kks,
                'pkh' => $this->pkh,
                'kip' => $this->kip,
            ]);
        }

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Data Orang Tua berhasil disimpan!']);
        if ($this->redirectUrl) {
            return redirect()->to($this->redirectUrl);
        }

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.orang-tua.orang-tua-form');
    }
}