<?php

namespace App\Livewire\Homepage;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\HomepageVideo as VideoModel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class Video extends Component
{
    use WithFileUploads;

    public $videos, $judul, $url, $video, $videoId, $videoPath;
    public $isOpen = false;
    public $inputMethod = 'url'; // Default input method - tetap menggunakan 'url'

    public function render()
    {
        // Log::info('Rendering component.');
        $this->videos = VideoModel::all();
        return view('livewire.homepage.video');
    }

    public function create()
    {
        // Log::info('Creating new video.');
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        // Log::info('Opening modal.');
        $this->isOpen = true;
    }

    public function closeModal()
    {
        // Log::info('Closing modal.');
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        // Log::info('Resetting input fields.');
        $this->judul = '';
        $this->url = '';
        $this->video = null;
        $this->videoPath = '';
        $this->videoId = '';
    }

    public function store()
    {
        // Log::info('Memulai proses penyimpanan video. Input method: ' . $this->inputMethod);

        $this->validate([
            'judul' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        // Log::info('Validasi berhasil. Judul: ' . $this->judul . ', URL: ' . $this->url);

        $videoPath = null;

        if ($this->videoId) {
            $videoModel = VideoModel::find($this->videoId);

            $videoModel->update([
                'judul' => $this->judul,
                'url' => $this->url,
                'video_path' => $videoModel->video_path,
            ]);
            // Log::info('Video diperbarui. ID: ' . $this->videoId);
        } else {
            VideoModel::create([
                'judul' => $this->judul,
                'url' => $this->url,
            ]);
            Log::info('Video baru dibuat.');
        }

        // session()->flash('message', $this->videoId ? 'Video updated successfully.' : 'Video created successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => $this->videoId ? 'Update video berhasil!.' : 'Video berhasil disimpan']);
        // Log::info('Video berhasil disimpan.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        // Log::info('Editing video ID: ' . $id);
        $video = VideoModel::findOrFail($id);
        $this->videoId = $id;
        $this->judul = $video->judul;
        $this->url = $video->url;
        $this->videoPath = $video->video_path;

        $this->openModal();
    }

    public function delete($id)
    {
        // Log::info('Deleting video ID: ' . $id);
        $video = VideoModel::find($id);
        if ($video->video_path && Storage::exists('public/' . $video->video_path)) {
            Storage::delete('public/' . $video->video_path);
            // Log::info('Video file deleted: ' . $video->video_path);
        }

        $video->delete();
        // session()->flash('message', 'Video deleted successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Video berhasil dihapus!']);
        // Log::info('Video record deleted.');
    }
}
