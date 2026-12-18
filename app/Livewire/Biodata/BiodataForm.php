<?php

namespace App\Livewire\Biodata;

use App\Models\Biodata;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app')]
class BiodataForm extends Component
{
    public $user_id; public $name; public $email; public $phone;
    public $tempat_lahir; public $tanggal_lahir; public $jenis_kelamin; 
    public $nik; public $alamat; public $kode_pos; 
    public $provinces; public $regencies = []; public $districts = []; public $villages = [];
    public $selectedProvince = null; public $selectedRegency = null; public $selectedDistrict = null; public $selectedVillage; 
    public $rt; public $rw;
    public $keadaan_calonsantri; public $anak_ke; public $kandung; public $tiri;
    public $isUpdate = false;
    public $userId = null;
    public $redirectUrl;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        // 'phone' => 'required|string|max:15',
        'phone' => ['required', 'string', 'regex:/^(?:\+62)?(?:\d{5,16})$/', 'max:16', 'unique:'.Biodata::class],
        'tempat_lahir' => 'required|string|max:255', 
        'tanggal_lahir' => 'required|date', 
        'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan', 
        // 'nik' => 'required|string|max:16', 
        'nik' => 'required|string|max:16|unique:biodatas,nik,',
        'alamat' => 'required|string|max:255', 
        'kode_pos' => 'required|string|max:255', 
        'selectedProvince' => 'required|string|max:255', 
        'selectedRegency' => 'required|string|max:255', 
        'selectedDistrict' => 'required|string|max:255', 
        'selectedVillage' => 'required|string|max:255', 
        'rt' => 'required|string|max:255', 
        'rw' => 'required|string|max:255',
        'keadaan_calonsantri' => 'required|string|in:Lengkap,Yatim,Piatu,Yatim-Piatu', 
        'anak_ke' => 'required|integer', 
        'kandung' => 'nullable|integer', 
        'tiri' => 'nullable|integer',
    ];

    public function mount($userId = null)
    {
        $this->provinces = Province::all();
        $this->loadRelatedData();

        // Jika yang mengakses adalah adminSystem atau adminPsb 
        if (Auth::user()->type == 'adminSystem' || Auth::user()->type == 'adminPsb') { 
            if ($userId) { 
                $user = Biodata::where('user_id', $userId)->first(); 
                $this->user_id = $user ? $user->user_id : null; 
            } 
        } else { 
            // Jika yang mengakses adalah pengguna biasa 
            $this->user_id = Auth::id(); 
            $user = Biodata::where('user_id', $this->user_id)->first(); 
        }

        if ($user) {
            $this->userId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = $user->phone;
            $this->tempat_lahir = $user->tempat_lahir;
            $this->tanggal_lahir = $user->tanggal_lahir;
            $this->jenis_kelamin = $user->jenis_kelamin;
            $this->nik = $user->nik;
            $this->alamat = $user->alamat;
            $this->kode_pos = $user->kode_pos;
            $this->selectedProvince = $user->province_id;
            $this->selectedRegency = $user->regency_id;
            $this->selectedDistrict = $user->district_id;
            $this->selectedVillage = $user->village_id;
            $this->rt = $user->rt;
            $this->rw = $user->rw;
            $this->keadaan_calonsantri = $user->keadaan_calonsantri;
            $this->anak_ke = $user->anak_ke;
            $this->kandung = $user->kandung;
            $this->tiri = $user->tiri;
            $this->isUpdate = true; 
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

    public function updatedSelectedProvince($provinceId)
    {
        $this->regencies = Regency::where('province_id', $provinceId)->get();
        $this->selectedRegency = null;
        $this->districts = [];
        $this->selectedDistrict = null;
        $this->villages = [];
        $this->selectedVillage = null;
    }

    public function updatedSelectedRegency($regencyId)
    {
        $this->districts = District::where('regency_id', $regencyId)->get();
        $this->selectedDistrict = null;
        $this->villages = [];
        $this->selectedVillage = null;
    }

    public function updatedSelectedDistrict($districtId)
    {
        $this->villages = Village::where('district_id', $districtId)->get();
        $this->selectedVillage = null;
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->tempat_lahir = '';
        $this->tanggal_lahir = '';
        $this->jenis_kelamin = '';
        $this->nik = '';
        $this->alamat = '';
        $this->kode_pos = '';
        $this->selectedProvince = null;
        $this->selectedRegency = null;
        $this->selectedDistrict = null;
        $this->selectedVillage = null;
        $this->rt = '';
        $this->rw = '';
        $this->keadaan_calonsantri = '';
        $this->anak_ke = '';
        $this->kandung = '';
        $this->tiri = '';
    }

    public function save()
    {
        $this->validate(array_merge($this->rules, [ 
            'nik' => 'required|string|max:16|unique:biodatas,nik,' . $this->userId, 
            'phone' => 'required|string|regex:/^(?:\+62)?(?:\d{5,16})$/|max:16|unique:biodatas,phone,' . $this->userId, 
        ]));

        if ($this->userId) {
            $user = Biodata::find($this->userId);
            if ($user != null) {
                $user->update([
                    'user_id' => $user->user_id,
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'tempat_lahir' => $this->tempat_lahir,
                    'tanggal_lahir' => $this->tanggal_lahir,
                    'jenis_kelamin' => $this->jenis_kelamin,
                    'nik' => $this->nik,
                    'alamat' => $this->alamat,
                    'kode_pos' => $this->kode_pos,
                    'province_id' => $this->selectedProvince,
                    'regency_id' => $this->selectedRegency,
                    'district_id' => $this->selectedDistrict,
                    'village_id' => $this->selectedVillage,
                    'rt' => $this->rt,
                    'rw' => $this->rw,
                    'keadaan_calonsantri' => $this->keadaan_calonsantri,
                    'anak_ke' => $this->anak_ke,
                    'kandung' => $this->kandung,
                    'tiri' => $this->tiri,
                ]);
            } else {
                $user = Biodata::create([
                    'user_id' => $this->userId,
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'tempat_lahir' => $this->tempat_lahir,
                    'tanggal_lahir' => $this->tanggal_lahir,
                    'jenis_kelamin' => $this->jenis_kelamin,
                    'nik' => $this->nik,
                    'alamat' => $this->alamat,
                    'kode_pos' => $this->kode_pos,
                    'province_id' => $this->selectedProvince,
                    'regency_id' => $this->selectedRegency,
                    'district_id' => $this->selectedDistrict,
                    'village_id' => $this->selectedVillage,
                    'rt' => $this->rt,
                    'rw' => $this->rw,
                    'keadaan_calonsantri' => $this->keadaan_calonsantri,
                    'anak_ke' => $this->anak_ke,
                    'kandung' => $this->kandung,
                    'tiri' => $this->tiri,
                ]);
            }
            

        } else {
            $user = Biodata::create([
                'user_id' => $this->user_id,
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'nik' => $this->nik,
                'alamat' => $this->alamat,
                'kode_pos' => $this->kode_pos,
                'province_id' => $this->selectedProvince,
                'regency_id' => $this->selectedRegency,
                'district_id' => $this->selectedDistrict,
                'village_id' => $this->selectedVillage,
                'rt' => $this->rt,
                'rw' => $this->rw,
                'keadaan_calonsantri' => $this->keadaan_calonsantri,
                'anak_ke' => $this->anak_ke,
                'kandung' => $this->kandung,
                'tiri' => $this->tiri,
            ]);
        }

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Data Santri berhasil disimpan!']);

        if ($this->redirectUrl) {
            return redirect()->to($this->redirectUrl);
        }

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.biodata.biodata-form');
    }
}
