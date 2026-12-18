<?php

namespace App\Livewire\Portal;

use App\Models\PortalAnnouncement;
use App\Models\PortalBackground;
use App\Models\PortalBrochure;
use App\Models\PortalFaq;
use App\Models\PortalFooter;
use App\Models\PortalVideo;
use App\Models\PortalWelcome;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Portal extends Component
{
    use WithFileUploads;

    public $welcomeTitle, $welcomeDescription;
    public $background, $backgroundImage;
    public $videoId, $videoTitle, $videoUrl;
    public $videos = [];
    public $announcementId, $announcementTitle, $announcementContent;
    public $announcements = [];
    public $faqs, $faqId, $question, $answer;
    public $brosurId, $brosurTitle, $brosurFile, $brosurPreview;
    public $brosurs = [];
    public $slogan, $alamat, $email, $facebook, $youtube, $instagram, $website;

    public $activeTab = 'welcome';
    public $deleteId, $deleteType, $deleteLabel;

    protected $listeners = [];

    public function resetForm($modal)
    {
        switch ($modal) {
            case 'addAnnouncementModal':
                $this->reset(['announcementTitle','announcementContent']);
                break;
            case 'addVideoModal':
                $this->reset(['videoTitle','videoUrl']);
                break;
            case 'addFaqModal':
                $this->reset(['question','answer']);
                break;
            case 'addBrosurModal':
                $this->reset(['brosurTitle','brosurFile']);
                break;
            // case 'editWelcomeModal':
            //     $this->reset(['welcomeTitle','welcomeDescription']);
            //     break;
            case 'editBackgroundModal':
                $this->reset('backgroundImage');
                break;
            case 'editAnnouncementModal':
                $this->reset(['announcementId','announcementTitle','announcementContent']);
                break;
            case 'editVideoModal':
                $this->reset(['videoId','videoTitle','videoUrl']);
                break;
            case 'editFaqModal':
                $this->reset(['faqId','question','answer']);
                break;
            case 'editBrosurModal':
                $this->reset(['brosurId','brosurTitle','brosurFile']);
                break;
            // case 'editFooterModal':
            //     $this->reset(['slogan','alamat','email','facebook','youtube','instagram','website']);
            //     break;
            case 'editBrosurModal':
                $this->reset(['data-filepath','data-filename','data-filetype']);
                break;
        }
        // reset error & validasi global
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function mount()
    {
        $welcome = PortalWelcome::first();
        if ($welcome) {
            $this->welcomeTitle = $welcome->title;
            $this->welcomeDescription = $welcome->description;
        }

        $this->faqs = PortalFaq::all();
        $this->background = PortalBackground::first();
        $this->brosurs = PortalBrochure::all();
        $this->videos = PortalVideo::all();
        $this->announcements = PortalAnnouncement::all();
        $footer = PortalFooter::first();
        if ($footer) {
            $this->slogan    = $footer->slogan;
            $this->alamat    = $footer->alamat;
            $this->email     = $footer->email;
            $this->facebook  = $footer->facebook;
            $this->youtube   = $footer->youtube;
            $this->instagram = $footer->instagram;
            $this->website   = $footer->website;
        }
    }

    // Welcome
    public function editWelcome()
    {
        // Ambil data Welcome
        $welcome = PortalWelcome::first();
        if ($welcome) {
            $this->welcomeTitle = $welcome->title;
            $this->welcomeDescription = $welcome->description;
        }

        // Trigger buka modal Welcome
        $this->dispatch('show-modal', modal: 'editWelcomeModal');
    }

    public function updateWelcome()
    {
        $welcome = PortalWelcome::firstOrNew([]);
        $welcome->title = $this->welcomeTitle;
        $welcome->description = $this->welcomeDescription;
        $welcome->save();

        // Tutup modal + toast
        $this->dispatch('hide-modal', modal: 'editWelcomeModal');
        $this->dispatch('show-toast', message: 'Welcome berhasil diperbarui.', tab: 'welcome');
    }

    // Background Hero
    public function editBackground()
    {
        // Trigger buka modal edit background
        $this->dispatch('show-modal', modal: 'editBackgroundModal');
    }

    public function updateBackground()
    {
        if ($this->backgroundImage) {
            // Ambil record lama
            $background = PortalBackground::first();

            // Hapus file lama kalau ada
            if ($background && $background->image_path && Storage::disk('public')->exists($background->image_path)) {
                Storage::disk('public')->delete($background->image_path);
            }

            // Simpan file baru
            $path = $this->backgroundImage->store('portal/images', 'public');

            // Update database
            PortalBackground::updateOrCreate(
                ['id' => $background ? $background->id : 1],
                ['image_path' => $path]
            );

            // Refresh property
            $this->background = PortalBackground::first();
            // Reset form upload
            $this->reset('backgroundImage');
        }

        $this->dispatch('hide-modal', modal: 'editBackgroundModal');
        $this->dispatch('show-toast', message: 'Background berhasil diperbarui.', tab: 'welcome');
    }

    // Pengumuman
    public function storeAnnouncement()
    {
        $this->validate([
            'announcementTitle'   => 'required|string|max:255',
            'announcementContent' => 'required|string|max:255',
        ], [
            'announcementTitle.required'   => 'Judul pengumuman wajib diisi.',
            'announcementTitle.string'     => 'Judul pengumuman harus berupa teks.',
            'announcementTitle.max'        => 'Judul pengumuman maksimal 255 karakter.',
            
            'announcementContent.required' => 'Isi pengumuman wajib diisi.',
            'announcementContent.string'   => 'Isi pengumuman harus berupa teks.',
            'announcementContent.max'      => 'Isi pengumuman maksimal 255 karakter.',
        ]);

        PortalAnnouncement::create([
            'title' => $this->announcementTitle,
            'content' => $this->announcementContent,
        ]);

        $this->reset(['announcementId','announcementTitle','announcementContent']);
        $this->announcements = PortalAnnouncement::all();

        $this->dispatch('hide-modal', modal: 'addAnnouncementModal');
        $this->dispatch('show-toast', message: 'Pengumuman berhasil ditambahkan.', tab: 'announcement');
    }

    public function editAnnouncement($id)
    {
        $announcement = PortalAnnouncement::findOrFail($id);
        $this->announcementId = $announcement->id;
        $this->announcementTitle = $announcement->title;
        $this->announcementContent = $announcement->content;

        $this->dispatch('show-modal', modal: 'editAnnouncementModal');
    }

    public function updateAnnouncement()
    {
        $this->validate([
            'announcementTitle'   => 'required|string|max:255',
            'announcementContent' => 'required|string|max:255',
        ], [
            'announcementTitle.required'   => 'Judul pengumuman wajib diisi.',
            'announcementTitle.string'     => 'Judul pengumuman harus berupa teks.',
            'announcementTitle.max'        => 'Judul pengumuman maksimal 255 karakter.',
            
            'announcementContent.required' => 'Isi pengumuman wajib diisi.',
            'announcementContent.string'   => 'Isi pengumuman harus berupa teks.',
            'announcementContent.max'      => 'Isi pengumuman maksimal 255 karakter.',
        ]);
        $announcement = PortalAnnouncement::findOrFail($this->announcementId);
        $announcement->update([
            'title' => $this->announcementTitle,
            'content' => $this->announcementContent,
        ]);

        $this->reset(['announcementId','announcementTitle','announcementContent']);
        $this->announcements = PortalAnnouncement::all();

        $this->dispatch('hide-modal', modal: 'editAnnouncementModal');
        $this->dispatch('show-toast', message: 'Pengumuman berhasil diperbarui.', tab: 'announcement');
    }

    // Video
    public function storeVideo()
    {
        PortalVideo::create([
            'title' => $this->videoTitle,
            'embed_url' => $this->videoUrl,
        ]);

        $this->reset(['videoId','videoTitle','videoUrl']);
        $this->videos = PortalVideo::all();

        $this->dispatch('hide-modal', modal: 'addVideoModal');
        $this->dispatch('show-toast', message: 'Video berhasil ditambahkan.', tab: 'video');
    }

    public function editVideo($id)
    {
        $video = PortalVideo::findOrFail($id);
        $this->videoId = $video->id;
        $this->videoTitle = $video->title;
        $this->videoUrl = $video->embed_url;

        $this->dispatch('show-modal', modal: 'editVideoModal');
    }

    public function updateVideo()
    {
        $video = PortalVideo::findOrFail($this->videoId);
        $video->update([
            'title' => $this->videoTitle,
            'embed_url' => $this->videoUrl,
        ]);

        $this->reset(['videoId','videoTitle','videoUrl']);
        $this->videos = PortalVideo::all();

        $this->dispatch('hide-modal', modal: 'editVideoModal');
        $this->dispatch('show-toast', message: 'Video berhasil diperbarui.', tab: 'video');
    }

    // FAQ
    public function storeFaq()
    {
        $this->validate([
            'question'   => 'required|string|max:255',
            'answer' => 'required|string|max:255',
        ], [
            'question.required'   => 'Pertanyaan wajib diisi.',
            'question.string'     => 'Pertanyaan harus berupa teks.',
            'question.max'        => 'Pertanyaan maksimal 255 karakter.',
            
            'answer.required' => 'Jawaban wajib diisi.',
            'answer.string'   => 'Jawaban harus berupa teks.',
            'answer.max'      => 'Jawaban maksimal 255 karakter.',
        ]);

        PortalFaq::create([
            'question' => $this->question,
            'answer'   => $this->answer,
        ]);

        $this->reset(['question','answer']);
        $this->faqs = PortalFaq::all();

        $this->dispatch('hide-modal', modal: 'addFaqModal');
        $this->dispatch('show-toast', message: 'FAQ berhasil ditambahkan.', tab: 'faq');
    }

    public function editFaq($id)
    {
        $faq = PortalFaq::findOrFail($id);
        $this->faqId   = $faq->id;
        $this->question = $faq->question;
        $this->answer   = $faq->answer;

        // Trigger event ke JS
        // $this->dispatch('show-edit-faq-modal');
        $this->dispatch('show-modal', modal: 'editFaqModal');
    }

    public function updateFaq()
    {
        $this->validate([
            'question'   => 'required|string|max:255',
            'answer' => 'required|string|max:255',
        ], [
            'question.required'   => 'Pertanyaan wajib diisi.',
            'question.string'     => 'Pertanyaan harus berupa teks.',
            'question.max'        => 'Pertanyaan maksimal 255 karakter.',
            
            'answer.required' => 'Jawaban wajib diisi.',
            'answer.string'   => 'Jawaban harus berupa teks.',
            'answer.max'      => 'Jawaban maksimal 255 karakter.',
        ]);

        $faq = PortalFaq::findOrFail($this->faqId);
        $faq->update([
            'question' => $this->question,
            'answer'   => $this->answer,
        ]);

        $this->reset(['faqId','question','answer']);
        $this->faqs = PortalFaq::all();

        // $this->dispatch('hide-edit-faq-modal');
        $this->dispatch('hide-modal', modal: 'editFaqModal');
        $this->dispatch('show-toast', message: 'FAQ berhasil diperbarui.', tab: 'faq');
    }

    // Brosur
    public function storeBrosur()
    {
        $this->validate([
            'brosurTitle' => 'required|string|max:255',
            'brosurFile'  => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            // Judul brosur
            'brosurTitle.required' => 'Judul brosur wajib diisi.',
            'brosurTitle.string'   => 'Judul brosur harus berupa teks.',
            'brosurTitle.max'      => 'Judul brosur maksimal 255 karakter.',

            // File brosur
            'brosurFile.required' => 'File brosur wajib diisi.',
            'brosurFile.file'     => 'File brosur harus berupa file.',
            'brosurFile.mimes'    => 'Jenis file brosur harus pdf/jpg/jpeg/png.',
            'brosurFile.max'      => 'Ukuran file brosur maksimal 2 MB.',
        ]);

        $path = $this->brosurFile ? $this->brosurFile->store('portal/brochures', 'public') : null;

        PortalBrochure::create([
            'title' => $this->brosurTitle,
            'file_path' => $path,
        ]);

        $this->reset(['brosurId','brosurTitle','brosurFile']);
        $this->brosurs = PortalBrochure::all();

        $this->dispatch('hide-modal', modal: 'addBrosurModal');
        $this->dispatch('show-toast', message: 'Brosur berhasil ditambahkan.', tab: 'brosur');
    }

    public function editBrosur($id)
    {
        $brosur = PortalBrochure::findOrFail($id);
        $this->brosurId = $brosur->id;
        $this->brosurTitle = $brosur->title;
        $this->brosurPreview = $brosur->file_path;
        $this->dispatch('show-modal', modal: 'editBrosurModal');
    }

    public function updateBrosur()
    {
        $this->validate([
            'brosurTitle' => 'required|string|max:255',
            'brosurFile'  => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            // Judul brosur
            'brosurTitle.required' => 'Judul brosur wajib diisi.',
            'brosurTitle.string'   => 'Judul brosur harus berupa teks.',
            'brosurTitle.max'      => 'Judul brosur maksimal 255 karakter.',

            // File brosur
            'brosurFile.required' => 'File brosur wajib diisi.',
            'brosurFile.file'     => 'File brosur harus berupa file.',
            'brosurFile.mimes'    => 'Jenis file brosur harus pdf/jpg/jpeg/png.',
            'brosurFile.max'      => 'Ukuran file brosur maksimal 2 MB.',
        ]);
        
        if ($this->brosurFile) {
            // Ambil record lama
            $brosur = PortalBrochure::findOrFail($this->brosurId);

            // Hapus file lama kalau ada
            if ($brosur && $brosur->file_path && Storage::disk('public')->exists($brosur->file_path)) {
                Storage::disk('public')->delete($brosur->file_path);
            }

            // Simpan file baru
            $path = $this->brosurFile ? $this->brosurFile->store('portal/brochures', 'public') : $brosur->file_path;

            // Update database
            $brosur->update([
                'title' => $this->brosurTitle,
                'file_path' => $path,
            ]);

            $this->reset(['brosurId','brosurTitle','brosurFile']);
            $this->brosurs = PortalBrochure::all();

            $this->dispatch('hide-modal', modal: 'editBrosurModal');
            $this->dispatch('show-toast', message: 'Brosur berhasil diperbarui.', tab: 'brosur');
        }
    }

    // Footer
    public function editFooter()
    {
        $footer = PortalFooter::first();
        if ($footer) {
            $this->slogan    = $footer->slogan;
            $this->alamat    = $footer->alamat;
            $this->email     = $footer->email;
            $this->facebook  = $footer->facebook;
            $this->youtube   = $footer->youtube;
            $this->instagram = $footer->instagram;
            $this->website   = $footer->website;
        }

        $this->dispatch('show-modal', modal: 'editFooterModal');
    }

    public function updateFooter()
    {
        $footer = PortalFooter::firstOrNew([]);
        $footer->slogan    = $this->slogan;
        $footer->alamat    = $this->alamat;
        $footer->email     = $this->email;
        $footer->facebook  = $this->facebook;
        $footer->youtube   = $this->youtube;
        $footer->instagram = $this->instagram;
        $footer->website   = $this->website;
        $footer->save();

        $this->dispatch('hide-modal', modal: 'editFooterModal');
        $this->dispatch('show-toast', message: 'Footer berhasil diperbarui.', tab: 'footer');
    }

    public function confirmDelete($id, $type, $label)
    {
        $this->deleteId = $id;
        $this->deleteType = $type; // misalnya 'faq', 'brosur', 'video'
        $this->deleteLabel = $label;

        $this->dispatch('show-modal', modal: 'confirmDeleteModal');
    }

    public function deleteConfirmed()
    {
        switch ($this->deleteType) {
            case 'announcement':
                PortalAnnouncement::findOrFail($this->deleteId)->delete();
                $this->announcements = PortalAnnouncement::all();
                break;
            case 'video':
                PortalVideo::findOrFail($this->deleteId)->delete();
                $this->videos = PortalVideo::all();
                break;
            case 'faq':
                PortalFaq::findOrFail($this->deleteId)->delete();
                $this->faqs = PortalFaq::all();
                break;
            case 'brosur':
                PortalBrochure::findOrFail($this->deleteId)->delete();
                $this->brosurs = PortalBrochure::all();
                break;
        }

        $this->dispatch('hide-modal', modal: 'confirmDeleteModal');
        $this->dispatch('show-toast', message: ucfirst($this->deleteType).' berhasil dihapus.', tab: $this->deleteType);

        $this->reset(['deleteId','deleteType','deleteLabel']);
    }

    public function render()
    {
        return view('livewire.portal.portal');
    }
}
